# デザイン方針

[デザイン規約](../デザイン規約/DESIGN.md) と [サンプル実装](../デザイン規約/code.html) を元に全て同じ雰囲気のデザインに統一する。

## カラーパレット

| 用途                 | クラス                              |
| -------------------- | ----------------------------------- |
| プライマリボタン     | `bg-indigo-600 hover:bg-indigo-700` |
| 危険ボタン（削除）   | `bg-red-600 hover:bg-red-700`       |
| 成功バッジ（公開）   | `bg-green-100 text-green-800`       |
| 警告バッジ（保留中） | `bg-yellow-100 text-yellow-800`     |
| 非表示バッジ         | `bg-gray-100 text-gray-600`         |
| カード背景           | `bg-white shadow rounded-lg`        |
| ページ背景           | `bg-gray-50`                        |

## 共通レイアウト

- ナビバー: `bg-white shadow` 固定ヘッダー。左：アプリ名リンク、右：マイページ・ログアウト
- コンテンツ幅: `max-w-4xl mx-auto px-4`
- 管理画面ナビ: ナビバー下に `bg-white border-b` のタブバー（報告管理 / ユーザー管理）

## Tailwind 使用ルール

- Tailwind CSS を必ず使用する（カスタム CSS は原則使わない）
- ブランドカラーの変更は各コンポーネントファイルに直接反映する
- `transition-colors` を hover 効果のあるインタラクティブ要素に付ける
