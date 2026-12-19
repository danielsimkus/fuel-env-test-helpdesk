<?php

namespace App\Enums;

enum TicketPriority: string
{
    case Low = 'low';
    case Normal = 'normal';
    case Urgent = 'urgent';

    /**
     * Guess a priority from the words in a ticket.
     */
    public static function fromText(string $text): self
    {
        $text = strtolower($text);

        return match (true) {
            str_contains($text, 'down'), str_contains($text, 'outage'), str_contains($text, 'urgent') => self::Urgent,
            str_contains($text, 'question'), str_contains($text, 'feature') => self::Low,
            default => self::Normal,
        };
    }
}
