# Task 3: Manajemen Data Kamar Kos

## Konteks & Tujuan
Membangun modul pengelolaan unit kamar kos (`rooms`) beserta pemetaan fasilitas per kamar (`facility_room`) agar **Pemilik Kos** dan **Pengelola** dapat memantau ketersediaan, harga sewa bulanan, dan spesifikasi setiap kamar.

---

## Ketentuan Kepatuhan Wajib (`rule.MD` & Konvensi Existing)
> **PERHATIAN WAJIB:** Seluruh pengerjaan pada task ini—mulai dari struktur menu sidebar, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**WAJIB mematuhi `rule.MD`** serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` **tanpa membuat pola baru**.
> - Gunakan `#[Fillable([...])]` dan `casts()` pada Model.
> - Gunakan Resource Controller dengan Route Model Binding, validasi Bahasa Indonesia, serta `try-catch` dengan `report($e)`.
> - Gunakan `<x-app>`, 2 blok `.dash-card`, `.datatable`, `.dash-form` (Parsley.js + Select2), serta modal global `#detailModal` dan `#deleteModal`.

---

## Ruang Lingkup Pekerjaan

### 1. Migration & Model (`rooms` dan `facility_room`)
- Buat migration `create_rooms_table`:
  - Kolom: `id`, `property_id` (`foreignId` ke `properties` cascadeOnDelete), `room_number`, `floor` (integer), `room_type`, `area_sqm` (nullable decimal), `monthly_price` (decimal), `status` (`enum('Tersedia', 'Terisi', 'Perbaikan', 'Dipesan')`, default `Tersedia`), `description` (nullable text), `timestamps()`.
  - Tambahkan unique index pada kombinasi `(property_id, room_number)`.
- Buat migration `create_facility_room_table`:
  - Kolom: `room_id` (`foreignId` ke `rooms` cascadeOnDelete), `facility_id` (`foreignId` ke `facilities` cascadeOnDelete), primary key gabungan `(room_id, facility_id)`.
- Buat Model `app/Models/Room.php` dengan `#[Fillable]`, `casts()`, relasi `belongsTo(Property::class)`, dan `belongsToMany(Facility::class)`.

### 2. Routing, Middleware & Controller
- Daftarkan `Route::resource('/room', RoomController::class)` di `routes/web.php` dengan middleware `auth` dan `role:pemilik_kos,pengelola`.
- Implementasikan `RoomController`:
  - `pengelola` hanya melihat dan mengelola kamar pada properti yang `manager_id`-nya adalah user tersebut; `pemilik_kos` melihat seluruh kamar.
  - Pada `store` dan `update`, sinkronkan relasi fasilitas menggunakan `$room->facilities()->sync($request->input('facilities', []))`.
  - Validasi `room_number` unik per `property_id` menggunakan `Rule::unique('rooms')->where('property_id', ...)->ignore(...)`.

### 3. View & Navigasi Sidebar
- Buat `resources/views/room/{index,create,edit,show}.blade.php` sesuai standar `rule.MD`:
  - Tampilkan badge status kamar (`Tersedia`, `Terisi`, `Perbaikan`, `Dipesan`) dan format harga Rupiah.
  - Gunakan Select2 multiple untuk memilih fasilitas kamar pada form `create` & `edit`.
- Tambahkan menu **Kamar Kos** di `resources/views/layouts/app.blade.php`.

### 4. Data Dummy (Seeder)
- Buat `RoomSeeder.php` yang menghasilkan minimal 8–10 kamar tersebar di properti yang sudah ada dengan variasi status (`Tersedia`, `Terisi`, `Perbaikan`) dan fasilitas terpasang.
- Daftarkan di `DatabaseSeeder.php`.

---

## Kriteria Selesai (Definition of Done)
- [ ] Tabel `rooms` dan `facility_room` termigrasi dan terisi data dummy melalui `RoomSeeder`.
- [ ] CRUD Kamar Kos berfungsi dengan validasi unik `(property_id, room_number)` dan sinkronisasi fasilitas.
- [ ] Pembatasan akses properti untuk `pengelola` berjalan sesuai RBAC.
- [ ] Lolos `php -l` dan `php artisan view:cache`.
