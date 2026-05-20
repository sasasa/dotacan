---
name: pdf-from-markdown
version: 3.0.0
description: "Markdownファイルを変換してPDFとして保存する。"
---

# Markdown → PDF 変換

## 変換される要素

| Markdown記法 | PDF |
|---|---|
| `# 見出し1` / `## 見出し2` / `### 見出し3` | 見出し1 / 見出し2 / 見出し3スタイル |
| `\| pipe \| table \|` | 正式なテーブル（セル付き） |
| `- リスト` | 箇条書きリスト |
| `1. 番号リスト` | 番号付きリスト |
| `![alt](data:image/png;base64,...)` | **インライン画像として変換される** ✓ |
| ` ```コードブロック``` ` | プレーンテキスト（変換されない） |

> [!NOTE]
> - コードブロック（`` ``` ``）内の内容はプレーンテキストとして残る。
> - base64画像はDocs APIの `get` レスポンスではパラグラフとして現れないが、
>   実際にはインラインオブジェクトとして正しく格納されている。

---

## ワークフロー

1. **Step 0** — MDファイルをtmpにコピー（元ファイルを保護）
2. **Step 1** — 画面遷移セクションをPNGで置き換え
3. **Step 2** — レイアウトセクションをPNGで置き換え
4. **Step 3** — tmpファイルをPDFに変換


---

## Step 0 — MDファイルをtmpにコピー

元のMDファイルを変更しないよう、すべての作業は `/tmp` のコピーに対して行う。
**このステップは必ず最初に実行すること。**

```bash
SKILL_DIR=".claude/skills/pdf-from-markdown"
MD_FILE=./画面定義.md

TMP_FILE="/tmp/$(basename "$MD_FILE")"
cp "$MD_FILE" "$TMP_FILE"
echo "tmp にコピー: $TMP_FILE"
```

---

## Step 1 — 画面遷移セクションをPNGで置き換え

MDファイルと同じディレクトリに `{画面ID}_画面遷移.png` があれば置き換える。
なければ `export_mermaid.py` でmermaidブロックからPNGを生成してから置き換える。
**このステップは必ず実行すること。スキップしてはならない。**

> [!NOTE]
> `export_mermaid.py` は元ファイルを読んでPNGを生成するだけなので、`$MD_FILE` を渡してよい。
> `insert_image.py` は `$TMP_FILE` に対して行う（元ファイルを変更しない）。

```bash
# 画面IDを取得（元ファイルから）
SCREEN_ID=$(python3 - "$MD_FILE" <<'EOF'
import re, sys
text = open(sys.argv[1], encoding="utf-8").read()
m = re.search(r'\|\s*画面ID\s*\|\s*(\S+)\s*\|', text)
print(m.group(1) if m else "")
EOF
)
PNG="$(dirname "$MD_FILE")/${SCREEN_ID}_画面遷移.png"

if [ -f "$PNG" ]; then
  python3 "$SKILL_DIR/insert_image.py" "$TMP_FILE" "## 画面遷移" "$PNG" "$TMP_FILE"
  echo "画面遷移セクションを $PNG に置き換えました"
else
  echo "PNG が見つかりません。mermaidから生成します: $PNG"
  python3 "$SKILL_DIR/export_mermaid.py" "$MD_FILE"
  if [ -f "$PNG" ]; then
    python3 "$SKILL_DIR/insert_image.py" "$TMP_FILE" "## 画面遷移" "$PNG" "$TMP_FILE"
    echo "画面遷移セクションを $PNG に置き換えました"
  else
    echo "ERROR: PNGの生成に失敗しました。手動でPNGを用意してください。" >&2
  fi
fi
```

---

## Step 2 — レイアウトセクションをPNGで置き換え

レイアウトPNGは `画面設計/layout/{画面グループID}/{画面ID}_{画面名}.png` に格納されている場合が多い。
**このステップは必ず実行すること。スキップしてはならない。**

> [!NOTE]
> `insert_image.py` は Pillow を使って画像を自動リサイズする。
> 印刷可能幅（デフォルト **18.1cm**、A4縦・標準余白）を超える場合はアスペクト比を維持して縮小してから埋め込む。
> 最大幅を変更する場合は末尾に cm 値を追加する: `insert_image.py ... image.png output.md 15.0`

```bash
# パスはプロジェクトの実際の配置に合わせること
LAYOUT_PNG="$(dirname "$MD_FILE")/画面設計/layout/${SCREEN_ID}_*.png"  # globで探す例

if [ -f "$LAYOUT_PNG" ]; then
  python3 "$SKILL_DIR/insert_image.py" "$TMP_FILE" "## レイアウト" "$LAYOUT_PNG" "$TMP_FILE"
  echo "レイアウトセクションを $LAYOUT_PNG に置き換えました"
else
  echo "レイアウトPNGが見つかりません（スキップ）: $LAYOUT_PNG"
fi
```

> [!NOTE]
> - `insert_image.py` は指定見出しの行を残し、直後の内容を画像に置き換える。
> - 見出し名が異なる場合は `"## レイアウト"` の部分を実際の見出し文字列に合わせること。

---

## Step 3 — tmpファイルをPDFに変換
最後に、tmpファイルをPDFに変換して保存する。

