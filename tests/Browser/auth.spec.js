import { expect, test } from '@playwright/test';

async function logIn(page, path, email) {
    await page.goto(path);
    await page.getByLabel('Email').fill(email);
    await page.getByLabel('Password', { exact: true }).fill('password');
    await page.getByRole('button', { name: 'Log in' }).click();
}

test('a visitor sees live validation and registers', async ({ page }) => {
    await page.goto('/register');

    await page.getByLabel('Email').fill('customer@example.com');
    await page.getByLabel('Email').blur();
    await expect(page.getByText('The email has already been taken.')).toBeVisible();

    await page.getByLabel('Name').fill('New Customer');
    await page.getByLabel('Email').fill('new-customer@example.com');
    await page.getByLabel('Password', { exact: true }).fill('secret-123');
    await page.getByLabel('Confirm password').fill('secret-123');
    await expect(page.getByText('The email has already been taken.')).toBeHidden();
    await page.locator('form').getByRole('button', { name: 'Create account' }).click();

    await expect(page.getByRole('heading', { name: 'Verify your email' })).toBeVisible();
});

test('both logins work side by side and log out separately', async ({ page }) => {
    await logIn(page, '/login', 'customer@example.com');
    await expect(page.getByRole('heading', { name: 'Hello, Casey Customer' })).toBeVisible();

    await logIn(page, '/admin/login', 'super@example.com');
    await expect(page.getByRole('heading', { name: 'Dashboard' })).toBeVisible();

    await page.goto('/account');
    await page.getByRole('button', { name: 'Your account' }).click();
    await page.getByRole('menuitem', { name: 'Log out' }).click();
    await expect(page).toHaveURL('/login');

    await page.goto('/admin');
    await expect(page.getByRole('heading', { name: 'Dashboard' })).toBeVisible();
});

test('a customer cannot log in to the admin panel', async ({ page }) => {
    await logIn(page, '/admin/login', 'customer@example.com');

    await expect(page.getByText('These credentials do not match our records.')).toBeVisible();
    await page.goto('/admin');
    await expect(page).toHaveURL('/admin/login');
});

test('a super-admin adds and then disables an administrator', async ({ page }) => {
    await logIn(page, '/admin/login', 'super@example.com');
    await page.getByRole('link', { name: 'Administrators' }).click();
    await page.getByRole('link', { name: 'Add administrator' }).click();

    await page.getByLabel('Email').fill('super@example.com');
    await page.getByLabel('Email').blur();
    await expect(page.getByText('The email has already been taken.')).toBeVisible();

    await page.getByLabel('Name').fill('Morgan Manager');
    await page.getByLabel('Email').fill('morgan@example.com');
    await page.getByLabel('Role').selectOption('manager');
    await page.getByRole('button', { name: 'Add administrator' }).click();
    await expect(page.getByRole('status')).toContainText('Morgan Manager was added');

    await page.getByRole('link', { name: 'Edit Morgan Manager' }).click();
    await page.getByLabel('Can log in').click();
    await page.getByRole('button', { name: 'Save changes' }).click();
    await expect(page.getByRole('row', { name: /Morgan Manager/ })).toContainText('Disabled');
});

test('a restricted administrator is refused', async ({ page }) => {
    await logIn(page, '/admin/login', 'support@example.com');
    await expect(page.getByRole('heading', { name: 'Dashboard' })).toBeVisible();
    await expect(page.getByRole('link', { name: 'Administrators' })).toHaveCount(0);

    const response = await page.goto('/admin/admins');
    expect(response.status()).toBe(403);
    await expect(page.getByRole('heading', { name: 'You do not have access to this page' })).toBeVisible();
});

test('a customer edits their profile, changes password and deletes the account', async ({ page }) => {
    await page.goto('/register');
    await page.getByLabel('Name').fill('Pat Profile');
    await page.getByLabel('Email').fill('pat@example.com');
    await page.getByLabel('Password', { exact: true }).fill('secret-123');
    await page.getByLabel('Confirm password').fill('secret-123');
    await page.locator('form').getByRole('button', { name: 'Create account' }).click();
    await expect(page.getByRole('heading', { name: 'Verify your email' })).toBeVisible();
    // Drops a live validation request the registration form may still have waiting. It would overlap the next submit.
    await page.reload();
    await page.getByRole('button', { name: 'Your account' }).click();
    await page.getByRole('menuitem', { name: 'Profile' }).click();

    await page.getByLabel('Name').fill('Pat Renamed');
    await page.getByRole('button', { name: 'Save' }).click();
    await expect(page.getByText('Your profile is saved.')).toBeVisible();
    await expect(page.getByLabel('Name')).toHaveValue('Pat Renamed');

    await page.getByLabel('Current password').fill('secret-123');
    await page.getByLabel('New password', { exact: true }).fill('secret-456');
    await page.getByLabel('Confirm new password').fill('secret-456');
    await page.getByRole('button', { name: 'Change password' }).click();
    await expect(page.getByText('Your password is changed.')).toBeVisible();
    await expect(page.getByLabel('Current password')).toHaveValue('');
    await expect(page.getByLabel('New password', { exact: true })).toHaveValue('');

    await page.getByLabel('Enter your password to confirm').fill('secret-123');
    await page.getByRole('button', { name: 'Delete account' }).click();
    await expect(page.getByText('The password is incorrect.')).toBeVisible();
    await page.getByLabel('Enter your password to confirm').fill('secret-456');
    await page.getByRole('button', { name: 'Delete account' }).click();
    await expect(page.getByRole('link', { name: 'Log in' })).toBeVisible();
});

test('the Back button shows no private data after logging out', async ({ page }) => {
    await logIn(page, '/admin/login', 'super@example.com');
    await page.getByRole('link', { name: 'Administrators' }).click();
    await expect(page.getByText('support@example.com')).toBeVisible();

    await page.getByRole('button', { name: 'Your account' }).click();
    await page.getByRole('menuitem', { name: 'Log out' }).click();
    await expect(page).toHaveURL('/admin/login');

    await page.goBack();
    await page.waitForLoadState('networkidle');
    await expect(page.getByText('support@example.com')).toHaveCount(0);
    await expect(page).toHaveURL('/admin/login');
});
