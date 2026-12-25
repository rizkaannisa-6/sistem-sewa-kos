# Product Requirements Document (PRD)
# Sistem Manajemen Sewa Kos-Kosan (**KosKu / NiceDash Kos**)

| Atribut Dokumen | Detail |
| :--- | :--- |
| **Nama Produk** | Sistem Manajemen Sewa Kos-Kosan |
| **Versi Dokumen** | 1.0.0 |
| **Tanggal** | 25 Desember 2026 |
| **Basis Platform** | Laravel 13 (`laravel-nicedash` Starter Kit) + SQLite + Bootstrap 5.3 |
| **Lokal & Zona Waktu** | Indonesia (`id` / `id_ID`) — `Asia/Makassar` (WITA) |
| **Status** | Final Specification (UAS Web 2) |

---

## 1. Ringkasan Eksekutif & Latar Belakang Masalah

### 1.1 Latar Belakang Masalah
Pemilik kos sewaan—terutama yang memiliki lebih dari satu unit properti atau puluhan kamar—sering menghadapi kendala operasional ketika pengelolaan masih dilakukan secara manual (buku catatan, *spreadsheet* terpisah, atau pesan WhatsApp):
1. **Kesulitan memantau status kamar**: Tidak ada data terpusat mengenai kamar mana yang tersedia, terisi, sedang diperbaiki, atau akan segera habis masa sewanya.
2. **Administrasi penyewa & kontrak rentan tercecer**: Data identitas penyewa (KTP, kontak darurat) dan perjanjian sewa tidak terdokumentasi secara digital dan terstruktur.
3. **Perhitungan tagihan bulanan rawan selisih**: Perhitungan sewa kamar yang digabung dengan pemakaian listrik (kWh) dan air (m³) sering memicu kesalahan hitung dan keterlambatan penagihan.
4. **Kurangnya transparansi pembayaran & deposit**: Bukti transfer sulit dilacak, status lunas/menunggak tidak real-time, serta potongan atau pengembalian uang jaminan (*deposit*) saat penyewa keluar tidak tercatat rapi.
5. **Penanganan keluhan perbaikan lambat**: Permintaan perbaikan fasilitas dari penyewa sering tenggelam di riwayat chat tanpa status progres yang jelas.
6. **Sulit merekap laporan pendapatan**: Pemilik kos kesulitan mengetahui total pendapatan bersih, piutang bulanan, dan tingkat okupansi (*occupancy rate*) secara cepat.

### 1.2 Solusi & Tujuan Produk
Membangun aplikasi web **Sistem Sewa Kos-Kosan** terintegrasi berbasis **Laravel 13** di atas fondasi template **NiceDash** yang menyediakan:
- Panel terpusat bagi **Pemilik Kos** dan **Pengelola** untuk mengelola properti, kamar, fasilitas, kontrak digital, tagihan utilitas otomatis, pembayaran bulanan, deposit, pemeliharaan, dan laporan keuangan.
- Portal mandiri bagi **Penyewa** untuk melihat kontrak sewa digital, rincian tagihan bulanan, mengunggah bukti pembayaran, serta mengajukan dan memantau permintaan perbaikan kamar.

### 1.3 Metrik Keberhasilan (KPI)
- **100%** kamar dan kontrak aktif tercatat secara digital dengan status real-time.
- **0** selisih perhitungan tagihan listrik/air melalui kalkulasi otomatis berbasis pencatatan meteran.
- Penurunan waktu verifikasi pembayaran dan penanganan *maintenance* hingga **< 24 jam** sejak pengajuan.
- Laporan pendapatan bulanan dan tingkat okupansi tersedia secara instan per properti dan per periode.

---

## 2. Target Pengguna (Role) & Persona

Sistem membagi pengguna ke dalam **3 Role** utama pada tabel `users` (memperluas kolom `role` bawaan template `laravel-nicedash` dari `['Superadmin', 'Admin']` menjadi `['Pemilik Kos', 'Pengelola', 'Penyewa']` melalui migrasi perubahan skema):

| Role | Deskripsi Persona | Tujuan Utama |
| :--- | :--- | :--- |
| **Pemilik Kos** *(Owner)* | Pemilik properti kos yang berwenang penuh atas seluruh properti, akun pengelola, penetapan tarif, persetujuan kontrak, dan evaluasi laporan keuangan. | Memantau okupansi, arus kas pendapatan sewa, audit deposit, dan performa pengelolaan kos. |
| **Pengelola** *(Manager)* | Staf operasional harian yang ditugaskan mengelola satu atau lebih properti kos (mencatat meteran listrik/air, memverifikasi pembayaran, menangani keluhan perbaikan). | Memastikan operasional harian berjalan lancar: kamar terawat, tagihan terbit tepat waktu, dan pembayaran terverifikasi. |
| **Penyewa** *(Tenant)* | Penghuni kamar kos yang memiliki kontrak sewa aktif atau historis. | Melihat kontrak sewa digital, memeriksa rincian tagihan (sewa + listrik + air), mengunggah bukti bayar, dan melaporkan kerusakan fasilitas. |

---

## 3. Ruang Lingkup Fitur & Kebutuhan Fungsional

### 3.1 Fitur 1: Data Kamar Kos (`properties`, `rooms`, `facilities`)
- **Manajemen Properti**: Pemilik Kos dapat menambah, mengubah, dan mengelola data properti kos (nama kos, alamat lengkap, deskripsi, penanggung jawab/pengelola, tarif dasar listrik per kWh & air per m³).
- **Manajemen Kamar**: Pengelola/Pemilik dapat mengelola daftar kamar per properti meliputi nomor/kode kamar, lantai, tipe kamar (misal: Reguler, VIP, AC), luas kamar, harga sewa bulanan, dan status kamar (`Tersedia`, `Terisi`, `Perbaikan`, `Dipesan`).
- **Manajemen Fasilitas**: Master data fasilitas (AC, Wi-Fi, Kamar Mandi Dalam, Kasur, Lemari, Parkir Motor, dll.) yang dapat dipetakan ke masing-masing kamar melalui relasi *many-to-many* (`facility_room`).
- **Acceptance Criteria**:
  - Kamar dengan status `Terisi` tidak dapat dipilih untuk kontrak aktif baru sebelum kontrak sebelumnya berakhir/dibatalkan.
  - Perubahan status kamar otomatis tersinkronisasi saat kontrak diaktifkan atau diselesaikan.

### 3.2 Fitur 2: Kontrak Sewa Digital (`tenants`, `rental_contracts`)
- **Data Penyewa**: Pencatatan profil penyewa terhubung ke akun `users` (NIK, nomor telepon/WhatsApp, pekerjaan/instansi, kontak darurat, dan unggahan foto KTP ke `storage/app/public/tenants`).
- **Kontrak Digital**: Pembuatan kontrak sewa yang memuat nomor kontrak unik, properti & kamar yang disewa, tanggal mulai, tanggal selesai, nominal sewa bulanan yang disepakati, tanggal jatuh tempo tagihan bulanan (misal tanggal 1–10 setiap bulan), denda keterlambatan harian/persentase, catatan syarat & ketentuan, serta tanda tangan/persetujuan digital (timestamp persetujuan penyewa).
- **Siklus Kontrak**: Mendukung status `Draft`, `Aktif`, `Selesai`, dan `Dibatalkan`, serta fitur perpanjangan kontrak (*renewal*) dan pengakhiran lebih awal (*early termination*).
- **Acceptance Criteria**:
  - Satu kamar hanya boleh memiliki maksimal 1 kontrak berstatus `Aktif` pada waktu yang sama.
  - Penyewa dapat melihat dan mengunduh/mencetak ringkasan kontrak digital miliknya.

### 3.3 Fitur 3: Tagihan Listrik dan Air Otomatis (`electricity_bills`, `water_bills`)
- **Pencatatan Meteran Listrik**: Pengelola/Pemilik menginput angka meteran awal (`meter_start`) dan meteran akhir (`meter_end`) dalam kWh per periode (bulan & tahun), beserta tarif per kWh (`rate_per_kwh`) dan biaya admin/abonemen (opsional). Sistem otomatis menghitung `usage_kwh = meter_end - meter_start` dan `total_amount = (usage_kwh * rate_per_kwh) + admin_fee`.
- **Pencatatan Meteran Air**: Pengelola/Pemilik menginput angka meteran awal dan akhir dalam m³ (`meter_start`, `meter_end`), tarif per m³ (`rate_per_m3`), dan biaya abonemen. Sistem otomatis menghitung `usage_m3` dan `total_amount` (atau tarif flat apabila properti tidak memakai meteran terpisah).
- **Otomasi Periode**: Saat pencatatan periode baru dibuat, sistem otomatis mengambil nilai `meter_start` dari `meter_end` periode sebelumnya.
- **Acceptance Criteria**:
  - Validasi server-side menolak input apabila `meter_end < meter_start`.
  - Nilai total tagihan listrik dan air otomatis terakumulasi ke dalam tagihan bulanan (`monthly_payments`) pada periode yang sama.

### 3.4 Fitur 4: Pembayaran Sewa Bulanan (`monthly_payments`)
- **Generasi Invoice Bulanan**: Sistem membentuk tagihan bulanan per kontrak aktif yang merangkum:
  - `room_rent_amount` (sewa kamar)
  - `electricity_amount` (merujuk ke `electricity_bills`)
  - `water_amount` (merujuk ke `water_bills`)
  - `late_fee` (denda keterlambatan jika melewati `due_date`)
  - `total_amount = room_rent_amount + electricity_amount + water_amount + late_fee`
- **Alur Pembayaran**:
  - Penyewa melihat rincian tagihan, memilih metode pembayaran (Transfer Bank, QRIS, Tunai), dan mengunggah bukti pembayaran (`payment_proof`).
  - Pengelola/Pemilik memverifikasi bukti bayar dan mengubah status menjadi `Lunas` (mengisi `paid_at` dan `verified_by`) atau `Ditolak` (dengan alasan penolakan agar penyewa dapat mengunggah ulang).
- **Acceptance Criteria**:
  - Status pembayaran mengikuti siklus: `Belum Dibayar` → `Menunggu Verifikasi` → `Lunas` / `Ditolak`, serta `Terlambat` jika melewati tanggal jatuh tempo.

### 3.5 Fitur 5: Manajemen Deposit (`deposits`)
- **Pencatatan Uang Jaminan**: Setiap kontrak dapat memiliki catatan deposit awal (`amount`) dengan status `Ditahan`.
- **Pemotongan & Pengembalian**: Saat kontrak selesai, Pengelola/Pemilik dapat mencatat pemotongan deposit (`deducted_amount`) apabila terdapat kerusakan kamar atau tunggakan tagihan (wajib disertai `deduction_reason`), menghitung sisa yang dikembalikan (`refunded_amount = amount - deducted_amount`), dan memperbarui status menjadi `Dikembalikan Penuh`, `Dikembalikan Sebagian`, atau `Hangus`.
- **Acceptance Criteria**:
  - Validasi memastikan `deducted_amount <= amount` dan `refunded_amount + deducted_amount == amount` saat penyelesaian deposit.

### 3.6 Fitur 6: Permintaan Perbaikan / Maintenance (`maintenance_requests`)
- **Pengajuan oleh Penyewa**: Penyewa memilih kamar/kontrak aktifnya, mengisi judul keluhan, kategori (`Listrik`, `Air/Plumbing`, `Bangunan`, `AC/Elektronik`, `Lainnya`), tingkat prioritas (`Rendah`, `Sedang`, `Tinggi`, `Darurat`), deskripsi masalah, dan foto kerusakan (`photo_proof`).
- **Tindak Lanjut Pengelola/Pemilik**: Pengelola menugaskan teknisi/penanganan, memperbarui status (`Diajukan`, `Diproses`, `Selesai`, `Ditolak`), mencatat estimasi/realisasi biaya perbaikan (`repair_cost`), dan tanggal penyelesaian (`resolved_at`).
- **Acceptance Criteria**:
  - Penyewa hanya dapat melihat dan mengajukan permintaan perbaikan untuk kamar pada kontrak miliknya sendiri.

### 3.7 Fitur 7: Laporan Pendapatan Sewa
- **Dashboard Analitik**: Menampilkan kartu ringkasan (Total Properti, Total Kamar, Okupansi %, Total Pendapatan Bulan Ini, Total Tunggakan) dan grafik Chart.js tren pendapatan bulanan (Sewa Kamar vs Listrik vs Air).
- **Laporan Keuangan Terperinci**: Filter berdasarkan Properti, Rentang Bulan/Tahun, dan Status Pembayaran (`Lunas`, `Belum Dibayar`, `Terlambat`), menampilkan total pendapatan sewa, utilitas, denda, serta ringkasan kas deposit yang ditahan/dikembalikan.
- **Ekspor**: Mendukung tampilan cetak/ekspor laporan (PDF / Print View / Excel via DataTables) untuk kebutuhan pembukuan Pemilik Kos.

---

## 4. Kebutuhan Non-Fungsional & Standar Teknis (`laravel-nicedash`)

1. **Arsitektur & Framework**: Laravel 13 (PHP `^8.3`), database SQLite (`database/database.sqlite`), frontend Bootstrap 5.3, jQuery 3.7.1, DataTables 2.2.1, Select2, Chart.js, Parsley.js, SweetAlert2.
2. **Standar Kode & Keamanan (`rule.MD`)**:
   - Seluruh model menggunakan attribute Laravel 13 `#[Fillable([...])]` dan method `casts()`.
   - Controller menggunakan Resource Controller (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dengan Route Model Binding, validasi Bahasa Indonesia, dan blok `try { ... } catch (Throwable $e) { report($e); ... }`.
   - Upload file (foto KTP, bukti pembayaran, foto kerusakan) divalidasi ekstensi & ukuran (`max:2048`), disimpan ke `Storage::disk('public')`, dan dibersihkan otomatis saat update/delete.
   - Proteksi akses menggunakan middleware `auth` dan `role:...` serta `SecurityHeadersMiddleware` global.
3. **UI/UX Konsisten**:
   - Menggunakan layout `layouts/app.blade.php` dengan modal global `#detailModal` (untuk tampilan `show`) dan `#deleteModal` (konfirmasi hapus).
   - Format tanggal menggunakan lokal Indonesia (`Carbon` locale `id`, timezone `Asia/Makassar`) dan format angka ke Rupiah (`Rp 1.500.000`).

---

## 5. Skema Data & Arsitektur

### 5.1 Bagian 1: Penjelasan Naratif Struktur Tabel & Relasi

Sistem mempertahankan 2 tabel bawaan dari template `laravel-nicedash` (`users` dan `settings`), dengan penyesuaian kolom `role` pada `users`, serta menambahkan **10 tabel inti baru** (ditambah 1 tabel pivot `facility_room` untuk relasi *many-to-many* kamar dan fasilitas):

1. **`users` *(Eksisting — Diperluas)***
   Menyimpan akun autentikasi seluruh pengguna sistem. Kolom `role` diubah menjadi `enum('Pemilik Kos', 'Pengelola', 'Penyewa')` (dengan opsi mempertahankan kompatibilitas seeder awal).
2. **`settings` *(Eksisting)***
   Menyimpan konfigurasi identitas aplikasi (`app_name`, `copyright`, `keywords`, `description`, `logo`).
3. **`properties` *(Baru)***
   Menyimpan master data bangunan/lokasi kos. Memiliki `owner_id` (FK → `users.id` untuk Pemilik Kos) dan `manager_id` (nullable FK → `users.id` untuk Pengelola yang ditugaskan), `name`, `code`, `address`, `city`, `description`, `default_electricity_rate` (tarif per kWh), `default_water_rate` (tarif per m³), dan `is_active`.
4. **`rooms` *(Baru)***
   Menyimpan unit kamar dalam sebuah properti (`property_id` FK → `properties.id`). Kolom utama: `room_number`, `floor`, `room_type`, `area_sqm` (luas m²), `monthly_price`, `status` (`Tersedia`, `Terisi`, `Perbaikan`, `Dipesan`), dan `description`. Kombinasi `(property_id, room_number)` bersifat unik.
5. **`facilities` *(Baru)***
   Menyimpan master fasilitas kos (`name`, `icon`, `category` seperti `Kamar` atau `Umum`, `description`). Berelasi *many-to-many* dengan `rooms` melalui tabel pivot `facility_room` (`room_id`, `facility_id`).
6. **`tenants` *(Baru)***
   Menyimpan profil lengkap penyewa yang terhubung 1-ke-1 dengan `users` (`user_id` unique FK → `users.id`). Kolom utama: `nik` (unique), `phone`, `emergency_contact_name`, `emergency_contact_phone`, `occupation`, `id_card_photo` (path foto KTP), `address_origin`, dan `status` (`Aktif`, `Nonaktif`).
7. **`rental_contracts` *(Baru)***
   Menyimpan kontrak sewa digital yang menghubungkan `room_id` (FK → `rooms.id`) dan `tenant_id` (FK → `tenants.id`), serta `created_by` (FK → `users.id`). Kolom utama: `contract_number` (unique), `start_date`, `end_date`, `agreed_monthly_rent`, `due_day` (tanggal jatuh tempo bulanan, 1–28), `late_fee_per_day`, `terms_and_conditions`, `signed_at` (timestamp persetujuan digital penyewa), dan `status` (`Draft`, `Aktif`, `Selesai`, `Dibatalkan`).
8. **`electricity_bills` *(Baru)***
   Menyimpan tagihan pemakaian listrik per kontrak & periode (`rental_contract_id` FK → `rental_contracts.id`, `recorded_by` FK → `users.id`). Kolom utama: `billing_month` (1–12), `billing_year`, `meter_start`, `meter_end`, `usage_kwh`, `rate_per_kwh`, `admin_fee`, `total_amount`, `recorded_at`, dan `status` (`Belum Dibayar`, `Terbayar`). Unik pada `(rental_contract_id, billing_month, billing_year)`.
9. **`water_bills` *(Baru)***
   Menyimpan tagihan pemakaian air per kontrak & periode (`rental_contract_id` FK → `rental_contracts.id`, `recorded_by` FK → `users.id`). Kolom utama: `billing_month` (1–12), `billing_year`, `meter_start`, `meter_end`, `usage_m3`, `rate_per_m3`, `admin_fee`, `total_amount`, `recorded_at`, dan `status` (`Belum Dibayar`, `Terbayar`). Unik pada `(rental_contract_id, billing_month, billing_year)`.
10. **`monthly_payments` *(Baru)***
    Menyimpan invoice dan pembayaran sewa bulanan terpadu (`rental_contract_id` FK → `rental_contracts.id`), dengan referensi opsional ke `electricity_bill_id` (nullable FK → `electricity_bills.id`) dan `water_bill_id` (nullable FK → `water_bills.id`), serta `verified_by` (nullable FK → `users.id`). Kolom utama: `invoice_number` (unique), `billing_month`, `billing_year`, `due_date`, `room_rent_amount`, `electricity_amount`, `water_amount`, `late_fee`, `total_amount`, `payment_method`, `payment_proof`, `paid_at`, `verified_at`, `rejection_note`, dan `status` (`Belum Dibayar`, `Menunggu Verifikasi`, `Lunas`, `Ditolak`, `Terlambat`).
11. **`deposits` *(Baru)***
    Menyimpan uang jaminan/deposit per kontrak (`rental_contract_id` FK → `rental_contracts.id`, `processed_by` nullable FK → `users.id`). Kolom utama: `amount`, `paid_at`, `deducted_amount` (default 0), `refunded_amount` (default 0), `deduction_reason`, `refunded_at`, `refund_proof`, dan `status` (`Ditahan`, `Dikembalikan Penuh`, `Dikembalikan Sebagian`, `Hangus`).
12. **`maintenance_requests` *(Baru)***
    Menyimpan laporan kerusakan dan permintaan perbaikan (`room_id` FK → `rooms.id`, `tenant_id` FK → `tenants.id`, `assigned_to` nullable FK → `users.id`). Kolom utama: `ticket_number` (unique), `title`, `category` (`Listrik`, `Air`, `Bangunan`, `Elektronik`, `Lainnya`), `priority` (`Rendah`, `Sedang`, `Tinggi`, `Darurat`), `description`, `photo_proof`, `repair_cost` (default 0), `resolution_notes`, `resolved_at`, dan `status` (`Diajukan`, `Diproses`, `Selesai`, `Ditolak`).

#### Matriks Hak Akses per Role (RBAC Matrix)

Keterangan: **C** = Create, **R** = Read, **U** = Update, **D** = Delete, **V** = Verify/Approve, **Own** = Hanya data milik sendiri / properti yang dikelola.

| Modul / Fitur | Tabel Terkait | Pemilik Kos | Pengelola | Penyewa |
| :--- | :--- | :---: | :---: | :---: |
| **Manajemen User & Pengaturan** | `users`, `settings` | C, R, U, D | R (Profil sendiri), U (Profil sendiri) | R (Profil sendiri), U (Profil sendiri) |
| **Properti Kos** | `properties` | C, R, U, D | R (Properti kelolaan) | R (Info kos yang ditempati) |
| **Kamar & Fasilitas** | `rooms`, `facilities` | C, R, U, D | C, R, U (Properti kelolaan) | R (Kamar sendiri) |
| **Data Penyewa** | `tenants` | C, R, U, D | C, R, U (Properti kelolaan) | R, U (Profil sendiri) |
| **Kontrak Sewa Digital** | `rental_contracts` | C, R, U, D, V | C, R, U (Properti kelolaan) | R, V (Setujui kontrak sendiri) |
| **Tagihan Listrik & Air** | `electricity_bills`, `water_bills` | C, R, U, D | C, R, U (Properti kelolaan) | R (Tagihan sendiri) |
| **Pembayaran Sewa Bulanan** | `monthly_payments` | C, R, U, D, V | C, R, V (Properti kelolaan) | R, U (Upload bukti bayar sendiri) |
| **Manajemen Deposit** | `deposits` | C, R, U, D, V | R, U (Ajukan potongan/refund) | R (Deposit kontrak sendiri) |
| **Permintaan Perbaikan** | `maintenance_requests` | R, U, D, V | R, U, V (Properti kelolaan) | C, R (Tiket milik sendiri) |
| **Laporan Pendapatan Sewa** | `monthly_payments`, `deposits`, dll. | R & Ekspor (Semua properti) | R (Properti kelolaan) | — (Tidak ada akses) |

---

### 5.2 Bagian 2: Visualisasi Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        string avatar
        enum role "Pemilik Kos, Pengelola, Penyewa"
        timestamps created_at
    }

    settings {
        bigint id PK
        string app_name
        string copyright
        string keywords
        string description
        string logo
    }

    properties {
        bigint id PK
        bigint owner_id FK
        bigint manager_id FK
        string code UK
        string name
        text address
        string city
        decimal default_electricity_rate
        decimal default_water_rate
        boolean is_active
    }

    rooms {
        bigint id PK
        bigint property_id FK
        string room_number
        integer floor
        string room_type
        decimal area_sqm
        decimal monthly_price
        enum status "Tersedia, Terisi, Perbaikan, Dipesan"
        text description
    }

    facilities {
        bigint id PK
        string name
        string icon
        enum category "Kamar, Umum"
        string description
    }

    facility_room {
        bigint room_id FK
        bigint facility_id FK
    }

    tenants {
        bigint id PK
        bigint user_id FK
        string nik UK
        string phone
        string emergency_contact_name
        string emergency_contact_phone
        string occupation
        string id_card_photo
        enum status "Aktif, Nonaktif"
    }

    rental_contracts {
        bigint id PK
        bigint room_id FK
        bigint tenant_id FK
        bigint created_by FK
        string contract_number UK
        date start_date
        date end_date
        decimal agreed_monthly_rent
        integer due_day
        decimal late_fee_per_day
        timestamp signed_at
        enum status "Draft, Aktif, Selesai, Dibatalkan"
    }

    electricity_bills {
        bigint id PK
        bigint rental_contract_id FK
        bigint recorded_by FK
        integer billing_month
        integer billing_year
        decimal meter_start
        decimal meter_end
        decimal usage_kwh
        decimal rate_per_kwh
        decimal admin_fee
        decimal total_amount
        enum status "Belum Dibayar, Terbayar"
    }

    water_bills {
        bigint id PK
        bigint rental_contract_id FK
        bigint recorded_by FK
        integer billing_month
        integer billing_year
        decimal meter_start
        decimal meter_end
        decimal usage_m3
        decimal rate_per_m3
        decimal admin_fee
        decimal total_amount
        enum status "Belum Dibayar, Terbayar"
    }

    monthly_payments {
        bigint id PK
        bigint rental_contract_id FK
        bigint electricity_bill_id FK
        bigint water_bill_id FK
        bigint verified_by FK
        string invoice_number UK
        integer billing_month
        integer billing_year
        date due_date
        decimal room_rent_amount
        decimal electricity_amount
        decimal water_amount
        decimal late_fee
        decimal total_amount
        string payment_method
        string payment_proof
        timestamp paid_at
        timestamp verified_at
        enum status "Belum Dibayar, Menunggu Verifikasi, Lunas, Ditolak, Terlambat"
    }

    deposits {
        bigint id PK
        bigint rental_contract_id FK
        bigint processed_by FK
        decimal amount
        date paid_at
        decimal deducted_amount
        decimal refunded_amount
        text deduction_reason
        date refunded_at
        enum status "Ditahan, Dikembalikan Penuh, Dikembalikan Sebagian, Hangus"
    }

    maintenance_requests {
        bigint id PK
        bigint room_id FK
        bigint tenant_id FK
        bigint assigned_to FK
        string ticket_number UK
        string title
        enum category "Listrik, Air, Bangunan, Elektronik, Lainnya"
        enum priority "Rendah, Sedang, Tinggi, Darurat"
        text description
        string photo_proof
        decimal repair_cost
        timestamp resolved_at
        enum status "Diajukan, Diproses, Selesai, Ditolak"
    }

    users ||--o{ properties : "memiliki / mengelola"
    users ||--o| tenants : "memiliki profil"
    users ||--o{ rental_contracts : "membuat"
    users ||--o{ electricity_bills : "mencatat"
    users ||--o{ water_bills : "mencatat"
    users ||--o{ monthly_payments : "memverifikasi"
    users ||--o{ deposits : "memproses"
    users ||--o{ maintenance_requests : "menangani"

    properties ||--o{ rooms : "memiliki"
    rooms ||--o{ facility_room : "memiliki"
    facilities ||--o{ facility_room : "dipasang di"

    rooms ||--o{ rental_contracts : "disewa pada"
    tenants ||--o{ rental_contracts : "menandatangani"

    rental_contracts ||--o{ electricity_bills : "menghasilkan"
    rental_contracts ||--o{ water_bills : "menghasilkan"
    rental_contracts ||--o{ monthly_payments : "ditagihkan pada"
    rental_contracts ||--o| deposits : "menyimpan"

    electricity_bills ||--o| monthly_payments : "dirangkum dalam"
    water_bills ||--o| monthly_payments : "dirangkum dalam"

    rooms ||--o{ maintenance_requests : "dilaporkan pada"
    tenants ||--o{ maintenance_requests : "mengajukan"
