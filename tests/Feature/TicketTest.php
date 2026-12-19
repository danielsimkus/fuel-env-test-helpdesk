<?php

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Jobs\TriageTicket;
use App\Models\Ticket;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;

beforeEach(function () {
    $this->withoutVite();
});

it('shows tickets with their status on the home page', function () {
    Ticket::factory()->triaged(TicketPriority::Urgent)->create(['subject' => 'Checkout is down']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Checkout is down')
        ->assertSee('urgent')
        ->assertSee('Worker: has not run yet');
});

it('queues triage when a ticket is opened', function () {
    Queue::fake();

    $this->post('/tickets', ['requester' => 'Ada', 'subject' => 'Site outage', 'body' => 'Nothing loads'])
        ->assertRedirect('/');

    $ticket = Ticket::sole();
    expect($ticket->status)->toBe(TicketStatus::New);
    Queue::assertPushed(TriageTicket::class, fn ($job) => $job->ticket->is($ticket));
});

it('validates new tickets', function () {
    $this->post('/tickets', ['requester' => 'Ada'])->assertSessionHasErrors(['subject', 'body']);
});

it('triages a ticket and records a worker heartbeat', function () {
    $ticket = Ticket::factory()->create(['subject' => 'Urgent: cannot log in', 'body' => 'help']);

    (new TriageTicket($ticket))->handle();

    expect($ticket->fresh())
        ->status->toBe(TicketStatus::Triaged)
        ->priority->toBe(TicketPriority::Urgent)
        ->and(Cache::get('heartbeat:worker'))->not->toBeNull();
});

it('closes only stale triaged tickets', function () {
    $stale = Ticket::factory()->triaged()->create(['triaged_at' => now()->subDays(8)]);
    $fresh = Ticket::factory()->triaged()->create();

    $this->artisan('tickets:close-stale')->expectsOutput('Closed 1 stale tickets.')->assertSuccessful();

    expect($stale->fresh()->status)->toBe(TicketStatus::Closed)
        ->and($fresh->fresh()->status)->toBe(TicketStatus::Triaged);
});
