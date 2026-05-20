import { test, expect } from "@playwright/test";
import { loginAsUser, clearMyReports } from "./helpers";

/**
 * 報告投稿機能（既存対象者・新規対象者・バリデーション）のE2Eテストスイート。
 * 各テスト前に30日制限をリセットしてテストの独立性を確保する。
 */
test.describe("報告投稿機能", () => {
    test.beforeEach(async ({ page }) => {
        await loginAsUser(page);
        // 30日制限をリセット（テストの独立性を確保）
        await clearMyReports(page);
    });

    /** 既存の対象者を target_id で指定して報告を投稿し、詳細画面にリダイレクトされることを確認する */
    test("既存対象者を指定して報告を投稿できる", async ({ page }) => {
        // 最初の対象者IDを取得
        await page.goto("/");
        const firstTargetLink = page.locator('a[href*="/targets/"]').first();
        const href = await firstTargetLink.getAttribute("href");
        const targetId = href?.match(/\/targets\/(\d+)/)?.[1];
        expect(targetId).toBeTruthy();

        await page.goto(`/reports/create?target_id=${targetId}`);
        await expect(page.locator("body")).toContainText("報告対象者");

        // ドタキャン発生日時（datetime-local）
        const now = new Date();
        now.setHours(now.getHours() - 1);
        const formatted = now.toISOString().slice(0, 16);
        await page.fill("input#cancelled_on", formatted);

        // 事前連絡「連絡なし」を選択
        await page.locator('input[value="no"]').check();

        // 状況詳細
        await page.fill(
            "textarea#detail",
            "E2Eテスト用のドタキャン報告です。当日1時間前に無断でキャンセルされました。",
        );

        await page.getByRole("button", { name: "報告を投稿する" }).click();

        // 投稿後に対象者詳細へリダイレクト（フラッシュメッセージは4秒で消えるため先に確認）
        await page.waitForURL(/\/targets\/\d+/);
        await expect(page.locator("body")).toContainText("報告を投稿しました", {
            timeout: 3000,
        });
    });

    /** 新規対象者情報を入力して対象者と報告を同時に登録できることを確認する */
    test("新規対象者を登録して報告を投稿できる", async ({ page }) => {
        await page.goto("/reports/create");

        // 新規対象者フォームに入力
        await page.fill("input#target_name", "E2Eテスト対象者_" + Date.now());
        await page.fill("input#target_sns_account", "@e2etest_" + Date.now());
        await page.selectOption("select#target_sns_platform", "x");
        await page.selectOption("select#target_area", "東京都");
        await page.selectOption("select#target_instrument", "ギター");

        // ドタキャン発生日時
        const now = new Date();
        now.setHours(now.getHours() - 2);
        const formatted = now.toISOString().slice(0, 16);
        await page.fill("input#cancelled_on", formatted);

        // 連絡あり・2時間前
        await page.locator('input[value="yes"]').check();
        await page.fill('input[type="number"]', "2");

        // 状況詳細
        await page.fill(
            "textarea#detail",
            "E2Eテスト：新規対象者登録を含む報告投稿のテストです。リハーサル2時間前に連絡がありキャンセルされました。",
        );

        await page.getByRole("button", { name: "報告を投稿する" }).click();
        await page.waitForURL(/\/targets\/\d+/);
        await expect(page.locator("body")).toContainText("報告を投稿しました", {
            timeout: 3000,
        });
    });

    /** 状況詳細を入力せずに送信するとバリデーションエラーになることを確認する */
    test("状況詳細が未入力だとバリデーションエラーになる", async ({ page }) => {
        await page.goto("/");
        const firstTargetLink = page.locator('a[href*="/targets/"]').first();
        const href = await firstTargetLink.getAttribute("href");
        const targetId = href?.match(/\/targets\/(\d+)/)?.[1];

        await page.goto(`/reports/create?target_id=${targetId}`);

        const now = new Date();
        now.setHours(now.getHours() - 1);
        await page.fill("input#cancelled_on", now.toISOString().slice(0, 16));
        await page.locator('input[value="no"]').check();
        // detailを空のまま送信

        await page.getByRole("button", { name: "報告を投稿する" }).click();
        // バリデーションエラーで同じページに留まる（Inertia は同URL）
        await expect(page.locator("body")).toContainText("状況詳細");
    });

    /** ドタキャン発生日時に未来の日時を入力するとバリデーションエラーになることを確認する */
    test("未来の日時を入力するとバリデーションエラーになる", async ({
        page,
    }) => {
        await page.goto("/");
        const firstTargetLink = page.locator('a[href*="/targets/"]').first();
        const href = await firstTargetLink.getAttribute("href");
        const targetId = href?.match(/\/targets\/(\d+)/)?.[1];

        await page.goto(`/reports/create?target_id=${targetId}`);

        // 未来の日時
        const future = new Date();
        future.setDate(future.getDate() + 1);
        await page.fill(
            "input#cancelled_on",
            future.toISOString().slice(0, 16),
        );
        await page.locator('input[value="no"]').check();
        await page.fill("textarea#detail", "テスト");

        await page.getByRole("button", { name: "報告を投稿する" }).click();
        // バリデーションエラーで同じページに留まる
        await expect(page.locator("body")).toContainText("日時");
    });
});
