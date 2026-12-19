<?php

namespace App\Enums;

enum TicketStatus: string
{
    case New = 'new';
    case Triaged = 'triaged';
    case Closed = 'closed';
}
