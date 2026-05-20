import { test, expect } from "@playwright/test";
import { loginAsUser } from "./helpers";

/**
 * ホーム検索機能（対象者一覧・キーワード検索・詳細遷移）のE2Eテストスイート。
 * ログイン後のホーム画面表示、キーワード検索、詳細画面への遷移を検証する。
 */
test.describe("ホーム検索機能", () => {
    test.beforeEach(async ({ page }) => {
        await loginAsUser(page);
    });

    /** ホーム画面に対象者一覧が表示されることを確認する */
    test("ホーム画面に対象者一覧が表示される", async ({ page }) => {
        await page.goto("/");
        // 対象者一覧が表示されること
        await expect(page.locator("body")).toContainText("ドタキャン");
    });

    /** キーワードを入力して検索すると URL に keyword パラメータが付与されることを確認する */
    test("キーワード検索で対象者を絞り込める", async ({ page }) => {
        await page.goto("/");
        // 検索フォームに入力して検索
        const searchInput = page
            .locator('input[type="text"]')
            .or(page.locator('input[placeholder*="検索"]'))
            .first();
        await searchInput.fill("a");
        await page.getByRole("button", { name: /検索/i }).click();
        // URLにキーワードが含まれること
        await expect(page).toHaveURL(/keyword=a/);
    });

    /** 対象者リンクをクリックすると詳細画面に遷移し累計件数が表示されることを確認する */
    test("対象者詳細画面へ遷移できる", async ({ page }) => {
        await page.goto("/");
        // 最初の対象者リンクをクリック
        const targetLink = page.locator('a[href*="/targets/"]').first();
        await targetLink.click();
        await expect(page).toHaveURL(/\/targets\/\d+/);
        // 累計件数が表示されること
        await expect(page.locator("body")).toContainText("件");
    });

    /** 対象者詳細画面から報告作成フォームへのリンクで遷移できることを確認する */
    test("対象者詳細から報告投稿フォームへ遷移できる", async ({ page }) => {
        await page.goto("/");
        const targetLink = page.locator('a[href*="/targets/"]').first();
        await targetLink.click();
        await expect(page).toHaveURL(/\/targets\/\d+/);
        await page.locator('a[href*="/reports/create"]').first().click();
        await expect(page).toHaveURL(/\/reports\/create/);
    });
});
