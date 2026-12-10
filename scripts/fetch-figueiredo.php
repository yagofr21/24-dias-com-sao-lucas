<?php

// Ferramenta editorial manual. A aplicação usa o arquivo local, sem consultas externas.
$expected = [80, 52, 38, 44, 39, 49, 50, 56, 62, 42, 54, 59, 35, 35, 32, 31, 37, 43, 48, 47, 38, 71, 56, 53];
$directory = __DIR__.'/../work/figueiredo-source';
if (! is_dir($directory)) {
    mkdir($directory, 0700, true);
}
$chapters = [];
foreach ($expected as $offset => $count) {
    $number = $offset + 1;
    $url = "https://fidesviva.org/pt-BR/biblia/lucas/{$number}";
    $file = "{$directory}/lucas-{$number}.html";
    if (! file_exists($file)) {
        $curl = curl_init($url);
        curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 30, CURLOPT_USERAGENT => '24-Dias-com-Sao-Lucas/1.0 (public-domain Bible text import)']);
        $html = curl_exec($curl);
        if ($html === false || curl_getinfo($curl, CURLINFO_RESPONSE_CODE) !== 200) {
            throw new RuntimeException("Falha ao obter Lucas {$number}.");
        }
        file_put_contents($file, $html);
        usleep(200000);
    }
    $html = file_get_contents($file);
    $doc = new DOMDocument;
    @$doc->loadHTML('<?xml encoding="UTF-8">'.$html);
    if (! str_contains($doc->textContent, 'Domínio público') || ! str_contains($doc->textContent, 'Figueiredo')) {
        throw new RuntimeException("Identificação da fonte ausente em Lucas {$number}.");
    }
    $xp = new DOMXPath($doc);
    $nodes = $xp->query('//span[contains(concat(" ", normalize-space(@class), " "), " fv-verse ")]');
    if ($nodes->length !== $count) {
        throw new RuntimeException("Lucas {$number}: {$nodes->length} versículos, esperados {$count}.");
    }
    $verses = [];
    foreach ($nodes as $index => $node) {
        $copy = $node->cloneNode(true);
        $sup = $copy->getElementsByTagName('sup')->item(0);
        if (! $sup || (int) trim($sup->textContent) !== $index + 1) {
            throw new RuntimeException("Numeração inválida em Lucas {$number}.");
        }
        $sup->parentNode->removeChild($sup);
        $text = trim(preg_replace('/\s+/u', ' ', $copy->textContent));
        if ($text === '') {
            throw new RuntimeException("Versículo vazio em Lucas {$number}.");
        }
        $verses[] = ['number' => $index + 1, 'text' => $text];
    }
    $chapters[] = ['number' => $number, 'source_url' => $url, 'source_sha256' => hash('sha256', $html), 'verses' => $verses];
}
$data = [
    'translation' => 'Bíblia de Figueiredo — tradução da Vulgata',
    'translator' => 'Padre António Pereira de Figueiredo (1725–1797)',
    'rights' => 'Texto bíblico em domínio público. Não inclui notas, introduções ou ilustrações dos sites consultados.',
    'transcription' => 'Transcrição Fides Viva; ortografia atualizada pela fonte, sem nova adaptação pelo aplicativo.',
    'source_method' => 'https://fidesviva.org/pt-BR/fontes-e-metodo',
    'source_terms' => 'https://fidesviva.org/pt-BR/termos — seção 4, exceção das Bíblias de domínio público.',
    'historical_public_domain_record' => 'https://commons.wikimedia.org/wiki/File:Portuguese_(1821)_Bible_Figueiredo_(IA_PORFIGU_DBS_HS).pdf',
    'retrieved_at' => gmdate('c'),
    'chapters' => $chapters,
];
file_put_contents(__DIR__.'/../resources/content/figueiredo-lucas.json', json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)."\n");
echo '24 capítulos; '.array_sum($expected)." versículos validados.\n";
