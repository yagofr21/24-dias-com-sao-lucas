<?php

namespace Database\Factories;

use App\Models\GospelChapter;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<GospelChapter> */
class GospelChapterFactory extends Factory
{
    protected $model = GospelChapter::class;

    public function definition(): array
    {
        $chapter = fake()->unique()->numberBetween(1, 24);

        return [
            'chapter_number' => $chapter,
            'reference' => "Lucas {$chapter}",
            'translation_name' => null,
            'translation_reference' => null,
            'content' => null,
        ];
    }

    public function authorized(): static
    {
        return $this->state(fn () => [
            'translation_name' => 'Bíblia Pastoral (PAULUS) — tradução a confirmar',
            'translation_reference' => 'Texto autorizado pendente de confirmação/importação.',
            'content' => "1 Texto autorizado de exemplo.\n2 Segundo versículo.",
        ]);
    }
}
