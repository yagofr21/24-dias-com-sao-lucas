@props(['gospel'])
@if($gospel?->hasAuthorizedText())
    <p class="meta">{{ $gospel->translationLabel() }}</p>
    <div class="prose gospel-content" data-reading-content>{!! $gospel->renderedContent() !!}</div>
    <p class="small-note">{{ $gospel->translation_reference }}</p>
@else
    <p>O texto deste capítulo ainda não está disponível no aplicativo.</p>
    <p>Enquanto isso, acompanhe {{ $gospel?->reference ?? 'o capítulo' }} na sua Bíblia Pastoral.</p>
@endif
