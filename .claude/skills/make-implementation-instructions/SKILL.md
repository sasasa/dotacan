---
name: make-implementation-instructions
description: >
  ユーザーの要求をもとに、以下の文章の実装指示をひな形として、実装指示書（documents/実装指示書/プログラム実装指示書.md）を作成するスキルです。
  画面設計書（documents/画面設計/{機能ID}/{画面ID}_{画面名}.md）を参照して、実装指示書の内容を500から600行程度で充実させてください。
---

# プログラム実装指示書

## 目次

1. [技術スタック](#1-技術スタック)
2. [開発環境セットアップ](#2-開発環境セットアップ)
3. [アーキテクチャ方針](#3-アーキテクチャ方針)
4. [実装フェーズ](#4-実装フェーズ)
5. [ディレクトリ構造](#5-ディレクトリ構造)
6. [データベース実装](#6-データベース実装)
7. [バックエンド実装](#7-バックエンド実装)
8. [フロントエンド実装](#8-フロントエンド実装)
9. [テスト実装](#9-テスト実装)
10. [デザイン方針](#10-デザイン方針)
11. [コミットルール](#11-コミットルール)
12. [横展開チェック](#12-横展開チェック)

---

## 1. 技術スタック

| レイヤー       | 採用技術                          |
| -------------- | --------------------------------- |
| フロントエンド | React 18 + TypeScript             |
| SPA橋渡し      | Inertia.js v2                     |
| バックエンド   | Laravel 11 (PHP 8.3)              |
| データベース   | MySQL 8.0                         |
| 認証           | Laravel Breeze (Inertia + React)  |
| スタイリング   | Tailwind CSS v3                   |
| 開発環境       | Laravel Sail (Docker)             |
| メールサーバー | Mailpit（開発用メールキャプチャ） |

---

### Docker コンテナ構成（compose.yaml）

| サービス名     | イメージ               | 用途                         | 公開ポート                   |
| -------------- | ---------------------- | ---------------------------- | ---------------------------- |
| `laravel.test` | sail-8.5/app           | PHP アプリケーションサーバー | 80（HTTP）、5173（Vite）     |
| `mysql`        | mysql:8.4              | 開発用データベース           | 3306                         |
| `mysql_test`   | mysql:8.4              | テスト専用データベース       | 3307                         |
| `mailpit`      | axllent/mailpit:latest | 開発用メールキャプチャ       | 8025（Web UI）、1025（SMTP） |
| `adminer`      | adminer:latest         | DB 管理 Web UI               | 8080                         |

- Mailpit の Web UI: **http://localhost:8025**
- アプリから送信されたメール（パスワードリセット・メール認証など）はすべて Mailpit に届く
- `laravel.test` コンテナは `mailpit` と `adminer` に依存（`depends_on`）するため、起動順序は自動的に保証される
- Adminer の Web UI: **http://localhost:8080**
  - サーバー: `mysql`、ユーザー・パスワード・データベースは `.env` の `DB_USERNAME` / `DB_PASSWORD` / `DB_DATABASE` を使用
  - ポートは `.env` の `FORWARD_ADMINER_PORT`（未設定時は 8080）で変更可能
- `mysql_test` は開発用 `mysql` とは**別のコンテナ**として起動し、テスト実行時のみ利用する（9.0 参照）

### ロケール・タイムゾーン設定

| 設定                   | 値           | 設定箇所                                  |
| ---------------------- | ------------ | ----------------------------------------- |
| アプリロケール         | `ja`         | `.env` の `APP_LOCALE` / `config/app.php` |
| フォールバックロケール | `ja`         | `.env` の `APP_FALLBACK_LOCALE`           |
| Faker ロケール         | `ja_JP`      | `.env` の `APP_FAKER_LOCALE`              |
| タイムゾーン           | `Asia/Tokyo` | `config/app.php` の `timezone`            |

- Faker が `ja_JP` ロケールの場合、`$faker->name()` は日本語名を生成する。ただし `$faker->realText()` は未対応のため、Factory では日本語固定文言配列を使うこと（9.2 参照）

### 翻訳ファイル（`lang/ja/`）

`APP_LOCALE=ja` に合わせて、以下の翻訳ファイルを `lang/ja/` に配置する。

| ファイル                 | 内容                                                                                   |
| ------------------------ | -------------------------------------------------------------------------------------- |
| `lang/ja/auth.php`       | 認証エラーメッセージ（ログイン失敗・パスワード不正・レートリミットなど）               |
| `lang/ja/passwords.php`  | パスワードリセット関連メッセージ                                                       |
| `lang/ja/pagination.php` | ページネーションの「前へ」「次へ」テキスト                                             |
| `lang/ja/validation.php` | バリデーションエラーメッセージ全般 + `attributes` セクションで各フィールドを日本語表示 |

#### `validation.php` の `attributes` セクション

バリデーションエラーの `:attribute` プレースホルダーを日本語に置き換えるため、プロジェクトのフォームフィールドに応じて属性名を定義する。新しいフォームフィールドを追加した場合はここに追記すること。

### 環境変数（.env に追加・変更）

プロジェクト固有の環境変数を `.env` に定義する。
標準的な Laravel 設定（`APP_LOCALE`・`MAIL_MAILER`・`MAIL_HOST` 等）はプロジェクトの要件に合わせて設定すること。

### 開発用アカウント（シーダー投入済み）

| 種別         | メールアドレス      | パスワード    | 備考                                         |
| ------------ | ------------------- | ------------- | -------------------------------------------- |
| 管理者       | `admin@example.com` | `password`    | `is_admin = true`、DatabaseSeeder で自動作成 |
| 一般ユーザー | `user@example.com`  | `password123` | DatabaseSeeder で自動作成                    |

## 3. アーキテクチャ方針

### レイヤー構成

```
Controller → UseCase → Service / Model
```

- **Controller**: リクエスト受取・バリデーション・UseCase 呼び出し・レスポンス返却のみ。ビジネスロジックを書かない
- **UseCase**: コントローラーのアクション1つに対して1クラス。1つのビジネス操作を完結させる責務を持つ
- **Service**: 複数の UseCase から呼ばれる共通処理をまとめる。UseCase から直接呼ぶ
- **Model**: Eloquent ORM。スコープ・リレーションのみ定義し、ビジネスロジックは持たない

## 4. 実装フェーズ

プロジェクトの機能・画面一覧（`documents/画面設計/画面一覧.md`）をもとに、フェーズを定義する。
各フェーズには対応する機能ID・画面IDを明記すること。

---

## 6. データベース実装

### 6.1 マイグレーション

テーブル定義・カラム定義は `documents/データベース設計/論理ER図.md` に従う。

- Breeze が生成するデフォルトテーブルへの追加カラムはプロジェクトの要件に応じて定義する
- 論理削除が必要なテーブルには `deleted_at TIMESTAMP NULL`（SoftDeletes）を追加する

#### インデックス

パフォーマンスが必要なクエリパターン（一覧取得・重複チェック等）に応じてインデックスを定義する。

### 6.3 ミドルウェア

権限チェック等のミドルウェアをプロジェクトの要件に応じて作成し、`bootstrap/app.php` でエイリアス登録する。

---

## 7. バックエンド実装

> **実装時の注意**: 各エンドポイント・UseCase を実装・修正する際は、対応する画面設計書（`documents/画面設計/{機能ID}/{画面ID}_{画面名}.md`）の「イベント詳細」「データ」セクションを必ず参照すること。DB処理・エラー処理の仕様は画面設計書が正とする。外部のサービスと連携する処理はclassではなくinterfaceとして実装してLaravelの機能でDependency injectionすること。テスト時にはモックにアクセスする実装クラスにDependency injectionで差し替えてテストを行うこと。

### 7.0 PHPDoc ルール

すべての PHP クラス・メソッド・プロパティに PHPDoc を記述する。

#### クラス

```php
/**
 * 投稿作成ユースケース。
 *
 * 重複チェック・関連データ更新を行う。
 */
class CreatePostUseCase
```

#### メソッド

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

#### プロパティ

```php
/** @var int 公開ステータス */
public const STATUS_PUBLIC = 0;
```

#### 記述ルール

| 項目                 | ルール                                                              |
| -------------------- | ------------------------------------------------------------------- |
| 対象                 | クラス・publicメソッド・protectedメソッド・定数・非自明なプロパティ |
| `@param` / `@return` | 型が自明でも省略しない。説明は型名の後にスペースを空けて記述        |
| `@throws`            | ビジネス例外・ランタイム例外は必ず記載                              |
| 説明文               | 「何をするか」ではなく「なぜ・どんな副作用があるか」を中心に記述    |
| privateメソッド      | クラス内でのみ参照される単純なヘルパーは省略可                      |

## 8. フロントエンド実装

> **実装時の注意**: 各ページコンポーネントを実装・修正する際は、対応する画面設計書（`documents/画面設計/{機能ID}/{画面ID}_{画面名}.md`）を必ず参照すること。レイアウト・表示項目・バリデーション・イベント詳細はすべて画面設計書が正とする。実装指示書と画面設計書に差異がある場合は画面設計書を優先する。

### 8.0 JSDoc ルール

すべての React コンポーネント・カスタムフック・ユーティリティ関数に JSDoc を記述する。TypeScript の型定義と重複する型アノテーションは省略してよい。

#### コンポーネント

```tsx
/**
 * 確認モーダル。
 *
 * 操作が完了済みの場合は送信ボタンを非活性にする。
 */
const ConfirmModal: React.FC<ConfirmModalProps> = ({ item, onClose }) => {
```

#### Props 型

```tsx
/** 確認モーダルの Props */
interface ConfirmModalProps {
  /** 対象アイテム */
  item: Item;
  /** モーダルを閉じるコールバック */
  onClose: () => void;
}
```

#### カスタムフック・関数

```tsx
/**
 * フラッシュメッセージを Inertia の props から取得する。
 *
 * @returns {{ success: string | null; error: string | null }} フラッシュメッセージ
 */
function useFlash() {
```

#### 記述ルール

| 項目                         | ルール                                                                    |
| ---------------------------- | ------------------------------------------------------------------------- |
| 対象                         | コンポーネント・カスタムフック・エクスポートされる関数・Props/型定義      |
| `@param` / `@returns`        | TypeScript の型で自明な場合は省略可。副作用・戻り値の意味が非自明なら記述 |
| Props の各フィールド         | `/** 説明 */` 形式でインラインコメントを付ける                            |
| 説明文                       | 「何をレンダリングするか」ではなく「いつ使うか・特記事項」を中心に記述    |
| インラインの小コンポーネント | ファイル内でのみ使う補助コンポーネントは省略可                            |

### 8.2 実装ルール

- フォーム送信は Inertia の `useForm` フックを使用する
- 検索・フィルタは `router.get()` で GET リクエストを発行して URL パラメータを保持する
- モーダルは `useState` で開閉管理し、`useForm` で送信する
- フラッシュメッセージは `usePage().props.flash` から取得し `FlashMessage` コンポーネントで表示する

---

## 9. テスト実装

### 9.0 テスト用データベース

テストコードは開発用 DB（`mysql` コンテナ）とは**別の Docker コンテナ**上の DB を使用する。開発データを汚染せず、並行実行時の競合も防ぐため必須とする。

#### compose.yaml への追加

```yaml
mysql_test:
  image: "mysql:8.4"
  ports:
    - "${FORWARD_TEST_DB_PORT:-3307}:3306"
  environment:
    MYSQL_ROOT_PASSWORD: "${DB_PASSWORD}"
    MYSQL_ROOT_HOST: "%"
    MYSQL_DATABASE: "${DB_DATABASE}_test"
    MYSQL_USER: "${DB_USERNAME}"
    MYSQL_PASSWORD: "${DB_PASSWORD}"
  volumes:
    - "sail-mysql-test:/var/lib/mysql"
  networks:
    - sail
  healthcheck:
    test: ["CMD", "mysqladmin", "ping", "-p${DB_PASSWORD}"]
    retries: 3
    timeout: 5s
```

`volumes` セクションにも `sail-mysql-test:` を追記すること。

#### phpunit.xml の設定

```xml
<php>
    <env name="APP_ENV" value="testing" />
    <env name="DB_CONNECTION" value="mysql" />
    <env name="DB_HOST" value="mysql_test" />
    <env name="DB_PORT" value="3306" />
    <env name="DB_DATABASE" value="${DB_DATABASE}_test" />
</php>
```

#### テスト実行時の注意

- テストクラスには `use RefreshDatabase;` トレイトを使用し、毎テスト後にロールバックする
- `mysql_test` コンテナが起動していない状態でテストを実行すると接続エラーになる。`./vendor/bin/sail up -d mysql_test` で事前に起動しておくこと
- `DB_DATABASE_TEST` 等の専用環境変数を `.env` に定義し、誤って開発 DB を参照しないようにする

### 9.1 方針

- カバレッジ目標: **90% 以上**
- UseCase・Service を主なテスト対象とする（ビジネスロジックの集約場所のため）
- Controller は Feature テストで HTTP レベルの動作を確認する
- playwrightもしくはdusk で E2E テストを行う。テスト内容は `documents/シナリオテスト.md` に記す

### 9.2 テストデータ（Factory + Faker）

#### ファクトリ一覧

プロジェクトのモデルに対応するファクトリを作成する。各ファクトリでの Faker 利用方針：

- `name` 系: `$faker->name`
- `email` 系: `$faker->unique()->safeEmail`
- 選択肢系（ステータス・種別等）: 候補配列からランダム選択
- 日本語テキスト: 固定文言配列からランダム選択（`$faker->realText()` は英語のため非推奨）
- 日時: `$faker->dateTimeBetween(...)` で範囲指定
- フラグ系: `$faker->boolean(割合)` で確率的に設定

> Faker のデフォルトロケールは英語のため `realText()` は英語テキストを生成する。日本語テキストが必要な場合は Factory 内で日本語の固定文言配列を用意してランダム選択する。

#### DatabaseSeeder の実装方針

1. 管理者ユーザーを固定で作成する（メールアドレス・パスワードは明記しておくこと）
2. 各モデルのファクトリで一般データを作成する
3. リレーションがあるデータは親データに紐付けて作成する
4. UNIQUE 制約があるカラムは重複しないよう注意する
5. シーダー最後に集計カラム（`*_count` 等）を実際のデータ件数で更新する

## 10. デザイン方針

[デザイン規約](../デザイン規約/DESIGN.md)と[サンプル実装](../デザイン規約/code.html)を元に全て同じ雰囲気のデザインに統一する。

### 10.3 Tailwind 使用ルール

- Tailwind CSS を必ず使用する（カスタム CSS は原則使わない）
- ブランドカラーの変更は各コンポーネントファイルに直接反映する
- `transition-colors` を hover 効果のあるインタラクティブ要素に付ける

---

## 11. コミットルール

- **テストコードの追加・修正を伴わないソースコード変更はコミットしない。**
  - 新機能追加・バグ修正・リファクタリングを問わず、`app/` や `resources/` 配下のソースコードを変更する場合は、対応するテストコード（`tests/` 配下）の追加または修正を同一コミットに含めること。
  - テストコードのみの変更（既存テストの修正・追加など）は単独でコミット可。

---

## 12. 横展開チェック

ソースコード・テストコード・ソースコードのコメント・ドキュメントのいずれかを変更する際は、同一パターンが他の箇所にも存在しないかを検索し、漏れなく反映すること。

### 12.1 チェック手順

1. **パターンを特定する**: 変更対象のクラス名・メソッド名・定数名・フィールド名・ロジックパターンを明確にする
2. **同一パターンを検索する**: `grep` 等で対象パターンを横断的に検索する

   ```bash
   # 例: STATUS_PUBLIC という定数の使用箇所をすべて検索
   grep -rn "STATUS_PUBLIC" app/ tests/ resources/ documents/
   ```

3. **影響範囲を確認する**: 検索結果から以下の4つの観点で影響箇所を列挙する

   | 観点           | 対象ディレクトリ・ファイル                                 |
   | -------------- | ---------------------------------------------------------- |
   | ソースコード   | `app/`（Model / UseCase / Service / Controller / Request） |
   | フロントエンド | `resources/js/`（Pages / Components）                      |
   | テストコード   | `tests/`（Unit / Feature）                                 |
   | ドキュメント   | `documents/`（画面設計書 / データベース設計 / 実装指示書） |

4. **すべての箇所に反映する**: 漏れがないよう、列挙した全箇所を同一コミットで修正する

### 12.2 チェックが必須となる変更例

| 変更内容                                                           | 横展開の確認先（例）                                                                                                           |
| ------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ |
| ステータス定数の追加・変更（例: `STATUS_*`）                       | 対象モデル・各 UseCase・Service・Feature テスト・画面設計書のステータス定義                                                    |
| DB カラムの追加・変更・削除                                        | マイグレーション・モデルの `fillable`/`casts`・Factory・FormRequest・Controller・テスト・ER図                                  |
| ルーティングの追加・変更                                           | `routes/web.php`・対応 Controller・FormRequest・Inertia ページの `router.*` 呼び出し・Feature テスト・画面設計書のイベント詳細 |
| バリデーションルールの変更                                         | FormRequest・`lang/ja/validation.php` の `attributes`・対応するテスト・画面設計書のバリデーション仕様                          |
| UseCase / Service の引数・戻り値変更                               | 呼び出し元 Controller / UseCase・Unit テスト・Feature テスト                                                                   |
| フラッシュメッセージ・エラーメッセージの文言変更                   | バックエンド（UseCase / Controller）・フロントエンド（FlashMessage / エラー表示）・テストの `assertSessionHas` 等              |
| 共通コンポーネント（`FlashMessage`, `Pagination` 等）の Props 変更 | 全使用箇所のページコンポーネント                                                                                               |

### 12.3 ドキュメント反映ルール

- ソースコードの仕様変更がドキュメントの記述と乖離する場合は、**ソースコードと同一コミット**でドキュメントも更新する
- 画面設計書・実装指示書・ER図は仕様の正とするため、実装がこれらと異なる場合はどちらを正とするかを先に確認してから修正する
