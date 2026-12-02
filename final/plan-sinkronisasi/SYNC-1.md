# Fase SYNC-1 — Shell Global, Sidebar per Role & Hierarki Komponen

> Repo: **web** (`hrms-system-web`) · Ukuran: M · Acuan: `../../prototipe-web.html`
> Aturan kerja: `PROMPT-MASTER-SYNC.md` (wajib dibaca dulu).

## Tujuan
Menyelaraskan kerangka utama (sidebar, topbar, breadcrumb, banner read-only, link kartu, dan state aktif Employee) pada semua 7 role agar identik dengan `prototipe-web.html`.

## Temuan Audit & Bukti
1. **Menu sidebar hilang**:
   - **Admin Perusahaan** (`./bukti/admin-perusahaan-dashboard-live.png`): tidak ada `Peran & izin` (atau cek apakah memang hanya super admin sesuai `plan-peran/README.md` — jika `Peran & izin` khusus super admin, pastikan `Pendaftaran wajah` dan `Struktur organisasi` tampil di grup `SISTEM` dan `Pengaturan` dipindah ke footer sidebar).
   - **Management** (`./bukti/management-dashboard-live.png`): `Pendaftaran wajah` dan `Struktur organisasi` hilang di grup `DATA`.
   - **R&D Leader** (`./bukti/rd-leader-dashboard-live.png`): `Cuti tim` hilang di grup `TIM TECHNOLOGY`, dan tombol primer `+ Ajukan ke pusat` hilang di header beranda.
2. **Sidebar Brand & Footer (semua role)**:
   - Nama tenant `Perseverance Technology Indonesia` wrap 2 baris pada Management/CEO/R&D/Taiwan/Employee (prototipe `truncate` 1 baris).
   - Tombol `Keluar` di luar kartu profil menyempitkan kartu profil sehingga nama terpotong (`Admin Perusaha...`, `Audit Managem...`).
3. **Topbar Breadcrumb**:
   - Halaman level-1 sidebar menampilkan `Beranda > [Halaman]` + tombol `<`, sedangkan prototipe langsung menampilkan `[Halaman]`.
4. **Banner Read-Only (CEO & Taiwan Account)**:
   - Live menempatkan banner di dalam `<main>` di bawah topbar; prototipe menempatkannya di atas topbar full-width (`./bukti/ceo-dashboard-live.png`, `./bukti/taiwan-dashboard-live.png`).
5. **Link Header Kartu**:
   - Live memakai tombol bordered (`Audit trail`, `Buka semua`, `Lihat kehadiran`, `Rekap bulanan`, `Buka`, `Laporan`, `Semua pengajuan`, `Penggajian`); prototipe memakai text link merah (`.lk`).
6. **Employee (`/dashboard`)**:
   - `./bukti/employee-dashboard-live.png`: item `Aplikasi mobile` di sidebar tidak aktif merah, breadcrumb `Beranda` (seharusnya `Aplikasi mobile`), dan tombol `Ke Akun saya` merah primer (prototipe 3 tombol netral sejajar).
7. **Error 500 / 403 & Gate Menu Tidak Konsisten**:
   - **`/employees` HTTP 500** (`no such table: teams` di SQLite lokal — cek status migrasi `php artisan migrate`).
   - **`/face-enrollments` HTTP 403** untuk `company_admin` dan `manager_hrd` (padahal `Persiapan sistem` di beranda Admin menyebut pendaftaran wajah).
   - **`/settings` Admin Perusahaan**: kartu `Pengaturan payroll` (`/payrolls/settings`) tampil terbuka lalu 403 saat diklik, sedangkan `Komponen gaji` (`/payrolls/components`) malah 200.
   - **`/leave-requests` HTTP 403** untuk `rd_leader` (menyebabkan menu `Cuti tim` absen).
   - **`/users/invitations`**: status 200 dengan `<title>` kosong dan `<h1>` `null`.
8. **Dark Mode & Mobile (`./bukti/management-dashboard-dark-live.png`, `./bukti/management-dashboard-mobile-dark-live.png`)**:
   - Sudah **lulus** (kontras rapi, `hOverflow: false` tanpa geser samping).

## Tugas
1. Inspeksi `resources/views/components/sidebar.blade.php`, `resources/views/layouts/app.blade.php`, dan view beranda terkait (`dashboard.blade.php` / partial per role).
2. Perbaiki daftar menu sidebar untuk `company_admin`, `manager_hrd`, dan `rd_leader` (pastikan route & gate `@can` konsisten dengan izin dari `PERAN-1`).
3. Terapkan `truncate` 1 baris pada brand tenant di sidebar dan rapikan footer profil agar nama peran/user tidak terpotong.
4. Sesuaikan breadcrumb topbar untuk halaman level-1, pindahkan slot banner read-only CEO/Taiwan ke atas topbar, dan ubah tombol header kartu menjadi text link merah (`.lk`).
5. Perbaiki active state sidebar, breadcrumb, dan styling tombol pada halaman Employee `/dashboard`.

## Cek Lulus
- [x] `./vendor/bin/pint --test` lulus
- [ ] `./vendor/bin/phpstan analyse --memory-limit=2G` (0 error di file SYNC-1; 1 error pre-existing di `ApprovalApiController.php:177`)
- [ ] `php artisan test` (1619/1622 lulus; 2 gagal pre-existing di `_gm.blade.php:75` dan `AttendanceCorrectionApiTest:114`, 1 skipped)
- [x] `npm run build` lulus
- [x] Screenshot ulang ke-7 role menunjukkan sidebar, breadcrumb, banner read-only, dan link kartu sesuai `prototipe-web.html` (diverifikasi via `chrome-devtools-full` pada `http://127.0.0.1:8000` untuk 7 role: `super_admin`, `company_admin`, `manager_hrd`, `ceo`, `rd_leader`, `taiwan_account`, `employee`)
