# Fase P0-10 — Mobile: layout, tumpang tindih, dan safe-area (POCO X7)

> Repo: **mobile** · Jumlah temuan di fase ini: **8** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Mobile: layout, tumpang tindih, dan safe-area (POCO X7). Perbaiki **hanya** temuan di bawah. Jangan merapikan hal lain.

## Cara mengerjakan (urut, jangan dilewati)
1. **Konfirmasi tiap temuan di kode dulu.** Buka file:line di kolom "Bukti". Bila temuan tidak terbukti (kode sudah benar / sudah berbeda), tulis "tidak terbukti" di laporan dan lewati. Jangan menebak.
2. Untuk temuan yang terbukti: perbaiki di lapisan paling sempit yang bertanggung jawab (surgical patch). Ikuti kolom "Usulan perbaikan" bila masuk akal; bila ada cara lebih sederhana yang setara, pakai itu dan catat alasannya.
3. **Tulis test** untuk setiap bug perilaku (web: feature test PHPUnit; mobile: test Jest di `src/**/__tests__`).
   - Bug "data hilang": test "simpan tanpa field X → nilai lama tetap".
   - Bug 500/403/422: test status HTTP yang benar per peran.
   - Test izin/keamanan yang sudah ada **tidak boleh dilemahkan atau dihapus**.
4. Jalankan gate repo (lihat PROMPT-MASTER-FIX §Gate). Gagal → perbaiki, maksimal 3 percobaan per masalah, lalu BERHENTI dan tulis alasannya.
5. **Cek visual (wajib):** jalankan aplikasi (lihat `TUTORIAL-SETUP-RUNTIME.md`), buka tiap layar yang disentuh, ambil screenshot Terang dan Gelap (web: 1280 px dan 375 px; mobile: 390 px), bandingkan dengan mockup memakai daftar cek `../plan/00-aturan-dan-cara-kerja.md` §7. Simpan screenshot di luar repo.
   Tidak bisa menjalankan aplikasi → status fase **BELUM SELESAI**, bukan SELESAI.
6. Commit kecil per kelompok temuan, Conventional Commits, bahasa Inggris. Atribusi commit mengikuti aturan di PROMPT-MASTER-FIX.

## Temuan yang harus ditangani

> **Prioritas pemilik.** Pemilik menguji di POCO X7 5G (Android, 3 tombol navigasi, layar 6,67") dan melihat banyak elemen tumpang tindih. Semua gejala di bawah terlihat di HP **dan** masih ada di kode saat ini (`31ebd44`). Bukti HP: `evidence/mobile-device/poco-01…14.jpeg`.

### Akar masalah (hasil telaah kode)
| # | Akar masalah | File:baris | Layar terdampak | Terlihat di |
|---|---|---|---|---|
| RC1 | Lapisan gradien `BrandSurface` memakai `<Svg style={absoluteFill} width="100%" height="100%">` dengan `Rect width="100%"`. Di Android (Fabric, react-native-svg 15.x) ukuran persen pada root Svg diukur sebelum layout selesai atau memakai skala density yang berbeda. Di foto HP gradien berhenti di kira-kira 88% lebar dan 88% tinggi, menempel kiri atas; Expo web normal. Wadah luar, bayangan, foto, dan tile tetap penuh, sehingga terjadi kartu "bergeser". Hipotesis ini perlu satu uji di HP (lihat bagian f). Monogram `Svg` di `HeroCard.tsx` memakai pola yang sama. | `src/components/ui/BrandSurface.tsx:28-40`; `HeroCard.tsx:68-76` (monogram); dipakai di `LoginHero.tsx:22`, `HeroCard.tsx:236`, `HeroCompactBar.tsx:19`, `ProfileUserCard.tsx:86`, `LeaveScreen.tsx:238`, `OvertimeMonthCard.tsx:50`, `FaceEnrollScreen.tsx:284,368`, `AttendanceFailed/Success/Blocked/VerifyingView` | Login, Beranda (hero, compact bar), Profil (hero), Ajukan (saldo), Lembur, Daftar wajah, layar absen | poco-01, 02, 03, 08, 13 |
| RC2 | Header tidak mengenal inset atas. `ScreenHeader` tidak memakai insets (`ScreenHeader.tsx:42-48,78-84`, tinggi tetap 48). `LeaveScreen` dan `ClarificationScreen` tidak memberi `paddingTop` apa pun (`LeaveScreen.tsx:371-376`, `ClarificationScreen.tsx:275-281`), jadi judul "Pengajuan" dan tombol "+ Ajukan" jatuh di dalam status bar. Layar lain memakai angka tetap 40 (cukup di POCO tetapi rapuh: status bar iOS 47-59, atau Android dengan "ukuran tampilan" besar, tinggi status bar 36-48 dp). | tanpa inset: `LeaveScreen.tsx:371`, `ClarificationScreen.tsx:275`, `PayrollScreen.tsx:325-328` (40 tetap), `AttendanceHistoryScreen.tsx:337-340` (40), `NotificationScreen.tsx:292-294` (40), `DocumentScreen.tsx:172` (40), `OvertimeScreen.tsx:424-426` (40), `LeaveFormScreen.tsx:262-264` (40), `PayslipDetailScreen.tsx:279-281` (40), `LockScreenPreview.tsx:160` (40). Benar: `HomeScreen.tsx:236`, `ProfileScreen.tsx:32,74`, `ApprovalsScreen.tsx:53,255` (insets.top + 8, dengan fallback `StatusBar.currentHeight`). | Ajukan (bukti HP), Klarifikasi; sisanya hanya bila status bar lebih tinggi dari 40 dp | poco-08 |
| RC3 | Padding bawah tidak berbasis inset di layar stack (tanpa tab bar). Profil memakai `paddingBottom: 110` tetap (`ProfileScreen.tsx:78`), Lembur 110 (`OvertimeScreen.tsx:430`), Notifikasi 40 (`NotificationScreen.tsx:298`), Dokumen 40 (`DocumentScreen.tsx:173`), Persetujuan `padding: 20` saja (`ApprovalsScreen.tsx:363`), Tim hari ini tanpa padding bawah (`TeamTodayScreen.tsx:265`). Tab bar sendiri benar: `useTabBarClearance` = `max(14, insets.bottom+8) + 64 + 24` (`CustomTabBar.tsx:20-32`) dan dipakai Beranda, Ajukan, Riwayat, Gaji. Kartu terakhir Persetujuan berakhir di bawah bar navigasi 3-tombol. | lihat kolom kiri | Profil bawah, Persetujuan, Tim hari ini, Notifikasi | poco-14 |
| RC4 | Overlay absolute dengan koordinat tetap: monogram 116 px di `right:12, top:-24`, chip "+ Tambah foto" di `top:90` (`HeroCard.tsx:53,84`), foto cutout `right:-6, top:-56` (`HeroCard.tsx:230`), blok teks hero dibatasi `maxWidth:160` tetapi jam `tp.clock` lebih lebar (`HeroCard.tsx:~210`). Compact bar `top: insets.top + 64` mengira header Beranda tepat 56 dp (`HomeScreen.tsx:248`), tanpa latar solid di bawahnya. | `HeroCard.tsx`, `HomeScreen.tsx:236-257,352-357`, `ProfileUserCard.tsx:175-181` | Beranda (semua lebar), Profil | Expo web 360/412/444, poco-02, 03, 13 |

### Catatan penting untuk agen
- RC1 (gradien menyempit ±88% di Android) adalah **hipotesis kuat tetapi hanya terlihat di HP**, tidak di Expo web. Perbaiki dengan cara yang benar di semua kondisi: ukur wadah dengan `onLayout` lalu beri `Svg` lebar/tinggi angka, atau ganti ke `expo-linear-gradient`/`View` berlatar bila layak. Jangan hanya mengandalkan Expo web untuk memutuskan "sudah benar".
- Karena agen tidak punya HP: tulis **"belum diuji di HP: <alasan>"** di laporan dan sertakan daftar uji untuk pemilik (lihat bagian (f) di `VISUAL-mobile.md`). Fase tetap berstatus BELUM SELESAI sampai pemilik memverifikasi di HP.
- Buat satu hook bersama untuk inset atas (`useTopInset()`) dan satu untuk padding bawah layar stack; ganti semua `paddingTop: 40` dan padding bawah tetap. Jangan menambah dependensi baru.


### Sumber: `VISUAL-mobile.md` (audit visual 24 Nov 2026; bukti gambar di `evidence/mobile/` dan `evidence/mobile-device/`)

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| VMB-01 | Tab Ajukan (M-20) | Bug | Judul "Pengajuan" dan pill "+ Ajukan" menempel di status bar (jam, ikon baterai menimpa tombol). Di Expo web header berada di y=0. HP + HEAD. Akar RC2: `LeaveScreen.tsx:371-376` tanpa `paddingTop`, `ScreenHeader` tanpa inset. | poco-08; real-employee-412-light-tab-ajukan.png; real-employee-360-light-tab-ajukan.png; mock-M-20-light.png | `LeaveScreen.tsx`: `paddingTop: topInset + 8` seperti `ProfileScreen.tsx:32,74`. Lebih baik: hook `useTopInset()` bersama dan pakai di semua layar, hapus semua `paddingTop: 40` (daftar di RC2). Sama untuk `ClarificationScreen.tsx:275`. |
| VMB-02 | Login, Beranda, Profil, Ajukan, compact bar (M-02/05/P-01/M-20) | Bug | Gradien merah hanya menutupi sekitar 88% lebar dan tinggi kartu. Login: sisa krem di kanan. Beranda: gradien lebih sempit dari lapisan bayangan; tombol "Absen Masuk Sekarang" berada di luar gradien; tile Masuk/Pulang bergeser. Profil: "Ubah foto" putih di latar krem tidak terbaca. Ajukan: legenda "Terpakai/Menunggu/Sisa bersih" putih di krem tidak terbaca. Akar RC1. HP + HEAD (komponen tidak berubah sejak tag). Tidak terlihat di EW. | poco-01, 02, 03, 08, 13 vs real-employee-412-light-beranda.png (normal) | `BrandSurface.tsx`: ukur dengan `onLayout` dan beri `<Svg width={w} height={h}>` bernilai angka, atau pakai `viewBox="0 0 100 100" preserveAspectRatio="none"` untuk gradien dan lapisan terpisah ber-`onLayout` untuk pola garis. Fallback aman: beri `backgroundColor: colors.pr` pada `contentStyle` agar teks putih tak pernah di atas krem. Uji dulu di HP dengan satu build yang mengganti `"100%"` dengan angka dari `onLayout`. |
| VMB-03 | Beranda hero (M-05/M-07) | Bug | Monogram/foto 116 px menimpa jam "0j 00m" dan chip "+ Tambah foto" menimpa baris "sudah bekerja hari ini" (lebar 360, 412, 444 dan zoom 1,3x: jam terpotong total). Mockup: jam di kiri penuh, bulatan lebih kecil dengan chip di bawahnya. HEAD. Akar RC4. | real-employee-360-light-beranda.png; real-employee-412-light-beranda.png; real-employee-444-light-beranda.png; real-employee-412-dark-beranda.png; real-employee-360big-light-beranda.png; mock-M-07-light.png | `HeroCard.tsx:53-84`: ubah ke baris dua kolom (teks flex:1, kolom monogram lebar tetap 88 px), chip masuk alur normal di bawah bulatan, bukan `top:90` absolut; kecilkan jam bila lebar sempit (`adjustsFontSizeToFit`, `numberOfLines={1}`). |
| VMB-04 | Beranda scroll (compact bar) | Mayor | Compact bar melayang di `top: insets.top+64` tanpa latar solid; tile bento tampak di atas dan bawahnya dan terpotong; pill "Absen" keluar dari gradien (RC1). HP + HEAD. | poco-03; real-hrd-412-light-beranda-bottom.png | `HomeScreen.tsx:248,352-357`: beri `backgroundColor: colors.bg` pada wrapper (strip penuh dari bawah header), hitung offset dari tinggi header terukur (`onLayout`) bukan 64. |
| VMB-05 | Beranda dan Profil (foto cutout) | Mayor | Foto cutout karyawan keluar dari kartu sebagai persegi terpisah (tepi bawah foto lurus di luar gradien). Di EW foto menumpang rapi karena gradien penuh. Akar RC1 + `HeroCard.tsx:230` (`right:-6, top:-56`). HP. | poco-02, poco-13 | Perbaiki RC1 dulu; tambahkan `borderBottomRightRadius` atau masker pada foto; pastikan foto tidak melebihi sisi kanan kartu. |
| VMB-10 | Profil bawah (P-01) | Bug | "KEAMANAN AKUN" dan baris "Versi 0.8.16 (102)" tertutup bar navigasi (konten di bawah bar transparan). Padding bawah 110 tetap, tidak memakai inset. Mungkin bukan ujung scroll; perlu uji. HP + HEAD (`ProfileScreen.tsx:78`). | poco-13, poco-14; real-employee-412-light-profil-bottom.png | `paddingBottom: insets.bottom + 32`; uji gulir sampai akhir di HP dengan 3-tombol dan gestur. |
| VMB-19 | Header antar layar | Minor | Judul layar turun pada ketinggian berbeda: Home/Profil/Persetujuan memakai `insets.top + 8`, Notifikasi/Lembur/Gaji/Riwayat memakai 40 tetap, Ajukan 0. Terlihat pada EW (inset 0) sebagai lompatan judul antar tab. | real-employee-412-light-notifikasi.png vs ...-profil.png vs ...-tab-ajukan.png | `useTopInset()` bersama (VMB-01). |
| VMB-12 | Beranda bento (M-05) | Mayor | Tile "Sisa cuti" setinggi dua tile di kolom kanan sehingga sebagian besar kosong (angka di dasar, ikon di atas). Mockup memakai tile kompak sama tinggi. Tidak berubah saat font besar. HP + EW. | poco-02, real-employee-412-light-beranda.png; mock-M-05-light.png | `BentoGrid`: `alignItems:'flex-start'` pada kolom, atau tinggi tile tetap 100-120 dp. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji di HP: agen tidak memiliki fisik POCO X7, butuh verifikasi visual oleh pemilik di HP).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
