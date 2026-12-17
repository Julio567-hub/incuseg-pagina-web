<?php

namespace App\Enums;

enum OperationStatus: string
{
    case Programada = 'programada';
    case EnCurso = 'en_curso';
    case Completada = 'completada';
    case Novedad = 'novedad';
    case Cancelada = 'cancelada';

    public function label(): string
    {
        return match ($this) {
            self::Programada => 'Programada',
            self::EnCurso => 'En curso',
            self::Completada => 'Completada',
            self::Novedad => 'Con novedad',
            self::Cancelada => 'Cancelada',
        };
    }

    /** Clase CSS del badge (portal.css → .badge-*) */
    public function color(): string
    {
        return match ($this) {
            self::Programada => 'blue',
            self::EnCurso => 'gold',
            self::Completada => 'green',
            self::Novedad => 'red',
            self::Cancelada => 'gray',
        };
    }
}
