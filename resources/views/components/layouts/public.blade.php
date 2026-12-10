@props(['title' => null, 'description' => '24 capítulos. 24 dias. Uma caminhada de fé pelo Evangelho segundo São Lucas.', 'image' => null, 'article' => null])
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — ' : '' }}24 Dias com São Lucas</title>
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#602F38">
    <link rel="canonical" href="{{ App\Support\PublicUrl::current() }}"><link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta property="og:locale" content="pt_BR"><meta property="og:site_name" content="24 Dias com São Lucas">
    <meta property="og:type" content="{{ $article ? 'article' : 'website' }}"><meta property="og:title" content="{{ $title ?? '24 Dias com São Lucas' }}">
    <meta property="og:description" content="{{ $description }}"><meta property="og:url" content="{{ App\Support\PublicUrl::current() }}">
    <meta property="og:image" content="{{ $image ?? App\Support\PublicUrl::to('images/share.png') }}"><meta property="og:image:alt" content="24 Dias com São Lucas — Uma caminhada ao encontro de Cristo">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json">{!! json_encode($article ?? ['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => '24 Dias com São Lucas', 'url' => App\Support\PublicUrl::to(), 'inLanguage' => 'pt-BR'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
</head>
<body>
    <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>
    <header class="site-header shell">
        <a class="brand" href="{{ route('home') }}" aria-label="24 Dias com São Lucas — Início"><x-mark /><span>24 Dias<br><strong>com São Lucas</strong></span></a>
        <nav class="desktop-nav" aria-label="Principal">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Início</a>
            <a href="{{ route('gospel.index') }}" @if(request()->is('evangelho*', 'o-evangelho')) aria-current="page" @endif>O Evangelho</a>
            <a href="{{ route('readings.index') }}" @if(request()->is('meditacoes*')) aria-current="page" @endif>Meditações</a>
            <a href="{{ url('/sobre-a-caminhada') }}" @if(request()->is('sobre-a-caminhada')) aria-current="page" @endif>Sobre a caminhada</a>
        </nav>
        <details class="mobile-nav"><summary>Menu</summary><nav aria-label="Principal móvel"><a href="/">Início</a><a href="/evangelho">O Evangelho</a><a href="/meditacoes">Meditações</a><a href="/sobre-a-caminhada">Sobre a caminhada</a></nav></details>
    </header>
    <main id="conteudo" tabindex="-1">{{ $slot }}</main>
    <footer class="site-footer shell"><div><strong>24 Dias com São Lucas</strong><p>Uma caminhada ao encontro de Cristo.</p></div><div><p>1 a 24 de dezembro de 2026<br>Publicações às 6h · Horário de São Paulo</p><a href="/sobre-a-caminhada">Sobre esta iniciativa</a></div><p class="footer-blessing">Que a Palavra encontre<br>morada em nós.</p></footer>
</body>
</html>
