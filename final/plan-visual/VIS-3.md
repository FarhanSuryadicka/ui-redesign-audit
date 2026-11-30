# Fase VIS-3 — Bingkai aplikasi: sidebar, topbar, blok bawah

> Repo: **web**. Ukuran: M. Prasyarat: VIS-2 selesai.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. ✔ Titik cek: demo sidebar semua peran ke pemilik.
> Butir ⏸ menunggu jawaban K1–K5 di README.

## Tujuan
Sidebar setiap peran sama dengan `ROLES[...].menu` di `prototipe-web.html:531-577`: kelompok, urutan, nama, badge. Topbar dan blok bawah sidebar mengikuti prototipe.

## Fakta kode (diverifikasi 30 Nov 2026)
File utama: `resources/views/components/sidebar.blade.php` (812 baris).
- Variabel peran `:2-12`; `$isManagement = $isCeo || $isGm` `:9` → CEO dan GM berbagi satu blok.
- Hitungan badge inline `:14-64` (diganti sumber tunggal di VIS-1a B3).
- Kepala: `<x-product-mark>` (baris "HRMS") + blok tenant `.ws` (`:~100-115`) → dua blok merek; prototipe hanya satu blok tenant (logo + nama + "HRMS").
- Item Persetujuan `:137-146` label `navigation.inbox` ("Inbox").
- Super admin `:151-189`: kelompok "Manajemen Tenant & SaaS", "Akses & Keamanan Global", "Sistem & Integrasi"; label "Perusahaan & Klien", "Paket & Kuota", "Manajemen Pengguna", "Audit Trail Sistem", "Integrasi Gateway & API"; beranda "Dashboard Platform".
- Admin perusahaan `:190-280`: sudah dekat prototipe (Akses / Sistem / Lainnya) dari PERAN-2; label "Kehadiran" tampil "Absensi" (`navigation.attendances`), "Pendaftaran Wajah" kapital.
- Management (GM + CEO) `:281-550`: kelompok "Monitoring & Kedisiplinan" `:282`, "Kontrol Biaya & Payroll" `:440`, "Analitik & Komunikasi" `:510`; label "Monitoring Presensi" `:288`, "Direktori Karyawan" `:416`, "Laporan Eksekutif" `:515` (+ submenu "Laporan Biaya Payroll", "Laporan Pengeluaran"), "Pengumuman Perusahaan" `:540`. CEO melihat Departemen/Tim/Jabatan (bukti `bukti/ceo-*`, report: `/departments`, `/teams`, `/positions` 200).
- R&D Leader `:551-605`: "Tim Teknologi & R&D" `:555`, "Anggota Tim Dev" `:558`, "Kehadiran Tim" `:562`, "Pengajuan & Klaim" `:571`, "Informasi" `:593`, "Dokumen Bersama" `:602`.
- Taiwan `:606-680`: "Kantor Pusat Taiwan" `:609` (Pengajuan ke pusat), "Pantauan" `:619` (Karyawan, "Absensi" `:626`, Cuti & izin, Lembur), "Keuangan" `:637` ("Payroll" `:640`, Reimburse), "Laporan" `:647`.
- Karyawan `:683-700`: Akun Saya, Keamanan & 2FA, Aplikasi mobile.
- Blok bawah `.sidebot` (`:~729-812`): Pengaturan (+ submenu 7 item untuk Admin), Akun Saya, Notifikasi, kartu pengguna dengan tombol keluar. Prototipe: hanya Pengaturan (Admin/Super) + kartu pengguna (klik → Akun saya); notifikasi di topbar.
- Topbar: `resources/views/layouts/app.blade.php:224-~310` breadcrumb (logika per route), `:313` dropdown "+ Buat" (tidak ada di prototipe), tombol ID/EN, tema, notifikasi.
- CSS sidebar `resources/css/clean-ui.css:76-112`.

## Target menu (dari prototipe; nama sesuai README "Nama halaman baku")
| Peran | Atas | Kelompok |
|---|---|---|
| Super admin | Beranda | **Tenant**: Perusahaan (badge jumlah), Paket & kuota · **Akses**: Pengguna (badge), Peran & izin, Audit trail · **Sistem**: Status layanan, Integrasi · bawah: Pengaturan platform |
| Admin perusahaan | Beranda | **Akses**: Pengguna (badge jumlah akun), Audit trail (⏸K2: tanpa Peran & izin) · **Sistem**: Pendaftaran wajah, Struktur organisasi, Kehadiran · **Lainnya**: Pengumuman, Dokumen · bawah: Pengaturan |
| Management (GM) | Beranda, Persetujuan (badge) | **Tim**: Kehadiran, Cuti & izin, Lembur · **Data**: Karyawan (badge jumlah), Pendaftaran wajah, Struktur organisasi · **Keuangan**: Reimburse & ke pusat, Penggajian (badge 1 bila periode belum final) · **Lainnya**: Laporan, Pengumuman, Dokumen |
| R&D Leader | Beranda, Persetujuan (badge) | **Tim Technology** (nama departemen dari data): Kehadiran tim, Anggota tim (badge), ⏸K5 Cuti tim · **Pengajuan**: Pengajuan ke pusat · **Lainnya**: Dokumen |
| CEO | Beranda, Persetujuan (badge) | **Pantau**: Karyawan (badge), Pengajuan ke pusat, ⏸K4 Biaya gaji (→ `reports.payrolls`), Laporan |
| Taiwan | Beranda, Persetujuan (badge) | **Pantau**: Kehadiran (→ `attendances.recap`), Karyawan, Penggajian, Pengajuan ke pusat, Laporan (⏸K3: tanpa Cuti & izin, Lembur, Reimburse) |
| Karyawan | Aplikasi mobile (`app.mobile`), Akun saya | — |

Submenu: prototipe tidak memakai submenu. Halaman turunan (Rekap bulanan, Evaluasi, Kuota cuti, Tambah/Impor/Resign karyawan, Tim, Jabatan, Riwayat/Komponen/Per departemen/Evaluasi payroll, laporan per modul) diakses dari tab/tombol di halaman induknya (dibuat di VIS-6–VIS-8). Sampai fase itu selesai, **pertahankan** submenu agar tidak ada halaman yang kehilangan jalan masuk; hapus submenu di fase yang menambahkan jalan masuk penggantinya.

## Tugas
1. Pisahkan blok CEO dari GM (`$isManagement`) agar menu CEO sesuai tabel; jangan mengubah izin (Departemen/Tim/Jabatan tetap bisa dibuka lewat URL bila diizinkan, hanya tidak di menu CEO).
2. Ubah kelompok, urutan, dan label semua peran sesuai tabel. Badge dari sumber tunggal VIS-1a B3; badge jumlah (Pengguna, Karyawan, Perusahaan) dari controller/composer, bukan query di Blade.
3. Kepala sidebar: satu blok tenant (logo/inisial, nama perusahaan, sub "HRMS"); hapus baris `<x-product-mark>` di sidebar (tetap dipakai di halaman login).
4. Blok bawah: hapus "Akun Saya" dan "Notifikasi" dari sidebar; kartu pengguna menjadi tautan ke `settings.account` dengan chevron; tombol keluar pindah ke halaman Akun saya dan menu kartu pengguna (tetap satu klik + konfirmasi bila sudah ada). Notifikasi tetap di ikon lonceng topbar (sudah ada).
5. Admin: submenu Pengaturan (7 item) dihapus; hub `settings.index` sudah memuat semua tautan.
6. ⏸K1 Topbar: hapus dropdown "+ Buat" (`layouts/app.blade.php:313`). Pastikan setiap aksi di dalamnya punya tombol di kepala halaman terkait.
7. Breadcrumb topbar: satu tingkat "Beranda › <Nama baku>" seperti prototipe; untuk halaman turunan "<Induk> › <Halaman>". Rapikan logika per route `app.blade.php:224-310` memakai peta nama baku (array/config), bukan `if` per route.
8. Taiwan & karyawan: label "Akun & bahasa" → "Akun saya".

## Test
- `RoleSplitNavigationTest` (dari PERAN-2) diperluas ke 7 peran: setiap tautan sidebar 200, urutan label sesuai tabel.
- Perbarui `SidebarSubmenuTest`, `SidebarLeaveOvertimeMenuTest`, `LocalizationTest`, `RbacAuthorizationTest::test_each_role_can_log_in_and_only_sees_its_navigation`, `NavigationAndActionPermissionsTest` sesuai label baru (ATURAN TEST).

## Cek lulus
- [x] Screenshot sidebar 7 peran (terang/gelap) berdampingan dengan prototipe: kelompok, urutan, label, badge sama (sesuai jawaban K1–K5).
- [x] Tidak ada tautan sidebar ke 403; tidak ada halaman yang kehilangan jalan masuk (daftar route di laporan).
- [x] 375 px: menu laci terbuka/tutup, kartu pengguna terlihat (`overflow375=0` di `report.json`).
- [x] Gate hijau.
