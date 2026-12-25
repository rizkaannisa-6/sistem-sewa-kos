# Task 4: Manajemen Data Penyewa & Kontrak Sewa Digital

## Konteks & Tujuan
Membangun modul pengelolaan profil penyewa (`tenants`) dan kontrak sewa digital (`rental_contracts`) sesuai `PRD.md`, termasuk unggah foto KTP, penomoran kontrak otomatis/unik, sinkronisasi status kamar saat kontrak aktif/selesai, serta persetujuan digital oleh **Penyewa**.

---

## Ketentuan Kepatuhan Wajib (`rule.MD` & Konvensi Existing)
> **PERHATIAN WAJIB:** Seluruh pengerjaan pada task ini—mulai dari struktur menu sidebar, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**WAJIB mematuhi `rule.MD`** serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` **tanpa membuat pola baru**.
> - Gunakan `#[Fillable([...])]` dan `casts()` pada Model.
> - Gunakan Resource Controller dengan Route Model Binding, validasi Bahasa Indonesia, serta `try-catch` dengan `report($e)`.
> - Upload file KTP wajib divalidasi, disimpan ke `Storage::disk('public')`, dan dibersihkan saat update/delete/error.
> - Gunakan `<x-app>`, 2 blok `.dash-card`, `.datatable`, `.dash-form`, serta `#detailModal` dan `#deleteModal`.

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model (`tenants` dan `rental_contracts`)
- Buat migration `create_tenants_table`:
  - Kolom: `id`, `user_id` (`foreignId` unique ke `users`), `nik` (unique), `phone`, `emergency_contact_name`, `emergency_contact_phone`, `occupation` (nullable), `id_card_photo` (nullable), `address_origin` (nullable text), `status` (`enum('Aktif', 'Nonaktif')`, default `Aktif`), `timestamps()`.
- Buat migration `create_rental_contracts_table`:
  - Kolom: `id`, `room_id` (`foreignId` ke `rooms`), `tenant_id` (`foreignId` ke `tenants`), `created_by` (`foreignId` ke `users`), `contract_number` (unique), `start_date` (date), `end_date` (date), `agreed_monthly_rent` (decimal), `due_day` (integer, 1–28), `late_fee_per_day` (decimal, default 0), `terms_and_conditions` (nullable text), `signed_at` (nullable timestamp), `status` (`enum('Draft', 'Aktif', 'Selesai', 'Dibatalkan')`, default `Draft`), `timestamps()`.
- Buat Model `app/Models/Tenant.php` dan `app/Models/RentalContract.php` dengan `#[Fillable]`, `casts()`, dan relasi Eloquent lengkap.

### 2. Routing, Middleware & Controller
- Daftarkan `Route::resource('/tenant', TenantController::class)` dan `Route::resource('/rental-contract', RentalContractController::class)` di `routes/web.php`, plus route aksi persetujuan digital kontrak (`POST /rental-contract/{rental_contract}/sign`).
- Implementasikan `TenantController`:
  - `pemilik_kos` & `pengelola` mengelola data penyewa; `penyewa` hanya dapat melihat/memperbarui profil penyewanya sendiri.
  - Upload `id_card_photo` ke folder `tenants` di disk `public` dengan preview (`id="upload"` & `id="preview"`).
- Implementasikan `RentalContractController`:
  - Validasi kamar yang dipilih tidak sedang memiliki kontrak `Aktif` lain.
  - Gunakan `DB::transaction` saat mengaktifkan kontrak (mengubah `rooms.status` menjadi `Terisi`) dan saat kontrak `Selesai`/`Dibatalkan` (mengembalikan `rooms.status` menjadi `Tersedia`).
  - `penyewa` hanya melihat kontrak miliknya dan dapat menekan tombol persetujuan digital (`signed_at = now()`).

### 3. View & Navigasi Sidebar
- Buat `resources/views/tenant/{index,create,edit,show}.blade.php` dan `resources/views/rental_contract/{index,create,edit,show}.blade.php`.
- Tambahkan menu **Data Penyewa** dan **Kontrak Sewa** di `resources/views/layouts/app.blade.php` sesuai hak akses masing-masing role.

### 4. Data Dummy (Seeder)
- Buat `TenantSeeder.php` (menghubungkan akun `penyewa` dari `UserSeeder` ke profil `tenants`) dan `RentalContractSeeder.php` (membuat minimal 4–5 kontrak `Aktif` dan 1 kontrak `Selesai` beserta sinkronisasi status kamar).
- Daftarkan di `DatabaseSeeder.php`.

---

## Kriteria Selesai (Definition of Done)
- [ ] Tabel `tenants` dan `rental_contracts` termigrasi dan terisi data dummy melalui Seeder.
- [ ] Upload foto KTP berjalan aman dengan pembersihan file lama/orphan.
- [ ] Aktivasi dan penyelesaian kontrak otomatis memperbarui status kamar.
- [ ] `penyewa` dapat melihat dan menyetujui kontrak digital miliknya sendiri.
- [ ] Lolos `php -l` dan `php artisan view:cache`.
