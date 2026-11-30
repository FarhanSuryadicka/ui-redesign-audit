# Fase PERAN-2 — Menu, beranda, dan pengaturan per peran

> Repo: **web** (`hrms-system-web`) · Ukuran: M · Prasyarat: PERAN-1 selesai.
> Aturan kerja: `PROMPT-MASTER-PERAN.md` (wajib dibaca dulu). ✔ Titik cek: demo 3 peran ke pemilik setelah fase ini.

## Tujuan
Tampilan web mengikuti izin baru, sehingga tidak ada menu atau tombol yang berujung 403, dan sesuai prototipe `../../prototipe-web.html` (peran Admin perusahaan, Management, CEO).

## Fakta kode saat ini (diverifikasi 30 Nov 2026)
- Sidebar: `resources/views/components/sidebar.blade.php` (818 baris). Variabel peran `:3-9` (`$isCompanyAdmin`, `$isCeo`, `$isGm`, `$isManagement = $isCeo || $isGm`). Blok per peran: super admin `:148-186`, **Admin perusahaan `:187-374`** (berisi Karyawan + submenu, Pendaftaran wajah `:222`, Kehadiran, Cuti, Lembur, Penggajian `:284-308`, Reimburse `:311`, Komunikasi, Laporan `:339-370`), **Management/CEO `:375-`** (Kehadiran, Pendaftaran wajah hanya bila `$role === 'manager_hrd'` `:407`, Cuti, Lembur, Karyawan `:453-475` tanpa tambah/impor/resign, Reimburse, Penggajian bila `Gate::allows('viewAny', Payroll)` `:488`). Inbox Persetujuan `:134` tampil untuk semua selain karyawan dan super admin.
- Beranda: `resources/views/dashboard.blade.php:32-39` memilih partial: CEO `_ceo`, Admin `_admin`, Taiwan `_taiwan`, super admin `_platform`; Management memakai isi bawaan di `dashboard.blade.php` sendiri. `DashboardController.php:591` memuat `AdminDashboardService::metrics()` untuk Admin.
- `dashboard/_admin.blade.php:8,154-160` menampilkan kartu **Payroll** (total nominal dan cut-off) untuk Admin.
- `dashboard/_ceo.blade.php:2,60-63` sudah menampilkan KPI "Biaya gaji".
- Pengaturan: `resources/views/settings/index.blade.php:43-44` menampilkan kartu "Komponen gaji" (`payrolls.components`, syarat `can('viewAny', Payroll)`) dan "Pengaturan payroll" (`payrolls.settings.edit`, syarat `$canCompany || $canPolicy || $canSuperAdmin`, jadi tampil untuk Admin walau route butuh `manage_payroll`).

## Tugas

### 1. Sidebar
Ubah syarat tampil menjadi **berbasis izin/Gate** (bukan nama peran) di mana pun memungkinkan, sehingga peran lain mengikuti otomatis.
- **Admin perusahaan** (urutan seperti prototipe):
  - Beranda
  - Akses: Pengguna (`users.index`, badge jumlah seperti sekarang), Audit trail (`audit-logs.index`)
  - Sistem: Pendaftaran wajah, Struktur organisasi (Departemen, Tim, Jabatan sebagai submenu; jabatan tanpa rentang gaji), Kehadiran (lihat saja; tanpa Koreksi bila tidak berizin)
  - Lainnya: Pengumuman, Dokumen
  - Bawah: Pengaturan
  - **Hapus** dari blok Admin: Karyawan (daftar/tambah/impor/resign), Cuti & izin, Lembur, Penggajian, Reimburse, Laporan, dan inbox Persetujuan.
- **Management (`manager_hrd`)**: tambahkan Karyawan lengkap (Daftar, Tambah, Impor, Resign: pakai `can('manage', Employee)` / `can('import', Employee)`), Pendaftaran wajah berdasarkan `manage_face_enrollments` (bukan `$role === 'manager_hrd'`), Struktur organisasi, Dokumen. Penggajian: submenu Periode, Riwayat, Komponen gaji, Ringkasan departemen, Evaluasi; badge "1" di Penggajian bila periode berjalan belum difinalisasi.
- CEO, super admin, R&D Leader, Taiwan: **tidak berubah**.

### 2. Beranda
- `_admin.blade.php`: hapus kartu Payroll (`:154-160`) dan variabel `$payrollParts` bila tidak dipakai lagi; hapus angka gaji dari `AdminDashboardService::metrics()` bila ada. Ganti tombol utama "Tambah karyawan" (bila ada) dengan "Undang pengguna" (`users.*` undangan yang sudah ada). Ceklis "Persiapan sistem" (`ConfigHealthService`): item komponen gaji dipindah keluar dari daftar Admin (Admin tidak bisa memperbaikinya); jangan menghapus pengecekan untuk Management bila dipakai di tempat lain.
- Beranda Management (`dashboard.blade.php` bagian bawaan): tambah tombol "Tambah karyawan" di header bila `can('manage', Employee)`, dan kartu "Payroll <bulan>" dengan stepper (Tarik data, Hitung & periksa, Finalisasi, Slip & rekap) + status (`Perlu finalisasi` / `Final`) + tautan ke periode; bila sudah final, tombol "Unduh rekap" (`payrolls.period.recap`, sudah ada). Data status dari `payroll_periods`/`payrolls` yang ada, jangan dihitung ulang di view (siapkan di controller/service). Jangan menambah status atau kolom baru.
- `_ceo.blade.php`: tidak diubah (CEO tidak memutuskan payroll).

### 3. Pengaturan
- `settings/index.blade.php:43-44`: kartu "Komponen gaji" dan "Pengaturan payroll" hanya tampil bila `can('manage', Payroll::class)`. Admin tidak lagi melihatnya.
- Halaman Pengguna (`users.*`): tambahkan catatan singkat di atas tabel: "Data karyawan dikelola Management. Akun login dibuat otomatis saat Management menambah karyawan; di sini Anda mengatur peran, verifikasi 2 langkah, dan menonaktifkan akun." (`__()` + EN).
- Pendaftaran wajah (`face-enrollments.index`): catatan "Admin dan Management memakai daftar yang sama; setiap perubahan tercatat dengan nama pelaku." Tampilkan nama pelaku pada riwayat/kolom bila datanya sudah tersedia (AuditLog atau kolom `approved_by`/sejenis); bila tidak ada, jangan menambah kolom DB, cukup catatan.

### 4. Hapus Bantuan untuk semua peran, dan rapikan halaman "pakai aplikasi mobile"
Keputusan pemilik 30 Nov 2026: tombol/menu Bantuan dihapus untuk **semua** peran.
- Sidebar: hapus tautan Bantuan (`components/sidebar.blade.php:791`).
- Halaman 404: hapus tombol "Pusat Bantuan" (`errors/404.blade.php:29-31`).
- Pencarian global: hapus entri Bantuan (`SearchController.php:~398-405`).
- Route `/help` (`routes/web.php:157`, `Route::view('/help', 'help.index')`) dan view `resources/views/help/index.blade.php`: hapus. Cari rujukan lain dengan `grep -rn "route('help')\|help.index" app resources routes tests` dan bersihkan semuanya.
- Kalimat "Butuh bantuan? Hubungi HRD perusahaan Anda" dihapus dari `auth/login.blade.php:73`, `auth/forgot-password.blade.php:89`, `auth/reset-password.blade.php:91`, `auth/reset-expired.blade.php:34`, `auth/two-factor-challenge.blade.php:91`, `errors/portal-mobile-only.blade.php:47` (beserta elemen pembungkus/ikon yang jadi kosong). Hapus kunci terjemahan yang tidak dipakai lagi di `lang/en`.
- `errors/portal-mobile-only.blade.php:22`: hapus label teknis `403 · /{{ request()->path() }}` (kode status HTTP tetap 403 di respons, hanya labelnya yang tidak ditampilkan).
- Test: `HelpPageTest.php` dihapus karena fiturnya dihapus atas keputusan pemilik (catat di laporan); sesuaikan `NavigationAndActionPermissionsTest.php` dan `P29CompanyModuleEnhancementsTest.php`; tambah assertion `GET /help` → 404 dan sidebar tidak memuat "Bantuan".

### 5. Test
- Perbarui `SidebarSubmenuTest`, `SidebarLeaveOvertimeMenuTest`, `NavigationAndActionPermissionsTest`, `AdminDashboardMetricsTest`, `DashboardRolePayloadTest` sesuai ATURAN TEST.
- Test baru (boleh di `RoleSplitAccessTest` dari PERAN-1 atau file baru `RoleSplitNavigationTest`): untuk tiap peran (company_admin, manager_hrd, ceo) **setiap tautan di sidebar** mengembalikan 200 (render dashboard, ambil semua `href` dari `<nav>` sidebar, GET satu per satu). Ini penjaga utama "tidak ada menu ke 403".
- Admin: HTML beranda tidak memuat kata "Payroll" atau nominal gaji.

## Cek lulus
- [ ] Tidak ada tautan sidebar yang 403 untuk Admin, Management, CEO (test otomatis).
- [ ] CEO, super admin, R&D Leader, Taiwan: sidebar sama seperti sebelum fase (bandingkan HTML atau screenshot).
- [ ] Admin tidak melihat nominal gaji di mana pun yang disentuh fase ini.
- [ ] Screenshot Terang/Gelap 1280 dan 375 px untuk beranda + sidebar 3 peran dibandingkan dengan prototipe, atau "KODE SELESAI - UJI MANUAL TERTUNDA" dengan daftar uji.
- [ ] Gate hijau, `npm run build` lulus.

## Daftar uji manual untuk pemilik (sertakan di laporan)
1. Login Admin perusahaan: menu hanya Akses/Sistem/Lainnya; buka setiap menu, tidak ada 403; tidak ada angka gaji.
2. Login Management: tambah karyawan baru → akun login terbentuk sebagai karyawan; daftarkan/setujui wajah; siapkan payroll → Finalisasi → unduh Rekap dan File bank.
3. Login CEO: menu dan beranda sama seperti sebelumnya; KPI Biaya gaji mengikuti payroll yang baru difinalisasi.
4. Login Admin: buka Pendaftaran wajah, lihat aksi Management tadi tercatat dengan nama pelaku.
