import { test, expect } from "@playwright/test";
import { loginAsAdmin } from "./helpers";

/**
 * 管理画面の報告操作（ステータス変更・削除・フィルター・詳細モーダル）のE2Eテストスイート。
 * 管理者として報告の非表示化・公開復元・削除・フィルタリングを検証する。
 */
test.describe("管理画面 — 報告操作", () => {
    test.beforeEach(async ({ page }) => {
        await loginAsAdmin(page);
    });

    /** 保留中の報告を非表示に変更し、その後公開に戻せることを確認する */
    test("保留中の報告を非表示にして公開に戻せる", async ({ page }) => {
        // デフォルトは保留中フィルター
        await page.goto("/admin/reports");
        await page.waitForLoadState("networkidle");

        // 「非表示に変更」ボタンをクリック
        const hideBtn = page
            .getByRole("button", { name: "非表示に変更" })
            .first();
        await expect(hideBtn).toBeVisible();
        await hideBtn.click();
        await page.waitForLoadState("networkidle");

        // ステータスフィルターを「全て」に切り替えて非表示報告を探す
        // ステータス select は最初の select 要素
        await page.locator("select").first().selectOption("all");
        await page.waitForLoadState("networkidle");

        // 「公開に変更」ボタンで公開に戻す
        const restoreBtn = page
            .getByRole("button", { name: "公開に変更" })
            .first();
        await expect(restoreBtn).toBeVisible();
        await restoreBtn.click();
        await page.waitForLoadState("networkidle");
    });

    /** 削除ボタンをクリックして確認ダイアログを承認すると報告が削除されることを確認する */
    test("報告を削除できる", async ({ page }) => {
        await page.goto("/admin/reports");
        await page.waitForLoadState("networkidle");

        // confirm を常に承認してから削除ボタンをクリック
        await page.evaluate(() => {
            window.confirm = () => true;
        });
        await page.getByRole("button", { name: "削除" }).first().click();

        // 削除成功のフラッシュメッセージが表示されること
        await expect(page.locator("body")).toContainText("報告を削除しました", {
            timeout: 5000,
        });
    });

    /** ステータスフィルターを「公開」に切り替えると URL に status パラメータが付与されることを確認する */
    test("ステータスフィルターで公開報告だけ絞り込める", async ({ page }) => {
        await page.goto("/admin/reports");
        await page.waitForLoadState("networkidle");

        // ステータスを「公開」に切り替える（onChange で即ナビゲート）
        await page.locator("select").first().selectOption("0");
        await page.waitForLoadState("networkidle");
        await expect(page).toHaveURL(/status=0/);
    });

    /** 詳細ボタンをクリックしてモーダルを開き、閉じるボタンで非表示にできることを確認する */
    test("詳細モーダルを開いて閉じられる", async ({ page }) => {
        await page.goto("/admin/reports");
        await page.waitForLoadState("networkidle");

        await page.getByRole("button", { name: "詳細" }).first().click();
        await expect(page.locator("text=報告詳細")).toBeVisible();

        // モーダルを閉じる
        await page.getByRole("button", { name: "閉じる" }).click();
        await expect(page.locator("text=報告詳細")).not.toBeVisible({
            timeout: 3000,
        });
    });
});

/**
 * 管理画面のユーザー操作（凍結・解除・検索・フィルター）のE2Eテストスイート。
 * 管理者としてユーザーの凍結・解除・キーワード検索・ステータスフィルタリングを検証する。
 */
test.describe("管理画面 — ユーザー操作", () => {
    test.beforeEach(async ({ page }) => {
        await loginAsAdmin(page);
    });

    /** ユーザーを凍結し、その後凍結解除できることを確認する */
    test("ユーザーを凍結して解除できる", async ({ page }) => {
        await page.goto("/admin/users");
        await page.waitForLoadState("networkidle");

        // 有効なユーザーを凍結
        const freezeBtn = page
            .getByRole("button", { name: "凍結する" })
            .first();
        await expect(freezeBtn).toBeVisible();
        page.once("dialog", (dialog) => dialog.accept());
        await freezeBtn.click();
        await page.waitForLoadState("networkidle");

        // 凍結解除ボタンが表示されること
        await expect(
            page.getByRole("button", { name: "凍結解除" }).first(),
        ).toBeVisible();

        // 元に戻す
        page.once("dialog", (dialog) => dialog.accept());
        await page.getByRole("button", { name: "凍結解除" }).first().click();
        await page.waitForLoadState("networkidle");
        await expect(
            page.getByRole("button", { name: "凍結する" }).first(),
        ).toBeVisible();
    });

    /** ユーザー名でキーワード検索を実行し、該当ユーザーが表示されることを確認する */
    test("名前でユーザー検索できる", async ({ page }) => {
        await page.goto("/admin/users");
        await page.waitForLoadState("networkidle");

        await page.fill('input[type="text"]', "テストユーザー");
        await page.getByRole("button", { name: "検索" }).click();
        await page.waitForLoadState("networkidle");
        await expect(page).toHaveURL(/keyword/);
        await expect(page.locator("body")).toContainText("テストユーザー");
    });

    /** ステータスフィルターを「凍結中」に切り替えると URL に status=frozen が付与されることを確認する */
    test("凍結中ユーザーでフィルタリングできる", async ({ page }) => {
        await page.goto("/admin/users");
        await page.waitForLoadState("networkidle");

        // 状態セレクトを「凍結中」に変更（onChange で即ナビゲート）
        await page.locator("select").selectOption("frozen");
        await page.waitForLoadState("networkidle");
        await expect(page).toHaveURL(/status=frozen/);
    });
});
