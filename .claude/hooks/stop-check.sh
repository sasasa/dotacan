#!/usr/bin/env bash
# Stop hook: Pint静的解析 + PHPUnit テスト実行
SRC_DIR="$(cd "$(dirname "$0")/../../src" && pwd)"

strip_ansi() { sed 's/\x1b\[[0-9;]*m//g'; }

cd "$SRC_DIR"

# --- Pint (静的解析) ---
pint_out=$(docker compose exec -T laravel.test php vendor/bin/pint --test 2>/dev/null || true)
violations=$(echo "$pint_out" | grep -cE "^  ⨯" || true)
if [ "$violations" -gt 0 ]; then
  pint_status="✗ ${violations}件のスタイル違反"
else
  pint_status="✓ スタイル問題なし"
fi
pint_summary=$(echo "$pint_out" | grep -E "(FAIL|OK|files)" | head -1 || echo "")

# --- PHPUnit (テスト) ---
phpunit_out=$(docker compose exec -T laravel.test php vendor/bin/phpunit --no-coverage 2>/dev/null || true)
phpunit_clean=$(echo "$phpunit_out" | strip_ansi)
phpunit_last=$(echo "$phpunit_clean" | grep -E "^(OK|ERRORS!|Tests:)" | tail -1 || echo "")
if echo "$phpunit_last" | grep -q "^OK"; then
  phpunit_status="✓ 全テスト合格"
else
  phpunit_status="✗ テスト失敗あり"
fi

msg="[Pint 静的解析] ${pint_status}
${pint_summary}

[PHPUnit テスト] ${phpunit_status}
${phpunit_last}
"

python3 -c "import sys,json; print(json.dumps({'systemMessage': sys.argv[1]}))" "$msg"
