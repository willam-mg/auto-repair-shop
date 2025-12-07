<?php

namespace App\Enums;

enum UserRoleEnum: string
{
    case ADMIN = 'admin';
    case MECHANIC = 'mechanic';

    public function label(): string
    {
        return match($this){
            self::ADMIN => 'Administrador',
            self::MECHANIC => 'Mecanico',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
