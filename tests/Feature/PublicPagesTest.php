<?php

use App\Models\GospelChapter;
use App\Support\Markdown;
use Carbon\CarbonImmutable;

beforeEach(function () {
    $this->withoutVite();
    $this->travelTo(CarbonImmutable::parse('2026-12-09 10:00:00', 'UTC'));
});

it('serves the home and an editorial journey with all 24 chapters', function () {
    $this->seed();
    $this->get('/')->assertOk()->assertSee('24 Dias com São Lucas')->assertSee('aguarda publicação');
    $response = $this->get('/meditacoes')->assertOk();
    expect(substr_count($response->getContent(), 'data-reading-day='))->toBe(24);
    $this->get('/o-evangelho')->assertOk()->assertSee('Evangelho segundo São Lucas')->assertSee('Teófilo');
    $this->get('/sobre-a-caminhada')->assertOk();
});

it('renders only released meditations and available neighbours', function () {
    reading(['day_number' => 8, 'chapter_number' => 8, 'slug' => 'lucas-8', 'reading_date' => '2026-12-08', 'bible_reference' => 'Lucas 8', 'title' => 'Dia 8']);
    reading();
    reading(['day_number' => 10, 'chapter_number' => 10, 'slug' => 'lucas-10', 'reading_date' => '2026-12-10', 'bible_reference' => 'Lucas 10', 'published_at' => '2026-12-10 09:00:00', 'title' => 'Segredo futuro']);
    $this->get('/meditacoes/lucas-9')->assertOk()->assertSee('Caminhar com Cristo')->assertSee('Ler o Evangelho')->assertSee('Meditação do dia')->assertSee('/meditacoes/lucas-8')->assertDontSee('/meditacoes/lucas-10');
    $this->get('/meditacoes/lucas-10')->assertNotFound();
    $this->get('/meditacoes')->assertDontSee('Segredo futuro');
    $this->get('/sitemap.xml')->assertOk()->assertSee('/meditacoes/lucas-9')->assertDontSee('/meditacoes/lucas-10')->assertDontSee('/admin');
});

it('shows gospel chapter page without leaking unpublished meditation', function () {
    $this->seed();
    reading(['day_number' => 10, 'chapter_number' => 10, 'slug' => 'lucas-10', 'reading_date' => '2026-12-10', 'bible_reference' => 'Lucas 10', 'published_at' => '2026-12-10 09:00:00', 'title' => 'Segredo futuro', 'content_markdown' => 'Segredo']);
    GospelChapter::where('chapter_number', 10)->update(['content' => null]);

    $this->get('/evangelho/lucas-10')->assertOk()
        ->assertSee('Lucas 10')
        ->assertSee('ainda não está disponível')
        ->assertDontSee('Segredo futuro')
        ->assertDontSee('Segredo');
});

it('renders authorized gospel text when present and keeps meditation separate', function () {
    $this->seed();
    GospelChapter::where('chapter_number', 9)->update([
        'translation_name' => 'Bíblia Pastoral (PAULUS)',
        'translation_reference' => 'Edição confirmada para teste',
        'content' => "1 No começo do capítulo.\n2 Outro versículo.",
    ]);
    reading();

    $this->get('/evangelho/lucas-9')->assertOk()
        ->assertSee('No começo do capítulo')
        ->assertSee('Bíblia Pastoral (PAULUS)')
        ->assertSee('Edição confirmada para teste');

    $this->get('/meditacoes/lucas-9')->assertOk()
        ->assertSee('Ler o Evangelho')
        ->assertSee('No começo do capítulo')
        ->assertSee('Meditação do dia')
        ->assertSee('Meditação original de teste');
});

it('blocks drafts and archived content even by direct URL', function (string $status) {
    reading(['status' => $status]);
    $this->get('/meditacoes/lucas-9')->assertNotFound();
    $this->get('/sitemap.xml')->assertDontSee('/meditacoes/lucas-9');
})->with(['draft', 'archived']);

it('sanitizes raw html, script links and external markdown images', function () {
    $html = Markdown::render("<script>alert(1)</script>\n\n[clique](javascript:alert(1)) ![rastreador](https://evil.invalid/pixel) **Seguro**");
    expect($html)->not->toContain('<script', 'javascript:', '<img')->toContain('<strong>Seguro</strong>');
});

it('keeps published content available after the walk ends', function () {
    reading();
    $this->travelTo(CarbonImmutable::parse('2027-01-10', 'UTC'));
    $this->get('/meditacoes/lucas-9')->assertOk();
});
