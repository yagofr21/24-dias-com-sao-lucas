<?php

namespace App\Support;

use Illuminate\Support\Str;

final class Markdown
{
    public static function render(string $text): string
    {
        $html = Str::markdown($text, ['html_input' => 'strip', 'allow_unsafe_links' => false, 'max_nesting_level' => 20]);

        // Imagens Markdown externas permitiriam rastreamento de leitores. Capas usam upload validado.
        return preg_replace('/<img\b[^>]*>/i', '', $html) ?? '';
    }
}
