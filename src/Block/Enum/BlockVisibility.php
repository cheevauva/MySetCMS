<?php

declare(strict_types=1);

namespace App\Block\Enum;

enum BlockVisibility: string
{
    case ALL = 'all';
    case GUEST = 'guest';
    case USER = 'user';
    case ADMIN = 'admin';
}
