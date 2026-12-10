<?php

it('uses the configured production domain for canonical metadata and sitemap', function () {
    $this->withoutVite();
    config(['app.url' => 'https://caminhada.example']);
    reading(['published_at' => now()->subDay()]);
    $this->get('https://temporario.example/meditacoes/lucas-9?utm_source=teste')
        ->assertOk()->assertSee('<link rel="canonical" href="https://caminhada.example/meditacoes/lucas-9">', false)
        ->assertSee('<meta property="og:url" content="https://caminhada.example/meditacoes/lucas-9">', false);
    $this->get('https://temporario.example/sitemap.xml')->assertOk()->assertSee('https://caminhada.example/meditacoes/lucas-9')->assertDontSee('temporario.example');
});
