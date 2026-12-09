#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
out=public/images/azzura-share-v1.jpg
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
font=/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf
bold=/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf
# Use the approved website photo and transparent brand logo.
convert public/images/hero-azzura.webp -auto-orient -resize '1200x630^' -gravity center -extent 1200x630 "$tmp/bg.png"
convert "$tmp/bg.png" -fill '#211b15' -colorize 45% "$tmp/dark.png"
convert -size 1200x630 xc:none -fill '#FAF4E6' -draw 'roundrectangle 60,46 460,267 18,18' -fill '#D4AF37' -draw 'rectangle 65,302 167,308' "$tmp/overlay.png"
convert "$tmp/dark.png" "$tmp/overlay.png" -gravity center -compose over -composite "$tmp/base.png"
convert public/images/azzura-logo-web.webp -trim +repage -resize '350x185' "$tmp/logo.png"
convert "$tmp/base.png" "$tmp/logo.png" -gravity northwest -geometry +85+64 -compose over -composite \
 -gravity northwest -font "$bold" -pointsize 41 -fill '#FFFFFF' -annotate +64+340 'Perjalanan Ibadah' \
 -font "$bold" -pointsize 49 -fill '#F3CB67' -annotate +64+399 'Lebih Bermakna.' \
 -font "$font" -pointsize 23 -fill '#FFFFFF' -annotate +66+492 'HAJI  |  UMRAH  |  WISATA RELIGI' \
 -strip -sampling-factor 4:2:0 -quality 86 "$out"
test "$(identify -format '%wx%h' "$out")" = 1200x630
