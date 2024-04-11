<?php declare(strict_types=1);

namespace App\Enums;

enum SystemRole: string
{
    case Admin = 'admin';
    case AdminProject = 'admin-project';
}
