<?php

namespace App\Enums;

enum MaintenanceStatus: string
{
    case Planned = 'planned';
    case Ongoing = 'ongoing';
    case Completed = 'completed';
}
