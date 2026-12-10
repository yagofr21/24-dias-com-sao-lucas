<?php

use Carbon\CarbonImmutable;

/*
 * Conteúdo editorial dos 24 dias.
 *
 * O site é estático: não há banco nem painel administrativo. Para publicar uma
 * meditação, crie o arquivo resources/content/meditations/lucas-{dia}.md e
 * acrescente os metadados do dia em $published abaixo. Os dias sem metadados
 * permanecem como rascunho e não expõem a meditação no site.
 */
$published = [
    9 => [
        'title' => 'Até onde estamos dispostos a seguir Jesus?',
        'excerpt' => 'Seguir Jesus exige tomar a cruz de cada dia: servir sem buscar reconhecimento, descer do monte e permanecer fiéis nas pequenas renúncias.',
        'central_verse' => 'Se alguém quer vir após mim, renuncie a si mesmo, tome a sua cruz cada dia e siga-me.',
        'central_verse_reference' => 'Lucas 9,23',
        'status' => 'published',
        'published_at' => '2026-12-09T09:00:00+00:00',
        'updated_at' => '2026-12-09T12:00:00+00:00',
    ],
    10 => [
        'title' => 'Estamos tão ocupados com as coisas de Deus que esquecemos de amar aqueles que Deus coloca em nosso caminho?',
        'excerpt' => 'O bom samaritano e a escuta de Maria nos convidam a unir oração e serviço, reconhecendo Cristo em quem precisa da nossa presença e caridade.',
        'central_verse' => 'Pois vai e faze tu o mesmo.',
        'central_verse_reference' => 'Lucas 10,37',
        'status' => 'published',
        'published_at' => '2026-12-10T09:00:00+00:00',
        'updated_at' => '2026-12-10T11:18:12+00:00',
    ],
];

return array_map(function (int $day) use ($published): array {
    $date = sprintf('2026-12-%02d', $day);

    $reading = [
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

    if (isset($published[$day])) {
        $path = resource_path(sprintf('content/meditations/lucas-%d.md', $day));

        if (! is_file($path)) {
            abort(500, "Meditação publicada sem arquivo: {$path}");
        }

        $reading = array_replace($reading, $published[$day], [
            'content_markdown' => trim(file_get_contents($path)),
        ]);
    }

    return $reading;
}, range(1, 24));
