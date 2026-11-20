# Rencana Implementasi Redesign HRMS — Daftar Isi

> Untuk agen eksekutor (Gemini, ChatGPT, Claude, dll). Disusun 17–18 Nov 2026.
> Sumber kebenaran tampilan: folder `ui-redesign-audit/final/` (mockup HTML). Rencana detail: folder `final/plan/`.

## Cara memakai
1. Baca **`plan/00-aturan-dan-cara-kerja.md`** sampai habis (aturan, git, gate, cara membandingkan, format laporan).
2. Baca **`plan/01-token-desain.md`** dan **`plan/02-komponen.md`** — dirujuk oleh semua fase.
3. Kerjakan **satu fase** sesuai urutan di bawah (fase backend **FB-x** juga satu agen per fase; baca `plan/FB-00-triase-gap.md` dulu). Satu agen per fase. Setelah laporan fase, **berhenti** dan tunggu persetujuan pemilik.
4. Prompt yang dipakai untuk agen:
```
Kerjakan fase <Fx> sesuai C:\PROJECT\External\System HR\ui-redesign-audit\final\plan\<file fase>.
Baca dulu plan\00-aturan-dan-cara-kerja.md, plan\01-token-desain.md, plan\02-komponen.md.
Ikuti langkah bernomor persis. Jangan mengerjakan di luar daftar "File boleh diubah".
Bila ada yang tidak jelas atau ditandai VERIFIKASI/keputusan pemilik: berhenti dan tanya.
Akhiri dengan laporan sesuai format 00 §9. Jangan push, jangan merge.
```

## Urutan fase

> **Diperbarui 18 Nov:** fase backend **FB-x** (`plan/FB-*.md`) disisipkan **sebelum** fase UI yang membutuhkannya. Gap yang BANGUN dibangun di FB; daftar lengkap G1–G87 + keputusan ada di `plan/FB-00-triase-gap.md`. Urutan di bawah = urutan eksekusi. Satu agen per fase.

| # | File | Repo | Isi | Titik cek pemilik |
|---|---|---|---|---|
| F0 | `plan/F0-persiapan.md` | web + mobile | Branch `redesign/ui-v2`, gate awal | — |
| F1 | `plan/F1-token-dan-merek.md` | web + mobile | Token warna/font, danger, `ProductMark`, `config/product.php` | ✔ |
| FB-1 | `plan/FB-1-auth-akun-tenant.md` | web | Login/akun/tenant: info tenant, kode `web_only_role`, sesi perangkat, step-up konfirmasi, pesan netral, halaman error, preferensi notifikasi, halaman `/app` (G6 G7 G8 G13 G17–G20 G83 G84 G86) | — |
| F2 | `plan/F2-mobile-komponen-dasar.md` | mobile | Komponen 02 A-0…A-18 (tab bar, HeroCard, WeekStrip, bento, pill, tombol, field, sheet, toast…) | — |
| FB-2a | `plan/FB-2a-absensi-koreksi-tinjauan.md` | web | Koreksi absen, antrean tinjauan, kunci rekap, evaluasi, wajah, ekspor (G4 G29–G34 G40) | — |
| FB-3a | `plan/FB-3a-persetujuan-inti.md` | web | Toggle alur pusat, riwayat keputusan, dashboard approver, inbox, eskalasi (G2 G3 G5 G22 G65) | — |
| FB-3b | `plan/FB-3b-cuti-lembur.md` | web | Data terstruktur cuti/lembur, estimasi upah, kuota, kebijakan (G9 G10 G11 G14 G15 G37–G39 G64) | — |
| F3 | `plan/F3-mobile-masuk-absen.md` | mobile | M-02…M-15: login, daftar wajah, Beranda, absen, hasil, riwayat | ✔ |
| FB-5 | `plan/FB-5-perusahaan.md` | web | Pengumuman, dokumen (wajib-setujui), laporan, audit, notifikasi, penyamaran (G12 G51–G56 G60) | — |
| F4 | `plan/F4-mobile-layanan.md` | mobile | M-20…M-49: pengajuan, gaji, slip, notifikasi, dokumen, layar kunci | — |
| F5 | `plan/F5-mobile-profil.md` | mobile | P-01…P-11 (+M-47): profil, keamanan, pengaturan, update, antrean, lupa sandi, keluar | — |
| F6 | `plan/F6-mobile-approver.md` | mobile | A-01…A-12: beranda approver, inbox, detail, tolak, tim hari ini, 403 web-only | ✔ build preview ke HP pemilik |
| F7 | `plan/F7-web-fondasi-umum.md` | web | Shell (sidebar/topbar), komponen B-2…B-13, login & W-UM-01…10, error, akun/2FA | ✔ |
| FB-2b | `plan/FB-2b-jadwal-libur-sdm.md` | web | Jadwal, libur, data SDM, company_admin kelola karyawan (G23–G28 G35 G36 G87) | — |
| FB-4a | `plan/FB-4a-payroll.md` | web | Periode payroll, evaluasi, koreksi, komponen, riwayat, slip, ekspor bank, dashboard HRD (G21 G41–G46 G50) | — |
| FB-4b | `plan/FB-4b-reimburse-pusat.md` | web | Reimburse, kurs IDR/NTD, requisition, SLA (G47 G48 G49) | — |
| F8a | `plan/F8a-web-sdm.md` | web | W-SDM-01…14 (dashboard, inbox, karyawan, departemen, posisi, wajah) | — |
| F8b | `plan/F8b-web-waktu.md` | web | W-WKT-01…16 (absensi, matriks, rekap, jadwal, libur, cuti, kuota, lembur) | — |
| F8c | `plan/F8c-web-keuangan.md` | web | W-KEU-01…15 (payroll, slip, komponen, reimburse, ke pusat) | ✔ |
| F8d | `plan/F8d-web-perusahaan.md` | web | W-PRS-01…16 (pengumuman, dokumen, laporan, audit, notifikasi, bantuan, pengaturan) | — |
| FB-6a | `plan/FB-6a-admin.md` | web | Metrik admin, pengguna, pengaturan wajah/notifikasi/kantor (G61 G62 G63) | — |
| FB-6b | `plan/FB-6b-superadmin.md` | web | Platform: paket, tenant, status layanan, peran, audit lintas tenant, integrasi, pengaturan, banner (G66–G75) | — |
| FB-6c | `plan/FB-6c-taiwan.md` | web | Taiwan: zona waktu, beranda pusat, minta info, penyamaran, NTD, email ringkasan, 403 khas (G76–G82) | — |
| F8e | `plan/F8e-web-admin.md` | web | W-ADM-01…13 (admin perusahaan, pengguna, peran, alur persetujuan) | — |
| F8f | `plan/F8f-web-superadmin.md` | web | W-SA-01…14 (tenant, paket, pengguna global, integrasi) | — |
| F8g | `plan/F8g-web-taiwan.md` | web | W-TW-01…19 (portal pusat, baca-saja, tahap Taiwan) | — |
| F8h | `plan/F8h-web-karyawan.md` | web | W-KRY-01…04 (akun, keamanan, panduan aplikasi, 403) | ✔ |
| F9 | `plan/F9-qa-serah-terima.md` | web + mobile | QA semua role & layar, grep larangan, HANDOVER, minta izin merge | ✔ |

**Catatan tumpang tindih:**
- `ProductMark` mobile dan `config/product.php` + `<x-product-mark>` web **dibuat di F1**. F2/F7 hanya memakai. Bila file sudah ada, lewati langkah "buat".
- `users/*`, `settings/index`, `audit-logs` disentuh F8a/F8b/F8d/F8e/F8f. Setiap dokumen menyebut fase mana yang merestyle dasar dan mana yang menambah bagian khusus role; ikuti urutan tabel.

## Keputusan final
Ringkasan ada di `plan/00-aturan-dan-cara-kerja.md` §3 (SaaS netral, satu merah `#BE1E2D`, danger `#B3400C`, ikon+teks, absen tanpa geser, tanpa onboarding, login tanpa foto/data, aturan persetujuan: ke pusat 4 tahap khusus PTI, lainnya satu keputusan GM/Management).

## Keputusan terbuka (pemilik)

### Umum
| # | Topik | Default bila belum diputuskan |
|---|---|---|
| K1 | Login NIK + kode perusahaan | **DIPUTUSKAN 18 Nov: email saja.** Layar M-02 tanpa isian kode perusahaan/NIK |
| K2 | Nama & logo produk final | **DIPUTUSKAN 18 Nov: sementara tetap "HRMS"** + glyph dua lingkaran |
| K3 | Skema deep link | Jangan menambah skema; push tetap pakai payload `screen` |
| K4 | Item `USULAN` di mockup | Dibangun bila terhubung ke gap BANGUN di `plan/FB-00-triase-gap.md`; selain itu tidak dibangun |
| K5 | Foto cutout otomatis (ML) | Pakai `cutoutUrl` bila ada, fallback monogram |
| K6 | Bahasa produk | **DIPUTUSKAN 18 Nov: bahasa hanya ID & EN** (tidak ada 中文/`zh`; G16 TOLAK). Mockup yang masih menampilkan pilihan 中文 diabaikan; akun Taiwan memakai EN |

### Dari dokumen fase (diringkas — detail di file masing-masing)
- **Mobile:** **DIPUTUSKAN 18 Nov: pulang lebih awal BOLEH dan tetap tercatat** (tampilkan peringatan, tombol pulang tidak dikunci; abaikan label "Absen pulang mulai 17.00" di mockup); inbox approver tetap route `persetujuan`; form cuti tidak dipecah 2 langkah; "Batalkan" setelah setujui = penundaan 5 detik; "Pengguna kembali" di login menampilkan akun yang tersimpan di perangkat; label tab "Riwayat/Ajukan" (mockup) vs "Kehadiran/Pengajuan" (kode); biometrik butuh `expo-local-authentication` (belum terpasang).
- **F7:** menu `rd_leader`; tombol & URL Google Play di login.
- **F8a:** inbox tabel + drawer vs master-detail; penyamaran data sensitif; kartu CEO menampilkan persetujuan cuti yang tidak diizinkan kode.
- **F8b:** detail absen drawer vs halaman; arti huruf legenda matriks.
- **F8c:** ganti "Tier N" → "Tahap N" untuk ke pusat; apakah `company_admin` boleh memutus reimburse lokal.
- **F8d:** menu Pengaturan untuk Management (dikunci test sidebar); "Ekspor PDF" laporan.
- **F8e:** ~~company_admin tambah/ubah karyawan~~ **DIPUTUSKAN 18 Nov: boleh tambah/ubah/impor/hapus** → G87 (F8a).
- **F8f:** menangguhkan tenant memblokir login?; prioritas halaman Paket & Status layanan.
- **F8g:** Taiwan boleh ekspor laporan?; tombol terkunci vs disembunyikan.
- **F8h:** nama aplikasi di teks web; data kerja apa yang dilihat karyawan; 403 menampilkan nominal slip?
- **Temuan:** sidebar `rd_leader`, `ceo`, Taiwan menautkan halaman yang 403 bagi mereka.

## Gap backend (G#)
Fitur yang ditampilkan mockup tetapi belum ada di backend. **Keputusan pemilik 18 Nov: "sekiranya memang fitur itu dibutuhkan, kerjakan saja semuanya."** Gap yang dibutuhkan **DIBANGUN** di fase backend FB-x (urutan di tabel atas, sebelum fase UI yang memakainya). Gap NANTI/TOLAK **tidak** dibangun; layarnya memakai fallback di file fase UI. **Sumber kebenaran daftar & keputusan: `plan/FB-00-triase-gap.md`** (82 BANGUN, 3 NANTI = G57 G58 G59, 2 TOLAK = G1 G85; sub-item yang tidak dibangun ada di §4 file itu).

Rentang sumber (isi singkat) — keputusan dan fase FB per ID ada di FB-00 §5:

| Rentang | Sumber | Isi singkat |
|---|---|---|
| G1–G7 | daftar di bawah | login NIK, toggle alur pusat, riwayat keputusan, koreksi/tinjau absen, dashboard approver, info tenant, bug lama |
| G8–G15 | F3–F6 (mobile) | kode `web_only_role`, data saldo/bentrok cuti di approvals, total lembur, estimasi upah, dokumen wajib-setujui, preferensi notifikasi, rekan setim cuti, batalkan lembur |
| G16–G20 | F7 | ~~bahasa 中文~~ (G16 TOLAK 18 Nov: hanya ID & EN), pesan netral lupa sandi/reset kedaluwarsa, akun (foto/sesi/bahasa), URL toko & versi, ID insiden error |
| G21–G30 | F8a | dashboard per role, inbox lanjutan, form karyawan, data sensitif, resign, posisi, departemen, aksi massal, skor wajah, ekspor absen |
| G31–G40 | F8b | koreksi absen web, antrean tinjauan, kunci rekap, evaluasi/SP, jadwal lanjutan, libur, kalender cuti, kuota, lembur multi, detail absen |
| G41–G50 | F8c | periode payroll, evaluasi pra-final, koreksi diff, komponen, riwayat, slip, reimburse lanjutan, requisition, IDR+NTD, ekspor bank |
| G51–G60 | F8d | pengumuman terjadwal/statistik, folder dokumen, laporan terjadwal, audit mencurigakan, aksi notifikasi, bantuan, palette, pengaturan terkunci, penyamaran Taiwan |
| G61–G65 | F8e | metrik admin, reset/sesi pengguna, pengaturan wajah/notifikasi, kebijakan cuti, eskalasi |
| G66–G75 | F8f | metrik platform, paket & kuota, status layanan, wizard tenant, pengguna global, matriks peran, audit lintas tenant, rotasi kunci, pengaturan platform, banner |
| G76–G82 | F8g | zona waktu Taipei (tanpa 中文), beranda pusat, minta info, penyamaran, NTD, email ringkasan, 403 khas |
| G87 | F8a | izinkan company_admin kelola karyawan (keputusan pemilik) |
| G83–G86 | F8h | halaman `/app`, sesi aktif, 403 per modul, shell 403 karyawan |

G1–G7:
| ID | Kebutuhan |
|---|---|
| G1 | Login NIK + kode perusahaan (K1) |
| G2 | Toggle per perusahaan "alur pengajuan ke pusat (4 tahap)" |
| G3 | Riwayat keputusan approver |
| G4 | Approval koreksi absen & antrean "absen perlu ditinjau" |
| G5 | Ringkasan dashboard approver (belum absen, filter departemen, cari) |
| G6 | Info tenant di profil untuk chip setelah login |
| G7 | Bug lama dari `../audit-web.html`, `../audit-mobile.html` (perbaiki saat menyentuh layar terkait) |

## Riwayat
- Rencana ringkas versi 1 (17 Nov) diganti dengan daftar isi ini + folder `plan/`.
