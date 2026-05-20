import { Page } from "@playwright/test";

/** テストで使用する一般ユーザーの認証情報と表示名 */
export const TEST_USER = {
    email: "user@example.com",
    password: "password123",
    name: "テストユーザー",
};

/** テストで使用する管理者ユーザーの認証情報 */
export const ADMIN_USER = {
    email: "admin@example.com",
    password: "password",
};

/**
 * 指定したメールアドレスとパスワードでログインする。
 * ログイン後、ホーム画面（/）への遷移を待機する。
 *
 * @param page Playwright の Page インスタンス
 * @param email ログインに使用するメールアドレス
 * @param password ログインに使用するパスワード
 * @returns ログイン完了後に解決する Promise
 */
export async function login(page: Page, email: string, password: string) {
    await page.goto("/login");
    await page.fill('input[name="email"]', email);
    await page.fill('input[name="password"]', password);
    await page.getByRole("button", { name: "ログイン" }).click();
    await page.waitForURL("/");
}

/**
 * TEST_USER の認証情報で一般ユーザーとしてログインする。
 *
 * @param page Playwright の Page インスタンス
 * @returns ログイン完了後に解決する Promise
 */
export async function loginAsUser(page: Page) {
    await login(page, TEST_USER.email, TEST_USER.password);
}

/**
 * ADMIN_USER の認証情報で管理者としてログインする。
 *
 * @param page Playwright の Page インスタンス
 * @returns ログイン完了後に解決する Promise
 */
export async function loginAsAdmin(page: Page) {
    await login(page, ADMIN_USER.email, ADMIN_USER.password);
}

/**
 * テストユーザーの全報告を削除する（30日制限リセット用）。
 *
 * @param page Playwright の Page インスタンス
 * @returns リクエスト完了後に解決する Promise
 */
export async function clearMyReports(page: Page) {
    await page.request.get("/test/clear-my-reports");
}

/**
 * テストユーザーの全反論を削除する。
 *
 * @param page Playwright の Page インスタンス
 * @returns リクエスト完了後に解決する Promise
 */
export async function clearMyRebuttals(page: Page) {
    await page.request.get("/test/clear-my-rebuttals");
}

/**
 * テストユーザーの全通報を削除する。
 *
 * @param page Playwright の Page インスタンス
 * @returns リクエスト完了後に解決する Promise
 */
export async function clearMyFlags(page: Page) {
    await page.request.get("/test/clear-my-flags");
}

/**
 * テストユーザーのプロフィールを初期状態に戻す。
 *
 * @param page Playwright の Page インスタンス
 * @returns リクエスト完了後に解決する Promise
 */
export async function resetProfile(page: Page) {
    await page.request.patch("/test/reset-profile");
}

/**
 * 認証済みの一時ユーザーを作成する（退会テスト等に使用）。
 *
 * @param page Playwright の Page インスタンス
 * @returns 作成されたユーザー情報（id・email・name・password）を含む Promise
 */
export async function createTempUser(
    page: Page,
): Promise<{ id: number; email: string; name: string; password: string }> {
    const response = await page.request.post("/test/create-verified-user");
    return response.json();
}

/**
 * 一時ユーザーを強制削除する。
 *
 * @param page Playwright の Page インスタンス
 * @param userId 削除対象のユーザー ID
 * @returns リクエスト完了後に解決する Promise
 */
export async function deleteTempUser(page: Page, userId: number) {
    await page.request.delete(`/test/users/${userId}`);
}
