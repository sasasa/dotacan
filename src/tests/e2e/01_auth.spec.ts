import { test, expect } from "@playwright/test";
import { loginAsUser, loginAsAdmin, TEST_USER, ADMIN_USER } from "./helpers";

/**
 * 認証機能（ログイン・ログアウト・リダイレクト）のE2Eテストスイート。
 * 未ログイン時のリダイレクト、正常ログイン、誤パスワード、ログアウトを検証する。
 */
test.describe("認証機能", () => {
    /** 未ログイン状態でホームにアクセスするとログイン画面にリダイレクトされることを確認する */
    test("未ログインでホームにアクセスするとログイン画面にリダイレクトされる", async ({
        page,
    }) => {
        await page.goto("/");
        await expect(page).toHaveURL("/login");
    });

    /** 一般ユーザーの認証情報でログインしてホーム画面に遷移できることを確認する */
    test("一般ユーザーでログインできる", async ({ page }) => {
        await page.goto("/login");
        await page.fill('input[name="email"]', TEST_USER.email);
        await page.fill('input[name="password"]', TEST_USER.password);
        await page.getByRole("button", { name: "ログイン" }).click();
        await expect(page).toHaveURL("/");
        await expect(page.locator("body")).toContainText("ドタキャン");
    });

    /** 管理者の認証情報でログインしてホーム画面に遷移できることを確認する */
    test("管理者ユーザーでログインできる", async ({ page }) => {
        await page.goto("/login");
        await page.fill('input[name="email"]', ADMIN_USER.email);
        await page.fill('input[name="password"]', ADMIN_USER.password);
        await page.getByRole("button", { name: "ログイン" }).click();
        await expect(page).toHaveURL("/");
    });

    /** 誤ったパスワードを入力するとログインが失敗しエラーメッセージが表示されることを確認する */
    test("誤ったパスワードではログインできない", async ({ page }) => {
        await page.goto("/login");
        await page.fill('input[name="email"]', TEST_USER.email);
        await page.fill('input[name="password"]', "wrongpassword");
        await page.getByRole("button", { name: "ログイン" }).click();
        await expect(page).toHaveURL("/login");
        await expect(page.locator("body")).toContainText(
            "メールアドレスまたはパスワードが正しくありません",
        );
    });

    /** ログアウト操作を実行するとログイン画面にリダイレクトされることを確認する */
    test("ログアウトできる", async ({ page }) => {
        await loginAsUser(page);
        // ユーザー名ドロップダウンを開く
        await page.getByRole("button", { name: "テストユーザー" }).click();
        // ログアウトボタンをクリック
        await page.getByRole("button", { name: "ログアウト" }).click();
        // ログアウト後はログイン画面にリダイレクト
        await expect(page).toHaveURL("/login");
    });
});
