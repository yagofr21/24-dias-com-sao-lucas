<section>
    <h1>Capítulo do Evangelho</h1>
    <p><a href="/admin">Voltar ao painel</a> · Texto bíblico separado da meditação. Não publique texto sem autorização/licença confirmada.</p>
    <x-admin-feedback />
    <form wire:submit="save">
        <p class="small-note">Capítulo {{ $chapter_number }} · A numeração é fixa para preservar a caminhada de 24 dias.</p>
        <x-admin-input name="reference" label="Referência" required />
        <div class="form-grid">
            <x-admin-input name="translation_name" label="Tradução / edição" hint="Ex.: Bíblia Pastoral (PAULUS) — somente após confirmação da edição e autorização." />
            <x-admin-input name="translation_reference" label="Referência editorial/licença" hint="Registre fonte, autorização, edição confirmada ou pendência." />
        </div>
        <div class="field">
            <label for="content">Texto integral do capítulo (somente com autorização)</label>
            <textarea id="content" wire:model.live.debounce.500ms="content" rows="24" maxlength="500000" spellcheck="true" placeholder="Não cole texto sem autorização. Quando autorizado, preserve a numeração dos versículos."></textarea>
            <small>Enquanto a autorização da PAULUS estiver pendente, deixe este campo vazio. O app mostrará a pendência no lado público.</small>
        </div>
        <section class="preview" aria-labelledby="preview-title"><h2 id="preview-title">Prévia do capítulo</h2><p class="small-note">Esta prévia não altera a meditação.</p><div class="prose">{!! $this->preview !!}</div></section>
        <div class="admin-actions"><button class="button" type="submit" wire:loading.attr="disabled">Salvar capítulo</button><span wire:loading role="status">Processando…</span></div>
    </form>
</section>
