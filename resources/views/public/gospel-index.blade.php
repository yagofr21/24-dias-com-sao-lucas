<x-layouts.public title="Ler o Evangelho" description="Os 24 capítulos do Evangelho segundo São Lucas para ler e consultar no seu ritmo.">
    <section class="shell page-intro"><h1>Evangelho segundo<br>São Lucas</h1><p>Leia e consulte os 24 capítulos no seu ritmo.<br>Uma palavra para acompanhar cada dia.</p><p class="small-note">Tradução de Figueiredo · Texto bíblico em domínio público.</p><a class="text-link" href="/o-evangelho">Conheça São Lucas e seu Evangelho →</a></section>
    <section class="shell journey-list" aria-label="Capítulos do Evangelho">
        <div class="section-heading"><h2>Escolha um capítulo</h2><p>As meditações publicadas acompanham cada leitura.</p></div>
        <ol class="reading-list">
        @foreach($chapters as $chapter)
            <li><span class="list-day">{{ str_pad($chapter->chapter_number, 2, '0', STR_PAD_LEFT) }}</span><div class="list-content"><h2><a href="{{ route('gospel.show', $chapter->chapter_number) }}">{{ $chapter->reference }}</a></h2><p>{{ $chapter->hasAuthorizedText() ? $chapter->translationLabel() : 'Acompanhe em sua Bíblia Pastoral.' }}</p></div><span class="availability">{{ $chapter->hasAuthorizedText() ? 'Leitura disponível' : 'Texto em preparação' }}</span></li>
        @endforeach
        </ol>
    </section>
</x-layouts.public>
