<?php

namespace App\Traits;

use Spatie\Permission\Models\Role;

trait HasDefaultRole
{
    protected static function bootHasDefaultRole()
    {
        static::created(function ($model) {
            return $model->assignRole('user');
        });
    }
}
