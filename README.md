# Bank Sampah Digital

MVP aplikasi **bank sampah digital** untuk **SDG 12 – Responsible Consumption and Production**.
Warga menyetor sampah anorganik yang sudah dipilah, petugas menimbang dan mencatat, sistem menghitung
**poin** otomatis, lalu poin ditukar dengan **sembako** (kebutuhan pokok).

Dibangun dengan **Laravel 12**, **PHP 8.2+**, dan **Composer** (termasuk satu paket buatan sendiri).

## Business value

| Masalah | Solusi aplikasi |
|---|---|
| Rantai distribusi sampah panjang, margin warga kecil | Sampah dipilah per kategori dan dihargai transparan (poin/kg) |
| Harga jual ke pengepul rendah bila sampah tercampur | Sampah terpilah dikumpulkan dan dijual kolektif; estimasi nilai jual dicatat per setoran |
| Ekonomi mikro lokal tidak bergerak | Poin dibelanjakan ke sembako yang disediakan bank sampah |
| Pencatatan manual rawan salah | Transaksi atomik, saldo poin berbasis buku besar (audit trail), struk PDF |

## Fitur per peran

| Peran | Kemampuan |
|---|---|
| **Nasabah** | Daftar mandiri, lihat saldo & level, riwayat setoran, unduh struk PDF, tukar poin di katalog, batalkan penukaran yang belum diambil |
| **Petugas** | Catat setoran (form dinamis + estimasi poin langsung), daftarkan nasabah baru, serahkan sembako, kelola penukaran |
| **Admin** | Semua kemampuan petugas + kelola kategori sampah, katalog sembako, akun petugas, laporan (per kategori, nasabah teraktif, ekspor CSV), pembatalan setoran |

Aturan poin:

```
poin = floor( berat_gram × poin_per_kg × pengali_level% / 100.000 )
Level : Bronze (0 kg, 100%)  ->  Silver (≥ 50 kg, 110%)  ->  Gold (≥ 200 kg, 125%)
```

Perhitungan memakai bilangan bulat (gram), bukan float, agar tidak ada selisih pembulatan.
Pengaturan level ada di `packages/bank-sampah/poin/config/poin.php`.

---

## 1. Composer: cara kerjanya di proyek ini

Composer adalah *dependency manager* PHP. Semua pustaka (termasuk Laravel itu sendiri) dideklarasikan di
`composer.json`, diunduh ke folder `vendor/`, dan versi pastinya dikunci di `composer.lock`.

### Bagian-bagian `composer.json`

| Bagian | Isi di proyek ini | Fungsi |
|---|---|---|
| `require` | `laravel/framework ^12.0`, `barryvdh/laravel-dompdf`, `laravel-lang/common`, `bank-sampah/poin @dev` | Dependensi yang dibutuhkan saat aplikasi berjalan |
| `require-dev` | `phpunit/phpunit`, `laravel/pint`, `mockery`, `collision`, `pail`, `faker` | Hanya untuk pengembangan/test (tidak ikut `composer install --no-dev`) |
| `repositories` | `{"type":"path","url":"packages/*"}` | Memberi tahu Composer bahwa ada paket lokal di folder `packages/` (di-*symlink*, bukan diunduh) |
| `autoload.psr-4` | `App\\ -> app/`, `Database\\Seeders\\ -> database/seeders/` | Pemuatan class otomatis sesuai nama namespace |
| `autoload.files` | `app/Support/helpers.php` | Memuat fungsi global `fmt_rupiah()`, `fmt_kg()`, `fmt_poin()` di setiap request |
| `scripts` | `setup`, `dev`, `test`, `lint`, `check` | Pintasan perintah: `composer test`, `composer lint` dst. |

### Paket yang dipakai dan alasannya

| Paket | Dipakai di | Alasan |
|---|---|---|
| `laravel/framework` | seluruh aplikasi | Framework utama (routing, Eloquent, Blade, validasi, auth) |
| `barryvdh/laravel-dompdf` | `DepositController@receipt`, `deposits/receipt.blade.php` | Membuat struk setoran PDF |
| `laravel-lang/common` | terjemahan validasi & pesan | Pesan error berbahasa Indonesia (`php artisan lang:add id`) |
| `bank-sampah/poin` *(lokal)* | `DepositService`, `User::tier()` | Perhitungan poin & level; contoh membuat paket Composer sendiri |

### Paket lokal `bank-sampah/poin`

Berada di `packages/bank-sampah/poin/` dengan `composer.json` sendiri. Hal yang didemonstrasikan:

1. **Path repository** – `"repositories": [{"type":"path","url":"packages/*"}]` dan `"bank-sampah/poin": "@dev"`.
2. **PSR-4 autoload** – namespace `BankSampah\Poin\` -> `src/`.
3. **Package auto-discovery** – `extra.laravel.providers` mendaftarkan `PoinServiceProvider` otomatis; tidak perlu mengubah `config/app.php`.
4. **Service container** – `PoinCalculator` didaftarkan sebagai *singleton*, lalu di-*inject* lewat constructor ke `DepositService`.
5. **Config yang bisa dipublish** – `php artisan vendor:publish --tag=poin-config` menyalin `config/poin.php` agar level bisa diubah tanpa menyentuh paket.
6. **Terpisah dari logika bisnis** – kelas `PoinCalculator` murni PHP (mudah di-unit-test tanpa database).

### Perintah Composer yang sering dipakai

| Perintah | Kegunaan |
|---|---|
| `composer install` | Memasang dependensi persis sesuai `composer.lock` (dipakai anggota tim & server) |
| `composer update` | Memperbarui dependensi sesuai batas versi di `composer.json`, lalu menulis ulang `composer.lock` |
| `composer require vendor/paket` | Menambah dependensi baru |
| `composer require --dev vendor/paket` | Menambah dependensi khusus pengembangan |
| `composer remove vendor/paket` | Menghapus dependensi |
| `composer dump-autoload` | Membangun ulang peta autoload (wajib setelah mengubah `autoload.files` atau menambah class di luar konvensi PSR-4) |
| `composer show` / `composer show -t` | Daftar paket terpasang / pohon dependensi |
| `composer why vendor/paket` | Mengapa sebuah paket terpasang |
| `composer outdated` | Paket yang punya versi lebih baru |
| `composer validate` | Memeriksa kebenaran `composer.json` |
| `composer test` / `lint` / `lint:fix` / `check` | Script buatan sendiri (lihat bagian `scripts`) |

Aturan tim: **commit `composer.json` dan `composer.lock`**, jangan commit folder `vendor/`.

Arti batas versi: `^12.0` = boleh naik ke 12.x tetapi tidak ke 13.0; `@dev` = boleh memakai versi dev (untuk paket lokal).

---

## 2. Instalasi

### Prasyarat
- PHP **8.2+** dengan ekstensi `mbstring`, `xml`, `curl`, `zip`, `fileinfo`, `gd`, dan `pdo_sqlite` (atau `pdo_mysql`)
- **Composer 2**
- Git

Pengguna Windows bisa memakai Laragon (sudah membawa PHP, Composer, MySQL).

### A. Cara cepat (disarankan)

Repositori ini berisi **kode aplikasi**. Kerangka Laravel dibuat oleh Composer lalu digabung otomatis:

```bash
git clone <url-repo-anda> bank-sampah-digital-src
cd bank-sampah-digital-src

bash scripts/setup.sh ../bank-sampah-digital     # Linux / macOS / Git Bash / WSL
# Windows PowerShell:
# powershell -ExecutionPolicy Bypass -File scripts\setup.ps1 -Target ..\bank-sampah-digital

cd ../bank-sampah-digital
php artisan serve
```

Buka <http://localhost:8000>.

> Setelah proyek jadi, **folder hasil itulah yang di-push** sebagai repositori final
> (berisi seluruh kode Laravel). Script `setup` hanya dipakai sekali untuk menyusunnya.

### B. Cara manual

```bash
composer create-project laravel/laravel:^12.0 bank-sampah-digital
# salin SEMUA isi repo ini ke dalam folder tersebut (timpa file yang sama), kecuali scripts/ dan .git/
cd bank-sampah-digital
rm -f composer.lock tests/Feature/ExampleTest.php tests/Unit/ExampleTest.php

composer update                       # memasang dependensi + menautkan paket lokal
cp .env.example .env
touch database/database.sqlite        # (Windows: type nul > database\database.sqlite)
php artisan key:generate
php artisan lang:add id               # terjemahan Indonesia
php artisan migrate:fresh --seed
php artisan serve
```

### Memakai MySQL
Buat database `bank_sampah_digital`, lalu di `.env` ubah `DB_CONNECTION=mysql` dan isi `DB_*`. Jalankan `php artisan migrate:fresh --seed`.

### Akun demo (setelah seeding)

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | `admin@banksampah.test` | `password` |
| Petugas | `petugas@banksampah.test` | `password` |
| Nasabah | `nasabah1@banksampah.test` (juga `nasabah2`, `nasabah3`) | `password` |

---

## 3. Struktur database (ERD)

```mermaid
erDiagram
    users ||--o{ deposits : "nasabah (user_id)"
    users ||--o{ deposits : "petugas (officer_id)"
    deposits ||--|{ deposit_items : "rincian"
    waste_categories ||--o{ deposit_items : "jenis sampah"
    users ||--o{ redemptions : "menukar"
    reward_items ||--o{ redemptions : "barang"
    users ||--o{ point_ledgers : "mutasi poin"

    users {
        bigint id PK
        string name
        string email UK
        string role "admin|petugas|nasabah"
        bigint points_balance "cache saldo"
        bigint lifetime_weight_grams "penentu level"
    }
    waste_categories {
        bigint id PK
        string name UK
        int points_per_kg
        int price_per_kg
        bool is_active
    }
    deposits {
        bigint id PK
        string code UK "STR-YYYYMMDD-00001"
        bigint user_id FK
        bigint officer_id FK
        int total_weight_grams
        int total_points
        string status "completed|void"
        timestamp deposited_at
    }
    deposit_items {
        bigint id PK
        bigint deposit_id FK
        bigint waste_category_id FK
        int weight_grams
        int points_per_kg "snapshot"
        int multiplier_percent "snapshot"
        int points
    }
    reward_items {
        bigint id PK
        string name
        int points_cost
        int stock
        bool is_active
    }
    redemptions {
        bigint id PK
        string code UK "TKR-YYYYMMDD-00001"
        bigint user_id FK
        bigint reward_item_id FK
        int quantity
        int points_spent
        string status "pending|completed|cancelled"
    }
    point_ledgers {
        bigint id PK
        bigint user_id FK
        string type "earn|redeem|refund|reversal"
        int points "+/-"
        bigint balance_after
        morphs reference "Deposit / Redemption"
    }
```

### Pembagian tabel untuk 4 anggota

Sesuai contoh pembagian pada soal, setiap anggota memegang satu tabel inti beserta model, controller, view, dan test-nya.
Tabel pendukung (`users`, `deposit_items`, `point_ledgers`) dikerjakan bersama di tahap awal.

| Anggota | Tabel utama | Model | Controller / Service | View | Test |
|---|---|---|---|---|---|
| 1 | `waste_categories` (Kategori Sampah) | `WasteCategory` | `Admin\WasteCategoryController` | `admin/categories/*` | bagian `DepositTest` (kategori nonaktif) |
| 2 | `deposits` (+ `deposit_items`) (Transaksi Setoran) | `Deposit`, `DepositItem` | `DepositController`, `DepositService`, `StoreDepositRequest` | `deposits/*` | `DepositTest` |
| 3 | `reward_items` (Katalog Sembako) | `RewardItem` | `Admin\RewardItemController`, `CatalogController` | `admin/rewards/*`, `catalog/*` | bagian `RedemptionTest` (stok) |
| 4 | `redemptions` (Penukaran Poin) | `Redemption` | `RedemptionController`, `RedemptionService`, `RedemptionPolicy` | `redemptions/*` | `RedemptionTest` |
| Bersama | `users`, `point_ledgers` | `User`, `PointLedger` | `Auth\*`, `PointService`, `DashboardController`, `EnsureRole` | `auth/*`, `dashboard/*`, layout | `AuthAndAccessTest`, `PoinCalculatorTest` |

Saran alur Git: cabang `main` dilindungi; tiap anggota bekerja di `feat/<nama-tabel>` dan membuka Pull Request.
Format commit: `feat(deposits): hitung poin dengan pengali level`, `fix(redemptions): kembalikan stok saat batal`.

---

## 4. Arsitektur singkat

```
Request -> Route -> Middleware (auth, EnsureRole) -> Controller
                                                       |-- FormRequest   (validasi)
                                                       |-- Policy / Gate (otorisasi per data)
                                                       `-- Service       (logika bisnis, DB::transaction)
                                                              `-- PointService -> users + point_ledgers
                                                              `-- PoinCalculator (paket bank-sampah/poin)
```

Keputusan desain penting:

- **Service layer** – controller tipis; aturan bisnis ada di `DepositService`, `RedemptionService`, `PointService`.
- **Transaksi atomik** – setoran, penukaran, dan pembatalan dibungkus `DB::transaction` + `lockForUpdate()` untuk mencegah saldo/stok salah akibat request bersamaan. Jika poin tidak cukup, seluruh langkah di-*rollback*.
- **Buku besar poin** – `users.points_balance` hanya cache; setiap perubahan tercatat di `point_ledgers` beserta `balance_after`.
- **Snapshot harga** – `deposit_items` menyimpan poin/kg dan pengali saat transaksi, sehingga mengubah harga kategori tidak mengubah riwayat.
- **Tidak ada hapus paksa data bersejarah** – kategori/barang yang sudah dipakai transaksi hanya bisa dinonaktifkan.
- **Role** disimpan di kolom `users.role` (enum PHP `App\Enums\Role`), dijaga middleware `EnsureRole`; akses ke data milik orang lain dijaga policy.

## 5. Daftar rute

| Method | URL | Nama | Akses |
|---|---|---|---|
| GET/POST | `/masuk`, `/daftar` | `login`, `register` | tamu |
| POST | `/keluar` | `logout` | login |
| GET | `/dashboard` | `dashboard` | login (tampilan sesuai peran) |
| GET | `/setoran` · `/setoran/{id}` · `/setoran/{id}/struk` | `deposits.index/show/receipt` | login (nasabah hanya miliknya) |
| GET/POST | `/setoran/buat` · `/setoran` | `deposits.create/store` | petugas, admin |
| GET | `/katalog` | `catalog.index` | nasabah |
| POST | `/penukaran` | `redemptions.store` | nasabah |
| GET | `/penukaran` | `redemptions.index` | login |
| PATCH | `/penukaran/{id}/selesai` | `redemptions.complete` | petugas, admin |
| PATCH | `/penukaran/{id}/batal` | `redemptions.cancel` | pemilik / staf (policy) |
| GET/POST | `/pengguna` · `/pengguna/buat` | `users.*` | petugas (nasabah saja), admin |
| resource | `/admin/categories`, `/admin/rewards` | `admin.categories.*`, `admin.rewards.*` | admin |
| GET | `/admin/laporan` · `/admin/laporan/ekspor` | `admin.reports.*` | admin |
| PATCH | `/admin/setoran/{id}/batalkan` | `admin.deposits.void` | admin |

Lihat semuanya dengan `php artisan route:list`.

## 6. Testing

```bash
composer test            # = php artisan test
composer lint            # cek gaya kode (Laravel Pint)
composer check           # lint + test
```

Cakupan test:

- `PoinCalculatorTest` (unit) – level, batas level, pembulatan, input negatif
- `DepositTest` – setoran menambah poin, bonus level Silver, validasi, kategori nonaktif, pembatalan oleh admin, pembatalan diblokir bila poin terpakai, struk PDF
- `RedemptionTest` – tukar poin, poin kurang, stok kurang (rollback), serahkan, batal (refund + stok kembali), hak akses
- `AuthAndAccessTest` – registrasi selalu nasabah (kebal *mass assignment*), akses per peran, nasabah tak bisa melihat setoran orang lain

GitHub Actions (`.github/workflows/tests.yml`) menjalankan tes pada setiap push dan pull request.

## 7. Keamanan yang diterapkan

CSRF pada semua form, kata sandi di-hash (`hashed` cast), `session()->regenerate()` setelah login, *rate limit* login
(`throttle:10,1`), validasi via Form Request, otorisasi berlapis (middleware + policy), kolom saldo tidak *mass-assignable*,
kueri berparameter (Eloquent), dan output Blade selalu di-escape.

## 8. Catatan & pengembangan lanjutan

- Tailwind dan Alpine.js dimuat lewat CDN agar MVP tidak butuh `npm`. Untuk produksi, pindahkan ke Vite (`npm run build`).
- Pilihan nasabah di form setoran memakai `<select>`; untuk ribuan nasabah ganti dengan pencarian AJAX.
- Ide lanjutan: notifikasi WhatsApp saat poin masuk, QR code nasabah, penjualan kolektif ke pengepul dengan pembagian hasil, API + aplikasi mobile.

## 9. Checklist deliverables

- [ ] Repositori GitHub final berisi seluruh kode Laravel + README ini
- [ ] `composer.json` & `composer.lock` ter-commit, `vendor/` dan `.env` tidak
- [ ] `php artisan migrate:fresh --seed` berjalan tanpa error
- [ ] `composer test` hijau
- [ ] Tangkapan layar tiap peran (admin, petugas, nasabah) dan alur setoran -> poin -> penukaran
- [ ] Pembagian tabel/tugas anggota tercantum (bagian 3) dan terlihat di riwayat commit

## Lisensi
MIT
