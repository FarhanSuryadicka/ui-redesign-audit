# 00 · Aturan dan cara kerja (WAJIB dibaca sebelum fase apa pun)

Dokumen ini untuk agen eksekutor (Gemini, ChatGPT, Claude, dll). Ikuti **persis**. Kalau ada yang tidak jelas atau bertentangan, **berhenti dan tanya pemilik** — jangan menebak.

---

## 1. Peta folder

```
C:\PROJECT\External\System HR\
├─ web\                      ← Laravel 13 + Blade + Tailwind 4 (web admin + API /api/v1)  [git repo]
├─ mobile\                   ← Expo 57 / React Native 0.86 (aplikasi karyawan)           [git repo]
├─ face-service\             ← layanan wajah (Python). JANGAN disentuh di redesign.        [git repo]
├─ hrms-system-mobile\       ← mockup lama. ABAIKAN.                                       [git repo]
└─ ui-redesign-audit\
   ├─ final\                 ← SUMBER KEBENARAN tampilan (mockup HTML statis)
   │  ├─ index.html          ← daftar semua halaman mockup
   │  ├─ assets\hr.css       ← token desain + komponen mockup
   │  ├─ assets\mobile-d.css ← komponen mobile (hero, bento, nav)
   │  ├─ assets\hr.js        ← shell mockup (sidebar web, tab bar mobile, ikon)
   │  ├─ umum.html                       W-UM-01…10  login, 2FA, error, akun
   │  ├─ web-superadmin.html             W-SA-*
   │  ├─ web-admin.html                  W-ADM-*
   │  ├─ web-management.html             W-SDM-*
   │  ├─ web-management-waktu.html       W-WKT-*
   │  ├─ web-management-keuangan.html    W-KEU-*
   │  ├─ web-management-perusahaan.html  W-PRS-*
   │  ├─ web-taiwan.html                 W-TW-*
   │  ├─ web-karyawan.html               W-KRY-*
   │  ├─ mobile-karyawan.html            M-02…M-15  masuk & absen
   │  ├─ mobile-pengajuan.html           M-20…M-49  layanan
   │  ├─ mobile-approver.html            A-01…A-12  approver
   │  ├─ mobile-profil.html              P-01…P-11  profil & pengaturan
   │  ├─ PLAN-IMPLEMENTASI.md            daftar isi rencana
   │  └─ plan\                           dokumen rencana detail (file ini, 01, 02, F0…F9)
   ├─ screens\               ← screenshot aplikasi SEBELUM redesign (pembanding)
   ├─ audit-web.html, audit-mobile.html ← daftar temuan/bug lama
   └─ eksplorasi\            ← percobaan yang DITOLAK. JANGAN dipakai sebagai acuan.
```

Foto contoh di mockup berasal dari `mobile/mockup/assets/photos/01.webp…08.webp`. **Jangan hapus folder itu** dan **jangan pakai foto itu di aplikasi** (hanya contoh).

## 2. Cara membaca mockup

1. Buka file `.html` di `final\` langsung di browser (Chrome/Edge). Tidak perlu server.
2. Tombol **Terang / Gelap** di kanan atas mengganti mode. Setiap layar wajib dicek di dua mode.
3. Setiap layar punya **kode** (contoh `M-05`, `A-03`, `W-ADM-08`) di judul bagian. Tugas di file fase selalu menyebut kode ini.
4. Di bawah setiap kelompok layar ada catatan **"Kenapa begini"**, **"State"**, **"Beda role"**. Baca — itu bagian dari spesifikasi.
5. Teks kecil di bawah HP (`ph-cap`) berisi nama layar dan **route/endpoint** dalam huruf kode. Pakai untuk mencari file kode yang sesuai.
6. Label **`USULAN`** (garis putus-putus) = fitur yang **belum ada di backend**. Dibangun hanya bila terkait gap BANGUN di `FB-00-triase-gap.md` (di fase FB); selain itu **jangan dibangun**.
7. Data di mockup (nama, angka, tanggal) = **contoh**. Di aplikasi, data selalu dari API. Jangan menyalin angka contoh ke kode.
8. Untuk melihat nilai CSS persis (warna, ukuran, radius): klik kanan elemen → *Inspect*. Nilai token resmi ada di `plan\01-token-desain.md`.

## 3. Keputusan final (tidak boleh diubah tanpa izin pemilik)

1. **Produk SaaS multi-tenant.** Layar sebelum login (login, lupa sandi, reset, 2FA, error, splash) **netral**: tidak ada logo/nama PTI, tidak ada domain `pti.co.id`, tidak ada data apa pun (bahkan contoh). Merek produk sementara: **"HRMS"** + glyph dua lingkaran. Nama & logo produk **wajib** berasal dari satu tempat (konstanta/komponen `ProductMark`) supaya bisa diganti sekali.
2. Setelah login, nama perusahaan penyewa tampil sebagai **label/chip** (sidebar web: baris produk di atas, blok perusahaan di bawahnya).
3. **Satu warna produk untuk semua perusahaan: merah `#BE1E2D`** (skala `--brand-50…900`). Tidak ada warna per perusahaan.
4. **Error/destruktif memakai `--danger #B3400C`, bukan merah produk.** Berlaku untuk: pesan gagal, tombol Tolak/Hapus/Keluar, absen gagal, bar melewati batas.
5. **Status selalu ikon + teks.** Tidak boleh hanya warna.
6. **Absen mobile: tombol → kamera liveness → layar "Memverifikasi" → hasil.** DILARANG menambah "geser untuk absen", "tahan untuk absen", atau layar konfirmasi.
7. **Tidak ada onboarding** di mobile.
8. **Login tanpa foto karyawan.** Foto cutout besar hanya di Beranda dan layar absen berhasil.
9. **Aturan persetujuan** (sesuai `web/app/Services/ApprovalAuthorizationService.php`):
   - **Pengajuan / reimburse ke pusat** (`central_request`): Karyawan → R&D Software Engineering Leader → General Manager → CEO → Kantor Pusat Taiwan. **Fitur khusus perusahaan tertentu (PTI)**; tampil hanya bila aktif.
   - **Semua lainnya** (cuti, izin, lembur, reimburse lokal, koreksi absen): **satu keputusan** oleh General Manager / Asisten GM / Management. **Tidak ada** Tier 1/2/3, tahap Finance, persetujuan atasan langsung, atau aturan "> Rp 5 jt tambah tahap".
   - Persetujuan wajah & ganti perangkat: HRD/admin.
   - Admin Perusahaan dan Taiwan Account **tidak bisa login di mobile** → layar 403 ramah (A-12).
10. Font **Plus Jakarta Sans**, angka tabular untuk jam/uang/jumlah.
11. **Bahasa: hanya Indonesia dan English; tidak ada 中文** (keputusan pemilik 18 Nov). Tidak ada locale `zh`, `lang/zh*`, atau teks Mandarin di web/mobile. Akun Taiwan memakai English (EN). Mockup masih menampilkan pilihan 中文 — abaikan; implementasi hanya ID & EN.

## 4. Git: branch, commit, push

- Kerjakan di branch **`redesign/ui-v2`** di repo yang disentuh (`web\` atau `mobile\`).
  ```bash
  git -C "C:/PROJECT/External/System HR/mobile" fetch origin
  git -C "C:/PROJECT/External/System HR/mobile" switch redesign/ui-v2 2>/dev/null || git -C "C:/PROJECT/External/System HR/mobile" switch -c redesign/ui-v2 origin/main
  ```
- Sebelum mulai: `git status` harus bersih. Kalau tidak bersih, **berhenti dan lapor**.
- Commit kecil per langkah yang lulus gate. Format **Conventional Commits**, bahasa Inggris singkat:
  `feat(ui): floating tab bar with center scan button` · `refactor(theme): brand scale tokens` · `fix(approvals): single-step decision copy`
- **JANGAN** menambah baris `Co-Authored-By` atau atribusi apa pun di pesan commit.
- **JANGAN** `git push`, **JANGAN** merge ke `main`, **JANGAN** `--force`, **JANGAN** `--no-verify`. Pemilik yang memutuskan.
- Jangan commit file rahasia (`.env`, kunci, `google-services.json` baru).

## 5. Gate (wajib hijau sebelum setiap commit)

Web (jalankan dari `web\`):
```bash
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=2G --no-progress
php artisan test --compact
php scripts/check-translations.php lang/en.json app resources/views
```
Catatan: di mesin tanpa ekstensi PHP `zip`, test `test_preview_valid_xlsx_file` gagal — itu **bawaan**, bukan regresi. Kegagalan lain = harus diperbaiki.

Mobile (jalankan dari `mobile\`):
```bash
npm run typecheck
npm run lint
npx vitest run
npx jest --ci
```
- Jika `npm run typecheck` crash dengan `RangeError: Maximum call stack size exceeded` (masalah lingkungan Node lokal; `main` juga begitu), jalankan: `node --stack-size=16384 node_modules/typescript/lib/tsc.js -p tsconfig.json --noEmit` — hasil exit 0 = lulus. Jangan mengubah `package.json` untuk ini.
- Jika `pint --test` gagal karena format: jalankan `vendor/bin/pint` (tanpa `--test`) lalu ulangi.
- Jika test lama gagal karena **teks UI berubah sesuai mockup**, perbarui ekspektasi test — tapi **jangan** menghapus test atau melemahkan assertion keamanan/izin.
- Teks baru di web wajib masuk terjemahan: tambah key di `web/lang/en.json` (checker translasi akan gagal kalau lupa).

## 6. Menjalankan aplikasi untuk cek visual

Web:
```bash
cd web
cp .env.example .env   # hanya bila .env belum ada; JANGAN commit .env
php artisan key:generate
php artisan migrate --seed
npm install && npm run build   # atau: npm run dev
php artisan serve              # buka http://127.0.0.1:8000
```
Akun seed (password `password`): `admin@aranus.local` (super_admin), `hrd@aranus.local` (manager_hrd), `taiwan@aranus.local` (taiwan_account). Akun role lain: lihat `database/seeders`.

Mobile:
```bash
cd mobile
npm install
npx expo start          # tekan "w" untuk web preview, atau scan QR dengan Expo Go / dev build
```
Atur URL API di `.env` mobile (lihat `.env.example`, variabel `EXPO_PUBLIC_API_BASE_URL_*`). Kamera & biometrik hanya bisa diuji di HP sungguhan.

## 7. Cara membandingkan hasil dengan mockup (wajib per layar)

1. Ambil screenshot layar aplikasi (terang & gelap).
2. Buka layar mockup dengan kode yang sama, mode yang sama.
3. Cek daftar ini satu per satu:
   - [ ] Urutan elemen dari atas ke bawah sama.
   - [ ] Warna memakai token yang sama (merah produk vs danger tidak tertukar).
   - [ ] Radius, jarak, ukuran teks mendekati (selisih ≤ 2–4 px wajar).
   - [ ] Semua state ada: kosong, memuat, error, offline, ditolak/izin ditolak.
   - [ ] Status pakai ikon + teks.
   - [ ] Teks sama dengan mockup (Bahasa Indonesia), kecuali data dinamis.
   - [ ] Tidak ada teks meluber/terpotong di lebar 360 px (mobile) atau 1280 px (web).
4. Simpan screenshot hasil di folder kerja (bukan di repo), sebut di laporan.

## 8. Larangan umum

- Jangan merombak file yang tidak disebut di fase. Edit **seminimal mungkin**.
- Jangan menulis kode warna hex langsung di layar/komponen; pakai token.
- Jangan membuat endpoint API baru kecuali fase menyuruh (endpoint baru hanya di fase backend FB-x untuk gap BANGUN; lihat `FB-00-triase-gap.md`).
- Jangan mengubah aturan izin/role di backend kecuali fase menyuruh.
- Jangan menambah dependensi npm/composer baru tanpa alasan tertulis di laporan; utamakan yang sudah ada.
- Jangan menghapus fitur yang ada di aplikasi hanya karena tidak terlihat di mockup — tanya dulu.
- Jangan mengambil acuan dari folder `eksplorasi\`, `hrms-system-mobile\`, `mobile\mockup\`, `web\mockup\`.

## 9. Format laporan akhir fase

```
Fase: F<x> — <nama>
Repo/branch: <web|mobile> @ redesign/ui-v2, commit: <hash pendek…>
Layar selesai: <kode-kode>
File diubah: <daftar path>
Gate: <hijau / gagal + output ringkas>
Selisih dengan mockup (disengaja): <daftar + alasan>
Keputusan terbuka yang ditemui: <K#/G# atau baru>
Screenshot: <path>
```
Setelah melapor: **berhenti**. Fase berikutnya hanya dimulai setelah pemilik setuju.
