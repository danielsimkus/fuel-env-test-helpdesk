<?php

namespace Database\Seeders;

use App\Enums\TicketPriority;
use App\Jobs\TriageTicket;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Ticket::factory()->triaged(TicketPriority::Urgent)->create([
            'requester' => 'Ops on-call',
            'subject' => 'Checkout is down for EU customers',
        ]);
        Ticket::factory()->triaged(TicketPriority::Low)->create([
            'requester' => 'Priya',
            'subject' => 'Feature question: export to CSV?',
        ]);
        Ticket::factory()->triaged()->create([
            'requester' => 'Sam',
            'subject' => 'Password reset email is slow',
            'triaged_at' => now()->subDays(10),
        ]);

        // Left for the queue worker: these show as "new" until it runs.
        foreach (['Invoice PDF has the wrong address', 'Urgent: cannot log in after update'] as $subject) {
            TriageTicket::dispatch(Ticket::factory()->create(['subject' => $subject]));
        }
    }
}
