import { test, expect } from "@playwright/test";
import { loginAsUser, clearMyRebuttals, clearMyFlags } from "./helpers";

/**
 * 反論機能（反論ボタン表示・投稿・バリデーション）のE2Eテストスイート。
 * 各テスト前に反論データをリセットしてテストの独立性を確保する。
 */
test.describe("反論機能", () => {
    test.beforeEach(async ({ page }) => {
        await loginAsUser(page);
        await clearMyRebuttals(page);
    });

    /** 対象者詳細画面に反論ボタンが少なくとも1件表示されることを確認する */
    test("対象者詳細に反論ボタンが表示される", async ({ page }) => {
        await page.goto("/");
        const targetLink = page.locator('a[href*="/targets/"]').first();
        await targetLink.click();
        await page.waitForLoadState("networkidle");
        // 反論ボタンが少なくとも1件表示されること
        await expect(
            page.getByRole("button", { name: "反論する" }).first(),
        ).toBeVisible();
    });

    /** 反論モーダルに内容を入力して投稿し、フラッシュメッセージが表示されることを確認する */
    test("反論を投稿できる", async ({ page }) => {
        await page.goto("/");
        const targetLink = page.locator('a[href*="/targets/"]').first();
        await targetLink.click();
        await page.waitForLoadState("networkidle");

        // 反論ボタンをクリックしてモーダルを開く
        await page.getByRole("button", { name: "反論する" }).first().click();
        await expect(
            page.getByRole("heading", { name: "反論を投稿する" }),
        ).toBeVisible();

        await page.fill(
            "textarea#body",
            "E2Eテスト用反論コメントです。この報告の内容は事実と異なります。",
        );
        await page.getByRole("button", { name: "反論を投稿する" }).click();

        // モーダルが閉じてフラッシュメッセージが表示されること
        await expect(page.locator("body")).toContainText("反論を投稿しました", {
            timeout: 5000,
        });
    });

    /** 反論内容を空のまま投稿するとバリデーションエラーになることを確認する */
    test("反論内容が空だとバリデーションエラーになる", async ({ page }) => {
        await page.goto("/");
        const targetLink = page.locator('a[href*="/targets/"]').first();
        await targetLink.click();
        await page.waitForLoadState("networkidle");

        await page.getByRole("button", { name: "反論する" }).first().click();
        await expect(
            page.getByRole("heading", { name: "反論を投稿する" }),
        ).toBeVisible();

        // bodyを空のまま送信
        await page.getByRole("button", { name: "反論を投稿する" }).click();
        await expect(page.locator("body")).toContainText("反論内容");
    });
});

/**
 * 通報機能（通報ボタン表示・送信・バリデーション・通報済みラベル）のE2Eテストスイート。
 * 各テスト前に通報データをリセットしてテストの独立性を確保する。
 */
test.describe("通報機能", () => {
    test.beforeEach(async ({ page }) => {
        await loginAsUser(page);
        await clearMyFlags(page);
    });

    /** 対象者詳細画面に通報ボタンが少なくとも1件表示されることを確認する */
    test("他人の報告に通報ボタンが表示される", async ({ page }) => {
        await page.goto("/");
        const targetLink = page.locator('a[href*="/targets/"]').first();
        await targetLink.click();
        await page.waitForLoadState("networkidle");
        // 通報するボタンが少なくとも1件表示されること
        await expect(
            page.getByRole("button", { name: "通報する" }).first(),
        ).toBeVisible();
    });

    /** 通報モーダルで理由を選択して送信し、フラッシュメッセージが表示されることを確認する */
    test("通報を送信できる", async ({ page }) => {
        await page.goto("/");
        const targetLink = page.locator('a[href*="/targets/"]').first();
        await targetLink.click();
        await page.waitForLoadState("networkidle");

        // 通報ボタンをクリックしてモーダルを開く
        await page.getByRole("button", { name: "通報する" }).first().click();
        await expect(page.locator("text=報告を通報する")).toBeVisible();

        // 通報理由を選択
        await page.locator('input[name="reason"][value="0"]').check();
        await page.getByRole("button", { name: "通報する" }).last().click();

        // フラッシュメッセージが表示されること
        await expect(page.locator("body")).toContainText("通報しました", {
            timeout: 5000,
        });
    });

    /** 通報理由を選択せずに送信するとバリデーションエラーになることを確認する */
    test("通報理由が未選択だとバリデーションエラーになる", async ({ page }) => {
        await page.goto("/");
        const targetLink = page.locator('a[href*="/targets/"]').first();
        await targetLink.click();
        await page.waitForLoadState("networkidle");

        await page.getByRole("button", { name: "通報する" }).first().click();
        await expect(page.locator("text=報告を通報する")).toBeVisible();

        // 理由を選択せずに送信
        await page.getByRole("button", { name: "通報する" }).last().click();
        await expect(page.locator("body")).toContainText("通報理由");
    });

    /** 通報後に同じ報告に「通報済み」ラベルが表示されることを確認する */
    test("通報済みの報告は通報済みラベルが表示される", async ({ page }) => {
        await page.goto("/");
        const targetLink = page.locator('a[href*="/targets/"]').first();
        await targetLink.click();
        await page.waitForLoadState("networkidle");

        // 通報する
        await page.getByRole("button", { name: "通報する" }).first().click();
        await page.locator('input[name="reason"][value="2"]').check();
        await page.getByRole("button", { name: "通報する" }).last().click();
        await expect(page.locator("body")).toContainText("通報しました", {
            timeout: 5000,
        });

        // 同じ報告に「通報済み」が表示されること
        await expect(
            page.getByRole("button", { name: "通報済み" }).first(),
        ).toBeVisible({ timeout: 5000 });
    });
});
