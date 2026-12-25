<?php

namespace App\Enum;

enum ReservationStatus: string
{
    case Pending = 'pending';
    case Converted = 'converted';
    case Cancelled = 'cancelled';
}
