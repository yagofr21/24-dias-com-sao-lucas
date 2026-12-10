<?php

use App\Content\ContentRepository;

beforeEach(fn () => $this->withoutVite());

it('loads all 24 chapters with complete sequential verses and credits', function () {
    $chapters = app(ContentRepository::class)->gospelChapters();
    $counts = [80, 52, 38, 44, 39, 49, 50, 56, 62, 42, 54, 59, 35, 35, 32, 31, 37, 43, 48, 47, 38, 71, 56, 53];

    expect($chapters)->toHaveCount(24);

    foreach ($chapters as $index => $chapter) {
        expect($chapter->chapter_number)->toBe($index + 1);
        expect(preg_match_all('/^\d+ /m', $chapter->content))->toBe($counts[$index]);
        expect($chapter->translation_name)->toContain('Figueiredo');
        expect($chapter->translation_reference)->toContain('Domínio público', 'https://fidesviva.org');
    }

    expect($chapters[0]->content)->toStartWith('1 Pois que foram');
});

it('renders the credited chapter and never mixes the meditation into the gospel page', function () {
    $this->get('/evangelho/lucas-1')->assertOk()
        ->assertSee('Pois que foram')
        ->assertSee('Figueiredo')
        ->assertSee('Domínio público')
        ->assertDontSee('Você já parou para pensar quantas vezes rezamos');

    $this->get('/meditacoes/lucas-1')->assertOk()
        ->assertSee('Você já parou para pensar quantas vezes rezamos');
});

it('keeps the corpus local and independent from a database', function () {
    expect(is_file(resource_path('content/figueiredo-lucas.json')))->toBeTrue();
    $this->get('/evangelho/lucas-24')->assertOk()->assertSee('53 ');
});
