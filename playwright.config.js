import { defineConfig } from '@playwright/test';
export default defineConfig({
    testDir: './tests/Browser', fullyParallel: false, workers: 1,
    use: { baseURL: process.env.BASE_URL || 'http://app:8000', browserName: 'chromium', screenshot: 'only-on-failure', trace: 'retain-on-failure' },
    reporter: [['list'], ['html', { open: 'never', outputFolder: 'work/browser-report' }]],
    outputDir: 'work/browser-results',
});
