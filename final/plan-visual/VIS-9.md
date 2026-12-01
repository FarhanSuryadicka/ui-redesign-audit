# Fase VIS-9 — Halaman Admin & Super admin, Pengumuman, Dokumen, Notifikasi, Akun saya

> Repo: **web**. Ukuran: M. Prasyarat: VIS-8 selesai.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. Bukti: `bukti/admin-{settings,users,audit,ann,docs}-light.png`, `bukti/gm-{ann,docs}-light.png`, `bukti/super-{tenants,plans,users,roles,audit,status,integ,psettings}-light.png`, `bukti/emp-home-light.png` (Akun saya karyawan).

## Tujuan
Sesuai `prototipe-web.html:1079-1133` (Pengaturan, Lokasi kantor, Alur persetujuan, Pengguna, Audit trail, halaman super admin, Notifikasi, Akun saya) dan `PAGES.ann`/`PAGES.docs` (:1073-1078).

## Fakta kode (diverifikasi 30 Nov 2026)
- Pengaturan: `resources/views/settings/index.blade.php` (306 baris; daftar kartu `:~20-50`, render kartu terkunci `:97`). Judul "Pengaturan Akun & Informasi Sistem"; hub 3 kelompok + kelompok "Keuangan & sistem" (diperbaiki VIS-1b B10) + **di bawah hub**: formulir Profil Pengguna, Ubah Kata Sandi, Preferensi Bahasa, Informasi Aplikasi & Sistem. Kartu hub hanya judul + deskripsi, tanpa nilai sekarang. Tombol "Akun saya" di kepala.
- Pengguna: `resources/views/users/index.blade.php` (258 baris; tab peran `:39` dengan `$roleCounts` dari `app/Http/Controllers/UserController.php:83-91`). Judul "Pengguna & akses", breadcrumb "Pengaturan › Manajemen Pengguna", tombol kembali "Pengaturan", Tambah manual + Undang pengguna (dobel dengan topbar), catatan Management sebagai teks polos; tabel Pengguna, Role, Karyawan terkait, Status akun, 2FA, Login terakhir, aksi `…`.
- Audit trail: `resources/views/audit-logs/index.blade.php`; isi mentah ("Pengguna masuk", "User #2", nama kolom).
- Pengumuman: `resources/views/announcements/index.blade.php` (263 baris): tab "Dokumen & Berkas | Pengumuman", 4 kartu pastel, chip 0, Filter, kolom kanan terpotong, Ekspor + Buat Pengumuman.
- Dokumen: `resources/views/shared_files/index.blade.php` (395 baris): tab sama, 5 kartu (ke-5 jatuh), "0 (0 B)", "0.0 / 1,024 MB", empty state + Unggah dobel, Buat Folder + Unggah File Baru; sub-judul menyebut "Taiwan Account".
- Akun saya: `settings.account` (formulir panjang: Foto, Profil, Kontak, Data kepegawaian, **Bahasa Tampilan** dan **Preferensi & Zona Waktu** (bahasa muncul 2×), Keamanan & 2FA, Sesi, Ubah sandi, 2FA, Aktivitas keamanan) — lihat `bukti/emp-account-web.png` (karyawan) dan `bukti/catatan-audit-30nov.md`.
- Super admin: `resources/views/companies/*`, `platform/*` (plans, status, users, settings, integrations, roles). Umumnya sudah mendekati prototipe; selisih utama: kartu pastel tambahan, breadcrumb "Pengaturan › Kelola Perusahaan & Klien (Tenants)", tombol Filter, judul tidak baku.

## Target
1. **Pengaturan (Admin)**: hub saja. Kepala "Pengaturan" · "<nama perusahaan>" + kotak "Cari pengaturan" (saring kartu di sisi klien). Kelompok: Perusahaan (Profil perusahaan, Lokasi kantor, Pengguna & akses), Waktu & kehadiran (Jam kerja & lembur, Cuti & hari libur, Absen wajah), Persetujuan & pengingat (Alur persetujuan, Pengingat). Setiap kartu: ikon, judul, deskripsi, **nilai sekarang** berwarna (hijau beres / oranye perlu tindakan): "NPWP belum diisi", "1 lokasi · 100 m", "20 pengguna", "08:00 – 17:00 · toleransi 10 mnt", "12 hari · 20 libur", "Kemiripan 0,45", "Lokal: GM · ke pusat: 4 langkah", "3 aktif" (dari setting yang ada; yang tidak ada → tanpa nilai). Formulir akun, bahasa, info sistem **dipindah** ke Akun saya. Super admin tetap ke `platform.settings.edit`.
2. **Formulir pengaturan** (Lokasi kantor, Alur persetujuan, dll.): kepala dengan Batal + Simpan (utama) di kanan atas, isi dua kolom (peta | formulir) untuk lokasi; alur persetujuan berupa tabel Jenis, Langkah, Pemutus, Batas waktu, aksi. Ubah hanya susunan; field dan validasi tetap.
3. **Pengguna (Admin)**: kepala "Pengguna" · "n akun · <perusahaan>" + Undang pengguna (utama); "Tambah manual" ke menu `…`; hapus tombol kembali. Catatan `.note` "Data karyawan dikelola Management…". Bilah: cari + pilihan peran (dropdown, bukan tab dengan hitungan). Tabel: Pengguna, Peran, Verifikasi 2 langkah (pill Aktif/Belum), Login terakhir ("Hari ini 07:46"/"Belum pernah"), `…`. Kolom "Karyawan terkait" dan "Status akun" pindah ke detail.
4. **Audit trail**: kepala + Ekspor; bilah cari pelaku/objek + aksi; tabel Waktu, Pelaku (avatar + nama), Aksi (kalimat dari formatter VIS-4b), Objek (nama, bukan "User #n"). Super admin: + kolom/filter Tenant.
5. **Pengumuman**: tab Dokumen/Pengumuman dihapus (menu terpisah). Kepala "Pengumuman" · "n terbit · dibaca n dari n karyawan" + Buat pengumuman (utama); Ekspor ke `…`. Tabel Judul (+ ringkasan), Penerima, Dibaca (bar n/n), Status (pill Terbit <tgl>/Draf/Terjadwal), aksi (`…` atau "Lanjutkan" untuk draf). Hapus kartu pastel dan chip 0.
6. **Dokumen**: tab dihapus. Kepala "Dokumen" · "n dokumen · <terpakai> dari <kuota>" (format ID) + Unggah dokumen (utama, Admin/GM); Buat folder ke `…`. Tabel Nama, Dibagikan ke, Wajib dibaca (n/n sudah), Diperbarui, Buka. Lead: sub "Dokumen untuk tim <dept> dan pimpinan", tanpa unggah. Empty state tanpa tombol (sudah di kepala). Hapus kartu.
7. **Notifikasi**: kepala "Notifikasi" · "Hanya yang relevan untuk peran Anda" + Tandai semua dibaca; satu kartu daftar (ikon, judul, detail, umur). Isi sudah benar setelah VIS-1b B7.
8. **Akun saya** (semua peran web): kepala "Akun saya" · "<nama> · <peran>" + Keluar (merah garis). Dua kolom: **Profil** (nama, bahasa tampilan — **satu kali**, zona waktu) dan **Keamanan** (kata sandi "Diubah <tgl> · Ganti", verifikasi 2 langkah, sesi aktif). Formulir ganti sandi/2FA terbuka dari tautan (modal/bagian bisa dilipat), bukan semua formulir terbuka. Karyawan: + Data kepegawaian (baca saja). Info aplikasi (versi, zona) jadi baris kecil di bawah.
9. **Super admin**: judul baku, hapus kartu pastel tambahan di Perusahaan/Paket/Pengguna/Status, breadcrumb satu tingkat, filter langsung tanpa tombol Filter. Perusahaan memakai tabel tenant yang sama dengan Beranda super admin (VIS-4b).

## Tugas
1. Susun ulang view di atas; nilai sekarang di hub dan formatter audit disiapkan di controller/service.
2. Pindahkan formulir akun dari `settings/index.blade.php` ke `settings.account`; hapus duplikasi bahasa.
3. Pengumuman & Dokumen: hapus tab silang; pastikan route masing-masing tetap.

## Test
- Perbarui test Pengaturan (`AuditP32DeviationsTest`, `CompanyPolicySettingsTest`), Pengguna (`AdminManagementTest`, `AuditP35DeviationsTest`), Pengumuman, Dokumen, Akun yang memeriksa teks lama.
- Test baru: halaman Akun saya memuat pilihan bahasa tepat satu kali; hub Pengaturan Admin menampilkan "NPWP belum diisi" bila NPWP kosong.

## Cek lulus
- [x] `pair.cjs` admin (settings, users, audit, ann, docs), gm (ann, docs), super (8 halaman), terang/gelap, 1280/375.
- [x] Tidak ada formulir akun di halaman Pengaturan; bahasa satu kali di Akun saya.
- [x] Gate hijau.
