#!/bin/sh
# ساخت بستهٔ قالب وردپرس استایلیست: stylist-wordpress.zip
# نیاز به Node 22 دارد (npm install یک‌بار اجرا شود).
set -eu

ROOT=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
cd "$ROOT"

OUT="${1:-$ROOT/.wpbuild}"
THEME="$OUT/stylist"

echo "→ آماده‌سازی پوشهٔ قالب"
rm -rf "$OUT"
mkdir -p "$THEME"
cp -R wordpress/theme/stylist/. "$THEME"/

echo "→ ساخت CSS با Tailwind"
npx tailwindcss -i src/index.css -o "$THEME/assets/css/app.css" \
	--content "wordpress/theme/stylist/**/*.php,wordpress/theme/stylist/assets/js/*.js" --minify

echo "→ افزودن تصاویر و فونت‌ها"
mkdir -p "$THEME/assets/images" "$THEME/assets/fonts"
cp -R public/images/. "$THEME/assets/images/"
cp node_modules/@fontsource-variable/vazirmatn/files/vazirmatn-*-wght-normal.woff2 "$THEME/assets/fonts/"

echo "→ بسته‌بندی"
if command -v zip >/dev/null 2>&1; then
	rm -f "$ROOT/stylist-wordpress.zip"
	(cd "$OUT" && zip -qr "$ROOT/stylist-wordpress.zip" stylist)
	echo "✔ آماده است: $ROOT/stylist-wordpress.zip"
else
	rm -f "$ROOT/stylist-wordpress.tar.gz"
	(cd "$OUT" && tar -czf "$ROOT/stylist-wordpress.tar.gz" stylist)
	echo "✔ zip نصب نیست؛ بسته در $ROOT/stylist-wordpress.tar.gz ساخته شد"
fi
