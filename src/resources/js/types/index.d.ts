/**
 * 認証済みユーザーの基本情報。
 *
 * @property id               - ユーザーID
 * @property name             - 表示名
 * @property email            - メールアドレス
 * @property email_verified_at - メール認証日時（ISO 8601形式）。未認証の場合は undefined
 */
export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at?: string;
}

/**
 * Inertia.js の全ページ共通 props 型。
 *
 * `T` に各ページ固有の props 型を渡すことで型安全に利用できる。
 *
 * @typeParam T - ページ固有の props の型（デフォルトは空のオブジェクト型）
 *
 * @property auth       - 認証情報
 * @property auth.user  - ログイン中のユーザー情報
 */
export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User;
    };
};
