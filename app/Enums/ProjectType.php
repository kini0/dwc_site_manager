<?php

namespace App\Enums;

enum ProjectType: string
{
    case Vitrine    = 'vitrine';
    case Dynamique  = 'dynamique';
    case Ecommerce  = 'ecommerce';
    case SurMesure  = 'sur_mesure';

    public function label(): string
    {
        return match ($this) {
            self::Vitrine   => 'Site vitrine',
            self::Dynamique => 'Site dynamique',
            self::Ecommerce => 'Site e-commerce',
            self::SurMesure => 'Site sur-mesure',
        };
    }
}
