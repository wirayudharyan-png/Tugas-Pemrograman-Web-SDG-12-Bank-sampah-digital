#!/usr/bin/env bash
# Membuat proyek Laravel lengkap dari berkas-berkas di repositori ini.
# Pemakaian:  bash scripts/setup.sh [nama-folder-tujuan]
# Prasyarat : PHP >= 8.2 (ext: mbstring, xml, curl, zip, sqlite3/pdo_mysql, gd/fileinfo) dan Composer 2.
set -euo pipefail

SRC="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
TARGET="${1:-bank-sampah-digital-app}"

echo "==> [1/6] Membuat kerangka Laravel 12 di ./$TARGET"
composer create-project laravel/laravel:^12.0 "$TARGET" --no-interaction

echo "==> [2/6] Menyalin kode aplikasi (menimpa file bawaan yang diganti)"
# tar + --exclude: aman walau folder tujuan berada di dalam folder sumber.
( cd "$SRC" && tar cf - --exclude=./scripts --exclude=./.git --exclude=./vendor \
      --exclude="./$(basename "$TARGET")" . ) | ( cd "$TARGET" && tar xf - )
rm -f "$TARGET/composer.lock"
# ExampleTest bawaan mengharapkan "/" bernilai 200; di aplikasi ini "/" mengalihkan ke login.
rm -f "$TARGET/tests/Feature/ExampleTest.php" "$TARGET/tests/Unit/ExampleTest.php"

cd "$TARGET"

echo "==> [3/6] Menginstal dependensi Composer (termasuk paket lokal packages/bank-sampah/poin)"
composer update --no-interaction

echo "==> [4/6] Menyiapkan .env, kunci aplikasi, dan database SQLite"
cp .env.example .env
touch database/database.sqlite
php artisan key:generate --ansi

echo "==> [5/6] Menambahkan terjemahan bahasa Indonesia (laravel-lang)"
php artisan lang:add id || echo "   (lewati: jalankan manual 'php artisan lang:add id')"

echo "==> [6/6] Migrasi database + data demo"
php artisan migrate:fresh --seed --force

echo
echo "Selesai. Jalankan:  cd $TARGET && php artisan serve"
echo "Buka http://localhost:8000  |  admin@banksampah.test / password"
