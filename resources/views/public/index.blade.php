<x-layouts.public title="Meditações">
    <section class="shell page-intro"><h1>Os 24 dias<br>da caminhada</h1><p>Um capítulo por dia. Um encontro com a Palavra.<br>Volte aos textos publicados e siga no seu ritmo.</p></section>
    <section class="shell journey-list" data-journey aria-label="Meditações da caminhada">
        <div class="filters" role="group" aria-label="Filtrar meditações"><button type="button" data-filter="all" aria-pressed="true">Todos</button><button type="button" data-filter="available" aria-pressed="false">Disponíveis</button><button type="button" data-filter="upcoming" aria-pressed="false">Próximos dias</button><button type="button" data-filter="completed" aria-pressed="false">Concluídas neste dispositivo</button></div>
        <p class="small-note">Publicações às 6h, no horário de São Paulo. O progresso de leitura fica somente neste dispositivo.</p>
        <ol class="reading-list">
            @foreach($days as $day)
                @php($released = $available[$day->day_number] ?? null)
                @php($future = $day->reading_date->toDateString() > now('America/Sao_Paulo')->toDateString())
                <li data-reading-day="{{ $day->day_number }}" data-available="{{ $released ? 'true' : 'false' }}" data-upcoming="{{ $future ? 'true' : 'false' }}">
                    <span class="list-day">{{ str_pad($day->day_number, 2, '0', STR_PAD_LEFT) }}</span><div class="list-content"><p class="meta">{{ $day->reading_date->format('d/m/Y') }} · Lucas {{ $day->chapter_number }}</p><h2>@if($released)<a href="{{ route('readings.show', $released->slug) }}">{{ $released->title }}</a>@else <a href="{{ route('gospel.show', $day->chapter_number) }}">Lucas {{ $day->chapter_number }}</a> @endif</h2><a class="text-link" href="{{ route('gospel.show', $day->chapter_number) }}">Ler o capítulo do Evangelho →</a>@if($released)<p>{{ $released->excerpt }}</p>@endif</div><span class="availability">{{ $released ? $released->readingMinutes().' min de leitura' : ($future ? 'Em breve · 6h' : 'Aguarda publicação') }}<span class="completed-label" hidden>Leitura concluída</span></span>
                </li>
            @endforeach
        </ol><p data-filter-empty hidden role="status">Nenhuma meditação neste filtro. Escolha “Todos” para ver a caminhada.</p><noscript><p>A lista completa está disponível acima. Ative JavaScript para usar os filtros e as marcações locais.</p></noscript>
    </section>
</x-layouts.public>
