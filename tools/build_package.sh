#!/usr/bin/env bash
# Build the production package for InfinityFree.
# Excludes local-only files; keeps vendor, public assets and the catalogue data.
set -euo pipefail
cd "$(dirname "$0")/.."

OUT=dist/app.zip
mkdir -p dist
rm -f "$OUT"

zip -qr "$OUT" . \
  -x '.git/*' '.env' 'database/database.sqlite' 'dist/*' 'node_modules/*' \
     'storage/logs/*' 'storage/framework/cache/*' 'storage/framework/views/*' \
     'storage/framework/sessions/*' 'tools/*' 'tests/*' 'phpunit.xml' \
     '*.zip' '.idea/*' '.vscode/*'

ls -lh "$OUT"
