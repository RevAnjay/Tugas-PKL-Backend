<?php

namespace App\Enums;

enum PermissionRole: string
{
    case ViewProducts = 'view products';
    case AddProducts = 'add products';
    case EditProducts = 'edit products';
    case RemoveProducts = 'remove products';

    public static function values()
    {
        return array_column(self::cases(), 'value');
    }
}
