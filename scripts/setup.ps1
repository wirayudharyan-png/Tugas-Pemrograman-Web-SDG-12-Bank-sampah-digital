# Versi Windows (PowerShell) dari scripts/setup.sh
# Pemakaian:  powershell -ExecutionPolicy Bypass -File scripts\setup.ps1 [-Target nama-folder]
param([string]$Target = "bank-sampah-digital-app")
$ErrorActionPreference = "Stop"
$Src = (Resolve-Path (Join-Path $PSScriptRoot "..")).Path

Write-Host "==> [1/6] Membuat kerangka Laravel 12 di .\$Target"
composer create-project laravel/laravel:^12.0 $Target --no-interaction

Write-Host "==> [2/6] Menyalin kode aplikasi"
Get-ChildItem -Path $Src -Force | Where-Object { $_.Name -notin @("scripts", ".git", "vendor", (Split-Path $Target -Leaf)) } |
    ForEach-Object { Copy-Item $_.FullName -Destination $Target -Recurse -Force }
Remove-Item "$Target\composer.lock" -ErrorAction SilentlyContinue
# ExampleTest bawaan mengharapkan "/" bernilai 200; di aplikasi ini "/" mengalihkan ke login.
Remove-Item "$Target\tests\Feature\ExampleTest.php", "$Target\tests\Unit\ExampleTest.php" -ErrorAction SilentlyContinue

Set-Location $Target

Write-Host "==> [3/6] Instal dependensi Composer"
composer update --no-interaction

Write-Host "==> [4/6] Menyiapkan .env dan database SQLite"
Copy-Item .env.example .env -Force
New-Item -ItemType File -Path database\database.sqlite -Force | Out-Null
php artisan key:generate --ansi

Write-Host "==> [5/6] Terjemahan bahasa Indonesia"
php artisan lang:add id

Write-Host "==> [6/6] Migrasi + data demo"
php artisan migrate:fresh --seed --force

Write-Host "`nSelesai. Jalankan:  cd $Target ; php artisan serve"
