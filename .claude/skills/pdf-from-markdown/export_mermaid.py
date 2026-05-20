"""
MDファイルから mermaid ブロック（1件目のみ）を抽出し、PNG として出力する。
MDファイル自体は変更しない。

使い方:
  python export_mermaid.py <mdファイルパス> [出力ディレクトリ]

出力先を省略した場合は MD ファイルと同じディレクトリに出力。
出力ファイル名: {画面ID}_画面遷移.png
"""
import sys
import os
import re
import subprocess
import tempfile
from pathlib import Path
from typing import Optional


def extract_screen_id(md_path: Path) -> str:
    """MDファイルの基本情報テーブルから画面IDを抽出する。"""
    text = md_path.read_text(encoding="utf-8")
    m = re.search(r"\|\s*画面ID\s*\|\s*(\S+)\s*\|", text)
    if m:
        return m.group(1)
    # テーブルがない場合はファイル名の先頭部分（アンダースコア前）を使う
    return md_path.stem.split("_")[0]


def extract_first_mermaid_block(md_path: Path) -> Optional[str]:
    """MDファイルから最初の mermaid コードブロックを抽出して返す。"""
    text = md_path.read_text(encoding="utf-8")
    m = re.search(r"```mermaid\r?\n(.*?)```", text, re.DOTALL)
    return m.group(1).rstrip() if m else None


def convert_to_png(mermaid_code: str, output_path: Path) -> bool:
    """mermaid コードを PNG に変換する。成功時 True を返す。"""
    with tempfile.NamedTemporaryFile(
        mode="w", suffix=".mmd", encoding="utf-8", delete=False
    ) as f:
        f.write(mermaid_code)
        tmp_path = f.name

    try:
        result = subprocess.run(
            f'mmdc -i "{tmp_path}" -o "{output_path}" -e png -t neutral',
            capture_output=True,
            text=True,
            shell=True,
        )
        if result.returncode != 0:
            print(f"  [ERROR] mmdc: {result.stderr.strip()}", file=sys.stderr)
            return False
        return True
    finally:
        os.unlink(tmp_path)


def main():
    if len(sys.argv) < 2:
        print("使い方: python export_mermaid.py <mdファイル> [出力ディレクトリ]")
        sys.exit(1)

    md_path = Path(sys.argv[1]).resolve()
    if not md_path.exists():
        print(f"[ERROR] ファイルが見つかりません: {md_path}", file=sys.stderr)
        sys.exit(1)

    out_dir = Path(sys.argv[2]).resolve() if len(sys.argv) >= 3 else md_path.parent

    code = extract_first_mermaid_block(md_path)
    if not code:
        print(f"mermaid ブロックが見つかりませんでした: {md_path.name}")
        return

    screen_id = extract_screen_id(md_path)
    out_path = out_dir / f"{screen_id}_画面遷移.png"

    print(f"{md_path.name} -> {out_path.name} ... ", end="", flush=True)
    if convert_to_png(code, out_path):
        print("OK")
    else:
        print("FAILED")


if __name__ == "__main__":
    main()
