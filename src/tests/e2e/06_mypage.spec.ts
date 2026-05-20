import { test, expect } from "@playwright/test";
import {
    loginAsUser,
    createTempUser,
    deleteTempUser,
    resetProfile,
    login,
    TEST_USER,
} from "./helpers";

/**
 * マイページ機能（プロフィール編集・パスワード変更・退会）のE2Eテストスイート。
 * プロフィール表示・更新・バリデーション、パスワード変更、退会フローを検証する。
 */
test.describe("マイページ機能", () => {
    test.beforeEach(async ({ page }) => {
        await loginAsUser(page);
    });

    /** マイページ（/profile）に正常に遷移できることを確認する */
    test("マイページに遷移できる", async ({ page }) => {
        await page.goto("/profile");
        await expect(page).toHaveURL("/profile");
        await expect(page.locator("h2")).toContainText("マイページ");
    });

    /** 表示名・地域・楽器を入力してプロフィールを保存できることを確認する */
    test("プロフィールを更新できる", async ({ page }) => {
        await page.goto("/profile");
        await page.fill("input#name", "更新後の表示名");
        await page.fill("input#area", "大阪府");
        await page.fill("input#instrument", "ベース");
        await page.getByRole("button", { name: "保存する" }).click();
        await expect(page.locator("body")).toContainText("保存しました");
        // 元の値に戻す
        await resetProfile(page);
    });

    /** 表示名を空にして保存するとバリデーションエラーになることを確認する */
    test("表示名が空だとバリデーションエラーになる", async ({ page }) => {
        await page.goto("/profile");
        await page.fill("input#name", "");
        await page.getByRole("button", { name: "保存する" }).click();
        await expect(page.locator("body")).toContainText("表示名");
    });

    /** 現在のパスワードと新しいパスワードを入力してパスワードを変更できることを確認する */
    test("パスワードを変更できる", async ({ page }) => {
        await page.goto("/profile");
        await page.fill("input#current_password", TEST_USER.password);
        await page.fill("input#password", "newpassword123");
        await page.fill("input#password_confirmation", "newpassword123");
        await page.getByRole("button", { name: "変更する" }).click();
        await expect(page.locator("body")).toContainText("変更しました");
        // 元のパスワードに戻す
        await page.fill("input#current_password", "newpassword123");
        await page.fill("input#password", TEST_USER.password);
        await page.fill("input#password_confirmation", TEST_USER.password);
        await page.getByRole("button", { name: "変更する" }).click();
    });

    /** 誤った現在のパスワードを入力するとパスワード変更が失敗することを確認する */
    test("誤ったパスワードでは変更できない", async ({ page }) => {
        await page.goto("/profile");
        await page.fill("input#current_password", "wrongpassword");
        await page.fill("input#password", "newpassword123");
        await page.fill("input#password_confirmation", "newpassword123");
        await page.getByRole("button", { name: "変更する" }).click();
        await expect(page.locator("body")).toContainText("パスワード");
    });

    /** マイページに自分が投稿した報告一覧セクションが表示されることを確認する */
    test("自分の投稿一覧が表示される", async ({ page }) => {
        await page.goto("/profile");
        // 投稿一覧セクションが存在すること
        await expect(page.locator("body")).toContainText("投稿した報告");
    });

    /** マイページに退会手続きへのリンクが表示されることを確認する */
    test("退会手続きへのリンクが表示される", async ({ page }) => {
        await page.goto("/profile");
        await expect(
            page.getByRole("link", { name: "退会手続きへ" }),
        ).toBeVisible();
    });

    /** 退会手続きリンクをクリックすると退会確認画面（/withdrawal）に遷移することを確認する */
    test("退会確認画面に遷移できる", async ({ page }) => {
        await page.goto("/profile");
        await page.getByRole("link", { name: "退会手続きへ" }).click();
        await expect(page).toHaveURL("/withdrawal");
        await expect(page.locator("h2")).toContainText("退会確認");
    });

    /** 誤ったパスワードを入力すると退会が失敗しエラーが表示されることを確認する */
    test("誤ったパスワードでは退会できない", async ({ page }) => {
        await page.goto("/withdrawal");
        await page.fill("input#password", "wrongpassword");
        await page.getByRole("button", { name: "退会する" }).click();
        await expect(page).toHaveURL("/withdrawal");
        await expect(page.locator("body")).toContainText("パスワード");
    });
});

/**
 * 退会機能（専用ユーザーを使った退会フロー）のE2Eテストスイート。
 * 一時ユーザーを作成して実際の退会処理を検証する。
 */
test.describe("退会機能（専用ユーザー）", () => {
    /** 正しいパスワードを入力して退会するとログイン画面にリダイレクトされることを確認する */
    test("正しいパスワードで退会できる", async ({ page }) => {
        // 一時ユーザーを作成してログイン
        const tempUser = await createTempUser(page);
        await login(page, tempUser.email, tempUser.password);

        await page.goto("/withdrawal");
        await page.fill("input#password", tempUser.password);
        await page.getByRole("button", { name: "退会する" }).click();

        // ログイン画面にリダイレクトされること
        await expect(page).toHaveURL("/login");
        await expect(page.locator("body")).toContainText("退会が完了しました");
    });
});
