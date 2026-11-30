# Fase VIS-4b — Beranda CEO, Taiwan, Admin perusahaan, Super admin, karyawan

> Repo: **web**. Ukuran: M. Prasyarat: VIS-4a selesai (komponen `x-ui.hero`, `x-ui.steps`, `x-ui.stacked-bars`).
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. ✔ Titik cek: demo beranda 7 peran.
> Bukti: `bukti/ceo-home-light.png`, `bukti/tw-home-light.png`, `bukti/admin-home-light.png`, `bukti/super-home-light.png`, `bukti/emp-home-light.png`.

## Fakta kode (diverifikasi 30 Nov 2026)
- Partial: `resources/views/dashboard/_ceo.blade.php` (177), `_taiwan.blade.php` (264), `_admin.blade.php` (214), `_platform.blade.php` (195); pemilihan `dashboard.blade.php:32-40`. Payload `DashboardRolePayloadService.php` (ke pusat `:60-72`), `TaiwanDashboardService`, `AdminDashboardService`, `ConfigHealthService`.
- **CEO** sekarang: 4 kartu pastel (Kehadiran rata-rata, Karyawan aktif, Biaya gaji Nov "Rp 0 −100% vs Okt", Lembur "34jam"), "Menunggu persetujuan Anda" (daftar + "0 hari menunggu"), "Payroll November 2026 Rp 0", "Tren kehadiran" (7H/14H/30H, kosong), "Distribusi departemen".
- **Taiwan** sekarang: banner baca-saja, 5 kartu (Headcount, Kehadiran rata-rata "—", Biaya gaji "Rp 0 −100%", Lembur, Turnover), "Tren headcount 6 bulan", "Pengajuan ke pusat menunggu", "Biaya gaji per departemen · Okt", "Sorotan risiko".
- **Admin** sekarang: "Kesehatan konfigurasi" (`_admin.blade.php:58-100`, kosong bila `$healthTotal = 0`, empty state `:99`), "Perlu perhatian", 4 kartu KPI, tabel "Aktivitas audit terbaru" mentah (Pengguna masuk, "User #2", "email, name, two_factor").
- **Super admin** sekarang: 4 kartu pastel, "Tenant mendekati batas kuota" (kosong), "Kesehatan layanan", "Akses cepat" (4 pil), 6 kartu tautan besar (dobel dengan sidebar).
- **Karyawan**: login web → `settings.account` (banner merah "Absen, cuti, dan slip gaji ada di aplikasi HRMS" + formulir lengkap). Prototipe: kartu tunggal "Gunakan aplikasi HRMS di ponsel Anda" (`prototipe-web.html:794-800`) + menu Akun saya. Route `app.mobile` sudah ada.

## Target (prototipe)
**CEO** (:754-772): banner tipis atas "Pantau saja · kecuali keputusan pengajuan ke pusat yang menunggu CEO" → kepala "Selamat pagi, <nama>" + seg Bulan ini/Kuartal/Tahun + Cetak → hero "Pengajuan ke pusat menunggu Anda · langkah 3 dari 4" (total rupiah, n pengajuan · berikutnya Taiwan, chip per pengajuan, Tinjau, "Sudah disetujui Lead dan GM") / hero tenang → strip: Kehadiran rata-rata (+ bulan lalu, selisih poin), Karyawan aktif (+ masuk/keluar), Biaya gaji <bulan> ("Disiapkan Management"/"Final · slip terbit <tgl>"; ⏸K4 tautan), Lembur bulan ini (jam + estimasi biaya + jumlah orang) → dua kolom: Kehadiran per minggu (bertumpuk) + Orang per departemen (bar) → "Posisi pengajuan ke pusat" (`x-ui.steps` 4 tahap: jumlah + total per tahap, tahap CEO disorot). Hapus "Payroll November Rp 0" terpisah dan "Tren kehadiran" 7H/14H/30H.

**Taiwan** (:775-792): banner "Baca saja · kecuali langkah 4 pengajuan ke pusat" → kepala + Unduh ringkasan → hero "langkah 4 dari 4" dalam NT$ (dan rupiah), "Sudah disetujui Lead, GM, dan CEO" → strip: Karyawan aktif (n departemen), Kehadiran rata-rata (bulan terkunci terakhir · final; kosong → "Belum ada bulan dikunci"), Gaji bersih <bulan> (Rp + NT$ · status), Pengajuan ke pusat (bulan ini) → dua kolom: Posisi pengajuan ke pusat + Gaji bersih per departemen (bar, Rp). Hapus Tren headcount, Turnover, Sorotan risiko, Lembur (tidak ada di prototipe).

**Admin** (:802-813): kepala "Selamat pagi" · "<perusahaan> · n karyawan aktif" + Pengaturan (sekunder) + Undang pengguna (utama) → dua kolom: **Persiapan sistem** (bar progres + 8 ceklis: Lokasi kantor & radius, Jam kerja, Kuota cuti <tahun>, Hari libur <tahun>, Akun login (+ belum verifikasi 2 langkah · Lihat), Alur persetujuan, Pendaftaran wajah (n belum daftar · Ingatkan), NPWP perusahaan (Isi)) + kolom kanan: strip 2 sel (Hadir hari ini n/total, Pengajuan berjalan) dan **Aktivitas terbaru** (kalimat manusia: "<pelaku> <aksi> <objek>", detail, waktu; tautan Audit trail). Ceklis dari `ConfigHealthService` (tambah butir yang belum ada hanya bila datanya ada; sisanya DATA BELUM ADA). Kalimat aktivitas dari `AuditLog` dengan peta aksi → kalimat ID/EN; jangan tampilkan nama kolom mentah.

**Super admin** (:816-818): kepala "Beranda" (nama baku) · "n tenant · n pengguna" + seg 7 hari/30 hari/12 bulan + Tambah tenant → `.note.ok` status layanan (dari data status yang ada) → strip: Tenant aktif, Pengguna aktif 30 hari, Absen tercatat, Mendekati kuota → tabel tenant (seg Semua/Aktif/Percobaan, cari, kolom Perusahaan, Domain email, Paket, Kursi bar, Aktivitas 30 hari, Status, aksi). Hapus Akses cepat dan 6 kartu tautan.

**Karyawan**: `dashboard` untuk peran employee menampilkan kartu tunggal prototipe (judul, penjelasan, tombol Ke Akun saya / Aplikasi mobile / Keluar). Login web karyawan mendarat di halaman ini, bukan formulir akun. `settings.account` untuk karyawan: hapus banner merah ganda (pesan sudah di beranda).

## Tugas
1. Ubah ke-4 partial + tampilan karyawan sesuai target; data baru disiapkan di service yang ada (`DashboardRolePayloadService`, `TaiwanDashboardService`, `AdminDashboardService`, `ConfigHealthService`).
2. `AuditLog` → kalimat: buat satu formatter (service/presenter) yang dipakai Beranda Admin dan halaman Audit trail (VIS-9).
3. 375 px: semua tersusun satu kolom; tabel tenant dapat digeser dengan tanda (VIS-2).

## Test
- Perbarui `AdminDashboardMetricsTest`, `DashboardRolePayloadTest`, test beranda CEO/Taiwan/platform yang memeriksa teks lama.
- Test baru: Admin tanpa NPWP → ceklis NPWP belum selesai; CEO dengan 0 pengajuan `pending_ceo` → hero tenang; karyawan login web → mendarat di kartu aplikasi mobile.

## Cek lulus
- [x] `pair.cjs` 5 peran (terang/gelap, 1280/375) sesuai target; selisih ⏸/DATA BELUM ADA ditulis: ⏸K4 tautan "Biaya gaji" CEO menuju `reports.payrolls`; tidak ada duplikasi banner Taiwan.
- [x] Tidak ada angka "Rp 0 −100%" ketika periode bulan ini belum dibuat: tampil "Belum dibuat" dengan teks "Disiapkan Management".
- [x] Gate hijau (`pint` passed, `phpstan` 1 error pre-existing di `ApprovalApiController.php:177`, `check-translations.php` 0 missing, `npm run build` passed, `php artisan test` 1604 tests: 1603 passed, 1 skipped pre-existing).
