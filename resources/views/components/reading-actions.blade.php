@props(['complete' => false, 'whatsapp'])
<div class="reading-end">
    @if($complete)<button type="button" class="button" data-complete aria-pressed="false">Marcar leitura concluída</button><p class="small-note">Seu progresso é salvo apenas neste navegador e dispositivo.</p>@endif
    <div class="share-tools"><a class="button secondary" href="https://wa.me/?text={{ rawurlencode($whatsapp) }}" target="_blank" rel="noopener noreferrer">Compartilhar no WhatsApp</a><button type="button" data-copy="link">Copiar link</button><button type="button" data-copy="text">{{ $complete ? 'Copiar meditação' : 'Copiar leitura' }}</button></div>
    <p class="small-note" data-reader-status role="status" aria-live="polite"></p>
    <textarea class="copy-fallback" data-copy-fallback aria-label="Selecione e copie este texto manualmente" hidden readonly></textarea>
</div>
