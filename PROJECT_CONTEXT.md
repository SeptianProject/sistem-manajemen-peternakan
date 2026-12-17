# Project Context: Sistem Manajemen Peternakan

Dokumen ini menjadi konteks awal bagi AI atau kontributor yang melanjutkan proyek. Baca juga [`AGENTS.md`](./AGENTS.md) sebelum mengubah kode. Informasi database dan seeder di bagian **Status pekerjaan saat ini** penting: jangan menganggap data contoh sudah berhasil ditambahkan ke database.

## Ringkasan proyek

Website ini adalah sistem manajemen peternakan komersial. Sistem mengelola peternakan dan operasional ternak, sekaligus menyediakan etalase publik untuk menjual produk hasil peternakan. Pembayaran saat ini hanya **simulasi lokal**, bukan pemrosesan uang sungguhan.

## Teknologi dan arsitektur

- Laravel 13.40.0; kebutuhan PHP pada `composer.json` adalah `^8.3`.
- Blade untuk halaman, Vite 8 dan Tailwind CSS 4 untuk toolchain frontend.
- MariaDB adalah driver database pada konfigurasi development yang terakhir diperiksa. Test memakai SQLite in-memory (`phpunit.xml`).
- Arsitektur aplikasi adalah **modular monolith**: satu aplikasi Laravel, satu deployment, dan satu database; kode dikelompokkan per domain di `app/Modules/`.
- Provider modul terdaftar di [`bootstrap/providers.php`](./bootstrap/providers.php). Setiap modul dapat mendaftarkan route dan binding melalui service provider.
- Modul utama:
  - `Auth`: login, registrasi pemilik, dan registrasi pengepul.
  - `Identity`: pengguna dan peternakan (`Client`).
  - `Livestock`: jenis ternak, ternak, dan kandang.
  - `Operations`: petugas, jabatan, rekam kesehatan, tindakan, jenis produksi, dan rekam produksi.
  - `Management`: tabel dan operasi CRUD bersama melalui `ResourceController`.
  - `Dashboard`: dashboard yang menyesuaikan role.
  - `Commerce`: produk, etalase, checkout, order, dan payment simulasi.

## Role dan menu

Data peternakan dibatasi menggunakan `client_id`; pemilik dan petugas semestinya hanya melihat data peternakannya sendiri.

| Role | Kebutuhan utama | Menu utama |
|---|---|---|
| `admin` | Mengelola peternakan dan pengguna lintas peternakan | Overview, Data Peternakan, Manajemen Pengguna, Laporan Sistem |
| `pemilik` | Mengelola ternak dan operasional peternakannya serta penjualan | Overview, Ternak, Kandang, Petugas, Produk Dijual, Pesanan Penjualan, Rekam Kesehatan, Catatan Produksi |
| `petugas` | Melihat/mencatat pekerjaan peternakan yang menjadi tenant-nya | Overview, Input Data Ternak, Rekam Kesehatan, Catatan Produksi |
| `pengepul` | Belanja dan melihat order miliknya | Overview, Etalase Produk, Pesanan Saya |
| Guest | Melihat katalog dan checkout tanpa akun | Etalase, keranjang, checkout, struk selama sesi masih berhak mengaksesnya |

Registrasi pengepul tersedia pada route bernama `register.aggregator` (URL `/register/pengepul`).

## Domain dan isolasi data

- `Client` merepresentasikan satu peternakan.
- `User` mempunyai role dan dapat memiliki `client_id`; akun pengepul tidak dimiliki suatu peternakan.
- Ternak memiliki jenis, kandang, kode, jenis kelamin, tanggal lahir, dan status.
- Rekam kesehatan menghubungkan ternak, petugas, tindakan, pemeriksaan, diagnosa, berat, dan suhu.
- Rekam produksi menghubungkan ternak, jenis produksi, kandang, tanggal, dan jumlah.
- Produk dimiliki satu peternakan serta mengacu ke jenis produksi.
- Satu order hanya berisi produk dari **satu peternakan**. Item order menyimpan snapshot nama, unit, harga, jumlah, dan subtotal.
- Saat mengubah controller/query, pertahankan pemeriksaan role dan pembatasan `client_id`. Untuk record tenant lain, perilaku yang dipakai umumnya 404 agar keberadaan record tidak terbuka.

## Etalase dan pembayaran

Implementasi berada di `app/Modules/Commerce/` dan view terkait di `resources/views/modules/commerce/`.

1. Pemilik membuat produk di route `owner.store.products.*`; produk harus aktif dan memiliki stok untuk muncul di `/store`.
2. Pengunjung menambahkan produk ke keranjang. Keranjang hanya boleh berisi produk dari satu peternakan.
3. Guest atau user `pengepul` dapat checkout. Informasi penerima, telepon, alamat distribusi, metode pembayaran, dan hasil simulasi divalidasi.
4. Metode demo: `bank_transfer`, `e_wallet`, dan `qris`.
5. Hasil `success` membuat payment `succeeded`, order `paid`, dan mengurangi stok. Hasil `failed` mencatat payment gagal dan order `payment_failed`, tanpa mengurangi stok.
6. Order memiliki payment reference `SIM-...` dan payment ditandai `simulated`. Implementasi gateway saat ini adalah `SimulatedPaymentGateway`; tidak mengirim permintaan ke bank atau penyedia pembayaran.
7. Pengepul yang login melihat order miliknya di `buyer.orders.*`; guest hanya dapat membuka struk melalui akses sesi yang diberikan setelah checkout.
8. Pemilik memproses order berhasil berurutan: `paid` → `processing` → `shipped` → `completed`.

## Panduan batasan produk saat ini

- Payment gateway masih simulasi; jangan menambahkan kredensial atau menyebutnya sebagai pembayaran sungguhan.
- Stok dikelola manual melalui data produk dan hanya dikurangi setelah simulasi sukses.
- Satu order berasal dari satu peternakan.
- Belum ada harga khusus untuk pengepul.
- Jangan memperlebar scope tanpa kebutuhan yang jelas; ikuti pola modul dan test yang sudah ada.
- Jangan menaruh password, token, `.env`, atau rahasia lain di dokumen, kode, log, maupun test.

## Status pekerjaan saat ini

Perubahan seeder berikut masih **belum diverifikasi oleh test dan belum dijalankan ke database**:

- [`database/seeders/DatabaseSeeder.php`](./database/seeders/DatabaseSeeder.php) sedang diarahkan untuk membuat akun demo `superadmin`, `pemilikdemo`, `petugasdemo`, dan `pengepuldemo`, serta peternakan kanonis `Peternakan Demo`. Kata sandi acak dibuat untuk akun baru dan ditampilkan saat pertama kali dibuat; kata sandi akun yang sudah ada tidak seharusnya diubah.
- [`database/seeders/DashboardDemoSeeder.php`](./database/seeders/DashboardDemoSeeder.php) menghubungkan contoh ternak/operasional ke peternakan kanonis agar data tenant pemilik dan petugas sesuai. Contoh kategori mencakup sapi perah, sapi potong, ayam petelur, dan ayam pedaging.
- [`database/seeders/CommerceDemoSeeder.php`](./database/seeders/CommerceDemoSeeder.php) masih scaffold Artisan kosong.
- [`tests/Feature/DemoDataSeederTest.php`](./tests/Feature/DemoDataSeederTest.php) masih test scaffold bawaan.
- `DatabaseSeeder` sudah memanggil `CommerceDemoSeeder`, tetapi karena isinya masih kosong, produk dan order contoh belum disediakan.
- Belum ada perintah `db:seed` yang dijalankan untuk perubahan ini. **Jangan jalankan seeder sebelum Commerce demo data dan test-nya selesai**, karena hasilnya belum mencakup etalase/order contoh yang diminta.
- Kedua file seeder yang sudah berubah pernah lolos `php -l` dan `git diff --check`; belum ada verifikasi test untuk perubahan seeder tersebut.
- Sebelum perubahan seeder terakhir, hasil suite yang tercatat adalah 33 test dan 146 assertion lulus. Hasil itu bukan verifikasi atas perubahan seeder terkini.

Langkah lanjutan yang disarankan:

1. Selesaikan `CommerceDemoSeeder` secara idempotent untuk produk aktif serta satu order/payment simulasi yang terhubung ke pengepul.
2. Pastikan menjalankan ulang seed tidak menggandakan order atau mengurangi stok berkali-kali.
3. Isi `DemoDataSeederTest` untuk role, isolasi tenant, menu/katalog/order, status payment, stok, dan idempotensi.
4. Jalankan test dan formatter; cek status migrasi terlebih dahulu.
5. Setelah test lulus, jalankan `php artisan db:seed --no-interaction` pada database development yang benar. Jangan gunakan `migrate:fresh`, truncate, atau hapus data pengguna.
6. Baru kemudian berikan kredensial yang memang ditampilkan saat akun demo baru dibuat dan pandu pengguna melakukan checkout sukses serta gagal.

## Perintah development dan verifikasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run dev
```

Test dan formatter:

```bash
php artisan test --compact
php vendor/bin/pint --dirty --format agent
```

Jika `npm run build` gagal karena permission executable pada filesystem yang di-mount, cara alternatif yang pernah berhasil di lingkungan development ini:

```bash
node node_modules/vite/bin/vite.js build
```

Test menggunakan SQLite in-memory berdasarkan `phpunit.xml`; jangan mengira test telah mengisi MariaDB development.

## Instruksi untuk AI berikutnya

Mulai dengan membaca dokumen ini dan `AGENTS.md`, lalu periksa `git status` serta kode terkini sebelum mengedit. Pertahankan perubahan yang sudah ada, jangan reset database atau menghapus data, jangan menganggap seeder/test scaffold sudah selesai, dan validasi perilaku dengan test yang relevan sebelum menyatakan tugas tuntas.
