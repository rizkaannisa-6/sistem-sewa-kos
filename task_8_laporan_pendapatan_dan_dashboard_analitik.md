# Task 8: Laporan Pendapatan Sewa & Dashboard Analitik

## Konteks & Tujuan
Membangun modul **Laporan Pendapatan Sewa** dan menyempurnakan visualisasi data pada **Dashboard** (`DashboardController` & `dashboard/index.blade.php`) sesuai `PRD.md` agar **Pemilik Kos** dan **Pengelola** mendapatkan ringkasan okupansi, arus pendapatan (sewa kamar, listrik, air, denda), piutang/tunggakan, serta ringkasan deposit secara real-time, sementara **Penyewa** melihat ringkasan kontrak & tagihan pribadinya.

---

## Ketentuan Kepatuhan Wajib (`rule.MD` & Konvensi Existing)
> **PERHATIAN WAJIB:** Seluruh pengerjaan pada task ini—mulai dari struktur menu sidebar, fitur, alur UI/UX, arsitektur sistem, standar penulisan kode, hingga pembuatan data dummy menggunakan Seeder untuk visualisasi data—**WAJIB mematuhi `rule.MD`** serta **konsisten dengan pola dan konvensi kode existing** di `laravel-nicedash` **tanpa membuat pola baru**.
> - Gunakan `layouts/app.blade.php` (`<x-app>`), `.dash-card`, `.datatable`, Chart.js lokal dari `public/vendor/chartjs/`, dan `@json(...)` saat mengirim data PHP ke JavaScript (anti-XSS).
> - Pastikan seluruh query menggunakan Eloquent / Query Builder berparameter dan dibungkus penanganan error yang aman (`report($e)`).

---

## Ruang Lingkup Pekerjaan

### 1. Modul Laporan Pendapatan Sewa (`ReportController` & `resources/views/report/*`)
- Daftarkan route `/report` (`index`) dan `/report/print` (`print`) di `routes/web.php` dengan middleware `auth` dan `role:pemilik_kos,pengelola`.
- Implementasikan `app/Http/Controllers/ReportController.php`:
  - Filter berdasarkan `property_id`, `billing_month`, `billing_year`, dan `status` pembayaran (untuk `pengelola`, batasi pilihan properti hanya pada properti kelolaannya).
  - Hitung agregat: Total Pendapatan Lunas (`room_rent_amount`, `electricity_amount`, `water_amount`, `late_fee`), Total Piutang (`Belum Dibayar` + `Terlambat`), Tingkat Okupansi (`Terisi / Total Kamar * 100%`), dan Ringkasan Deposit (`Ditahan` vs `Dikembalikan`).
  - Sediakan tampilan tabel rincian transaksi dengan DataTables dan tampilan cetak (`print.blade.php`) yang bersih.

### 2. Penyempurnaan Dashboard Analitik (`DashboardController` & `dashboard/index.blade.php`)
- Perbarui `app/Http/Controllers/DashboardController.php`:
  - Untuk `pemilik_kos` & `pengelola`: kirimkan statistik kamar (`totalRooms`, `occupiedRooms`, `availableRooms`, `occupancyRate`), pendapatan bulan berjalan, tagihan menunggak/menunggu verifikasi, tiket maintenance aktif, serta data grafik tren pendapatan 6 bulan terakhir.
  - Untuk `penyewa`: kirimkan ringkasan kamar & kontrak aktif miliknya, status tagihan bulan ini, deposit ditahan, serta jumlah tiket perbaikan miliknya.
- Perbarui `resources/views/dashboard/index.blade.php`:
  - Tampilkan kartu KPI dan grafik **Chart.js** sesuai role pengguna yang sedang login, tetap mempertahankan statistik user dari Task 1 untuk `pemilik_kos`.

### 3. Navigasi Sidebar & Finalisasi Seeder Visualisasi Data
- Tambahkan menu **Laporan Pendapatan** di `resources/views/layouts/app.blade.php` untuk role `pemilik_kos` dan `pengelola`.
- Verifikasi urutan pemanggilan seluruh Seeder di `database/seeders/DatabaseSeeder.php` (`UserSeeder`, `SettingSeeder`, `PropertySeeder`, `FacilitySeeder`, `RoomSeeder`, `TenantSeeder`, `RentalContractSeeder`, `ElectricityBillSeeder`, `WaterBillSeeder`, `MonthlyPaymentSeeder`, `DepositSeeder`, `MaintenanceRequestSeeder`) agar `php artisan migrate:fresh --seed` langsung menghasilkan data visualisasi yang lengkap dan konsisten.

---

## Kriteria Selesai (Definition of Done)
- [ ] Halaman Laporan Pendapatan berfungsi dengan filter properti, periode, dan status serta tampilan cetak.
- [ ] Dashboard menampilkan kartu ringkasan dan grafik Chart.js yang akurat sesuai masing-masing role.
- [ ] `php artisan migrate:fresh --seed` berjalan mulus dan langsung mengisi visualisasi data pada Dashboard & Laporan.
- [ ] Seluruh view dan controller mematuhi `rule.MD` serta lolos `php -l` dan `php artisan view:cache`.
