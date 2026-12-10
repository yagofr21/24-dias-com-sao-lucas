<?php

use App\Models\GospelChapter;

it('imports all 24 chapters with complete sequential verses and credits', function () {
    $this->withoutVite();
    $this->artisan('app:import-figueiredo')->assertSuccessful();
    expect(GospelChapter::count())->toBe(24);
    $first = GospelChapter::where('chapter_number', 1)->firstOrFail();
    $last = GospelChapter::where('chapter_number', 24)->firstOrFail();
    expect($first->content)->toStartWith('1 Pois que foram');
    expect(preg_match_all('/^\d+ /m', $first->content))->toBe(80);
    expect(preg_match_all('/^\d+ /m', $last->content))->toBe(53);
    expect($first->translation_name)->toContain('Figueiredo');
    expect($first->translation_reference)->toContain('Domínio público', 'https://fidesviva.org');
    $this->get('/evangelho/lucas-24')->assertOk()->assertSee('Figueiredo')->assertSee('53 ');
});

it('preserves existing editorial content and is idempotent', function () {
    GospelChapter::create(['chapter_number' => 1, 'reference' => 'Lucas 1', 'content' => 'Texto preservado', 'translation_name' => 'Edição própria', 'translation_reference' => 'Referência própria']);
    $this->artisan('app:import-figueiredo')->assertSuccessful();
    $this->artisan('app:import-figueiredo')->assertSuccessful();
    expect(GospelChapter::count())->toBe(24);
    expect(GospelChapter::where('chapter_number', 1)->firstOrFail()->content)->toBe('Texto preservado');
});
