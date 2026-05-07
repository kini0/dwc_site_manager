<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Draft       = 'draft';
    case InProgress  = 'in_progress';
    case InReview    = 'in_review';
    case Validated   = 'validated';
    case Delivered   = 'delivered';
    case Archived    = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft      => 'Brouillon',
            self::InProgress => 'En cours',
            self::InReview   => 'En relecture',
            self::Validated  => 'Validé',
            self::Delivered  => 'Livré',
            self::Archived   => 'Archivé',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft      => 'gray',
            self::InProgress => 'blue',
            self::InReview   => 'amber',
            self::Validated  => 'emerald',
            self::Delivered  => 'green',
            self::Archived   => 'zinc',
        };
    }
}
