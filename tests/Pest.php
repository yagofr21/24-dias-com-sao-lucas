<?php

use App\Models\GospelChapter;
use App\Models\ReadingDay;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

function reading(array $attributes = []): ReadingDay
{
    $attributes = array_replace([
        'day_number' => 9, 'chapter_number' => 9, 'reading_date' => '2026-12-09',
        'title' => 'Caminhar com Cristo', 'slug' => 'lucas-9', 'bible_reference' => 'Lucas 9',
        'bible_url' => null,
        'content_markdown' => '## Meditação original de teste', 'excerpt' => 'Um convite para seguir Jesus.',
        'status' => 'published', 'published_at' => '2026-12-09 09:00:00',
    ], $attributes);

    GospelChapter::query()->firstOrCreate(
        ['chapter_number' => $attributes['chapter_number']],
        ['reference' => 'Lucas '.$attributes['chapter_number']],
    );

    return ReadingDay::query()->updateOrCreate(
        ['day_number' => $attributes['day_number']],
        $attributes,
    );
}
