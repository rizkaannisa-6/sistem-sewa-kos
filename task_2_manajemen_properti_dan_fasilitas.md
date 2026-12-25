# Task 2: Manajemen Properti Kos & Master Fasilitas

## Konteks & Tujuan
Membangun modul pengelolaan master data properti kos (`properties`) dan master fasilitas (`facilities`) sesuai `PRD.md` agar **Pemilik Kos** dapat mendaftarkan lokasi/gedung kos, menetapkan pengelola serta tarif dasar listrik/air, dan mengelola daftar fasilitas kos.

---

## Ketentuan Kepatuhan Wajib (`rule.MD` & Konvensi Existing)
> **PERHATIAN WAJIB:** Seluruh pengerjaan pada task ini—mulai dari struktur menu sidebar, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**WAJIB mematuhi `rule.MD`** serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` **tanpa membuat pola baru**.
> - Gunakan `#[Fillable([...])]` dan `casts()` pada Model.
> - Gunakan Resource Controller dengan Route Model Binding, validasi Bahasa Indonesia, serta `try-catch` dengan `report($e)`.
> - Gunakan `<x-app>`, 2 blok `.dash-card`, `.datatable`, `.dash-form` (Parsley.js + Select2), serta modal global `#detailModal` dan `#deleteModal`.

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model (`properties` dan `facilities`)
- Buat migration `create_properties_table`:
  - Kolom: `id`, `owner_id` (`foreignId` ke `users`), `manager_id` (nullable `foreignId` ke `users`), `code` (unique), `name`, `address`, `city`, `description` (nullable), `default_electricity_rate` (decimal), `default_water_rate` (decimal), `is_active` (boolean, default `true`), `timestamps()`.
- Buat migration `create_facilities_table`:
  - Kolom: `id`, `name`, `icon` (nullable string, class Font Awesome), `category` (`enum('Kamar', 'Umum')`), `description` (nullable), `timestamps()`.
- Buat Model `app/Models/Property.php` dan `app/Models/Facility.php` dengan `#[Fillable]`, `casts()`, serta relasi `owner()`, `manager()` ke `User`.

### 2. Routing, Middleware & Controller
- Daftarkan `Route::resource('/property', PropertyController::class)` dan `Route::resource('/facility', FacilityController::class)` di `routes/web.php` dalam grup `auth`:
  - `pemilik_kos` memiliki akses penuh (CRUD) pada `property` dan `facility`.
  - `pengelola` dapat melihat (`index`, `show`) properti yang dikelolanya dan melihat daftar fasilitas.
- Implementasikan `PropertyController` dan `FacilityController` mengikuti pola `UserController` di `rule.MD`.

### 3. View & Navigasi Sidebar
- Buat `resources/views/property/{index,create,edit,show}.blade.php` dan `resources/views/facility/{index,create,edit,show}.blade.php` sesuai standar `rule.MD`.
- Tambahkan menu **Properti Kos** dan **Fasilitas** pada `resources/views/layouts/app.blade.php` dengan pengecekan role `pemilik_kos` / `pengelola`.

### 4. Data Dummy (Seeder)
- Buat `PropertySeeder.php` (minimal 2 properti kos dengan tarif dasar listrik & air realistis yang terhubung ke `pemilik_kos` dan `pengelola`) dan `FacilitySeeder.php` (minimal 8 fasilitas seperti AC, Wi-Fi, Kamar Mandi Dalam, Kasur, Lemari, Meja Belajar, Parkir Motor, Dapur Bersama).
- Daftarkan di `DatabaseSeeder.php`.

---

## Kriteria Selesai (Definition of Done)
- [ ] Tabel `properties` dan `facilities` termigrasi dan terisi data dummy melalui Seeder.
- [ ] CRUD Properti Kos dan Master Fasilitas berfungsi penuh sesuai RBAC pada `PRD.md`.
- [ ] Seluruh view dan controller mematuhi `rule.MD` serta lolos `php -l` dan `php artisan view:cache`.
