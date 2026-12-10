<?php

use App\Content\ContentRepository;
use App\Support\Markdown;
use Carbon\CarbonImmutable;

beforeEach(function () {
    $this->withoutVite();
    $this->travelTo(CarbonImmutable::parse('2026-12-09 10:00:00', 'UTC'));
});

it('serves the editorial pages without a database', function () {
    $this->get('/')->assertOk()
        ->assertSee('24 Dias com São Lucas')
        ->assertSee('Até onde estamos dispostos a seguir Jesus?');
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

it('publishes reviewed meditations through the current reading date', function () {
    $repository = app(ContentRepository::class);

    expect($repository->readings())->toHaveCount(24);
    expect($repository->publicReadings())->toHaveCount(9);

    $reading = $repository->reading('lucas-9');

    expect($reading)->not->toBeNull();
    expect($reading->title)->toBe('Até onde estamos dispostos a seguir Jesus?');
    expect($reading->central_verse_reference)->toBe('Lucas 9,23');

    $this->get('/meditacoes/lucas-9')->assertOk()
        ->assertSee('Até onde estamos dispostos a seguir Jesus?')
        ->assertSee('renuncie a si mesmo')
        ->assertSee('Tomar a cruz diariamente')
        ->assertSee('Catecismo da Igreja Católica');

    $this->get('/meditacoes/lucas-10')->assertNotFound();
    $this->get('/sitemap.xml')->assertOk()
        ->assertSee('/meditacoes/lucas-9')
        ->assertDontSee('/meditacoes/lucas-10')
        ->assertDontSee('/admin');
});

it('serves all imported meditations with their complete prayer and without chat boilerplate', function () {
    foreach (range(1, 8) as $day) {
        $reading = app(ContentRepository::class)->reading('lucas-'.$day);

        expect($reading)->not->toBeNull();
        expect($reading->content_markdown)->toContain('Oração final', 'Amém.', 'Referências');
        expect($reading->content_markdown)->not->toContain('Meditação inédita,', 'textos originais', 'Agendamento atualizado', 'Amanhã — Dia');

        $response = $this->get('/meditacoes/lucas-'.$day)->assertOk()
            ->assertSee($reading->title)
            ->assertSee('Oração final')
            ->assertSee('Amém.');

        expect(substr_count($response->getContent(), '<h1'))->toBe(1);
        $this->get('/sitemap.xml')->assertSee('/meditacoes/lucas-'.$day);
    }

    $this->get('/meditacoes/lucas-2')->assertSee('O que a Igreja nos ensina?')->assertSee('Que Jesus encontre em nós a morada');
    $this->get('/meditacoes/lucas-3')->assertSee('nos parágrafos 1427–1433')->assertSee('Oração final');
});

it('releases day 9 exactly at six in Sao Paulo', function () {
    $this->travelTo(CarbonImmutable::parse('2026-12-09 08:59:59', 'UTC'));
    $this->get('/meditacoes/lucas-9')->assertNotFound();

    $this->travelTo(CarbonImmutable::parse('2026-12-09 09:00:00', 'UTC'));
    $this->get('/meditacoes/lucas-9')->assertOk()
        ->assertSee('Até onde estamos dispostos a seguir Jesus?');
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
