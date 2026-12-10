<?php

use App\Content\ContentRepository;
use App\Support\Markdown;
use Carbon\CarbonImmutable;

beforeEach(function () {
    $this->withoutVite();
    $this->travelTo(CarbonImmutable::parse('2026-12-09 10:00:00', 'UTC'));
});

it('serves the editorial pages without a database', function () {
    $this->get('/')->assertOk()->assertSee('24 Dias com São Lucas')->assertSee('aguarda publicação');
    $this->get('/meditacoes')->assertOk()->assertSee('Os 24 dias');
    $this->get('/o-evangelho')->assertOk()->assertSee('Evangelho segundo São Lucas')->assertSee('Teófilo');
    $this->get('/sobre-a-caminhada')->assertOk();
    $this->get('/admin')->assertNotFound();
    $this->get('/admin/login')->assertNotFound();
});

it('lists all 24 days and links each one to its gospel chapter', function () {
    $response = $this->get('/meditacoes')->assertOk();

    expect(substr_count($response->getContent(), 'data-reading-day='))->toBe(24);

    foreach (range(1, 24) as $day) {
        $response->assertSee('/evangelho/lucas-'.$day, false);
    }

    $response->assertDontSee('/admin', false);
});

it('has no public meditation until an original text is added to the static content', function () {
    $repository = app(ContentRepository::class);

    expect($repository->readings())->toHaveCount(24);
    expect($repository->publicReadings())->toBe([]);

    $this->get('/meditacoes/lucas-9')->assertNotFound();
    $this->get('/meditacoes/lucas-24')->assertNotFound();
    $this->get('/sitemap.xml')->assertOk()->assertDontSee('/meditacoes/lucas-')->assertDontSee('/admin');
});

it('shows the gospel chapter even when its meditation is not public', function () {
    $this->get('/evangelho/lucas-24')->assertOk()
        ->assertSee('Lucas 24')
        ->assertSee('Figueiredo')
        ->assertSee('A meditação deste capítulo aparecerá aqui quando for publicada.');
});

it('keeps every gospel chapter available for free consultation', function () {
    foreach (range(1, 24) as $chapter) {
        $this->get('/evangelho/lucas-'.$chapter)
            ->assertOk()
            ->assertSee('Lucas '.$chapter)
            ->assertSee('Figueiredo');
    }
});

it('sanitizes raw html, script links and external markdown images', function () {
    $html = Markdown::render("<script>alert(1)</script>\n\n[clique](javascript:alert(1)) ![rastreador](https://evil.invalid/pixel) **Seguro**");
    expect($html)->not->toContain('<script', 'javascript:', '<img')->toContain('<strong>Seguro</strong>');
});
