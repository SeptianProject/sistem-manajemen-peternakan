#!/usr/bin/env bash
set -uo pipefail

echo "[start] Menjalankan migrasi database..."
if ! php artisan migrate --force --no-interaction; then
  echo "[start] WARN: migrasi gagal — cek detail error DB di log ini." >&2
fi

PORT="${PORT:-8080}"
echo "[start] Menjalankan server PHP di 0.0.0.0:${PORT}..."
exec php -S "0.0.0.0:${PORT}" -t public