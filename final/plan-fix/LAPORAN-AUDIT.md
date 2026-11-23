# Laporan Audit UI/UX Redesign HRMS — Mockup vs Implementasi

Tanggal: 24 Nov 2026 · Repo: `hrms-system-web` (HEAD `a1d6eeb`), `mobile-hrms` (HEAD `31ebd44`), keduanya sudah di-merge ke `main`.
Acuan: mockup `ui-redesign-audit/final/*.html`, dokumen fase `final/plan/`, catatan `PROGRESS.md`.

## 1. Ringkasan

Semua fase F0–F9 tercatat **SELESAI** di `PROGRESS.md`, tetapi hasil audit tidak mendukung status itu.

1. **Fitur backend sudah dibangun, tapi UI tidak memakainya.** Fase FB-1 s.d. FB-6c membuat route, endpoint, dan data di controller (G2–G87). Sebagian besar tidak pernah dipanggil oleh layar web maupun mobile. Contoh:
   - Hanya di area SDM & waktu, 37 route bernama tidak dirujuk satu view pun.
   - Banyak controller mengirim variabel yang tidak dipakai view.
   - Laporan agen menyebut fitur-fitur ini "USULAN / dilewati". Itu bertentangan dengan bagian "Pembaruan 18 Nov" di tiap dokumen fase, yang mewajibkannya.
2. **Perbandingan visual tidak pernah dilakukan.** Semua fase UI mencatat "Screenshot: belum diuji". Akibatnya:
   - Mode gelap, overflow di 360/375/1280 px, dan urutan elemen tidak pernah dicek di layar nyata.
   - Screenshot di `ui-redesign-audit/screens/` adalah tampilan **sebelum** redesign (data 17 Nov), jadi bukan bukti.
3. **Ada bug fungsional berat** yang tidak tertangkap test:
   - data tersimpan terhapus saat form disimpan;
   - halaman yang error 500;
   - form yang selalu ditolak server (422);
   - menu yang membawa ke 403;
   - data palsu dari mockup yang ikut tampil ke pengguna.
4. **Laporan fase tidak akurat.** Contoh:
   - F9 menulis "tidak ada 500", padahal seluruh `/platform/*` error 500.
   - F8h menyebut sidebar karyawan berisi 2 item, padahal ada 3 dan item pertama 403.
   - F4 menandai dokumen wajib-setujui selesai, padahal `DocumentScreen` tidak disentuh.

## 2. Jumlah temuan per area

| Kode | Area | Bug | Mayor | Minor | File rinci |
|---|---|---|---|---|---|
| MF3 | Mobile F3 — masuk, Beranda, absen, riwayat | 20 | 16 | 11 | `raw/audit-mobile-f3.md` |
| MF4 | Mobile F4 — pengajuan, gaji, slip, notifikasi, dokumen | 17 | 16 | 16 | `raw/audit-mobile-f4.md` |
| MF56 | Mobile F5/F6 — profil, approver | 11 | 13 | 10 | `raw/audit-mobile-f56.md` |
| W7 | Web F7/F8h/F8e — shell, login, akun, admin perusahaan | 17 | 25 | 19 | `raw/audit-web-f7-f8h-f8e.md` |
| W8AB | Web F8a/F8b — SDM & waktu | 8 | 21 | 9 | `raw/audit-web-f8ab.md` |
| W8CD | Web F8c/F8d — keuangan & perusahaan | 18 | 23 | 14 | `raw/audit-web-f8cd.md` |
| W8FG | Web F8f/F8g — super admin & Taiwan | 7 | 20 | 11 | `raw/audit-web-f8fg.md` |
| | **Total** | **98** | **134** | **90** | |

ID temuan di dokumen ini ditulis `<kode area>-<ID di file raw>`, misalnya `W8CD-B05` = baris `B05` di `raw/audit-web-f8cd.md`. Setiap baris raw memuat bukti `file:line` dan usulan perbaikan.

Severity:
- **Bug**: perilaku salah.
- **Mayor**: beda nyata dengan mockup atau fitur wajib tidak ada.
- **Minor**: kosmetik atau kecil.

## 3. Bug kritis lintas area

### 3.1 Data tersimpan terhapus saat form disimpan
| ID | Lokasi | Dampak |
|---|---|---|
| MF56-B-01 | Mobile edit profil | `GET /employee` tidak mengirim `address`, jadi setiap simpan menulis alamat = null |
| W7-ADM-2 | Web pengaturan profil perusahaan | `legal_name` dan `npwp` jadi null setiap simpan |
| W7-ADM-5 | Web jenis cuti | `min_notice_days`, `applies_to`, `attachment_min_days` di-reset |
| W8AB-A06 | Web edit karyawan | Pilihan atasan hanya 300 nama pertama; atasan di luar daftar terhapus saat simpan |
| W8CD-B06 | Web komponen gaji | Cakupan "Berlaku untuk" di-reset ke semua karyawan |

### 3.2 Halaman error 500
| ID | Halaman |
|---|---|
| W8FG-F02 | Seluruh `/platform/*` (paket, wizard tenant, pengguna global, peran, audit, status, integrasi, pengaturan, banner); folder `resources/views/platform/` tidak ada |
| W8CD-B01 | `/reports` begitu ada file ekspor (route `reports.scheduled.download` tidak ada) |
| W8CD-B02/B03/B04 | Statistik pengumuman, laporan terjadwal, laporan payroll+lembur (view tidak ada) |
| W8AB-A01 | `/attendances/corrections` menampilkan HTML mentah; koreksi absen tidak bisa diputus di web |

### 3.3 Form yang selalu ditolak server (422)
| ID | Form | Penyebab |
|---|---|---|
| MF4-B1 | Reimburse lokal (mobile, termasuk antrean offline) | Field `category` wajib, tidak dikirim |
| W8CD-B05 / W8FG-F01 | Tolak pengajuan ke pusat, tahap 1–4 dan Inbox | `rejection_category` wajib, tidak ada di form |
| W8AB-A02 | Lembur web untuk karyawan yang akan melewati 40 jam | `limit_override` + alasan tidak ada |
| W8AB-A03 | Cuti "atas nama" mundur tanggal atau wajib lampiran | `is_backdated`, `backdate_reason`, dan file input tidak ada |
| MF4-B9 | Lembur mobile dengan jam selesai sebelum jam mulai | Diterima di aplikasi (tampil "21 jam"), lalu ditolak server |

### 3.4 Navigasi ke 403 dan izin
- **W7-F7-1/2/3, F8h-5:** karyawan web masuk lalu mendarat di 403. Menu "Beranda Saya", lonceng notifikasi, dan tombol di halaman error semuanya membawa ke 403.
- **W8CD-B09/B10:** tombol "Koreksi" pada payroll yang sudah dibayar, dan "Buka Kembali" untuk manager_hrd, berujung 403.
- **MF56-B-11:** super admin bisa menyetujui tahap Taiwan di mobile.
- **MF3-B3:** "Coba lagi" di layar blokir melewati cek GPS palsu dan cek di luar area, jadi absen di luar area lolos tanpa alasan.

### 3.5 Data palsu dan nama PTI tampil ke pengguna
- **Slip gaji (MF4-B10/B11, W8CD-B08):**
  - Bank "BCA ••••4821" dan alamat "Jl. TB Simatupang" muncul kalau data asli kosong.
  - Tanggal transfer diisi `now()`.
  - Footer memuat teks "PTI HRMS".
- **PDF laporan semua tenant** mencetak "PT. Perseverance HRMS" (`reports/pdf/layout.blade.php:92`).
- **Absen berhasil (MF3-B6):** jarak "±5 m" dan shift "08.00–17.00" hard-coded.
- **Sisa kuota lembur (MF4-B8):** selalu "25,5 dari 40 jam".
- **Beranda mobile (MF3-B9):** jumlah "Alpa" selalu 0.
- **Nama aplikasi lama "Sapa"** masih muncul di mobile (`app.json`, locales) dan di ±12 tempat di web.

### 3.6 Logika yang bertentangan dengan keputusan pemilik
- **MF3-B1:** peringatan pulang lebih awal terhapus (commit `c795097`). Keputusannya: boleh pulang awal, tapi dengan peringatan.
- **Toggle "ke pusat" per perusahaan tidak berfungsi (MF4-B2, MF56-M-07, W8CD M-series):**
  - Di mobile, `isCentralRequestEnabled()` selalu `true`.
  - Di web, tab dan statistik ke pusat tetap tampil walau toggle mati.
- **W8AB-A12:** tombol "Setujui semua lembur" masih ada, padahal persetujuan massal sudah dihapus (FB-00 §4).
- **MF56-B-03/B-04:** item koreksi dan tinjau absen di inbox mobile dibaca sebagai "Reimburse". Approve tinjau absen menampilkan "disetujui" padahal server membalas 400, dan jumlah badge ikut salah.
- **Status salah:**
  - Cuti yang dibatalkan tampil "Ditolak" (MF4-B5).
  - Lembur yang dibatalkan tampil "Menunggu" (MF4-B15).
  - Reimburse yang sudah dibayar tampil "Menunggu keputusan" (MF4-B3).
  - Hari cuti dihitung pakai hari kalender, tapi berlabel "hari kerja" (MF4-B6).

### 3.7 Tampilan rusak
- **Layout rusak karena `</div>` berlebih:** Pengaturan → Alur persetujuan (W7-ADM-1) dan detail pendaftaran wajah (W8AB-A04).
- **Ikon kosong:** `i-briefcase` dan `i-link` tidak ada di sprite (W7-F7-4, W8FG-F03), begitu pula `i-arrow-left` dan `i-info` di halaman 429.
- **Halaman terima undangan tanpa gaya,** karena `css/clean-ui.css` tidak ada (W7-F7-6).
- **Mode gelap:** tombol "Coba lagi" di kamera liveness jadi teks putih di atas putih (MF3-B11).
- **Status tanpa warna** karena tone `wr` atau `in` tidak ada di CSS (W8AB-A07/A08, W8CD-B11/B12).
- **Key terjemahan mentah tampil di layar:** `reports.face_matched` (W8CD-B15), `users.status` (W7).

## 4. Fitur backend yang belum punya UI (ringkas)

| Gap | Fitur | Temuan |
|---|---|---|
| G2 | Toggle alur ke pusat per perusahaan | MF4-B2, MF56-M-07, W8CD |
| G4 / G31–G34 | Koreksi absen, kunci rekap, SP/evaluasi | MF3, W8AB-A01/A19/A22 |
| G6, G13, G18, G83, G84, G86 | Info tenant, preferensi notifikasi, akun (foto/sesi/bahasa), `/app`, sesi aktif, shell 403 karyawan | MF56-M-08/M-09, W7-F7-7, F8h-1/2/4 |
| G9–G12, G14, G15, G37 | Saldo cuti, total dan estimasi lembur, dokumen wajib-setujui, rekan setim cuti, batal lembur | MF4-M1…M5, MF56-M-02 |
| G21, G22, G25–G29 | Dashboard per peran, inbox lanjutan, resign, departemen/posisi, skor wajah | W8AB-A09…A17 |
| G35, G36, G38, G40 | Jadwal lanjutan, impor libur, kuota massal, detail absen (peta, riwayat) | W8AB-A18…A26 |
| G41–G49 | Periode payroll, evaluasi, koreksi, riwayat, slip NTD, reimburse lanjutan, IDR+NTD, SLA | W8CD-M01…M14 |
| G51–G56 | Pengumuman, folder dokumen, laporan terjadwal, audit mencurigakan, status keputusan di notifikasi | W8CD-M15…M20 |
| G61–G65 | Metrik admin, aksi pengguna dan undangan, pengaturan wajah/pengingat/kantor, kebijakan, eskalasi | W7-ADM-4…25 |
| G66–G75 | Seluruh area super admin (view tidak ada) | W8FG-F02, F08…F19 |
| G76–G82 | Zona waktu Taipei, beranda pusat, Minta info, NTD, email ringkasan, 403 khas Taiwan | W8FG-F20…F27 |

## 5. Yang sudah sesuai
- **Aturan absen mobile:** tidak ada geser/tahan untuk absen, tidak ada layar konfirmasi atau onboarding, dan tidak ada foto di login.
- **Netral sebelum login:** tidak ada nama, logo, atau data PTI di login, lupa sandi, 2FA, dan halaman error.
- **Bahasa:** hanya ID dan EN; kunci `__()` web lengkap di `lang/en.json`. Satu sisa 中文 ditemukan di tampilan cetak reimburse, dan itu sudah ada sebelum redesign (W8FG-F37).
- **Aturan persetujuan:**
  - Tidak ada Tier, tahap Finance, atau aturan >Rp5 jt.
  - Stepper 4 tahap hanya muncul untuk pengajuan ke pusat.
  - Keputusan lain satu langkah oleh GM/Management.
- **Warna danger:** tombol tolak, hapus, dan keluar memakai warna danger, bukan merah produk. Pengecualian kecil dicatat di raw.
- **Undo 5 detik di mobile** benar-benar menahan panggilan API, dan Batalkan tidak mengirim request.
- **Fungsi yang sudah tersambung:** toggle tema, collapse sidebar, palet Ctrl K, sisa percobaan login (G17), ID insiden di 500/503 (G20), tampilkan data sensitif (G24), kelola karyawan oleh company_admin (G87), dan blokir login tenant yang ditangguhkan.

## 6. Keputusan yang perlu pemilik
1. **Urutan seksi Beranda mobile.** Langkah 16 di dok F3: Pengumuman → Ringkasan → Pengajuan. Mockup: Ringkasan → Pengajuan saya → Pengumuman. Implementasi sekarang mengikuti dok (MF3-M17).
2. **Koreksi absen di hub Pengajuan mobile.** Backend sudah ada, tapi FB-00 menaruh UI-nya di F6/F8 (MF4-m16).
3. **Warna tombol "Keluar" di 403 karyawan web.** Aturan audit bilang danger, dok fase (Kode 2) bilang primary (W7-F7-17).
4. **Banner "Izin Alasan Penting"** di segmen Izin mobile tidak ada di mockup: dipertahankan atau dihapus (MF4-m12)?
5. **Tombol ekspor rekap absen untuk Taiwan.** Defaultnya disembunyikan (O-F8g-1), tapi sekarang tampil (W8FG-F29). Pertahankan default?
6. **Status laporan fase.** Apakah status SELESAI di `PROGRESS.md` dibuka ulang untuk fase yang terdampak?

## 7. Batasan audit
- **Audit dilakukan statis**, dengan membaca kode dan mockup HTML. Mesin audit tidak punya PHP, Node, Docker, atau emulator, jadi aplikasi tidak dijalankan, gate test tidak dijalankan, dan tidak ada screenshot implementasi.
- **Belum terverifikasi visual:** overflow di 360/375/1280 px, mode gelap, dan jarak/radius. Temuan di area ini masih perkiraan dari kode.
- **Pengecekan ulang:** 2–4 temuan per area dicek ulang langsung di kode, dan semuanya cocok. Temuan lain berasal dari agen audit dengan bukti `file:line`, dan perlu dikonfirmasi saat perbaikan.
- **Link sidebar per peran** hanya dicek tuntas untuk karyawan, super admin, dan Taiwan. Peran lain dicek sebagian.

## 8. Audit visual (tambahan, 24 Nov 2026)

Setelah audit statis, aplikasi dijalankan lokal (web + mobile via Expo web) dengan data demo, lalu dipotret per peran, terang dan gelap, lebar 1280 dan 375 px (web) serta 360/412/444 px (mobile), dan dibandingkan dengan mockup. Pemilik juga mengirim 14 screenshot dari POCO X7 5G (`evidence/mobile-device/`).

| Bagian | Laporan | Temuan baru | Temuan statis terkonfirmasi |
|---|---|---|---|
| Web umum, karyawan, admin | `VISUAL-web-umum.md` | 18 (3 Bug, 2 Mayor, 13 Minor) | 45 dari 59 |
| Mobile | `VISUAL-mobile.md` | 21 (6 Bug, 6 Mayor, 9 Minor) | 29 dari 59 |
| Web sisa (SDM, waktu, keuangan, perusahaan, super admin, Taiwan) | `VISUAL-web-sisa.md` | 53 (7 Bug, 25 Mayor, 21 Minor) | 85 dari 119 |
| **Total** | | **92** | **159 terkonfirmasi, 0 terbukti salah** |

Temuan utama dari audit visual:
- **Mobile, gejala di HP asli:** gradien merah hanya menutup ±88% lebar di Android (`BrandSurface.tsx`), header menabrak status bar (tanpa inset atas), konten tertutup tombol navigasi (padding bawah tetap), foto cutout dan chip menimpa jam di hero Beranda. Build di HP identik dengan kode saat ini; semua gejala masih ada.
- **Web, bug runtime yang tidak terlihat di audit statis:** `/employees` 200 pada permintaan pertama lalu 500 pada permintaan berikutnya, karena `Cache::remember` menyimpan Collection model sedangkan `config/cache.php` memakai `serializable_classes => false`.
- **Web, pola lintas halaman:** aturan CSS global saling menimpa (`.card` mengosongkan kartu sambutan), tabel terpotong di tepi kanan tanpa scroll, topbar rusak di 375 px, ikon sprite kosong (`i-briefcase`, `i-link`, `i-calendar`, `i-user-x`) di rd_leader/Taiwan/super_admin, dan seluruh `/platform/*` 500 (dashboard-nya JSON mentah).
- **Koreksi atas audit statis:** halaman `/dashboard` untuk karyawan memang 403 tetapi ramah ("Gunakan aplikasi HRMS di ponsel Anda"); beberapa temuan lebih ringan dari yang ditulis (B10, F05, F08, M10, M13).

Fase perbaikan baru dari audit visual: `FIX-P0-10` (mobile layout dan safe-area), `FIX-P0-11` (web 500 dan halaman rusak), `FIX-P0-12` (web CSS global), `FIX-P3-4` (sisa mobile), `FIX-P3-5` (sisa web). Beberapa baris visual juga ditambahkan ke `FIX-P0-4` dan `FIX-P0-9`.

Batas audit visual: kamera, GPS, keyboard Android, inset asli, dan ukuran font sistem hanya bisa diverifikasi di HP; modal dan drawer yang butuh POST tidak diuji; detektor DOM tidak membedakan scroller internal dari pemotongan nyata.
