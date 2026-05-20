#!/usr/bin/env python3
"""
MDファイルの指定した見出しのセクション内容を画像に置き換える。
見出しの直後から次の見出しまでの既存テキストを削除し、画像を挿入する。

画像の幅が印刷可能幅を超える場合、アスペクト比を維持して自動縮小する（Pillow使用）。

使い方:
  python3 insert_image.py input.md "## レイアウト" image.png [output.md] [max_width_cm]
  python3 insert_image.py input.md "## レイアウト" image.png             # 上書き・デフォルト幅
  python3 insert_image.py input.md "## レイアウト" image.png output.md   # 出力先指定
  python3 insert_image.py input.md "## レイアウト" image.png output.md 15.0  # 最大幅指定

引数:
  input.md        対象のMarkdownファイル
  "## レイアウト"  挿入先の見出し
  image.png       挿入する画像ファイル
  output.md       出力ファイル（省略時は上書き）
  max_width_cm    最大幅（cm）。省略時は 18.1cm（A4縦・左1.00cm・右19.00mm）
"""
import sys, base64, re, io
from pathlib import Path

MIME = {".png": "image/png", ".jpg": "image/jpeg", ".jpeg": "image/jpeg",
        ".gif": "image/gif", ".webp": "image/webp"}

CM_TO_PT       = 28.35
DEFAULT_MAX_CM = 18.1   # A4縦・左1.00cm・右19.00mm の印刷可能幅

input_path  = Path(sys.argv[1])
heading     = sys.argv[2]
image_path  = Path(sys.argv[3])

# 4番目以降の引数: float なら max_width_cm、それ以外は output_path
output_path  = input_path
max_width_cm = DEFAULT_MAX_CM

for arg in sys.argv[4:]:
    try:
        max_width_cm = float(arg)
    except ValueError:
        output_path = Path(arg)

max_pt = max_width_cm * CM_TO_PT

# 画像の読み込みとリサイズ（必要な場合）
try:
    from PIL import Image

    img = Image.open(image_path)
    w, h = img.size
    dpi_info = img.info.get("dpi", (96, 96))
    dpi = dpi_info[0] if dpi_info[0] > 0 else 96
    pt_w = w * 72.0 / dpi

    if pt_w > max_pt:
        scale = max_pt / pt_w
        new_w = max(1, int(w * scale))
        new_h = max(1, int(h * scale))
        img = img.resize((new_w, new_h), Image.LANCZOS)
        print(f"縮小: {w}x{h}px ({pt_w:.1f}PT/{w*72/dpi/CM_TO_PT:.2f}cm)"
              f" → {new_w}x{new_h}px ({max_pt:.1f}PT/{max_width_cm:.2f}cm)")
        buf = io.BytesIO()
        fmt = "PNG" if image_path.suffix.lower() == ".png" else "JPEG"
        img.save(buf, format=fmt)
        img_bytes = buf.getvalue()
    else:
        print(f"リサイズ不要: {w}x{h}px ({pt_w:.1f}PT/{pt_w/CM_TO_PT:.2f}cm) <= {max_pt:.1f}PT")
        img_bytes = image_path.read_bytes()

except ImportError:
    print("警告: Pillow が未インストールのためリサイズをスキップします (pip install Pillow)", file=sys.stderr)
    img_bytes = image_path.read_bytes()

# base64 変換
mime    = MIME.get(image_path.suffix.lower(), "image/png")
b64     = base64.b64encode(img_bytes).decode()
img_tag = f"![{image_path.stem}](data:{mime};base64,{b64})"

# 見出しレベルを判定（例: "## " → level=2）
heading_prefix = re.match(r'^(#+)', heading).group(1)

# 指定見出しのセクション内容（次の同レベル以上の見出しまで）を画像に置き換え
md = input_path.read_text(encoding="utf-8")
pattern = re.compile(
    r'^(' + re.escape(heading) + r'[ \t]*\n)'  # 見出し行
    r'(.*?)'                                     # セクション内容（削除対象）
    r'(?=^#{1,' + str(len(heading_prefix)) + r'}[ \t]|\Z)',  # 次の見出しまたはEOF
    re.MULTILINE | re.DOTALL
)
md_new, count = pattern.subn(r'\1\n' + img_tag + '\n\n', md, count=1)

if count == 0:
    print(f"ERROR: 見出しが見つかりません: {heading}", file=sys.stderr)
    sys.exit(1)

output_path.write_text(md_new, encoding="utf-8")
print(f"挿入完了: '{heading}' のセクションを {image_path.name} に置き換えました")
