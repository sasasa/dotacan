import { test, expect } from "@playwright/test";
import { TEST_USER } from "./helpers";

/**
 * 新規登録機能（登録フロー・バリデーション）のE2Eテストスイート。
 * 正常登録・重複メール・パスワード不一致・表示名未入力・利用規約未同意を検証する。
 */
test.describe("新規登録機能", () => {
    /** ログイン画面の登録リンクから新規登録画面に遷移できることを確認する */
    test("ログイン画面から新規登録画面へ遷移できる", async ({ page }) => {
        await page.goto("/login");
        await page.getByRole("link", { name: /登録/ }).click();
        await expect(page).toHaveURL("/register");
    });

    /** 必要情報を入力して登録するとメール認証案内画面（/verify-email）に遷移することを確認する */
    test("新規登録が成功するとメール認証案内画面に遷移する", async ({
        page,
    }) => {
        const unique = Date.now();
        await page.goto("/register");
        await page.fill('input[name="name"]', `テスト太郎_${unique}`);
        await page.fill('input[name="email"]', `e2e_reg_${unique}@example.com`);
        await page.fill('input[name="password"]', "password123");
        await page.fill('input[name="password_confirmation"]', "password123");
        await page.locator('input[name="terms"]').check();
        await page.getByRole("button", { name: "登録する" }).click();
        await expect(page).toHaveURL("/verify-email");
    });

    /** 既に使用中のメールアドレスで登録するとバリデーションエラーになることを確認する */
    test("重複メールアドレスで登録するとバリデーションエラーになる", async ({
        page,
    }) => {
        await page.goto("/register");
        await page.fill('input[name="name"]', "テスト");
        await page.fill('input[name="email"]', TEST_USER.email);
        await page.fill('input[name="password"]', "password123");
        await page.fill('input[name="password_confirmation"]', "password123");
        await page.locator('input[name="terms"]').check();
        await page.getByRole("button", { name: "登録する" }).click();
        await expect(page).toHaveURL("/register");
        await expect(page.locator("body")).toContainText("メールアドレス");
    });

    /** パスワードと確認パスワードが一致しない場合にバリデーションエラーになることを確認する */
    test("パスワードが一致しないとバリデーションエラーになる", async ({
        page,
    }) => {
        const unique = Date.now();
        await page.goto("/register");
        await page.fill('input[name="name"]', "テスト");
        await page.fill(
            'input[name="email"]',
            `e2e_mismatch_${unique}@example.com`,
        );
        await page.fill('input[name="password"]', "password123");
        await page.fill('input[name="password_confirmation"]', "differentpass");
        await page.locator('input[name="terms"]').check();
        await page.getByRole("button", { name: "登録する" }).click();
        await expect(page).toHaveURL("/register");
        await expect(page.locator("body")).toContainText("パスワード");
    });

    /** 表示名を空のまま登録するとバリデーションエラーになることを確認する */
    test("表示名が未入力だとバリデーションエラーになる", async ({ page }) => {
        const unique = Date.now();
        await page.goto("/register");
        // 表示名は空のまま
        await page.fill(
            'input[name="email"]',
            `e2e_noname_${unique}@example.com`,
        );
        await page.fill('input[name="password"]', "password123");
        await page.fill('input[name="password_confirmation"]', "password123");
        await page.locator('input[name="terms"]').check();
        await page.getByRole("button", { name: "登録する" }).click();
        await expect(page).toHaveURL("/register");
        await expect(page.locator("body")).toContainText("表示名");
    });

    /** 利用規約チェックボックスを未チェックで登録するとバリデーションエラーになることを確認する */
    test("利用規約に未同意だとバリデーションエラーになる", async ({ page }) => {
        const unique = Date.now();
        await page.goto("/register");
        await page.fill('input[name="name"]', "テスト");
        await page.fill(
            'input[name="email"]',
            `e2e_noterms_${unique}@example.com`,
        );
        await page.fill('input[name="password"]', "password123");
        await page.fill('input[name="password_confirmation"]', "password123");
        // チェックボックスをチェックしない
        await page.getByRole("button", { name: "登録する" }).click();
        await expect(page).toHaveURL("/register");
        await expect(page.locator("body")).toContainText("利用規約");
    });

    /** 利用規約ボタンをクリックするとモーダルが開くことを確認する */
    test("利用規約ボタンからモーダルが開ける", async ({ page }) => {
        await page.goto("/register");
        await page.getByRole("button", { name: "利用規約" }).click();
        await expect(
            page.getByRole("heading", { name: "利用規約" }),
        ).toBeVisible();
        await page.keyboard.press("Escape");
        await expect(
            page.getByRole("heading", { name: "利用規約" }),
        ).not.toBeVisible();
    });
});
