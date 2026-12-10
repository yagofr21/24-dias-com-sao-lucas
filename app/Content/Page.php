<?php

namespace App\Content;

use App\Support\Markdown;

final class Page
{
    public function __construct(
        public readonly string $slug,
        public readonly string $title,
        public readonly ?string $subtitle,
        public readonly string $content_markdown,
    ) {}

    public function renderedContent(): string
    {
        return Markdown::render($this->content_markdown);
    }
}
