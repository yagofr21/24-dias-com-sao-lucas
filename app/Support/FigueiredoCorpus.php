<?php

namespace App\Support;

use App\Models\GospelChapter;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class FigueiredoCorpus
{
    public function import(): int
    {
        $data = json_decode(file_get_contents(database_path('content/figueiredo-lucas.json')), true, 512, JSON_THROW_ON_ERROR);
        $counts = [80, 52, 38, 44, 39, 49, 50, 56, 62, 42, 54, 59, 35, 35, 32, 31, 37, 43, 48, 47, 38, 71, 56, 53];
        if (count($data['chapters'] ?? []) !== 24) {
            throw new RuntimeException('O corpus deve conter 24 capítulos.');
        }
        foreach ($data['chapters'] as $index => $chapter) {
            if ($chapter['number'] !== $index + 1 || count($chapter['verses']) !== $counts[$index]) {
                throw new RuntimeException('Capítulo incompleto no corpus bíblico.');
            }
            foreach ($chapter['verses'] as $offset => $verse) {
                if ($verse['number'] !== $offset + 1 || ! is_string($verse['text']) || trim($verse['text']) === '') {
                    throw new RuntimeException('Versículo ausente ou fora de ordem.');
                }
            }
        }

        return DB::transaction(function () use ($data): int {
            $imported = 0;
            foreach ($data['chapters'] as $chapter) {
                $record = GospelChapter::firstOrNew(['chapter_number' => $chapter['number']]);
                if (filled($record->content)) {
                    continue;
                }
                $record->fill([
                    'reference' => 'Lucas '.$chapter['number'],
                    'translation_name' => $data['translation'],
                    'translation_reference' => 'Padre António Pereira de Figueiredo. Domínio público. Transcrição Fides Viva, com ortografia atualizada pela fonte. '.$chapter['source_url'],
                    'content' => implode("\n", array_map(fn (array $verse): string => $verse['number'].' '.$verse['text'], $chapter['verses'])),
                ])->save();
                $imported++;
            }

            return $imported;
        });
    }
}
