import { expect, test } from '@playwright/test';

const buttonColour = (page, name) =>
    page.getByRole('button', { name }).evaluate((button) => getComputedStyle(button).backgroundColor);

test('an unknown shop page keeps the shop header, and an admin one does not', async ({ page }) => {
    const errors = [];
    page.on('pageerror', (error) => errors.push(error.message));

    const response = await page.goto('/no-such-page');
    expect(response.status()).toBe(404);
    await expect(page.getByRole('heading', { name: 'Page not found' })).toBeVisible();
    await expect(page.getByRole('banner').getByRole('link', { name: 'Your account' })).toBeVisible();
    await page.getByRole('link', { name: 'Back to home page' }).click();
    await expect(page).toHaveURL('/');

    await page.goto('/admin/no-such-page');
    await expect(page.getByRole('heading', { name: 'Page not found' })).toBeVisible();
    await expect(page.getByRole('banner')).toHaveCount(0);
    expect(errors).toEqual([]);
});

test('the shop colour does not reach the admin panel', async ({ page }) => {
    await page.goto('/login');
    expect(await buttonColour(page, 'Log in')).toBe('rgb(201, 54, 54)');

    await page.goto('/admin/login');
    expect(await buttonColour(page, 'Log in')).not.toBe('rgb(201, 54, 54)');
});

test('the phone menu opens and leads to other pages', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 800 });
    await page.goto('/');
    await page.getByRole('button', { name: 'Menu' }).click();
    await page.getByRole('navigation', { name: 'Phone menu' }).getByRole('link', { name: 'Sign Up' }).click();

    await expect(page).toHaveURL('/register');
    await expect(page.getByRole('heading', { name: 'Create an account' })).toBeVisible();
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
});
