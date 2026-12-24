import { fileURLToPath } from 'node:url';
import { defineConfig, devices } from '@playwright/test';

const port = 8010;
const baseURL = `http://127.0.0.1:${port}`;

// Real environment variables win over .env, so the suite never touches the development database.
const env = {
    ...process.env,
    APP_ENV: 'e2e',
    APP_URL: baseURL,
    DB_CONNECTION: 'mysql',
    DB_DATABASE: 'exclusive_e2e',
    MAIL_MAILER: 'array',
    QUEUE_CONNECTION: 'sync',
    BCRYPT_ROUNDS: '4',
    // Separate from Pest's, so both suites can run at once: Windows fails if two processes compile one view.
    VIEW_COMPILED_PATH: fileURLToPath(new URL('./storage/framework/views-e2e', import.meta.url)),
};

export default defineConfig({
    testDir: './tests/Browser',
    outputDir: './storage/playwright',
    // One worker: all tests share a database and PHP's single-process server.
    workers: 1,
    forbidOnly: !!process.env.CI,
    use: { baseURL, trace: 'retain-on-failure' },
    projects: [{ name: 'chromium', use: { ...devices['Desktop Chrome'] } }],
    webServer: {
        command: `php artisan migrate:fresh --force --seeder=BrowserTestSeeder && php artisan serve --no-reload --host=127.0.0.1 --port=${port}`,
        url: `${baseURL}/up`,
        env,
        reuseExistingServer: false,
    },
});
