<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin           = 'admin';
    case Collaborator    = 'collaborator';
    case ProjectManager  = 'project_manager';
    case Client          = 'client';

    public function label(): string
    {
        return match ($this) {
            self::Admin           => 'Administrateur',
            self::Collaborator    => 'Collaborateur',
            self::ProjectManager  => 'Chargé de projet',
            self::Client          => 'Client',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
