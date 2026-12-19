<?php

namespace App\Console\Commands;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class CloseStaleTickets extends Command
{
    protected $signature = 'tickets:close-stale {--days=7 : Close triaged tickets untouched for this many days}';

    protected $description = 'Close triaged tickets nobody has touched for a while';

    public function handle(): int
    {
        $closed = Ticket::query()
            ->where('status', TicketStatus::Triaged)
            ->where('triaged_at', '<', now()->subDays((int) $this->option('days')))
            ->update(['status' => TicketStatus::Closed, 'closed_at' => now()]);

        Cache::forever('heartbeat:scheduler', now()->toIso8601String());
        $this->info("Closed {$closed} stale tickets.");

        return self::SUCCESS;
    }
}
