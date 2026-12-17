<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Cliente = 'cliente';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Cliente => 'Cliente',
        };
    }
}
