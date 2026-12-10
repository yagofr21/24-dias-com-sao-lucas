const keys = { completed: 'lucas24:completed', size: 'lucas24:font-size', focus: 'lucas24:focus' };
let storageFailed = false;
function read(key, fallback) {
    try { return JSON.parse(localStorage.getItem(key)) ?? fallback; }
    catch { storageFailed = true; return fallback; }
}
function write(key, value) {
    try { localStorage.setItem(key, JSON.stringify(value)); return true; }
    catch { storageFailed = true; return false; }
}
function completedDays() {
    const value = read(keys.completed, []);
    return Array.isArray(value) ? value.filter(n => Number.isInteger(n) && n >= 1 && n <= 24) : [];
}

function initJourney() {
    const root = document.querySelector('[data-journey]');
    if (!root) return;
    const completed = completedDays();
    const rows = [...root.querySelectorAll('[data-reading-day]')];
    const buttons = [...root.querySelectorAll('[data-filter]')];
    rows.forEach(row => { row.querySelector('.completed-label').hidden = !completed.includes(Number(row.dataset.readingDay)); });
    const filter = name => {
        if (!buttons.some(button => button.dataset.filter === name)) name = 'all';
        buttons.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.filter === name)));
        rows.forEach(row => {
            const matches = name === 'all' || (name === 'available' && row.dataset.available === 'true')
                || (name === 'upcoming' && row.dataset.upcoming === 'true')
                || (name === 'completed' && completed.includes(Number(row.dataset.readingDay)));
            row.hidden = !matches;
        });
        root.querySelector('[data-filter-empty]').hidden = rows.some(row => !row.hidden);
        const url = new URL(location.href);
        if (name === 'all') url.searchParams.delete('filtro'); else url.searchParams.set('filtro', name);
        history.replaceState(null, '', url);
    };
    buttons.forEach(button => button.addEventListener('click', () => filter(button.dataset.filter)));
    filter(new URL(location.href).searchParams.get('filtro') || 'all');
    if (storageFailed) {
        const notice = document.createElement('p'); notice.className = 'small-note'; notice.setAttribute('role', 'status');
        notice.textContent = 'O armazenamento deste navegador está indisponível. As leituras concluídas não podem ser recuperadas neste momento.';
        root.prepend(notice);
    }
}

function initReader() {
    const root = document.querySelector('[data-reader], [data-gospel-reader]');
    if (!root) return;
    const content = root.querySelector('.meditation-content') || root.querySelector('[data-reading-content]');
    const status = root.querySelector('[data-reader-status]');
    const announce = message => { status.textContent = message; };
    const storageMessage = 'Este navegador não permite salvar preferências. Confira as permissões de armazenamento.';
    let size = read(keys.size, 20);
    size = typeof size === 'number' && Number.isFinite(size) ? Math.max(18, Math.min(28, size)) : 20;
    content.style.fontSize = `${size}px`;
    root.querySelectorAll('[data-font]').forEach(button => button.addEventListener('click', () => {
        size = Math.max(18, Math.min(28, size + (button.dataset.font === 'larger' ? 2 : -2)));
        content.style.fontSize = `${size}px`;
        announce(write(keys.size, size) ? `Texto ajustado para ${size} pixels.` : storageMessage);
    }));
    const focusButton = root.querySelector('[data-focus]');
    const setFocus = enabled => {
        document.body.classList.toggle('focus-reading', enabled);
        focusButton.setAttribute('aria-pressed', String(enabled));
        focusButton.textContent = enabled ? 'Sair do modo de leitura' : 'Modo de leitura';
    };
    setFocus(read(keys.focus, false) === true);
    focusButton.addEventListener('click', () => {
        const enabled = !document.body.classList.contains('focus-reading'); setFocus(enabled);
        if (!write(keys.focus, enabled)) announce(storageMessage);
    });
    root.querySelector('[data-print]').addEventListener('click', () => window.print());
    const completeButton = root.querySelector('[data-complete]');
    const day = Number(root.dataset.day);
    const refreshCompleted = () => {
        const done = completedDays().includes(day);
        completeButton.setAttribute('aria-pressed', String(done));
        completeButton.textContent = done ? 'Leitura concluída — desfazer' : 'Marcar leitura concluída';
    };
    if (completeButton) refreshCompleted();
    completeButton?.addEventListener('click', () => {
        const current = completedDays(); const done = current.includes(day);
        if (!write(keys.completed, done ? current.filter(n => n !== day) : [...current, day])) { announce(storageMessage); return; }
        refreshCompleted(); announce(done ? 'Marcação removida neste dispositivo.' : 'Leitura concluída neste dispositivo.');
    });
    root.querySelectorAll('[data-copy]').forEach(button => button.addEventListener('click', async () => {
        const verse = root.querySelector('.central-verse')?.innerText || '';
        const publicLink = document.querySelector('link[rel=canonical]')?.href || location.href;
        const text = button.dataset.copy === 'link' ? publicLink : `${root.querySelector('.reading-header').innerText}\n\n${verse}\n\n${content.innerText}\n\n${publicLink}`;
        const fallback = root.querySelector('[data-copy-fallback]');
        try {
            await navigator.clipboard.writeText(text); fallback.hidden = true;
            announce(button.dataset.copy === 'link' ? 'Link copiado.' : 'Meditação copiada com títulos e parágrafos.');
        } catch {
            fallback.value = text; fallback.hidden = false; fallback.focus(); fallback.select();
            announce('A cópia automática não foi permitida. Selecione e copie o texto no campo abaixo.');
        }
    }));
    if (storageFailed) announce(storageMessage);
}

initJourney();
initReader();
