import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';

test('public journey, gospel reading, copy fallback and local preferences', async ({ page }) => {
    await page.goto('/meditacoes');
    const robots = await page.request.get('/robots.txt');
    expect(await robots.text()).toContain('Sitemap:');

    await expect(page.locator('[data-reading-day]')).toHaveCount(24);
    await expect(page.getByText(/Conteúdo futuro confidencial/)).toHaveCount(0);

    const availableCount = await page.locator('[data-reading-day][data-available="true"]').count();
    await page.getByRole('button', { name: 'Disponíveis', exact: true }).click();
    await expect(page.locator('[data-reading-day]:visible')).toHaveCount(availableCount);
    await expect(page.locator('[data-reading-day="9"]')).toBeVisible();
    await expect(page.locator('[data-filter-empty]')).toBeHidden();

    await page.getByRole('button', { name: 'Todos', exact: true }).click();
    await expect(page.locator('[data-reading-day]:visible')).toHaveCount(24);

    await page.goto('/meditacoes/lucas-9');
    await expect(page.locator('h1')).toHaveText('Até onde estamos dispostos a seguir Jesus?');
    await expect(page.locator('.meditation-content')).toContainText('Tomar a cruz diariamente');
    await expect(page.locator('.central-verse')).toContainText('renuncie a si mesmo');

    await page.goto('/evangelho/lucas-9');
    await expect(page).toHaveURL(/\/evangelho\/lucas-9$/);
    await expect(page.locator('h1')).toHaveText('Lucas 9');
    await expect(page.locator('.gospel-content')).toContainText('Tendo porém Jesus convocado os doze apóstolos');
    await expect(page.getByText('Bíblia de Figueiredo', { exact: false })).toBeVisible();

    await page.getByRole('button', { name: 'Aumentar tamanho do texto' }).click();
    await expect(page.locator('.gospel-content')).toHaveCSS('font-size', '22px');
    await page.reload();
    await expect(page.locator('.gospel-content')).toHaveCSS('font-size', '22px');

    await page.getByRole('button', { name: 'Modo de leitura', exact: true }).click();
    await expect(page.locator('.site-header')).toBeHidden();
    await page.getByRole('button', { name: 'Sair do modo de leitura' }).click();
    await expect(page.locator('.site-header')).toBeVisible();

    await page.getByRole('button', { name: 'Copiar leitura', exact: true }).click();
    const fallback = page.locator('[data-copy-fallback]');
    const status = page.locator('[data-reader-status]');
    await expect.poll(async () => {
        const fallbackVisible = await fallback.isVisible();
        const statusText = ((await status.textContent()) || '').trim();
        return fallbackVisible || statusText.length > 0;
    }, { timeout: 5000 }).toBeTruthy();
    if (await fallback.isVisible()) {
        await expect(fallback).toHaveValue(/Tendo porém Jesus|Tendo por.m Jesus/);
    }

    await expect(page.getByRole('link', { name: 'Compartilhar no WhatsApp' })).toHaveAttribute('href', /https:\/\/wa.me\/\?text=/);

    await page.emulateMedia({ media: 'print' });
    await expect(page.locator('.reading-tools')).toBeHidden();
    await expect(page.locator('.gospel-content')).toBeVisible();
    await page.emulateMedia({ media: 'screen' });

    const sitemap = await page.request.get('/sitemap.xml');
    expect(await sitemap.text()).toContain('/evangelho/lucas-24');
    expect(await sitemap.text()).not.toContain('/admin');
});

for (const width of [320, 390, 1440]) {
    test(`responsive pages and accessibility at ${width}px`, async ({ page }) => {
        await page.setViewportSize({ width, height: 900 });
        for (const path of ['/', '/meditacoes', '/meditacoes/lucas-9', '/meditacoes/lucas-10', '/o-evangelho', '/evangelho/lucas-9', '/sobre-a-caminhada']) {
            await page.goto(path);
            await page.evaluate(() => document.fonts.ready);
            expect(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth)).toBeTruthy();
            const scan = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa']).analyze();
            expect(scan.violations.map(v => `${v.id}: ${v.description}`)).toEqual([]);
        }
        await page.goto('/meditacoes/lucas-10');
        await expect(page.locator('h1')).toHaveCount(1);
        await expect(page.locator('.meditation-content')).toContainText('Nossa Senhora, Mãe da Caridade, rogai por nós!');
        await expect(page.locator('.meditation-content')).not.toContainText('Meditação inédita, elaborada');
        if (width === 320) {
            expect((await page.locator('.reading-header h1').boundingBox()).height).toBeLessThan(350);
        }
        await page.goto('/');
        await page.screenshot({ path: `work/screenshots/home-${width}.png`, fullPage: true });
        if (width < 760) {
            await page.getByText('Menu', { exact: true }).click();
            await expect(page.getByRole('navigation', { name: /Principal m.vel/ })).toBeVisible();
        }
        await page.goto('/evangelho/lucas-9');
        await page.screenshot({ path: `work/screenshots/reading-${width}.png`, fullPage: true });
    });
}

test('handles unavailable storage and keyboard skip link', async ({ page }) => {
    await page.addInitScript(() => {
        Object.defineProperty(window, 'localStorage', { get() { throw new DOMException('blocked'); } });
    });
    await page.goto('/evangelho/lucas-9');
    await expect(page.locator('[data-reader-status]')).toContainText(/n.o permite salvar/);
    await page.getByRole('button', { name: 'Aumentar tamanho do texto' }).click();
    await expect(page.locator('[data-reader-status]')).toContainText(/n.o permite salvar/);
    await page.goto('/');
    await page.keyboard.press('Tab');
    await expect(page.getByRole('link', { name: /Pular para o conte.do/ })).toBeFocused();
});
