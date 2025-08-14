<?php

namespace App\Enums;

enum UserRole: string
{
    case User = 'user';
    case Seller = 'seller';
    case Moderator = 'moderator';
    case Admin = 'admin';

    public static function values()
    {
        return array_column(self::cases(), 'value');
    }
}
