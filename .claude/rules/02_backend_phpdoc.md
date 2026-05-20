# バックエンド実装 — PHPDoc ルール

すべての PHP クラス・メソッド・プロパティに PHPDoc を記述する。

## クラス

```php
/**
 * 投稿作成ユースケース。
 *
 * 重複チェック・関連データ更新を行う。
 */
class CreatePostUseCase
```

## メソッド

```php
/**
 * 投稿を作成する。
 *
 * @param  User                $user    投稿者
 * @param  StorePostRequest    $request バリデーション済みリクエスト
 * @return Post                作成した投稿
 * @throws DuplicateException  重複が存在する場合
 */
public function execute(User $user, StorePostRequest $request): Post
```

## プロパティ・定数

```php
/** @var int 公開ステータス */
public const STATUS_PUBLIC = 0;
```

## 記述ルール

| 項目                 | ルール                                                           |
| -------------------- | ---------------------------------------------------------------- |
| 対象                 | クラス・public/protected メソッド・定数・非自明なプロパティ      |
| `@param` / `@return` | 型が自明でも省略しない。説明は型名の後にスペースを空けて記述     |
| `@throws`            | ビジネス例外・ランタイム例外は必ず記載                           |
| 説明文               | 「何をするか」ではなく「なぜ・どんな副作用があるか」を中心に記述 |
| private メソッド     | クラス内でのみ参照される単純なヘルパーは省略可                   |
