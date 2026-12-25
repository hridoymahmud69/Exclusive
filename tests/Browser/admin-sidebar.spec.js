import { expect, test } from '@playwright/test';

async function logIn(page, email = 'super@example.com') {
    await page.goto('/admin/login');
    await page.getByLabel('Email').fill(email);
    await page.getByLabel('Password', { exact: true }).fill('password');
    await page.getByRole('button', { name: 'Log in' }).click();
    await expect(page.getByRole('heading', { name: 'Dashboard' })).toBeVisible();
}

test('highlights the current page and logs out from the account menu', async ({ page }) => {
    const errors = [];
    page.on('pageerror', (error) => errors.push(error.message));
    await logIn(page);
    const nav = page.getByRole('navigation', { name: 'Admin' });
    await expect(nav.getByRole('link', { name: 'Dashboard' })).toHaveAttribute('aria-current', 'page');

    await nav.getByRole('link', { name: 'Administrators' }).click();
    await expect(page.getByRole('heading', { name: 'Administrators' })).toBeVisible();
    await expect(nav.getByRole('link', { name: 'Administrators' })).toHaveAttribute('aria-current', 'page');
    await expect(nav.getByRole('link', { name: 'Dashboard' })).not.toHaveAttribute('aria-current', 'page');

    await page.getByRole('button', { name: 'Your account' }).click();
    await page.getByRole('menuitem', { name: 'Log out' }).click();
    await expect(page).toHaveURL('/admin/login');
    expect(errors).toEqual([]);
});

test('stays collapsed after a refresh', async ({ page }) => {
    await logIn(page);
    const sidebar = page.locator('[data-slot="sidebar"]');
    await expect(sidebar).toHaveAttribute('data-state', 'expanded');

    await page.locator('header').getByRole('button', { name: 'Toggle Sidebar' }).click();
    await expect(sidebar).toHaveAttribute('data-state', 'collapsed');

    await page.reload();
    await expect(sidebar).toHaveAttribute('data-state', 'collapsed');
});

test('opens as a menu on a phone and closes after choosing a page', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await logIn(page);
    await expect(page.getByRole('link', { name: 'Administrators' })).toHaveCount(0);

    await page.getByRole('button', { name: 'Toggle Sidebar' }).click();
    await page.getByRole('dialog').getByRole('link', { name: 'Administrators' }).click();

    await expect(page.getByRole('heading', { name: 'Administrators' })).toBeVisible();
    await expect(page.getByRole('dialog')).toHaveCount(0);
});

test('changes the chart period', async ({ page }) => {
    await logIn(page);
    const days = page.getByRole('table', { name: 'New customers per day' }).locator('tbody tr');
    await expect(days).toHaveCount(90);

    await page.getByRole('combobox', { name: 'Chart period' }).click();
    await page.getByRole('option', { name: 'Last 7 days' }).click();

    await expect(days).toHaveCount(7);
});
