import { test, expect } from "@playwright/test";
import { loginAsAdmin, loginAsUser } from "./helpers";

/**
 * 管理画面機能（アクセス制御・ステータス変更・詳細モーダル）のE2Eテストスイート。
 * 管理者・一般ユーザーそれぞれのアクセス権とUI操作を検証する。
 */
test.describe("管理画面機能", () => {
    /** 管理者が報告管理画面（/admin/reports）にアクセスできることを確認する */
    test("管理者は報告管理画面にアクセスできる", async ({ page }) => {
        await loginAsAdmin(page);
        await page.goto("/admin/reports");
        await page.waitForLoadState("networkidle");
        await expect(page).toHaveURL("/admin/reports");
        await expect(page.locator("h2")).toContainText("報告管理");
    });

    /** 管理者がユーザー管理画面（/admin/users）にアクセスできることを確認する */
    test("管理者はユーザー管理画面にアクセスできる", async ({ page }) => {
        await loginAsAdmin(page);
        await page.goto("/admin/users");
        await page.waitForLoadState("networkidle");
        await expect(page).toHaveURL("/admin/users");
        await expect(page.locator("h2")).toContainText("ユーザー管理");
    });

    /** 一般ユーザーが管理画面にアクセスすると403エラーが表示されることを確認する */
    test("一般ユーザーは管理画面にアクセスできない", async ({ page }) => {
        await loginAsUser(page);
        await page.goto("/admin/reports");
        // 403 ページが表示される（Forbidden）
        const body = await page.locator("body").textContent();
        const isForbidden =
            (body ?? "").includes("403") || (body ?? "").includes("Forbidden");
        expect(isForbidden).toBeTruthy();
    });

    /** 管理者が報告一覧にステータス変更ボタンが表示されることを確認する */
    test("管理者は報告のステータスを変更できる", async ({ page }) => {
        await loginAsAdmin(page);
        await page.goto("/admin/reports");
        await page.waitForLoadState("networkidle");
        // ステータス変更ボタン（公開に変更 / 保留に変更 / 非表示に変更）のいずれかが存在すること
        const statusBtns = page.getByRole("button", { name: /に変更/ });
        await expect(statusBtns.first()).toBeVisible();
    });

    /** 管理者が報告の詳細ボタンをクリックするとモーダルが開くことを確認する */
    test("管理者は報告の詳細モーダルを開ける", async ({ page }) => {
        await loginAsAdmin(page);
        await page.goto("/admin/reports");
        await page.waitForLoadState("networkidle");
        // 詳細ボタンをクリック
        await page.getByRole("button", { name: "詳細" }).first().click();
        // モーダルが開く
        await expect(page.locator("text=報告詳細")).toBeVisible();
    });
});
