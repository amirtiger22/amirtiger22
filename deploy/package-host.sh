#!/bin/sh
# ساخت بستهٔ آمادهٔ آپلود روی هاست: stylist-host.zip
set -eu

ROOT=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
cd "$ROOT"

echo "→ نصب وابستگی‌ها"
npm ci --no-audit --no-fund

echo "→ ساخت نسخهٔ تولیدی"
npm run build

echo "→ آماده‌سازی بسته"
cp deploy/apache/.htaccess dist/.htaccess
rm -f stylist-host.zip
(cd dist && zip -qr ../stylist-host.zip .)

echo "✔ بسته آماده است: $ROOT/stylist-host.zip"
