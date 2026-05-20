# フロントエンド実装 — JSDoc ルール

すべての React コンポーネント・カスタムフック・ユーティリティ関数に JSDoc を記述する。
TypeScript の型定義と重複する型アノテーションは省略してよい。

## コンポーネント

```tsx
/**
 * 確認モーダル。
 *
 * 操作が完了済みの場合は送信ボタンを非活性にする。
 */
const ConfirmModal: React.FC<ConfirmModalProps> = ({ item, onClose }) => {
```

## Props 型

```tsx
/** 確認モーダルの Props */
interface ConfirmModalProps {
  /** 対象アイテム */
  item: Item;
  /** モーダルを閉じるコールバック */
  onClose: () => void;
}
```

## カスタムフック・関数

```tsx
/**
 * フラッシュメッセージを Inertia の props から取得する。
 *
 * @returns {{ success: string | null; error: string | null }} フラッシュメッセージ
 */
function useFlash() {
```

## 記述ルール

| 項目                         | ルール                                                                    |
| ---------------------------- | ------------------------------------------------------------------------- |
| 対象                         | コンポーネント・カスタムフック・エクスポートされる関数・Props/型定義      |
| `@param` / `@returns`        | TypeScript の型で自明な場合は省略可。副作用・戻り値の意味が非自明なら記述 |
| Props の各フィールド         | `/** 説明 */` 形式でインラインコメントを付ける                            |
| 説明文                       | 「何をレンダリングするか」ではなく「いつ使うか・特記事項」を中心に記述    |
| インラインの小コンポーネント | ファイル内でのみ使う補助コンポーネントは省略可                            |

## 実装ルール

- フォーム送信は Inertia の `useForm` フックを使用する
- 検索・フィルタは `router.get()` で GET リクエストを発行して URL パラメータを保持する
- モーダルは `useState` で開閉管理し、`useForm` で送信する
- フラッシュメッセージは `usePage().props.flash` から取得し `FlashMessage` コンポーネントで表示する
- 各ページ実装時は対応する画面設計書 `documents/画面設計/{機能ID}/{画面ID}_{画面名}.md` を必ず参照する
