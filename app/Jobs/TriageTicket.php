<?php

namespace App\Jobs;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class TriageTicket implements ShouldQueue
{
    use Queueable;

    public function __construct(public Ticket $ticket) {}

    public function handle(): void
    {
        if ($this->ticket->status !== TicketStatus::New) {
            return;
        }

        $this->ticket->update([
            'status' => TicketStatus::Triaged,
            'priority' => TicketPriority::fromText($this->ticket->subject.' '.$this->ticket->body),
            'triaged_at' => now(),
        ]);

        Cache::forever('heartbeat:worker', now()->toIso8601String());
    }
}
