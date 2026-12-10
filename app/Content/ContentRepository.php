<?php

namespace App\Content;

use Carbon\CarbonImmutable;
use RuntimeException;

final class ContentRepository
{
    /** @var array<int, ReadingDay>|null */
    private ?array $readings = null;

    /** @var array<int, GospelChapter>|null */
    private ?array $gospels = null;

    /** @var array<string, Page>|null */
    private ?array $pages = null;

    /** @return array<int, ReadingDay> */
    public function readings(): array
    {
        if ($this->readings === null) {
            $this->readings = array_map(
                fn (array $data): ReadingDay => ReadingDay::fromArray($data),
                require resource_path('content/readings.php'),
            );
        }

        return $this->readings;
    }

    /** @return array<int, ReadingDay> */
    public function publicReadings(): array
    {
        return array_values(array_filter(
            $this->readings(),
            fn (ReadingDay $reading): bool => $reading->isPubliclyAvailable(),
        ));
    }

    public function reading(string $slug): ?ReadingDay
    {
        foreach ($this->publicReadings() as $reading) {
            if ($reading->slug === $slug) {
                return $reading;
            }
        }

        return null;
    }

    public function readingForChapter(int $chapter): ?ReadingDay
    {
        foreach ($this->publicReadings() as $reading) {
            if ($reading->chapter_number === $chapter) {
                return $reading;
            }
        }

        return null;
    }

    /** @return array<int, GospelChapter> */
    public function gospelChapters(): array
    {
        if ($this->gospels === null) {
            $data = json_decode(
                file_get_contents(resource_path('content/figueiredo-lucas.json')),
                true,
                512,
                JSON_THROW_ON_ERROR,
            );
            $counts = [80, 52, 38, 44, 39, 49, 50, 56, 62, 42, 54, 59, 35, 35, 32, 31, 37, 43, 48, 47, 38, 71, 56, 53];

            if (count($data['chapters'] ?? []) !== 24) {
                throw new RuntimeException('O corpus do Evangelho deve conter 24 capítulos.');
            }

            $updatedAt = CarbonImmutable::parse($data['retrieved_at'] ?? '2026-12-09', 'UTC');
            $chapters = [];

            foreach ($data['chapters'] as $index => $chapter) {
                if ($chapter['number'] !== $index + 1 || count($chapter['verses']) !== $counts[$index]) {
                    throw new RuntimeException('Capítulo incompleto no corpus do Evangelho.');
                }

                foreach ($chapter['verses'] as $offset => $verse) {
                    if ($verse['number'] !== $offset + 1 || ! is_string($verse['text']) || trim($verse['text']) === '') {
                        throw new RuntimeException('Versículo ausente ou fora de ordem no corpus do Evangelho.');
                    }
                }

                $chapters[] = new GospelChapter(
                    chapter_number: $chapter['number'],
                    reference: 'Lucas '.$chapter['number'],
                    translation_name: $data['translation'],
                    translation_reference: 'Padre António Pereira de Figueiredo. Domínio público. Transcrição Fides Viva, com ortografia atualizada pela fonte. '.$chapter['source_url'],
                    content: implode("\n", array_map(
                        fn (array $verse): string => $verse['number'].' '.$verse['text'],
                        $chapter['verses'],
                    )),
                    updated_at: $updatedAt,
                );
            }

            $this->gospels = $chapters;
        }

        return $this->gospels;
    }

    public function gospel(int $chapter): ?GospelChapter
    {
        foreach ($this->gospelChapters() as $gospel) {
            if ($gospel->chapter_number === $chapter) {
                return $gospel;
            }
        }

        return null;
    }

    public function page(string $slug): ?Page
    {
        return $this->pages()[$slug] ?? null;
    }

    /** @return array<string, Page> */
    public function pages(): array
    {
        if ($this->pages === null) {
            $this->pages = [];

            foreach (require resource_path('content/pages.php') as $slug => $meta) {
                $path = resource_path('content/pages/'.$meta['file']);

                if (! is_file($path)) {
                    throw new RuntimeException("Página editorial ausente: {$path}");
                }

                $this->pages[$slug] = new Page(
                    slug: $slug,
                    title: $meta['title'],
                    subtitle: $meta['subtitle'] ?? null,
                    content_markdown: file_get_contents($path),
                );
            }
        }

        return $this->pages;
    }
}
