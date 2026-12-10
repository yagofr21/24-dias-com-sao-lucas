<?php

namespace Database\Seeders;

use App\Models\GospelChapter;
use App\Models\Page;
use App\Models\ReadingDay;
use App\Support\FigueiredoCorpus;
use Carbon\CarbonImmutable;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        for ($day = 1; $day <= 24; $day++) {
            ReadingDay::firstOrCreate(['day_number' => $day], [
                'chapter_number' => $day, 'reading_date' => sprintf('2026-12-%02d', $day),
                'title' => "Lucas {$day}", 'slug' => "lucas-{$day}", 'bible_reference' => "Lucas {$day}",
                'bible_url' => null,
                'status' => 'draft', 'published_at' => CarbonImmutable::create(2026, 12, $day, 6, 0, 0, 'America/Sao_Paulo')->utc(),
            ]);

            GospelChapter::firstOrCreate(['chapter_number' => $day], [
                'reference' => "Lucas {$day}",
                'translation_name' => null,
                'translation_reference' => null,
                'content' => null,
            ]);
        }
        foreach (['o-evangelho' => 'O Evangelho segundo São Lucas', 'sobre-a-caminhada' => 'Sobre a caminhada'] as $slug => $title) {
            Page::firstOrCreate(['slug' => $slug], ['title' => $title, 'content_markdown' => file_get_contents(database_path("content/{$slug}.md"))]);
        }
        Page::firstOrCreate(['slug' => 'inicio'], [
            'title' => '24 Dias com São Lucas', 'subtitle' => 'Uma caminhada ao encontro de Cristo.',
            'content_markdown' => 'Durante 24 dias, somos convidados a percorrer o Evangelho segundo São Lucas, permitindo que a Palavra de Deus ilumine nossa história, transforme nosso coração e nos prepare para acolher Jesus Cristo.',
        ]);
        app(FigueiredoCorpus::class)->import();
    }
}
