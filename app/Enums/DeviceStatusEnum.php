<?php

declare(strict_types=1);

namespace App\Enums;

enum DeviceStatusEnum: string
{
    case Online = 'online';
    case Offline = 'offline';
}
