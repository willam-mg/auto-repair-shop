<?php

namespace App\Enums;

enum UserRoleEnum: string
{
    case ADMIN = 'admin';
    case RIDER = 'rider';
    case DRIVER = 'driver';

    public function label(): string
    {
        return match($this){
            self::ADMIN => 'Administrador',
            self::RIDER => 'Usuario',
            self::DRIVER => 'Conductor',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
