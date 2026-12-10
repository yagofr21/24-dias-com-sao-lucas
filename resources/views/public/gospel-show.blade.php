<x-layouts.public :title="$gospel->reference" :description="'Leia '.$gospel->reference.' e consulte a meditação da caminhada.'">
    <div class="shell reading-breadcrumb"><a href="{{ route('gospel.index') }}">O Evangelho</a><span aria-hidden="true">/</span><span>{{ $gospel->reference }}</span></div>
    <article class="reader meditation" data-gospel-reader>
        <header class="reading-header"><h1>{{ $gospel->reference }}</h1><p class="meta">Evangelho segundo São Lucas · Capítulo {{ $gospel->chapter_number }} de 24</p></header>
        <x-reading-tools />
        <x-gospel-text :gospel="$gospel" />
        @if(!$gospel->hasAuthorizedText())<div class="prose" data-reading-content></div>@endif
        <div class="bible-invitation">
            @if($meditation)<p>Continue este encontro com a Palavra.</p><a href="{{ route('readings.show', $meditation->slug) }}">Ler a meditação: {{ $meditation->title }} →</a>
            @else<p>A meditação deste capítulo aparecerá aqui quando for publicada.</p><a href="/meditacoes">Acompanhar a caminhada →</a>@endif
        </div>
        <x-reading-actions :whatsapp="$gospel->reference.' — '.App\Support\PublicUrl::current()" />
        <nav class="reading-pagination" aria-label="Entre capítulos">@if($previous)<a href="{{ route('gospel.show', $previous->chapter_number) }}"><span>Anterior</span>{{ $previous->reference }}</a>@endif @if($next)<a href="{{ route('gospel.show', $next->chapter_number) }}"><span>Próximo</span>{{ $next->reference }}</a>@endif</nav>
    </article>
</x-layouts.public>
