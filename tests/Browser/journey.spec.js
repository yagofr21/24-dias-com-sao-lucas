import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';
import { readFileSync } from 'node:fs';

test('public reading, local progress, copy fallback and future protection', async ({ page }) => {
    await page.goto('/meditacoes');
    const robots = await page.request.get('/robots.txt');
    expect(await robots.text()).toContain('Disallow: /admin');
    await expect(page.locator('[data-reading-day]')).toHaveCount(24);
    await expect(page.getByText(/Conteúdo futuro confidencial|Conte.do futuro confidencial/)).toHaveCount(0);
    await page.getByRole('button', { name: /Dispon.veis/, exact: true }).click();
    await expect(page.locator('[data-reading-day]:visible')).toHaveCount(1);
    await page.getByRole('link', { name: /Demonstra..o de teste/ }).click();
    await expect(page.locator('h1')).toContainText('Caminhar com Cristo');
    await expect(page.getByRole('heading', { name: 'Ler o Evangelho' })).toBeVisible();
    await expect(page.getByRole('heading', { name: /Medita..o do dia/ })).toBeVisible();
    await page.getByRole('button', { name: 'Aumentar tamanho do texto' }).click();
    await expect(page.locator('.meditation-content')).toHaveCSS('font-size', '22px');
    await page.getByRole('button', { name: /Marcar leitura conclu.da/ }).click();
    await page.reload();
    await expect(page.getByRole('button', { name: /Leitura conclu.da.*desfazer/ })).toBeVisible();
    await expect(page.locator('.meditation-content')).toHaveCSS('font-size', '22px');
    await page.getByRole('button', { name: 'Modo de leitura', exact: true }).click();
    await expect(page.locator('.site-header')).toBeHidden();
    await page.getByRole('button', { name: 'Sair do modo de leitura' }).click();
    await page.getByRole('button', { name: /Copiar medita..o/, exact: true }).click();
    const fallback = page.locator('[data-copy-fallback]');
    const status = page.locator('[data-reader-status]');
    // Clipboard pode funcionar (status) ou cair no fallback manual; ambos são aceitáveis.
    await expect.poll(async () => {
        const fbVisible = await fallback.isVisible();
        const st = ((await status.textContent()) || '').trim();
        return fbVisible || st.length > 0;
    }, { timeout: 5000 }).toBeTruthy();
    if (await fallback.isVisible()) {
        await expect(fallback).toHaveValue(/Edi..o reativa de teste|Conte.do de demonstra..o|Medita/);
    }
    await expect(page.getByRole('link', { name: 'Compartilhar no WhatsApp' })).toHaveAttribute('href', /https:\/\/wa.me\/\?text=/);
    await page.emulateMedia({ media: 'print' });
    await expect(page.locator('.reading-tools')).toBeHidden();
    await expect(page.locator('.meditation-content')).toBeVisible();
    await page.emulateMedia({ media: 'screen' });
    await page.goto('/meditacoes');
    await page.getByRole('button', { name: /Conclu.das neste dispositivo/ }).click();
    await expect(page.locator('[data-reading-day]:visible')).toHaveCount(1);
    expect((await page.request.get('/meditacoes/lucas-10')).status()).toBe(404);
});

for (const width of [320, 390, 1440]) {
    test(`responsive pages and accessibility at ${width}px`, async ({ page }) => {
        await page.setViewportSize({ width, height: 900 });
        for (const path of ['/', '/meditacoes', '/o-evangelho', '/meditacoes/lucas-9', '/admin/login']) {
            await page.goto(path);
            await page.evaluate(() => document.fonts.ready);
            expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBeTruthy();
            const scan = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa']).analyze();
            expect(scan.violations.map(v => `${v.id}: ${v.description}`)).toEqual([]);
        }
        await page.goto('/');
        await page.screenshot({ path: `work/screenshots/home-${width}.png`, fullPage: true });
        if (width < 760) {
            await page.getByText('Menu', { exact: true }).click();
            await expect(page.getByRole('navigation', { name: /Principal m.vel/ })).toBeVisible();
        }
        await page.goto('/meditacoes/lucas-9');
        await page.screenshot({ path: `work/screenshots/reading-${width}.png`, fullPage: true });
    });
}

test('admin login, markdown import, reactive preview, save and logout', async ({ page }) => {
    const credentials = JSON.parse(readFileSync('work/browser-credentials.json', 'utf8'));
    await page.goto('/admin/login');
    await page.getByLabel('E-mail', { exact: true }).fill(credentials.email);
    await page.getByLabel('Senha', { exact: true }).fill(credentials.password);
    await Promise.all([
        page.waitForURL(/\/admin$/),
        page.getByRole('button', { name: 'Entrar', exact: true }).click(),
    ]);
    await page.getByRole('link', { name: /Dia 9/ }).click();
    await page.getByLabel('Importar Markdown', { exact: false }).setInputFiles({ name: 'original.md', mimeType: 'text/markdown', buffer: Buffer.from('## Importação de teste\n\nTexto exclusivo de teste visual.') });
    await page.waitForTimeout(1500);
    await page.getByRole('button', { name: 'Importar para o editor' }).click();
    await expect(page.locator('.preview')).toContainText('Importação de teste', { timeout: 15000 });
    await page.getByLabel(/Medita..o em Markdown/, { exact: true }).fill('## Edição reativa de teste\n\nTexto **formatado**.');
    await expect(page.locator('.preview strong')).toHaveText('formatado');
    await page.getByRole('button', { name: /Salvar altera..es/, exact: true }).click();
    await expect(page.getByRole('status').filter({ hasText: /salva/ })).toBeVisible();
    await page.reload();
    await expect(page.getByLabel(/Medita..o em Markdown/)).toHaveValue(/Edi..o reativa de teste/);
    await page.screenshot({ path: 'work/screenshots/admin-editor.png', fullPage: true });
    await page.getByRole('button', { name: 'Sair', exact: true }).click();
    await expect(page).toHaveURL(/\/admin\/login$/);
});

test('handles unavailable storage and keyboard skip link', async ({ page }) => {
    await page.addInitScript(() => {
        Object.defineProperty(window, 'localStorage', { get() { throw new DOMException('blocked'); } });
    });
    await page.goto('/meditacoes/lucas-9');
    await expect(page.locator('[data-reader-status]')).toContainText(/n.o permite salvar/);
    await page.getByRole('button', { name: /Marcar leitura conclu.da/ }).click();
    await expect(page.getByRole('button', { name: /Marcar leitura conclu.da/ })).toHaveAttribute('aria-pressed', 'false');
    await page.goto('/');
    await page.keyboard.press('Tab');
    await expect(page.getByRole('link', { name: /Pular para o conte.do/ })).toBeFocused();
});
