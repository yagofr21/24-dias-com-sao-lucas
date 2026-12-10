<?php

namespace App\Enums;

enum PublicationStatus: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Rascunho', self::Scheduled => 'Programada',
            self::Published => 'Publicada', self::Archived => 'Arquivada',
        };
    }
}
