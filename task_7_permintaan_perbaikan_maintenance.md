# Task 7: Permintaan Perbaikan & Maintenance Kamar

## Konteks & Tujuan
Membangun modul pelaporan kerusakan dan permintaan perbaikan (`maintenance_requests`) sesuai `PRD.md` agar **Penyewa** dapat mengajukan tiket keluhan beserta foto bukti, dan **Pengelola** / **Pemilik Kos** dapat memproses, mencatat biaya perbaikan, serta menyelesaikan tiket tersebut.

---

## Ketentuan Kepatuhan Wajib (`rule.MD` & Konvensi Existing)
> **PERHATIAN WAJIB:** Seluruh pengerjaan pada task ini—mulai dari struktur menu sidebar, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**WAJIB mematuhi `rule.MD`** serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` **tanpa membuat pola baru**.
> - Gunakan `#[Fillable([...])]` dan `casts()` pada Model.
> - Gunakan Resource Controller dengan Route Model Binding, validasi Bahasa Indonesia, serta `try-catch` dengan `report($e)`.
> - Upload foto kerusakan wajib aman ke `Storage::disk('public')` dan dibersihkan saat gagal/update/delete.
> - Gunakan `<x-app>`, 2 blok `.dash-card`, `.datatable`, `.dash-form`, serta `#detailModal` dan `#deleteModal`.

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model (`maintenance_requests`)
- Buat migration `create_maintenance_requests_table`:
  - Kolom: `id`, `room_id` (`foreignId` ke `rooms`), `tenant_id` (`foreignId` ke `tenants`), `assigned_to` (nullable `foreignId` ke `users`), `ticket_number` (unique), `title`, `category` (`enum('Listrik', 'Air', 'Bangunan', 'Elektronik', 'Lainnya')`), `priority` (`enum('Rendah', 'Sedang', 'Tinggi', 'Darurat')`), `description` (text), `photo_proof` (nullable), `repair_cost` (decimal, default 0), `resolution_notes` (nullable text), `resolved_at` (nullable timestamp), `status` (`enum('Diajukan', 'Diproses', 'Selesai', 'Ditolak')`, default `Diajukan`), `timestamps()`.
- Buat Model `app/Models/MaintenanceRequest.php` dengan `#[Fillable]`, `casts()`, dan relasi ke `Room`, `Tenant`, dan `User` (`assignedTo`).

### 2. Routing, Middleware & Controller
- Daftarkan `Route::resource('/maintenance-request', MaintenanceRequestController::class)` di `routes/web.php` dalam grup `auth`:
  - `penyewa` hanya dapat melihat (`index`, `show`) dan membuat (`create`, `store`) permintaan perbaikan untuk kamar pada kontrak aktif miliknya.
  - `pengelola` & `pemilik_kos` dapat memproses (`edit`, `update`) status tiket, menugaskan `assigned_to`, mengisi `repair_cost`, `resolution_notes`, serta `resolved_at` otomatis saat status menjadi `Selesai`.
  - Hanya `pemilik_kos` (atau pembuat tiket berstatus `Diajukan`) yang dapat menghapus tiket.

### 3. View & Navigasi Sidebar
- Buat `resources/views/maintenance_request/{index,create,edit,show}.blade.php` sesuai `rule.MD`, dengan badge warna untuk `priority` dan `status`, serta preview foto kerusakan.
- Tambahkan menu **Perbaikan / Maintenance** di `resources/views/layouts/app.blade.php` untuk seluruh role.

### 4. Data Dummy (Seeder)
- Buat `MaintenanceRequestSeeder.php` dengan variasi kategori, prioritas, dan status (`Diajukan`, `Diproses`, `Selesai`) yang terhubung ke kamar dan penyewa aktif.
- Daftarkan di `DatabaseSeeder.php`.

---

## Kriteria Selesai (Definition of Done)
- [ ] Tabel `maintenance_requests` termigrasi dan terisi data dummy melalui Seeder.
- [ ] `penyewa` dapat mengajukan tiket perbaikan dengan foto dan memantau progresnya.
- [ ] `pengelola` dan `pemilik_kos` dapat menindaklanjuti dan menyelesaikan tiket beserta catatan biaya.
- [ ] Lolos `php -l` dan `php artisan view:cache`.
