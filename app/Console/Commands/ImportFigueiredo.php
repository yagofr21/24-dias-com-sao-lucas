<?php

namespace App\Console\Commands;

use App\Support\FigueiredoCorpus;
use Illuminate\Console\Command;

class ImportFigueiredo extends Command
{
    protected $signature = 'app:import-figueiredo';

    protected $description = 'Importa os 24 capítulos locais de Lucas, preservando textos já existentes.';

    public function handle(FigueiredoCorpus $corpus): int
    {
        $count = $corpus->import();
        $this->info("{$count} capítulos importados. Textos existentes foram preservados.");

        return self::SUCCESS;
    }
}
