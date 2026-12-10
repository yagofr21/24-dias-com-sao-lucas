<?php

use Carbon\CarbonImmutable;

/*
 * Conteúdo editorial dos 24 dias.
 *
 * O site é estático: não há banco nem painel administrativo. Para publicar uma
 * meditação, preencha content_markdown, excerpt e central_verse com o texto
 * original revisado, mude status para "published" ou "scheduled" e informe
 * published_at em UTC. Os dias sem conteúdo permanecem como rascunho e não
 * expõem a meditação no site.
 */
return array_map(function (int $day): array {
    $date = sprintf('2026-12-%02d', $day);

    return [
        'day_number' => $day,
        'chapter_number' => $day,
        'reading_date' => $date,
        'title' => "Lucas {$day}",
        'slug' => "lucas-{$day}",
        'bible_reference' => "Lucas {$day}",
        'excerpt' => null,
        'content_markdown' => null,
        'central_verse' => null,
        'central_verse_reference' => null,
        'status' => 'draft',
        'published_at' => CarbonImmutable::create(2026, 12, $day, 6, 0, 0, 'America/Sao_Paulo')->utc()->toIso8601String(),
        'updated_at' => '2026-12-01T00:00:00+00:00',
    ];
}, range(1, 24));
