<?php

namespace App\Content;

use App\Support\Markdown;
use Carbon\CarbonImmutable;

final class ReadingDay
{
    public function __construct(
        public readonly int $day_number,
        public readonly int $chapter_number,
        public readonly CarbonImmutable $reading_date,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $bible_reference,
        public readonly ?string $excerpt,
        public readonly ?string $content_markdown,
        public readonly ?string $central_verse,
        public readonly ?string $central_verse_reference,
        public readonly string $status,
        public readonly ?CarbonImmutable $published_at,
        public readonly CarbonImmutable $updated_at,
        public readonly ?string $cover_image = null,
        public readonly ?string $cover_image_alt = null,
        public readonly ?string $cover_image_credit = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            day_number: (int) $data['day_number'],
            chapter_number: (int) $data['chapter_number'],
            reading_date: CarbonImmutable::parse($data['reading_date'], 'America/Sao_Paulo')->startOfDay(),
            title: (string) $data['title'],
            slug: (string) $data['slug'],
            bible_reference: (string) $data['bible_reference'],
            excerpt: $data['excerpt'] ?? null,
            content_markdown: $data['content_markdown'] ?? null,
            central_verse: $data['central_verse'] ?? null,
            central_verse_reference: $data['central_verse_reference'] ?? null,
            status: (string) ($data['status'] ?? 'draft'),
            published_at: filled($data['published_at'] ?? null) ? CarbonImmutable::parse($data['published_at'], 'UTC') : null,
            updated_at: filled($data['updated_at'] ?? null) ? CarbonImmutable::parse($data['updated_at'], 'UTC') : CarbonImmutable::now('UTC'),
            cover_image: $data['cover_image'] ?? null,
            cover_image_alt: $data['cover_image_alt'] ?? null,
            cover_image_credit: $data['cover_image_credit'] ?? null,
        );
    }

    public function isPubliclyAvailable(): bool
    {
        return in_array($this->status, ['published', 'scheduled'], true)
            && $this->published_at !== null
            && $this->published_at->lessThanOrEqualTo(CarbonImmutable::now('UTC'));
    }

    public function renderedContent(): string
    {
        return Markdown::render($this->content_markdown ?? '');
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(preg_match_all('/\p{L}+/u', strip_tags($this->renderedContent())) / 180));
    }

    public function coverUrl(): ?string
    {
        return filled($this->cover_image) ? asset('images/'.$this->cover_image) : null;
    }
}
