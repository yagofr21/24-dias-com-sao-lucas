<?php

it('uses the configured production domain for canonical metadata and sitemap', function () {
    $this->withoutVite();
    config(['app.url' => 'https://caminhada.example']);

    $this->get('https://temporario.example/evangelho/lucas-1')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="https://caminhada.example/evangelho/lucas-1">', false)
        ->assertSee('<meta property="og:url" content="https://caminhada.example/evangelho/lucas-1">', false);

    $this->get('https://temporario.example/sitemap.xml')
        ->assertOk()
        ->assertSee('https://caminhada.example/evangelho/lucas-24')
        ->assertDontSee('temporario.example')
        ->assertDontSee('/admin');
});
