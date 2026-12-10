<?php

namespace Database\Factories;

use App\Models\ReadingDay;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ReadingDay> */
class ReadingDayFactory extends Factory
{
    protected $model = ReadingDay::class;

    public function definition(): array
    {
        $day = fake()->unique()->numberBetween(1, 24);

        return [
            'day_number' => $day, 'chapter_number' => $day,
            'reading_date' => sprintf('2026-12-%02d', $day),
            'title' => "Lucas {$day}", 'slug' => "lucas-{$day}", 'bible_reference' => "Lucas {$day}",
            'bible_url' => "https://www.bibliacatolica.com.br/biblia-ave-maria/sao-lucas/{$day}/",
            'content_markdown' => null, 'status' => 'draft',
            'published_at' => CarbonImmutable::create(2026, 12, $day, 6, 0, 0, 'America/Sao_Paulo')->utc(),
        ];
    }
}
