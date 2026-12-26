<?php

namespace App\Enums;

enum BookingStatus: string
{
    case YetToStart = 'yet to start';
    case OnGoing = 'on going';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
