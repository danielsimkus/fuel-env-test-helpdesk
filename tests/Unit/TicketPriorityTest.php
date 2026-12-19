<?php

use App\Enums\TicketPriority;

it('guesses priority from the words in a ticket', function (string $text, TicketPriority $expected) {
    expect(TicketPriority::fromText($text))->toBe($expected);
})->with([
    ['API outage in us-east', TicketPriority::Urgent],
    ['Feature question about exports', TicketPriority::Low],
    ['Typo on the pricing page', TicketPriority::Normal],
]);
