<?php

namespace App\Models;

use App\Support\Markdown;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GospelChapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapter_number',
        'reference',
        'translation_name',
        'translation_reference',
        'content',
    ];

    public function hasAuthorizedText(): bool
    {
        return filled($this->content) && filled($this->translation_name) && filled($this->translation_reference);
    }

    public function translationLabel(): ?string
    {
        return filled($this->translation_name) ? $this->translation_name : null;
    }

    public function renderedContent(): string
    {
        return Markdown::render($this->content ?? '');
    }
}
