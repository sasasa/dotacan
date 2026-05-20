---
name: drawio-layout
description: 画面設計MDをもとに、指定画面のdraw.ioレイアウトファイルを生成する。
argument-hint: [画面ID]
user-invocable: true
disable-model-invocation: false
allowed-tools: Read, Write, Glob
---

# draw.io 画面レイアウト生成

引数で指定された画面ID: `$ARGUMENTS` のレイアウトファイルを生成します。

## 手順

1. `documents/画面設計/` 配下を Glob で検索し、`{画面ID}_*.md` に一致するファイルを特定する
   - 例: `EX10101` → `documents/画面設計/EX101/EX10101_ログイン.md`
   - Glob パターン: `documents/画面設計/**/{画面ID}_*.md`
2. MDファイルを Read で読み込み、以下のセクションを解析する

   **基本情報（`## 基本情報` テーブル）**
   - `画面ID`, `画面名` を取得する

   **レイアウト（`## レイアウト` ASCIIアート）**
   - 全体的な配置の参考として使用する（テキストボックスの横幅・段数など）モーダルもあれば必ず作る

   **入力項目（`## 入力項目` テーブル）**
   - 列: `#`, `項目名`, `種別`, `必須`, `説明`
   - 種別を element_type にマッピングする（下表参照）
   - 必須列に `✓` があれば required=○ とする

   **アクション（`## アクション` テーブル）**
   - 列: `アクション`, `条件`, `遷移先`
   - 各アクションをボタンまたはリンクとして描画する
   - 遷移先が `-` でないものを遷移注釈として配置する

3. 下記のレイアウトルールに従い `.drawio` ファイルを生成する
   - 出力先: `documents/画面設計/layout/{機能ID}/{画面ID}_{画面名}.drawio` 

## 種別マッピング

| MDの種別 | element_type |
|---|---|
| テキスト入力 | text |
| パスワード入力 | password |
| セレクト / ドロップダウン | select |
| テキストエリア | textarea |
| チェックボックス | checkbox |
| ラジオボタン | radio |
| 日付入力 | text |
| ファイル選択 | text |

アクションの種別:
- 「ログイン」「送信」「登録」「更新」「削除」「確認」「完了」「申請」「承認」「キャンセル」などの動詞系 → **button**
- 「〜を忘れた方」「〜はこちら」「〜へ戻る」「〜一覧」などのナビゲーション系 → **link**

## レイアウトルール

### 全体構成

- **ページ背景**: fillColor=#f2f4f7、strokeColor=none、x=80 y=40 w=840 h=620
- **画面IDラベル**: `{画面ID} {画面名}` をページ背景左上に配置（fontSize=13, fontStyle=1）
- **カード**: 白背景・影・丸角（arcSize=3, shadow=1）、背景内に中央寄せで配置
  - 推奨サイズ: w=340、高さは要素数に応じて可変（1要素あたり約70px）
  - 推奨X座標: x=330（ページ背景 x=80 + 840/2 - 340/2）
- **カードタイトル**: `{画面名}` をカード上部に中央寄せ（fontSize=22, fontStyle=1）
- **区切り線**: タイトル下に水平線（strokeColor=#eeeeee）

### 画面要素のスタイル

`element_type` に応じて以下のスタイルで描画する。要素は上から順に並べる。

| element_type | ラベル行 | 入力/表示エリア |
|---|---|---|
| text | ラベル（左揃え, fontSize=12）+ `required=○` なら赤 `*` | 白矩形+灰枠（h=38）、プレースホルダーはドメイン名を薄灰テキスト |
| password | ラベル（左揃え, fontSize=12）+ 赤 `*` | 白矩形+灰枠（h=38）、`••••••••` を表示 |
| button | なし | 青背景・白太字・丸角（arcSize=50, fillColor=#1565c0, strokeColor=#0d47a1, h=46） |
| link | なし | 青テキスト・下線（fontColor=#1565c0）、中央寄せ |
| label | なし | 薄グレー背景テキスト（fillColor=#f5f5f5）、左揃え |
| select | ラベル + `*` | 白矩形+灰枠（h=38）、右端に「▼」を付加 |
| textarea | ラベル + `*` | 白矩形+灰枠（h=80） |
| checkbox | なし | チェックボックス（□ + ラベルテキスト） |
| radio | なし | ラジオボタン（○ + ラベルテキスト） |

各要素の垂直間隔:
- text/password/select/textarea: ラベル行 h=22, 入力欄の下に 14px の余白
- button: 上に 14px の余白
- link: 上に 8px の余白
- label: 上に 8px の余白

### エラーメッセージエリア

- button の直前に配置する（任意・例示として出力する）
- 薄赤背景 fillColor=#fff3f3、赤テキスト fontColor=#e53935
- 値: `※ {最初のアクション名}に失敗しました`（仮文言）
- h=30

### 遷移先注釈（右側）

- `## アクション` の各行のうち `遷移先` が `-` でないものを抽出する
- 各アクションに対し、対応するボタン/リンクの右側（x=710）に注釈ラベルを配置する
  - 成功遷移: fillColor=#e8f5e9, fontColor=#2e7d32（緑）
  - 遷移先テキスト: `{アクション名} → {遷移先}`
- 対応するボタン/リンクから注釈ラベルへ矢印を引く（endArrow=open）

### XMLコメント禁止

- `<!-- ... -->` は **絶対に使わない**（draw.io のXMLパーサがエラーになるため）
- セル間の区切りは空行で代用する

### セルIDルール

- id 属性には英数字・ハイフンのみ使用する（日本語不可）
- `id="0"`, `id="1"` は必須の予約セル
- その他は `page-bg`, `card`, `title`, `el-0`, `el-1` のような形式で連番管理する

## 出力形式

```xml
<?xml version="1.0" encoding="UTF-8"?>
<mxGraphModel dx="1422" dy="762" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1169" pageHeight="827" math="0" shadow="0">
  <root>
    <mxCell id="0" />
    <mxCell id="1" parent="0" />

    （以下、各セルを配置）

  </root>
</mxGraphModel>
```

## 完成後

1. .drawio ファイルのパスをユーザーに伝える
2. 続けてPNG変換も行う。Bash から直接実行する:

```bash
# 単一ページの場合
"C:/Program Files/draw.io/draw.io.exe" -x -f png -o "出力.png" "入力.drawio"

# 複数ページの場合（-p は 1始まり）
"C:/Program Files/draw.io/draw.io.exe" -x -f png -p 1 -o "出力_メイン.png" "入力.drawio"
"C:/Program Files/draw.io/draw.io.exe" -x -f png -p 2 -o "出力_モーダル.png" "入力.drawio"
```

draw.io CLI の主要オプション:
- `-x` : エクスポートモード（必須）
- `-f png` : 出力フォーマット（png, pdf, jpg, svg）
- `-o <path>` : 出力ファイルパス
- `-s <scale>` : スケール倍率
- `-b <border>` : 境界線の幅
- `-t` : 背景透過（PNG用）
- `-p <page>` : ページ指定。**1始まり**（`-p 1` が1ページ目、`-p 2` が2ページ目）。0始まりではないので注意
