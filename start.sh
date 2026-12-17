#!/usr/bin/env bash
set -uo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "${SCRIPT_DIR}"

echo "[start] Menjalankan migrasi database..."
if ! php artisan migrate --force --no-interaction; then
  echo "[start] WARN: migrasi gagal — cek detail error DB di Logs." >&2
else
  echo "[start] Memeriksa akun superadmin..."
  SEED_CHECK="$(php <<'PHP' 2>&1
<?php
try {
    require 'vendor/autoload.php';
    $app = require 'bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo Illuminate\Support\Facades\DB::table('users')
        ->where('username', 'superadmin')
        ->exists() ? 'SEEDED_OK' : 'NEED_SEED';
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}
PHP
)"
  CHECK_STATUS=$?

  if [[ ${CHECK_STATUS} -ne 0 ]]; then
    echo "[start] WARN: gagal mengecek status seeder: ${SEED_CHECK}" >&2
  elif [[ "${SEED_CHECK}" == *"NEED_SEED"* ]]; then
    echo "[start] Akun superadmin belum ada, menjalankan db:seed..."
    if ! php artisan db:seed --force --no-interaction; then
      echo "[start] WARN: seeding gagal — cek detail error di Logs." >&2
    fi
  elif [[ "${SEED_CHECK}" == *"SEEDED_OK"* ]]; then
    echo "[start] Akun superadmin sudah ada, seeding dilewati."
  else
    echo "[start] WARN: output pengecekan tidak dikenali: ${SEED_CHECK}" >&2
  fi
fi

PORT="${PORT:-8080}"
echo "[start] Menjalankan server PHP di 0.0.0.0:${PORT}..."
exec php -S "0.0.0.0:${PORT}" -t public