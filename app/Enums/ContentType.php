<?php

namespace App\Enums;

enum ContentType: string
{
    case Text    = 'text';
    case Image   = 'image';
    case Gallery = 'gallery';
    case Video   = 'video';
    case Embed   = 'embed';

    public function label(): string
    {
        return match ($this) {
            self::Text    => 'Texte',
            self::Image   => 'Image',
            self::Gallery => 'Galerie',
            self::Video   => 'Vidéo',
            self::Embed   => 'Intégration',
        };
    }
}
