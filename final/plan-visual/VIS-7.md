# Fase VIS-7 — Karyawan, Pendaftaran wajah, Struktur organisasi

> Repo: **web**. Ukuran: M. Prasyarat: VIS-6 selesai.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. Bukti: `bukti/gm-emp-light.png`, `bukti/{lead,ceo,tw}-emp-light.png`, `bukti/gm-face-light.png`, `bukti/admin-face-light.png`, `bukti/gm-org-light.png`, `bukti/admin-org-light.png`.

## Tujuan
Sesuai `PAGES.emp` (`prototipe-web.html:993-1009`), `PAGES.face` (:1010-1014), `PAGES.org` (:1015-1022).

## Fakta kode (diverifikasi 30 Nov 2026)
- Karyawan: `resources/views/employees/index.blade.php` (550 baris). Judul "Direktori Karyawan"; kepala 3 tombol (Karyawan Resign, Import / Input Massal, Tambah Karyawan); chip tipe kontrak dengan nilai 0; dropdown Departemen + Tim; tabel dengan kotak centang massal (`:152,177`), kolom Shift (`:157,202-204`, selalu sama), Kontrak, Data wajah, Status (selalu "Aktif"), aksi Detail + Edit; paginasi 15.
- Tidak ada kolom atasan langsung di `employees` (cek migrasi: tidak ada `supervisor_id`/`reports_to`). Departemen punya `head_employee_id` (`database/migrations/2026_11_21_100004_add_structure_fields_to_departments_table.php`).
- Wajah: `resources/views/face-enrollments/index.blade.php` (396 baris). Judul "Pendaftaran Wajah Karyawan", breadcrumb "Karyawan › …"; tombol "Ingatkan n karyawan" (`face-enrollments.remind`, `:11-15`); 5 kartu angka (kartu ke-5 jatuh ke baris 2); tab Menunggu (default, sering 0 → empty state besar) / Disetujui / Ditolak / Belum daftar; cari + Filter. Kolom data: `employee_faces.reviewed_by` (`2026_10_14_083441_create_employee_faces_table.php:21`), `face_score`, `consistency_score`, `pose_scores`.
- Struktur organisasi: `resources/views/departments/index.blade.php` (165 baris). Judul "Manajemen Departemen"; kepala 4 tombol (Kembali ke Direktori `:16`, Posisi & Jabatan `:20`, Struktur Organisasi `:24`, Tambah Departemen); tabel No, Nama, Kode, Kepala `:63,95` (kosong), Lokasi `:64,98` (kosong), Jumlah, Hadir hari ini, Status, aksi Detail + Edit terpotong. Halaman Tim (`teams.index`) dan Jabatan (`positions.index`) terpisah.

## Target
**Karyawan** (GM; Lead "Anggota tim" = tim sendiri baca-saja; CEO/Taiwan baca-saja):
1. Kepala "Karyawan" · "n aktif · n belum daftar wajah"; aksi: Ekspor (sekunder, bila ada route ekspor) + Tambah karyawan (utama, pilihan Isi formulir / Unggah Excel → `employees.create` / `employees.import`). "Karyawan resign" jadi seg di bawah.
2. Bilah: seg Aktif (n) / Resign (n) (→ `employees.resigned`) · cari nama, NIK, email · chip departemen (Semua, <dept> n …) · chip garis putus "Belum daftar wajah n" (bila > 0) · chip "Kontrak ≤30 hari n" (bila > 0).
3. Tabel: Karyawan (nama + email), NIK, Departemen · Jabatan, Atasan (= kepala departemen dari `head_employee_id`; bila kosong "—"; label kolom "Kepala departemen" bila bukan atasan langsung — DATA BELUM ADA untuk atasan langsung), Status kerja (Tetap/Kontrak/Magang dari `employment_type`, label ID), Wajah (pill Terdaftar/Belum daftar), aksi `…` (Lihat, Ubah, Riwayat, Resign — sesuai izin).
4. Aksi massal: kotak centang muncul hanya setelah memilih "Pilih" di menu `…` kepala tabel, atau tetap ada tetapi tanpa kolom tambahan bila fitur massal dipakai pemilik — pertahankan fungsi, sembunyikan sampai dipakai.
5. Hapus kolom Shift dan Status akun (selalu sama); paginasi 25.

**Pendaftaran wajah** (Admin + GM, satu daftar):
1. Kepala "Pendaftaran wajah" · "n terdaftar · n belum daftar · n menunggu tinjauan"; aksi: Kirim pengingat (utama, `face-enrollments.remind`, hanya bila ada yang belum daftar).
2. Banner kuning: "Satu daftar untuk Admin dan Management. Wajah yang didaftarkan atau dihapus salah satu peran langsung terlihat di peran lain, lengkap dengan nama pelakunya."
3. Satu tabel semua karyawan aktif (bukan tab default Menunggu): urutan belum daftar → menunggu → disetujui; kolom Karyawan, Status (pill), Kemiripan (`face_score` 2 desimal), Anti-spoof (`consistency_score` bila itu maknanya — cek service; bila tidak ada padanan, DATA BELUM ADA), Didaftarkan (tanggal + "oleh <nama>" dari `reviewed_by`/audit), aksi "Ingatkan" (belum daftar), "Tinjau" (menunggu), `…`.
4. Filter status jadi seg kecil di atas tabel; 5 kartu angka dihapus (angkanya sudah di sub-judul).

**Struktur organisasi** (Admin + GM):
1. Kepala "Struktur organisasi" · "n departemen · n jabatan"; aksi: seg Departemen / Jabatan (→ `positions.index`, tampil dalam susunan sama) + Tambah departemen (utama).
2. Kartu per departemen (grid 2 kolom): ikon, nama, "Kepala: <nama>" atau "Kepala: Belum ditunjuk" (oranye), jumlah orang, menu `…` (Ubah, Tim, Nonaktifkan).
3. Tim (`teams.index`) diakses dari menu `…` departemen; hapus tombol "Kembali ke Direktori" dan "Struktur Organisasi".
4. Jabatan tanpa rentang gaji untuk Admin (aturan PERAN-1 tetap).

## Tugas
1. Susun ulang tiga view; data tambahan (kepala departemen, jumlah per dept, pelaku pendaftaran wajah) di controller.
2. Jalan masuk pengganti submenu Karyawan (Tambah, Impor, Resign) dan Struktur organisasi (Tim, Jabatan) ada di halaman → hapus submenu terkait di sidebar.
3. 375 px: kartu departemen 1 kolom; tabel dapat digeser dengan tanda.

## Test
- Perbarui test Karyawan/Wajah/Departemen yang memeriksa "Direktori Karyawan", "Manajemen Departemen", "Pendaftaran Wajah Karyawan", tombol lama.
- Test baru: Admin dan GM melihat baris pendaftaran wajah yang sama dengan nama pelaku; Admin tidak melihat rentang gaji di Jabatan.

## Cek lulus
- [ ] `pair.cjs` emp (GM, Lead, CEO, Taiwan), face (Admin, GM), org (Admin, GM) terang/gelap, 1280/375.
- [ ] Tidak ada halaman yang kehilangan jalan masuk setelah submenu dihapus.
- [ ] Gate hijau.
