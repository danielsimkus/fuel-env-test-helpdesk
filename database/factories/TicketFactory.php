<?php

namespace Database\Factories;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'requester' => fake()->name(),
            'subject' => fake()->sentence(4),
            'body' => fake()->paragraph(),
            'status' => TicketStatus::New,
        ];
    }

    public function triaged(?TicketPriority $priority = null): static
    {
        return $this->state(fn () => [
            'status' => TicketStatus::Triaged,
            'priority' => $priority ?? TicketPriority::Normal,
            'triaged_at' => now(),
        ]);
    }
}
