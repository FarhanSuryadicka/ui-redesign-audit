# Fase VIS-2 — Pola tampilan bersama

> Repo: **web**. Ukuran: M. Prasyarat: VIS-1b selesai.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`.

## Tujuan
Memperbaiki pola yang muncul di hampir semua halaman lewat CSS dan komponen bersama, sehingga satu perubahan memperbaiki puluhan layar sebelum fase per halaman dimulai. Susunan halaman tidak diubah di fase ini.

## Fakta kode (diverifikasi 30 Nov 2026)
- Kartu angka: komponen `resources/views/components/ui/kpi.blade.php` (dipakai 28 view: `grep -rl "<x-ui.kpi" resources/views`) + kartu yang ditulis manual dengan kelas `.kpi` di beranda (`resources/views/dashboard.blade.php`, `dashboard/_*.blade.php`) dan halaman lain. CSS `resources/css/clean-ui.css:994-1001` (`.kpis` grid 4 kolom dengan jarak 14px; `.kpi` kartu sendiri-sendiri; `.kpi.t1–t4` latar pastel `--tile1–4`), `:1205` (`.kpis.k5`), `:1375`.
- Prototipe: satu kartu strip `prototipe-web.html:140-151` (`.stats` grid, sel dipisah garis `border-left`, label 12.5px abu, angka 26px/800, sub 12px, titik warna opsional). Lihat `bukti/gm-home-light.png` (strip "Hadir tepat waktu · Terlambat · Cuti, sakit, izin · Belum absen").
- Angka menempel satuan: "34jam", "0orang", "3,7tahun" (`bukti/ceo-home-light.png`, `bukti/gm-ot-light.png`, `bukti/gm-rep-light.png`). `.kpi .v small` tanpa jarak kiri.
- Kartu ke-5 jatuh sendiri ke baris 2 (`bukti/gm-face-light.png`, `bukti/gm-docs-light.png`): halaman memakai `.kpis` 4 kolom untuk 5 kartu.
- Tabel: `.tbl-wrap{overflow-x:auto}` `clean-ui.css:267` tanpa tanda bisa digeser; kolom aksi terpotong ("Det…", "Prose…", "DIPUBLIKA…") di `bukti/gm-leave-light.png`, `gm-pay-light.png`, `gm-ann-light.png`, `gm-org-light.png`. Prototipe `.tw` `prototipe-web.html:178` + aksi baris tunggal (tombol utama atau `…` `:194-195`).
- Empty state: `resources/views/components/ui/empty.blade.php` + `.empty-state` `clean-ui.css:1116-1119` (padding 40px, ikon 56px). Contoh besar: "Kesehatan konfigurasi" Admin, Dokumen (tombol Unggah dobel: kepala halaman + kosong), Wajah.
- Chip filter bernilai 0 ditampilkan: Karyawan (Kontrak 0, Probation 0, Magang 0, Kontrak ≤30 hari 0), Kehadiran (Izin Telat 0, WFH 0), Reimburse (Dibayar 0, Ditolak 0), Pengumuman (Terjadwal 0, Draf 0, Diarsipkan 0). `.chip` `clean-ui.css:196-203`.
- Kepala halaman: komponen `resources/views/components/ui/page-header.blade.php` (`.mh`, slot `actions`), tetapi banyak view menulis kepala sendiri. Banyak halaman 3–4 tombol setara di kepala (Karyawan, Struktur organisasi, Reimburse, Pengguna).
- Istilah mentah/Inggris terlihat: "Paid" (Penggajian), "User #2", "email, name, two_factor" (audit Beranda Admin), "0 (0 B)", "0.0 / 1,024 MB" (Dokumen), "Reimbursement" (breadcrumb), "Payroll" (menu Taiwan).

## Tugas
1. **Strip angka** — ubah CSS `.kpis`/`.kpi` (`clean-ui.css:994-1001,1205,1375`) agar tampil seperti `.stats` prototipe: satu kartu berbingkai, sel dipisah garis, tanpa latar pastel (`.t1–t4` menjadi netral; titik warna kecil di label boleh dipertahankan sebagai penanda), ikon kotak `.ic-b` disembunyikan. Jumlah kolom mengikuti jumlah sel (`k3`, `k4`, `k5`; 375 px: 2 kolom dengan garis atas). Komponen `x-ui.kpi` tidak berubah API-nya. Token `--tile1–4` jangan dihapus bila masih dipakai di tempat lain (cek grep).
2. **Angka + satuan** — `.kpi .v small` dan pola sejenis diberi jarak (`margin-left` ≈ 4px, ukuran 14px, warna `--fnt`) seperti `prototipe-web.html:148`. Cari angka yang ditulis menempel di view (`grep -rn "}}jam\|}}orang\|}}hari\|}}tahun" resources/views`) dan pindahkan satuan ke `<small>`.
3. **Tabel** — `.tbl-wrap`: bayangan tepi kanan/kiri saat bisa digeser (CSS `background-attachment` atau JS kecil yang sudah ada di `resources/js`, cek dulu), kolom aksi terakhir `position: sticky; right: 0` dengan latar `--sf`. Aturan aksi baris: maksimal satu tombol + menu `…`.
4. **Empty state** — varian ringkas (`compact`) di `x-ui.empty`: padding 20px, ikon 40px; dipakai di dalam kartu. Aturan: bila kepala halaman sudah punya tombol utama yang sama, empty state tidak menampilkan tombol lagi. Terapkan aturan ini di halaman yang sekarang dobel (Dokumen, Wajah, Struktur organisasi, Pengumuman).
5. **Chip 0** — chip filter dengan hitungan 0 tidak ditampilkan, kecuali chip yang sedang aktif atau "Semua". Buat sebagai aturan di komponen/partial chip yang ada (cari `grep -rn 'class="chip' resources/views | head`), bukan per halaman bila memungkinkan.
6. **Kepala halaman** — `x-ui.page-header` mengikuti `.ph` prototipe (`prototipe-web.html:93-96`): judul 24px, sub-judul ringkasan angka, aksi rata kanan. Aturan: satu tombol utama (merah) per halaman, maksimal dua tombol sekunder; aksi lain pindah ke menu `…` atau ke halaman terkait. Fase ini hanya membuat aturan + komponen; penerapan per halaman di VIS-4–VIS-9.
7. **Nama halaman** — terapkan tabel "Nama halaman baku" README ke `h1`, breadcrumb, `<title>` setiap route di tabel (menu sidebar di VIS-3). Kunci terjemahan EN ikut.
8. **Istilah** — label status payroll, reimburse, cuti, lembur dari terjemahan yang ada (bukan nilai enum mentah); "User #n" di audit trail diganti nama pengguna bila ada (relasi sudah ada di model AuditLog, cek); format ukuran berkas memakai format ID (`1,8 MB`, `0 dari 1 GB`).

## Test
- Perbarui test yang memeriksa judul/breadcrumb lama (`grep -rn "Direktori Karyawan\|Manajemen Departemen\|Inbox persetujuan\|Pusat Laporan\|Monitoring Presensi\|Manajemen Pengguna" tests`).
- Test baru: render halaman Karyawan dengan 0 karyawan kontrak → tidak ada chip "Kontrak 0".

## Cek lulus
- [x] Screenshot berdampingan Beranda GM, Kehadiran, Lembur, Penggajian, Laporan (terang/gelap, 1280/375): strip angka seperti prototipe, tidak ada "34jam".
- [x] Tidak ada kolom aksi terpotong di Cuti, Penggajian, Pengumuman, Struktur organisasi pada 1280 px.
- [x] Tidak ada chip bernilai 0 selain yang aktif.
- [x] Judul/breadcrumb/menu memakai nama baku (judul & breadcrumb di VIS-2; menu sidebar di VIS-3).
- [x] Gate hijau.
