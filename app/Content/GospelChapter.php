<?php

namespace App\Content;

use App\Support\Markdown;
use Carbon\CarbonImmutable;

final class GospelChapter
{
    public function __construct(
        public readonly int $chapter_number,
        public readonly string $reference,
        public readonly ?string $translation_name,
        public readonly ?string $translation_reference,
        public readonly ?string $content,
        public readonly CarbonImmutable $updated_at,
    ) {}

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
