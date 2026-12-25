# Task 6: Pembayaran Sewa Bulanan & Manajemen Deposit

## Konteks & Tujuan
Membangun modul invoice pembayaran sewa bulanan terpadu (`monthly_payments`) yang menggabungkan sewa kamar, tagihan listrik, tagihan air, dan denda keterlambatan, serta modul pengelolaan uang jaminan/deposit (`deposits`) sesuai `PRD.md`.

---

## Ketentuan Kepatuhan Wajib (`rule.MD` & Konvensi Existing)
> **PERHATIAN WAJIB:** Seluruh pengerjaan pada task ini—mulai dari struktur menu sidebar, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**WAJIB mematuhi `rule.MD`** serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` **tanpa membuat pola baru**.
> - Gunakan `#[Fillable([...])]` dan `casts()` pada Model.
> - Gunakan Resource Controller dengan Route Model Binding, validasi Bahasa Indonesia, serta `try-catch` dengan `report($e)`.
> - Upload bukti pembayaran/pengembalian wajib aman ke `Storage::disk('public')` dan dibersihkan saat gagal/update/delete.
> - Gunakan `<x-app>`, 2 blok `.dash-card`, `.datatable`, `.dash-form`, serta `#detailModal` dan `#deleteModal`.

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model (`monthly_payments` dan `deposits`)
- Buat migration `create_monthly_payments_table`:
  - Kolom: `id`, `rental_contract_id` (`foreignId` ke `rental_contracts`), `electricity_bill_id` (nullable `foreignId` ke `electricity_bills`), `water_bill_id` (nullable `foreignId` ke `water_bills`), `verified_by` (nullable `foreignId` ke `users`), `invoice_number` (unique), `billing_month`, `billing_year`, `due_date`, `room_rent_amount`, `electricity_amount`, `water_amount`, `late_fee`, `total_amount`, `payment_method` (nullable), `payment_proof` (nullable), `paid_at` (nullable timestamp), `verified_at` (nullable timestamp), `rejection_note` (nullable text), `status` (`enum('Belum Dibayar', 'Menunggu Verifikasi', 'Lunas', 'Ditolak', 'Terlambat')`), `timestamps()`.
- Buat migration `create_deposits_table`:
  - Kolom: `id`, `rental_contract_id` (`foreignId` unique ke `rental_contracts`), `processed_by` (nullable `foreignId` ke `users`), `amount`, `paid_at` (date), `deducted_amount` (default 0), `refunded_amount` (default 0), `deduction_reason` (nullable text), `refunded_at` (nullable date), `refund_proof` (nullable), `status` (`enum('Ditahan', 'Dikembalikan Penuh', 'Dikembalikan Sebagian', 'Hangus')`), `timestamps()`.
- Buat Model `app/Models/MonthlyPayment.php` dan `app/Models/Deposit.php`.

### 2. Routing, Middleware & Controller
- Daftarkan `Route::resource('/monthly-payment', MonthlyPaymentController::class)` + route upload bukti bayar (`POST /monthly-payment/{monthly_payment}/upload-proof`) dan verifikasi (`POST /monthly-payment/{monthly_payment}/verify`).
- Daftarkan `Route::resource('/deposit', DepositController::class)`.
- Implementasikan `MonthlyPaymentController`:
  - Otomatis menarik nominal `agreed_monthly_rent` dari `rental_contracts`, serta `total_amount` dari `electricity_bills` dan `water_bills` pada periode yang sama.
  - `penyewa` dapat melihat tagihan miliknya dan mengunggah `payment_proof` (status berubah menjadi `Menunggu Verifikasi`).
  - `pemilik_kos` & `pengelola` dapat memverifikasi (`Lunas` / `Ditolak`). Saat `Lunas`, perbarui status `electricity_bills` dan `water_bills` terkait menjadi `Terbayar` di dalam `DB::transaction`.
- Implementasikan `DepositController`:
  - Validasi `deducted_amount <= amount` dan hitung `refunded_amount = amount - deducted_amount` saat pemrosesan pengembalian deposit.

### 3. View & Navigasi Sidebar
- Buat `resources/views/monthly_payment/{index,create,edit,show}.blade.php` dan `resources/views/deposit/{index,create,edit,show}.blade.php`.
- Tambahkan menu **Pembayaran Bulanan** dan **Manajemen Deposit** di `resources/views/layouts/app.blade.php`.

### 4. Data Dummy (Seeder)
- Buat `MonthlyPaymentSeeder.php` (variasi status `Lunas`, `Menunggu Verifikasi`, `Belum Dibayar`, `Terlambat` untuk beberapa bulan) dan `DepositSeeder.php` (deposit `Ditahan` untuk kontrak aktif dan `Dikembalikan Sebagian`/`Penuh` untuk kontrak selesai).
- Daftarkan di `DatabaseSeeder.php`.

---

## Kriteria Selesai (Definition of Done)
- [ ] Tabel `monthly_payments` dan `deposits` termigrasi dan terisi data dummy melalui Seeder.
- [ ] Alur upload bukti bayar oleh `penyewa` dan verifikasi oleh `pemilik_kos`/`pengelola` berfungsi penuh.
- [ ] Verifikasi `Lunas` otomatis menyinkronkan status tagihan listrik & air terkait menjadi `Terbayar`.
- [ ] Perhitungan potongan dan pengembalian deposit tervalidasi dengan benar.
- [ ] Lolos `php -l` dan `php artisan view:cache`.
