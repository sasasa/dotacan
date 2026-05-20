# 論理ER図 — ドタキャン共有アプリ

## リレーション図

```mermaid
erDiagram

    users {
        bigint id PK
        string name "表示名"
        string email UK
        string password
        string area "活動地域"
        string instrument "担当楽器"
        string sns_url "SNSリンク"
        boolean is_admin "運営フラグ"
        timestamp email_verified_at
        timestamp deleted_at "論理削除"
        timestamp created_at
        timestamp updated_at
    }

    targets {
        bigint id PK
        string name "活動名・SNS表示名"
        string sns_account UK "SNSアカウント識別子"
        string sns_platform "twitter / instagram 等"
        string area "活動地域（任意）"
        string instrument "担当楽器（任意）"
        integer report_count "報告件数（非正規化キャッシュ）"
        timestamp created_at
        timestamp updated_at
    }

    reports {
        bigint id PK
        bigint user_id FK "報告者"
        bigint target_id FK "報告対象"
        datetime cancelled_on "ドタキャン発生日時"
        integer notice_hours "何時間前の連絡か（null=連絡なし）"
        text detail "状況詳細"
        boolean is_anonymous "報告者匿名フラグ"
        tinyint status "0:公開 1:保留 2:非表示"
        timestamp archived_at "2年後アーカイブ日時"
        timestamp created_at
        timestamp updated_at
    }

    rebuttals {
        bigint id PK
        bigint report_id FK "1報告につき1件(UNIQUE)"
        bigint user_id FK "反論投稿者"
        text body "反論内容"
        timestamp created_at
        timestamp updated_at
    }

    flags {
        bigint id PK
        bigint report_id FK "通報対象の報告"
        bigint user_id FK "通報者"
        tinyint reason "0:虚偽 1:嫌がらせ 2:その他"
        text note "補足（任意）"
        timestamp created_at
    }

    users ||--o{ reports    : "投稿する"
    users ||--o{ rebuttals  : "反論する"
    users ||--o{ flags      : "通報する"
    targets ||--o{ reports  : "報告される"
    reports ||--o| rebuttals : "1件の反論を持つ"
    reports ||--o{ flags    : "通報される"
```

---

## エンティティ定義

### users — ユーザー

| 論理名         | 物理名            | 型              | 制約                | 備考       |
| -------------- | ----------------- | --------------- | ------------------- | ---------- |
| ユーザーID     | id                | BIGINT UNSIGNED | PK, AUTO_INCREMENT  |            |
| 表示名         | name              | VARCHAR(100)    | NOT NULL            |            |
| メールアドレス | email             | VARCHAR(255)    | NOT NULL, UNIQUE    |            |
| パスワード     | password          | VARCHAR(255)    | NOT NULL            | bcrypt     |
| 活動地域       | area              | VARCHAR(100)    | NULL                |            |
| 担当楽器       | instrument        | VARCHAR(100)    | NULL                |            |
| SNSリンク      | sns_url           | VARCHAR(255)    | NULL                |            |
| 運営フラグ     | is_admin          | TINYINT(1)      | NOT NULL, DEFAULT 0 |            |
| メール認証日時 | email_verified_at | TIMESTAMP       | NULL                |            |
| 論理削除日時   | deleted_at        | TIMESTAMP       | NULL                | SoftDelete |
| 作成日時       | created_at        | TIMESTAMP       | NOT NULL            |            |
| 更新日時       | updated_at        | TIMESTAMP       | NOT NULL            |            |

---

### targets — 報告対象者

| 論理名              | 物理名       | 型              | 制約                | 備考                   |
| ------------------- | ------------ | --------------- | ------------------- | ---------------------- |
| 対象者ID            | id           | BIGINT UNSIGNED | PK, AUTO_INCREMENT  |                        |
| 活動名              | name         | VARCHAR(100)    | NOT NULL            |                        |
| SNSアカウント       | sns_account  | VARCHAR(100)    | NOT NULL, UNIQUE    | @ 等含む               |
| SNSプラットフォーム | sns_platform | VARCHAR(50)     | NOT NULL            | twitter / instagram 等 |
| 活動地域            | area         | VARCHAR(100)    | NULL                |                        |
| 担当楽器            | instrument   | VARCHAR(100)    | NULL                |                        |
| 報告件数キャッシュ  | report_count | INT UNSIGNED    | NOT NULL, DEFAULT 0 | 集計高速化用           |
| 作成日時            | created_at   | TIMESTAMP       | NOT NULL            |                        |
| 更新日時            | updated_at   | TIMESTAMP       | NOT NULL            |                        |

---

### reports — ドタキャン報告

| 論理名               | 物理名       | 型              | 制約                 | 備考                   |
| -------------------- | ------------ | --------------- | -------------------- | ---------------------- |
| 報告ID               | id           | BIGINT UNSIGNED | PK, AUTO_INCREMENT   |                        |
| 報告者ID             | user_id      | BIGINT UNSIGNED | NOT NULL, FK→users   |                        |
| 対象者ID             | target_id    | BIGINT UNSIGNED | NOT NULL, FK→targets |                        |
| ドタキャン発生日時   | cancelled_on | DATETIME        | NOT NULL             |                        |
| 事前通知時間（時間） | notice_hours | SMALLINT        | NULL                 | NULL=連絡なし          |
| 状況詳細             | detail       | TEXT            | NOT NULL             |                        |
| 匿名フラグ           | is_anonymous | TINYINT(1)      | NOT NULL, DEFAULT 0  |                        |
| ステータス           | status       | TINYINT         | NOT NULL, DEFAULT 0  | 0:公開 1:保留 2:非表示 |
| アーカイブ日時       | archived_at  | TIMESTAMP       | NULL                 | 投稿から2年後にセット  |
| 作成日時             | created_at   | TIMESTAMP       | NOT NULL             |                        |
| 更新日時             | updated_at   | TIMESTAMP       | NOT NULL             |                        |

**インデックス**

- `(target_id, status, archived_at)` — 対象者ページ用
- `(user_id, target_id, created_at)` — 同一ユーザー30日制限チェック用

---

### rebuttals — 異議申し立て

| 論理名   | 物理名     | 型              | 制約                         | 備考         |
| -------- | ---------- | --------------- | ---------------------------- | ------------ |
| 反論ID   | id         | BIGINT UNSIGNED | PK, AUTO_INCREMENT           |              |
| 報告ID   | report_id  | BIGINT UNSIGNED | NOT NULL, FK→reports, UNIQUE | 1報告1件限定 |
| 投稿者ID | user_id    | BIGINT UNSIGNED | NOT NULL, FK→users           |              |
| 反論内容 | body       | TEXT            | NOT NULL                     |              |
| 作成日時 | created_at | TIMESTAMP       | NOT NULL                     |              |
| 更新日時 | updated_at | TIMESTAMP       | NOT NULL                     |              |

---

### flags — モデレーション通報

| 論理名     | 物理名     | 型              | 制約                 | 備考                       |
| ---------- | ---------- | --------------- | -------------------- | -------------------------- |
| 通報ID     | id         | BIGINT UNSIGNED | PK, AUTO_INCREMENT   |                            |
| 対象報告ID | report_id  | BIGINT UNSIGNED | NOT NULL, FK→reports |                            |
| 通報者ID   | user_id    | BIGINT UNSIGNED | NOT NULL, FK→users   |                            |
| 通報理由   | reason     | TINYINT         | NOT NULL             | 0:虚偽 1:嫌がらせ 2:その他 |
| 補足メモ   | note       | TEXT            | NULL                 |                            |
| 作成日時   | created_at | TIMESTAMP       | NOT NULL             |                            |

**制約**

- `UNIQUE(report_id, user_id)` — 同一ユーザーの二重通報防止
