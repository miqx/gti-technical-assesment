<?php

namespace App\Enum;

enum TaskLogTypes : string
{
   case CREATE = 'create';
   case UPDATE = 'update';
   case DELETE = 'delete';
   case RESTORE = 'restore';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}


