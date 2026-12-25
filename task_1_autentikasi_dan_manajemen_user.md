# Task 1: Penyesuaian Autentikasi, Manajemen User, Role, Seeder & Dashboard User

## Konteks & Tujuan
Menyesuaikan sistem autentikasi, otorisasi, dan manajemen pengguna (`users`) bawaan template `laravel-nicedash` agar selaras dengan `PRD.md`, yaitu menggunakan 3 peran pengguna: `pemilik_kos`, `pengelola`, dan `penyewa` (menggantikan `Superadmin` dan `Admin`), termasuk pembaruan struktur tabel, logika CRUD, Seeder data dummy, serta visualisasi data user pada Dashboard.

---

## Ketentuan Kepatuhan Wajib (`rule.MD` & Konvensi Existing)
> **PERHATIAN WAJIB:** Seluruh pengerjaan pada task ini—mulai dari struktur menu sidebar, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**WAJIB mematuhi `rule.MD`** serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` **tanpa membuat pola baru**.
> - Gunakan `#[Fillable([...])]` dan `casts()` pada Model (standar Laravel 13).
> - Gunakan Resource Controller (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan Route Model Binding, validasi Bahasa Indonesia, serta blok `try { ... } catch (Throwable $e) { report($e); ... }`.
> - Gunakan komponen layout `<x-app>`, 2 blok `.dash-card`, tabel `.datatable`, form `.dash-form` (Parsley.js + Select2), serta modal global `#detailModal` dan `#deleteModal` tanpa duplikasi script modal.

---

## Ruang Lingkup Pekerjaan

### 1. Penyesuaian Struktur Tabel `users` (Migration & Model)
- Buat migration baru untuk mengubah kolom `role` pada tabel `users` menjadi mendukung nilai `pemilik_kos`, `pengelola`, dan `penyewa` (perhatikan kompatibilitas SQLite saat mengubah constraint/enum kolom).
- Perbarui `app/Models/User.php`:
  - Pastikan `#[Fillable(['name', 'email', 'password', 'role', 'avatar'])]` dan `#[Hidden(['password', 'remember_token'])]` tetap sesuai konvensi.
  - Tambahkan helper/konstanta atau scope bila diperlukan tanpa mengubah pola autentikasi bawaan.

### 2. Penyesuaian Middleware, Routing & Autentikasi
- Perbarui `routes/web.php`:
  - Ganti `role:Superadmin` pada grup route `/user` menjadi `role:pemilik_kos`.
  - Pastikan route profil (`/dashboard/show`, `/dashboard/edit`, `/dashboard/edit` PUT), `/switch-user`, dan `/logout` tetap berjalan untuk seluruh role terautentikasi.
- Periksa `app/Http/Middleware/RoleMiddleware.php` dan `app/Http/Controllers/AuthController.php`:
  - Pastikan pengecekan role mendukung `pemilik_kos`, `pengelola`, dan `penyewa` (termasuk fitur *Quick Switch User* di topbar agar dapat berpindah antar ketiga role saat pengembangan).

### 3. Pembaruan Logika CRUD `UserController` & View `resources/views/user/*`
- Perbarui validasi `role` di `app/Http/Controllers/UserController.php` (`store` & `update`) menjadi `['required', 'in:pemilik_kos,pengelola,penyewa']` dengan pesan error Bahasa Indonesia.
- Perbarui `resources/views/user/create.blade.php` dan `resources/views/user/edit.blade.php`:
  - Ubah opsi dropdown `<select name="role">` menjadi:
    - `pemilik_kos` (Pemilik Kos)
    - `pengelola` (Pengelola)
    - `penyewa` (Penyewa)
- Perbarui `resources/views/user/index.blade.php` dan `resources/views/user/show.blade.php`:
  - Sesuaikan tampilan badge/label role untuk `pemilik_kos`, `pengelola`, dan `penyewa`.
- Perbarui `resources/views/layouts/app.blade.php`:
  - Ubah kondisi pengecekan menu sidebar `@if (auth()->user()?->role === 'Superadmin')` menjadi `@if (auth()->user()?->role === 'pemilik_kos')`.
  - Sesuaikan tampilan *Quick Switch User* dan badge role di topbar/sidebar.

### 4. Pembuatan/Pembaruan Data Dummy Melalui Seeder
- Perbarui `database/seeders/UserSeeder.php` (dan `database/factories/UserFactory.php` jika perlu) untuk menghasilkan data dummy yang representatif bagi setiap role:
  - Minimal 1 akun `pemilik_kos` (misal: `pemilik@kosku.test`)
  - Minimal 2 akun `pengelola` (misal: `pengelola1@kosku.test`, `pengelola2@kosku.test`)
  - Minimal 5 akun `penyewa` (misal: `penyewa1@kosku.test` s.d. `penyewa5@kosku.test`)
- Pastikan password default terdokumentasi dan ter-hash dengan benar.

### 5. Penyesuaian Visualisasi Data pada Dashboard (`DashboardController` & `dashboard/index.blade.php`)
- Perbarui `app/Http/Controllers/DashboardController.php` (`index()`):
  - Hitung statistik pengguna berdasarkan role baru: `totalUsers`, `pemilikKosCount`, `pengelolaCount`, dan `penyewaCount`.
- Perbarui `resources/views/dashboard/index.blade.php`:
  - Sesuaikan kartu ringkasan jumlah user per role (`Total User`, `Pemilik Kos`, `Pengelola`, `Penyewa`).
  - Sesuaikan data dan label grafik **Chart.js** agar memvisualisasikan distribusi pengguna untuk ketiga role baru tersebut.

---

## Kriteria Selesai (Definition of Done)
- [ ] Migrasi perubahan role pada tabel `users` berhasil dijalankan di SQLite tanpa error.
- [ ] `php artisan db:seed` menghasilkan data dummy untuk `pemilik_kos`, `pengelola`, dan `penyewa`.
- [ ] Login dan *Switch User* berfungsi untuk semua role; hanya `pemilik_kos` yang dapat mengakses menu & CRUD `/user`.
- [ ] CRUD User (`index`, `create`, `edit`, `show`, `destroy`) berjalan sesuai standar `rule.MD`.
- [ ] Kartu ringkasan dan grafik Chart.js di Dashboard menampilkan data user per role secara akurat.
- [ ] Verifikasi `php -l` dan `php artisan view:cache && php artisan view:clear` lulus tanpa error.
