# Task 5: Tagihan Listrik dan Air Otomatis

## Konteks & Tujuan
Membangun modul pencatatan meteran dan perhitungan otomatis tagihan listrik (`electricity_bills`) serta tagihan air (`water_bills`) per kontrak sewa aktif dan per periode bulan/tahun sesuai `PRD.md`.

---

## Ketentuan Kepatuhan Wajib (`rule.MD` & Konvensi Existing)
> **PERHATIAN WAJIB:** Seluruh pengerjaan pada task ini—mulai dari struktur menu sidebar, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**WAJIB mematuhi `rule.MD`** serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` **tanpa membuat pola baru**.
> - Gunakan `#[Fillable([...])]` dan `casts()` pada Model.
> - Gunakan Resource Controller dengan Route Model Binding, validasi Bahasa Indonesia, serta `try-catch` dengan `report($e)`.
> - Gunakan `<x-app>`, 2 blok `.dash-card`, `.datatable`, `.dash-form`, serta modal global `#detailModal` dan `#deleteModal`.

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model (`electricity_bills` dan `water_bills`)
- Buat migration `create_electricity_bills_table`:
  - Kolom: `id`, `rental_contract_id` (`foreignId` ke `rental_contracts` cascadeOnDelete), `recorded_by` (`foreignId` ke `users`), `billing_month` (tinyInteger), `billing_year` (smallInteger), `meter_start` (decimal), `meter_end` (decimal), `usage_kwh` (decimal), `rate_per_kwh` (decimal), `admin_fee` (decimal, default 0), `total_amount` (decimal), `recorded_at` (timestamp), `status` (`enum('Belum Dibayar', 'Terbayar')`, default `Belum Dibayar`), `timestamps()`.
  - Unique index pada `(rental_contract_id, billing_month, billing_year)`.
- Buat migration `create_water_bills_table`:
  - Struktur identik dengan penyesuaian kolom `usage_m3` dan `rate_per_m3`.
- Buat Model `app/Models/ElectricityBill.php` dan `app/Models/WaterBill.php` dengan `#[Fillable]`, `casts()`, dan relasi ke `RentalContract` serta `User`.

### 2. Routing, Middleware & Controller
- Daftarkan `Route::resource('/electricity-bill', ElectricityBillController::class)` dan `Route::resource('/water-bill', WaterBillController::class)` di `routes/web.php`.
  - `pemilik_kos` & `pengelola` dapat mencatat, mengubah, dan melihat tagihan (terbatas properti kelolaan untuk `pengelola`).
  - `penyewa` hanya dapat melihat (`index`, `show`) tagihan milik kontraknya sendiri.
- Implementasikan kalkulasi otomatis di `store` & `update`:
  - Validasi `meter_end >= meter_start` (`gte:meter_start`) dan periode `(rental_contract_id, billing_month, billing_year)` tidak duplikat.
  - Hitung `usage = meter_end - meter_start` dan `total_amount = (usage * rate) + admin_fee` di sisi server (serta pratinjau kalkulasi di sisi form).
  - Ambil nilai default `rate_per_kwh` / `rate_per_m3` dari `properties` dan `meter_start` dari `meter_end` periode sebelumnya bila tersedia.

### 3. View & Navigasi Sidebar
- Buat `resources/views/electricity_bill/{index,create,edit,show}.blade.php` dan `resources/views/water_bill/{index,create,edit,show}.blade.php`.
- Tambahkan menu **Tagihan Listrik** dan **Tagihan Air** di `resources/views/layouts/app.blade.php`.

### 4. Data Dummy (Seeder)
- Buat `ElectricityBillSeeder.php` dan `WaterBillSeeder.php` untuk beberapa bulan terakhir pada kontrak aktif agar siap digunakan pada invoice bulanan dan visualisasi grafik.
- Daftarkan di `DatabaseSeeder.php`.

---

## Kriteria Selesai (Definition of Done)
- [ ] Tabel `electricity_bills` dan `water_bills` termigrasi dan terisi data dummy melalui Seeder.
- [ ] Kalkulasi pemakaian dan total tagihan berjalan otomatis di server serta divalidasi (`meter_end >= meter_start`).
- [ ] `penyewa` hanya melihat tagihan kontraknya sendiri.
- [ ] Lolos `php -l` dan `php artisan view:cache`.
