<?php

namespace App\Enums;

/**
 * Valid states for a Category.
 */
enum CategoryStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case ARCHIVED = 'archived';

    public function label(): string
    {
        return match($this) {
            self::ACTIVE => 'Activo',
            self::INACTIVE => 'Inactivo',
            self::ARCHIVED => 'Archivado',
        };
    }
}
