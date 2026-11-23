# Plan Lanjutan — Perbaikan Hasil Audit Redesign HRMS

Dasar: `LAPORAN-AUDIT.md` dan tabel rinci di `raw/` (ID ditulis `<kode area>-<ID raw>`; tiap baris raw punya bukti `file:line` dan usulan perbaikan).
Cara kerja: sama seperti `final/plan/PROMPT-MASTER.md`. Satu agen mengerjakan satu fase, commit kecil, lalu berhenti dan menunggu review. Larangan mutlak tetap berlaku (tanpa push/merge, tanpa hex langsung, dan seterusnya).

## 0. Prasyarat (wajib sebelum P0)

Kesalahan terbesar ronde lalu adalah fase ditutup tanpa aplikasi pernah dijalankan.

1. **Siapkan runtime di satu mesin:**
   - PHP 8.x + Composer dan Node LTS, atau Docker, untuk web dengan database lokal dan seed akun semua peran;
   - Node + Expo untuk mobile, dengan emulator Android atau HP pengujian.
2. **Siapkan alat screenshot.** Playwright untuk web (1280 px dan 375 px, terang dan gelap) dan screenshot emulator untuk mobile (360 px, terang dan gelap). Simpan di luar repo.
3. **Buat branch kerja baru dari `main`,** misalnya `fix/audit-2026-11`, di kedua repo.
4. **Ubah aturan penutupan fase.** Fase **tidak boleh** ditulis SELESAI di PROGRESS bila:
   - screenshot terang/gelap per layar belum dibandingkan dengan mockup (00 §7);
   - ada route bernama yang dibangun FB untuk layar itu tetapi tidak dirujuk view, tanpa alasan tertulis.
5. **Tambah cek otomatis ringan** (skrip di `scripts/`):
   - semua view yang dirender controller harus ada;
   - semua `route('...')` di view harus ada;
   - jumlah `<div>` buka dan tutup per view harus seimbang;
   - semua `#i-*` yang dipakai harus ada di sprite;
   - tone `x-ui.status` hanya boleh dari daftar yang valid;
   - tidak boleh ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" di view atau screen.

   Kategori bug P0 ronde ini akan tertangkap otomatis oleh skrip ini.

## P0 — Kerusakan fungsional (kerjakan dulu, berurutan)

| Fase | Repo | Isi | ID temuan | Ukuran |
|---|---|---|---|---|
| P0-1 | web | **Data hilang saat simpan:** profil perusahaan, jenis cuti, atasan langsung, komponen gaji. Tiap kasus wajib punya feature test "simpan tanpa field X → nilai lama tetap" | W7-ADM-2, W7-ADM-3, W7-ADM-5, W8AB-A06, W8CD-B06 | S |
| P0-2 | mobile + web | **Alamat profil terhapus.** Tambah `address` di `GET /employee`, dan mobile hanya mengirim field yang berubah | MF56-B-01 | S |
| P0-3 | web | **Error 500:** route `reports.scheduled.download` → `reports.exports.download`; buat atau hapus view statistik pengumuman, jadwal laporan, dan payroll_overtime; buat view koreksi absen (index, create, show, beserta setujui/tolak) | W8CD-B01…B04, W8AB-A01 | M |
| P0-4 | web | **Area `/platform/*` super admin.** Buat 12 view sesuai mockup `web-superadmin.html`; minimal versi fungsional dulu, gaya menyusul di P2 | W8FG-F02 | L |
| P0-5 | web + mobile | **Form yang selalu 422:** kategori penolakan pengajuan ke pusat (chip sesuai mockup), kategori reimburse mobile (+ antrean offline), override 40 jam lembur, cuti mundur tanggal + lampiran, validasi jam lembur di mobile | W8CD-B05, W8FG-F01, MF4-B1, W8AB-A02, W8AB-A03, MF4-B9 | M |
| P0-6 | web | **Navigasi dan 403:** karyawan masuk ke halaman akun; sembunyikan Beranda/lonceng/link error yang 403; tombol Koreksi dan Buka Kembali hanya untuk peran yang diizinkan; tambah test per peran (klik setiap link sidebar → bukan 403) | W7-F7-1/2/3, W7-F8h-5, W8CD-B09/B10, W8AB-A32 | M |
| P0-7 | mobile | **Absen:** kembalikan peringatan pulang lebih awal; `restart()` wajib menjalankan cek GPS palsu dan cek di luar area; beri fallback jika kamera liveness tidak tersedia; kirim jumlah percobaan ke layar gagal | MF3-B1…B5 | M |
| P0-8 | mobile | **Inbox approver:** tangani tipe `attendance_correction` dan `attendance_review` (sembunyikan atau tampilkan benar), perbaiki hitungan badge, refetch setelah commit 5 detik, flush undo yang global, super admin tidak boleh menyetujui tahap Taiwan | MF56-B-03…B-08, MF56-B-11 | M |
| P0-9 | web | **Layout dan ikon rusak:** `</div>` berlebih, ikon sprite yang hilang, CSS halaman undangan, tone `wr`/`in` yang tidak valid, GET form yang bersarang di POST form | W7-ADM-1, W8AB-A04, W7-F7-4/5/6, W8FG-F03, W8AB-A07/A08, W8CD-B07/B11/B12 | S |

Titik cek pemilik setelah P0 selesai: demo semua peran di web dan mobile.

## P1 — Kebenaran data dan konten

| Fase | Repo | Isi | ID temuan | Ukuran |
|---|---|---|---|---|
| P1-1 | web + mobile | **Data palsu dan branding:** hapus fallback BCA/4821/alamat/`now()`; teks "PTI HRMS" dan "PT. Perseverance HRMS" diambil dari tenant dan `config/product.php`; ganti semua "Sapa"; hapus 中文 di cetak reimburse | MF4-B10/B11, W8CD-B08, W8CD minor Sapa, W8FG-F37, MF3 minor Sapa | S |
| P1-2 | mobile | **Data asli di layar absen dan Beranda:** jarak, detik, dan shift dari `params.attendance`; jumlah Alpa asli; banner wajah tidak salah saat masih memuat | MF3-B6, MF3-B9, MF3-B10 | S |
| P1-3 | mobile | **Status dan hitungan pengajuan:** cuti dibatalkan, lembur dibatalkan, reimburse dibayar atau revisi, hari kerja vs kalender (pakai `/leave-requests/context`), teks saldo per jenis cuti, sisa kuota lembur asli, rumus sisa lembur, tanggal ISO mentah | MF4-B3…B8, MF4-B13…B15 | M |
| P1-4 | web | **KPI dan hitungan:** kartu CEO, KPI pengumuman, "karyawan terdampak", chip Taiwan, link risiko, paket tenant hard-coded | W8AB-A05, W8CD-B13/B14, W8FG-F04/F05/F07 | S |
| P1-5 | web + mobile | **i18n dan teks:** EN untuk VerifyingView, OutsideReasonSheet, dan teks lain di raw; key mentah `reports.face_*` dan `users.status`; teks Inggris hard-coded di web; pesan error server mentah | MF3-B16, MF56 minor, W8CD-B15, W7 minor, W8AB-A31 | S |
| P1-6 | mobile + web | **Toggle ke pusat (G2):** mobile membaca `features.central_request_enabled`; web menyembunyikan tab dan statistik saat toggle mati | MF4-B2, MF56-M-07, W8CD (G2) | S |
| P1-7 | mobile | **Akun Taiwan dapat teks Admin:** baca `errors.account_role` | MF3-B8, MF56-B-02 | XS |

## P2 — Sambungkan fitur backend (FB) ke UI, per modul

Urutan mengikuti prioritas bisnis. Setiap fase membaca ulang bagian "Pembaruan 18 Nov" dokumen fase aslinya. Fase ditutup dengan daftar "route FB yang dipakai / tidak dipakai + alasan".

| Fase | Repo | Modul | ID temuan | Ukuran |
|---|---|---|---|---|
| P2-1 | mobile | Pengajuan: saldo dan bentrok cuti (G14/G37), estimasi lembur (G11), batal lembur / ingatkan GM (G15), detail reimburse (rincian, struk, catatan), kategori reimburse (G47), notifikasi (tipe dan status keputusan) | MF4-M1…M16, MF4-B12, MF4-B16 | L |
| P2-2 | mobile | Dokumen wajib-setujui (G12), slip offline, mode sembunyi nominal di detail slip | MF4-M (G12, slip) | M |
| P2-3 | mobile | Approver: riwayat dan filter, data G9/G10 di detail, `GET /approvals/{type}/{id}`, ringkasan dan tile Koreksi/Tinjau, Tim hari ini (`absent_employees`), preferensi notifikasi (G13), info tenant (G6) | MF56-M-01…M-09, MF56-B-07 | L |
| P2-4 | web | Akun dan karyawan: G18 (foto, sesi, bahasa, preferensi), G84 sesi aktif, `/app` (G83) beserta link, shell 403 karyawan (G86) | W7-F7-7, W7-F8h-1…4 | M |
| P2-5 | web | Admin perusahaan: G61–G65 (aksi cepat, reset/sesi pengguna, undangan, wajah/pengingat/kantor, shift/lembur, eskalasi) | W7-ADM-4…25 | L |
| P2-6 | web | SDM: dashboard per peran (G21), inbox `?open=` dan item koreksi (G22), hapus tombol setujui massal, resign (G25), impor (G23), departemen/posisi (G26/G27), skor wajah (G29) | W8AB-A09…A17 | L |
| P2-7 | web | Waktu: detail absen (G40), kunci rekap (G33), SP (G34), jadwal (G35), libur (G36), detail cuti (G37), kuota (G38), lembur 40 jam | W8AB-A18…A29 | L |
| P2-8 | web | Keuangan: periode payroll beserta aksinya (G41), evaluasi (G42), koreksi (G43), riwayat (G45), slip (G46), IDR+NTD dan SLA (G47–G49), halaman pengaturan payroll dan kurs | W8CD-M01…M14 | L |
| P2-9 | web | Perusahaan: pengumuman (G51/G52), dokumen bersama (G53/G12), laporan terjadwal (G54), audit (G55), notifikasi (G56), bantuan | W8CD-M15…M23, W8CD-B16…B18 | L |
| P2-10 | web | Super admin: tangguhkan/pulihkan tenant, G66–G75 di view P0-4, banner platform di layout, menu pengaturan SA | W8FG-F08…F19 | L |
| P2-11 | web | Taiwan: Minta info (G78), NTD (G80), zona waktu (G76), banner gagal email (G81), beranda pusat, sidebar, 403 khas | W8FG-F20…F27 | M |

## P3 — Deviasi visual dan minor

Dikerjakan setelah runtime dan screenshot tersedia. Isinya:
- **Urutan elemen:** Beranda dan riwayat mobile, profil, kartu "Perlu keputusan".
- **Warna:** cuti memakai warna info, bukan merah produk; angka di halaman error.
- **Status ikon + teks:** chip legenda, pill hari, status 2FA.
- **Layar sebelum login:** lupa sandi (hitung mundur), 2FA (ATAU, kode pemulihan, auto-submit), link kedaluwarsa.
- **Lebar layar:** overflow topbar dan `.seg` di 375 px; label terpotong di 360 px.
- **Rapi-rapi kode:** hex/rgba hard-coded, class yang tidak terdefinisi, query di dalam Blade, tinggi tombol <44 px, `paddingTop: 40` → safe-area.

Semua baris berstatus **Mayor** (yang bukan fitur FB) dan **Minor** di `raw/` masuk ke sini. Pembagiannya:

| Fase | Isi |
|---|---|
| P3-1 | mobile: MF3-M*, MF4-m*, MF56 minor + M-05, M-06, M-10…M-13 |
| P3-2 | web shell, login, akun, admin: W7-F7-8…23, W7-F8h-6/7, W7-ADM minor |
| P3-3 | web modul: W8AB-A30…A38, W8CD minor, W8FG-F28…F38 |

## Perkiraan urutan dan ukuran
- **Ukuran:** XS < 1 jam · S ≈ ½ hari · M ≈ 1 hari · L ≈ 2–3 hari kerja agen + review.
- **Jalur kritis:** Prasyarat → P0 (≈ 6–8 hari) → titik cek pemilik → P1 (≈ 3 hari) → P2 (≈ 20+ hari, bisa dipecah per modul dan per repo) → P3 (≈ 4 hari).
- **Bisa dikerjakan paralel** (satu agen per repo pada saat yang sama): fase mobile dan web saling bebas, kecuali P0-2, P0-5, dan P1-6, yang menyentuh API di kedua sisi.

## Template prompt per fase
```
Kerjakan fase <P0-x> dari docs/audit-ui-redesign-2026-11-24/PLAN-LANJUTAN.md.
Baca LAPORAN-AUDIT.md, baris raw untuk setiap ID di fase itu, lalu file kode yang dirujuk (file:line).
Konfirmasi setiap temuan di kode dulu; bila tidak terbukti, catat "tidak terbukti" dan lewati.
Ikuti aturan final/plan/00-aturan-dan-cara-kerja.md dan larangan PROMPT-MASTER.md.
Wajib: feature test / unit test untuk setiap bug, gate repo hijau, screenshot terang+gelap layar yang disentuh
dibandingkan mockup (00 §7). Tanpa screenshot → status "BELUM SELESAI", bukan SELESAI.
Commit kecil (Conventional Commits). Jangan push/merge. Akhiri dengan laporan 00 §9 + daftar ID: diperbaiki / tidak terbukti / ditunda.
```
