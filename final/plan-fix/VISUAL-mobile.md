# Audit visual: aplikasi mobile (F3 masuk/absen, F4 layanan, F5 profil, F6 approver)

Metode: tangkapan layar Expo web (light 360, 412, 444 px; dark 412 px; zoom 1,3x pada 360 px untuk meniru font besar; DPR 2) dibandingkan dengan frame mockup, ditambah 14 foto layar asli POCO X7 dari pemilik (`evidence/mobile-device/poco-01..14`). Semua bukti ada di `evidence/mobile/` (nama `real-<peran>-<lebar>-<tema>-<layar>.png`, `mock-<KODE>-<tema>.png`). Foto HP dikutip sebagai `poco-XX` dan tidak disalin. Peran: employee = employee@aranus.co, hrd = hrd@demo.local (approver GM), taiwan = taiwan@demo.local (layar web-only).

Batas penting: Expo web tidak punya inset sistem (status bar, bar navigasi), `fontScale`, density Android, maupun react-native-svg native. Karena itu semua masalah overlap yang sumbernya inset/SVG hanya terlihat di foto HP, bukan di Expo web. Bagian akar masalah di bawah memetakan keduanya.

Catatan build: lead menyebut HP menjalankan v0.8.16 (tag `0e5d65c`). Tata letak di poco-08 (baris "Persetujuan", chip Cuti/Izin/Lembur/Reimburse, kartu saldo), poco-09 (kartu persetujuan Tolak/Setuju) dan poco-13 (kartu hero profil dengan foto) identik dengan kode HEAD, bukan kode di tag. Jadi build di HP kemungkinan lebih baru dari tag atau label versinya tidak akurat. Lead perlu memastikan commit build HP. Label di tabel B: "HP" = terlihat di foto HP; "HEAD" = terlihat/terbukti di kode HEAD.

## (a) Ringkasan

- Baris tabel A: 59 (ID berdekatan digabung per baris). TERKONFIRMASI: 29 (beberapa hanya sebagian). TIDAK TEREPRODUKSI: 1. BUKAN VISUAL: 8. TIDAK DICEK: 21 (layar butuh kamera/GPS atau tidak terjangkau tanpa mengirim data).
- Temuan visual baru: 21 (VMB-01..21). Bug: 6, Mayor: 6, Minor: 9.
- Tiga akar masalah terbesar (semuanya penyebab "elemen saling tumpang tindih" di HP):
  1. Lapisan gradien `BrandSurface` (react-native-svg `width="100%" height="100%"` di dalam `absoluteFill`) hanya terukur sekitar 88% lebar dan tinggi di Android. Gradien lebih sempit dari wadahnya, sehingga hero Login, Beranda, Profil, kartu saldo Ajukan, compact bar tampak terpotong, chip putih tak terbaca, foto cutout tampak lepas.
  2. Tidak ada inset atas di `LeaveScreen` (tab Ajukan) dan `ClarificationScreen`; layar lain memakai `paddingTop: 40` tetap. Header menabrak status bar (poco-08).
  3. Overlay `position:absolute` dengan koordinat tetap di hero Beranda dan Profil (monogram 116 px, chip "Tambah foto", compact bar `top: insets.top + 64`) menimpa teks bila lebar sempit atau font besar.
- Tidak ada temuan statis yang terbukti salah total. F3-M7 (banner wajah memakai merah produk) tampak amber di Expo web: TIDAK TEREPRODUKSI. Badge tab Ajukan (F4-M15) memang hanya muncul untuk approver (poco-03: angka 2). Toast "Gagal disetujui" punya penyebab di sisi server yang disembunyikan UI (VMB-08).

## (b) Penyebab di kode (Android / safe-area / tab bar / font scale)

Konteks platform: Expo SDK 57 + RN 0.86 (`package.json:14,35`). Sejak SDK 54 Android selalu edge-to-edge, jadi konten digambar di bawah status bar dan bar navigasi. `app.json` tidak mengatur `edgeToEdgeEnabled` (default aktif). `SafeAreaProvider` terpasang di `App.tsx:51`. `StatusBar` dari expo-status-bar hanya mengatur warna ikon (`App.tsx:30`). Bar navigasi HP pemilik adalah tombol 3 tombol (poco-01..14), bukan gestur; konten terlihat di bawahnya karena transparan.

| # | Akar masalah | File:baris | Layar terdampak | Terlihat di |
|---|---|---|---|---|
| RC1 | Lapisan gradien `BrandSurface` memakai `<Svg style={absoluteFill} width="100%" height="100%">` dengan `Rect width="100%"`. Di Android (Fabric, react-native-svg 15.x) ukuran persen pada root Svg diukur sebelum layout selesai atau memakai skala density yang berbeda. Di foto HP gradien berhenti di kira-kira 88% lebar dan 88% tinggi, menempel kiri atas; Expo web normal. Wadah luar, bayangan, foto, dan tile tetap penuh, sehingga terjadi kartu "bergeser". Hipotesis ini perlu satu uji di HP (lihat bagian f). Monogram `Svg` di `HeroCard.tsx` memakai pola yang sama. | `src/components/ui/BrandSurface.tsx:28-40`; `HeroCard.tsx:68-76` (monogram); dipakai di `LoginHero.tsx:22`, `HeroCard.tsx:236`, `HeroCompactBar.tsx:19`, `ProfileUserCard.tsx:86`, `LeaveScreen.tsx:238`, `OvertimeMonthCard.tsx:50`, `FaceEnrollScreen.tsx:284,368`, `AttendanceFailed/Success/Blocked/VerifyingView` | Login, Beranda (hero, compact bar), Profil (hero), Ajukan (saldo), Lembur, Daftar wajah, layar absen | poco-01, 02, 03, 08, 13 |
| RC2 | Header tidak mengenal inset atas. `ScreenHeader` tidak memakai insets (`ScreenHeader.tsx:42-48,78-84`, tinggi tetap 48). `LeaveScreen` dan `ClarificationScreen` tidak memberi `paddingTop` apa pun (`LeaveScreen.tsx:371-376`, `ClarificationScreen.tsx:275-281`), jadi judul "Pengajuan" dan tombol "+ Ajukan" jatuh di dalam status bar. Layar lain memakai angka tetap 40 (cukup di POCO tetapi rapuh: status bar iOS 47-59, atau Android dengan "ukuran tampilan" besar, tinggi status bar 36-48 dp). | tanpa inset: `LeaveScreen.tsx:371`, `ClarificationScreen.tsx:275`, `PayrollScreen.tsx:325-328` (40 tetap), `AttendanceHistoryScreen.tsx:337-340` (40), `NotificationScreen.tsx:292-294` (40), `DocumentScreen.tsx:172` (40), `OvertimeScreen.tsx:424-426` (40), `LeaveFormScreen.tsx:262-264` (40), `PayslipDetailScreen.tsx:279-281` (40), `LockScreenPreview.tsx:160` (40). Benar: `HomeScreen.tsx:236`, `ProfileScreen.tsx:32,74`, `ApprovalsScreen.tsx:53,255` (insets.top + 8, dengan fallback `StatusBar.currentHeight`). | Ajukan (bukti HP), Klarifikasi; sisanya hanya bila status bar lebih tinggi dari 40 dp | poco-08 |
| RC3 | Padding bawah tidak berbasis inset di layar stack (tanpa tab bar). Profil memakai `paddingBottom: 110` tetap (`ProfileScreen.tsx:78`), Lembur 110 (`OvertimeScreen.tsx:430`), Notifikasi 40 (`NotificationScreen.tsx:298`), Dokumen 40 (`DocumentScreen.tsx:173`), Persetujuan `padding: 20` saja (`ApprovalsScreen.tsx:363`), Tim hari ini tanpa padding bawah (`TeamTodayScreen.tsx:265`). Tab bar sendiri benar: `useTabBarClearance` = `max(14, insets.bottom+8) + 64 + 24` (`CustomTabBar.tsx:20-32`) dan dipakai Beranda, Ajukan, Riwayat, Gaji. Kartu terakhir Persetujuan berakhir di bawah bar navigasi 3-tombol. | lihat kolom kiri | Profil bawah, Persetujuan, Tim hari ini, Notifikasi | poco-14 |
| RC4 | Overlay absolute dengan koordinat tetap: monogram 116 px di `right:12, top:-24`, chip "+ Tambah foto" di `top:90` (`HeroCard.tsx:53,84`), foto cutout `right:-6, top:-56` (`HeroCard.tsx:230`), blok teks hero dibatasi `maxWidth:160` tetapi jam `tp.clock` lebih lebar (`HeroCard.tsx:~210`). Compact bar `top: insets.top + 64` mengira header Beranda tepat 56 dp (`HomeScreen.tsx:248`), tanpa latar solid di bawahnya. | `HeroCard.tsx`, `HomeScreen.tsx:236-257,352-357`, `ProfileUserCard.tsx:175-181` | Beranda (semua lebar), Profil | Expo web 360/412/444, poco-02, 03, 13 |
| RC5 | Skala font: tidak ada `allowFontScaling={false}` atau `maxFontSizeMultiplier` global; hanya `Chip.tsx:44`, `StatusPill.tsx:38`, `CustomTabBar.tsx:192` (1.6). `fontScale` Android (Pengaturan > Ukuran font) memperbesar semua teks, tetapi kontainer berukuran tetap dan overlay RC4 tidak ikut tumbuh. Banyak judul memakai `numberOfLines={1}` (aman tapi terpotong: "Profil & Penga…", nama di header). Tidak ada `Dimensions`/`useWindowDimensions` berasumsi 390x844 kecuali `FaceEnrollScreen.tsx:63` dan `AttendanceScanScreen.tsx:74` (keduanya memakai nilai nyata). | seluruh app | Beranda, Profil, Ajukan, Daftar wajah | zoom 1,3x pada Expo web (perkiraan kasar) |
| RC6 | Keyboard: `behavior={Platform.OS==='ios' ? 'padding' : undefined}` di form Reimburse, Pengajuan pusat, Detail persetujuan, Lupa sandi (`ReimburseFormScreen.tsx:160`, `CentralRequestFormScreen.tsx:196`, `ApprovalDetailScreen.tsx:271`, `ForgotPasswordScreen.tsx:68`, `BottomSheet.tsx:95`, `ProfileSheetModal.tsx:23`). Di Android tidak ada penanganan sendiri; bergantung pada `softwareKeyboardLayoutMode` bawaan (resize). Dengan edge-to-edge, `adjustResize` tidak lagi dijamin pada Android 15+, jadi tombol Kirim bisa tertutup keyboard. Tidak bisa diuji di web. | lihat kolom kiri | Form Reimburse, Pengajuan pusat, sheet Tolak, Login | perlu uji di HP |
| RC7 | Toast dan sheet: `Toast.tsx:35-52` posisi bawah memakai `insets.bottom + 16`, atau `clearance - 12` bila `aboveTabBar`; benar. `BottomSheet.tsx:102` padding bawah `max(18, insets.bottom+8)`; benar. Toast error persetujuan muncul di bawah, di atas bar navigasi (poco-10), tidak bertabrakan. | `Toast.tsx`, `BottomSheet.tsx` | semua | OK |

Ringkasan jawaban: tab bar + FAB tidak menutupi kartu terakhir di layar tab (di Expo web terlihat sisa ruang cukup: `real-employee-412-light-tab-riwayat-bottom.png`, `...-beranda-bottom.png`). Yang tidak aman adalah layar stack (RC3). Gestur vs tombol: kode memakai `insets.bottom`, jadi aman untuk keduanya, kecuali padding tetap pada RC3.

## (c) Tabel A. Konfirmasi temuan audit statis

Dasar: Expo web (EW) dan foto HP (poco). ID dari `raw/audit-mobile-f3.md`, `audit-mobile-f4.md`, `audit-mobile-f56.md`.

| ID | Status | Bukti | Catatan |
|---|---|---|---|
| F3-B1..B6 | TIDAK DICEK | - | Layar absen (kamera/liveness/sukses/gagal) tidak bisa dipicu di web. poco-06 menunjukkan scan stuck di "MEMPERSIAPKAN TANTANGAN" (konsisten dengan B2, perangkat tanpa kamera aktif/izin) tetapi bukan bukti penuh. |
| F3-B7 | TERKONFIRMASI | dilaporkan lead (alert login) | Teks mentah "device: Perangkat tidak sesuai" di balik dialog. Tidak saya picu ulang. |
| F3-B8 | TERKONFIRMASI | real-taiwan-412-light-akses-web.png; mock-A-12-light.png | Akun Taiwan menampilkan "Masuk sebagai Admin Perusahaan". Juga F56-B-02. |
| F3-B9 | TERKONFIRMASI | real-employee-412-light-beranda-bottom.png | Tile "Alpa 0" tampil (hard-coded). Tidak ada tile Alpa di mockup M-05. |
| F3-B10 | TIDAK DICEK | real-employee-360-light-beranda.png | Banner "Wajah Anda Belum Terdaftar" tampil pada akun demo; tidak bisa membedakan data nyata dan kondisi loading. |
| F3-B11 | TIDAK DICEK | - | Layar scan dark tidak terjangkau; poco-06 tidak menampilkan "Coba lagi". |
| F3-B12 | TERKONFIRMASI | kode; poco-08 untuk pola yang sama di LeaveScreen | Klarifikasi tidak tercapai dari UI web. Kode: `ClarificationScreen.tsx:275-281` tanpa inset. Lihat RC2 dan VMB-01. |
| F3-B13 | BUKAN VISUAL | - | |
| F3-B14 | TERKONFIRMASI (sebagian) | poco-04, poco-05; real-employee-412-light-tab-riwayat.png | Chip "Cuti (2)" ada, tetapi kalender tidak memuat huruf C (hanya H, T, L). |
| F3-B15..B16 | BUKAN VISUAL | - | |
| F3-B17..B18 | TIDAK DICEK | - | Verifying dan Daftar wajah (pose) butuh kamera. |
| F3-B19 | TIDAK DICEK | - | |
| F3-B20 | TIDAK DICEK | poco-03 | Compact bar menampilkan "01.49 WIB" (kantor WIB, jadi benar di sana). |
| F3-M1, M2, M11, M12 | TIDAK DICEK | - | Layar absen/sukses/daftar-wajah akhir butuh kamera. |
| F3-M3 | TERKONFIRMASI | poco-04; real-employee-412-light-tab-riwayat.png; mock-M-14-light.png | Urutan: kalender dulu, baru tile ringkasan. Mockup: tile, kalender, daftar. |
| F3-M4 | TERKONFIRMASI | poco-05 | Pill "Luar area" teks saja, warna oranye-merah, tanpa ikon. |
| F3-M5, M6 | TIDAK DICEK | - | |
| F3-M7 | TIDAK TEREPRODUKSI | real-employee-412-light-beranda.png | Banner wajah tampil amber/krem dengan ikon, bukan merah produk. Kode `FaceStatusBanner.tsx:22-24` perlu dicek ulang oleh pemilik audit statis. |
| F3-M8 | TIDAK DICEK | - | OfflineBanner tidak dipicu. |
| F3-M9 | TERKONFIRMASI | real-employee-412-light-beranda.png; mock-M-05-light.png | Strip minggu "R K J S M S" (Sen/Sel/Sab jadi "S"). Mockup "Rab Kam Jum Sab Min Sen Sel". |
| F3-M10 | TERKONFIRMASI | real-employee-412-light-beranda.png; poco-02..03 | "Slip November / Siap dilihat" (mockup "Slip Okt"). |
| F3-M13, M14 | TIDAK DICEK | - | Copy klarifikasi tidak terjangkau. |
| F3-M15 | TERKONFIRMASI | real-employee-412-light-beranda-bottom.png; mock-M-05-light.png | "Pengajuan saya" hanya Cuti dan Lembur, subjudul tanpa "menunggu GM". |
| F3-M16 | TIDAK DICEK | - | Keyboard tidak dipicu. |
| F3-M17 | BUKAN VISUAL | - | Konflik spec vs mockup. |
| F4-B1..B7, B9, B12..B16 | BUKAN VISUAL | - | Perilaku data/API. |
| F4-B8 | TERKONFIRMASI | real-employee-412-light-tab-ajukan.png (sheet "Mau mengajukan apa?") | Subjudul Lembur "Sisa kuota 25,5 dari 40 jam" padahal kartu Lembur memakai angka lain (EW: 5,5 / 40). |
| F4-B10 | TERKONFIRMASI | real-employee-412-light-slip-gaji.png; poco-12 | "Ditransfer ke BCA ••••4821" palsu. |
| F4-B11 | TERKONFIRMASI | poco-12 | "dibuat otomatis oleh PTI HRMS". |
| F4-B17 | TIDAK DICEK | - | |
| F4-M1..M3, M5, M6, M9, M11..M14 | TIDAK DICEK | - | Fitur server yang belum dipakai atau state yang tidak terpicu. |
| F4-M4 | TIDAK DICEK | - | Dokumen HR tidak terjangkau (menu Dokumen tidak muncul di Beranda employee). |
| F4-M7 | TIDAK DICEK | - | Sheet Reimburse lama tidak dibuka. |
| F4-M8 | TERKONFIRMASI | real-employee-412-light-tab-gaji.png; poco-11; mock-M-38-light.png | Judul "Penggajian", tidak ada "Gaji" besar + caption, tidak ada chip "Dibayar 28 Okt", tidak ada kartu "sedang diproses". |
| F4-M10 | TERKONFIRMASI | real-employee-412-light-slip-gaji.png | Nominal tampil walau daftar gaji sedang tersembunyi. |
| F4-M15 | TERKONFIRMASI | real-employee-412-light-tab-ajukan.png; mock-M-20-light.png | Tidak ada badge pada tab Ajukan untuk karyawan; mockup menampilkan badge "2" dan chip "Koreksi". |
| F4-M16 | TIDAK DICEK | - | |
| F4-m1 | BUKAN VISUAL | - | |
| F4-m3 | TERKONFIRMASI | poco-12 | Emoji kartu kredit di baris transfer. |
| F4-m4 | TERKONFIRMASI | kode; real-employee-412-light-notifikasi.png vs ...-profil.png | `paddingTop: 40` tetap. Judul Notifikasi dan Lembur turun sekitar 12 px dibanding Profil (insets). Lihat RC2. |
| F4-m5 | TERKONFIRMASI (sebagian) | real-employee-360big-light-tab-gaji.png | Pada skala 1,3x label "Gaji Pokok" membungkus dan nominal tersembunyi turun satu baris. Pada 360 normal tidak overflow. |
| F4-m12 | TIDAK DICEK | - | |
| F4-m2, m6..m11, m13..m16 | BUKAN VISUAL | - | |
| F5/F6-B-01, B-03..B-11 | BUKAN VISUAL | - | |
| F56-B-02 | TERKONFIRMASI | real-taiwan-412-light-akses-web.png | Lihat F3-B8. |
| F56-M-01 | TERKONFIRMASI | poco-09; real-hrd-412-light-persetujuan.png | Tidak ada segmen "Selesai" atau sheet filter (hanya Semua/Cuti/Lembur/Reimburse). Mockup A-02 punya segmen Selesai. |
| F56-M-02 | TIDAK DICEK | - | |
| F56-M-04 | TERKONFIRMASI | real-hrd-412-light-beranda-bottom.png; mock-A-01-light.png | Tile hanya Cuti/Lembur/Reimb./Ke pusat. Tidak ada Koreksi, Tinjau, "sudah lebih dari 2 hari". |
| F56-M-05 | TERKONFIRMASI | real-hrd-412-light-beranda.png; mock-A-01-light.png | "Perlu keputusan Anda" berada di bawah banner, week strip, dan bento; mockup tepat di bawah hero. |
| F56-M-06, M-07, M-08, M-13 | TIDAK DICEK | - | |
| F56-M-09 | TERKONFIRMASI | poco-13 | Tidak ada chip/baris perusahaan di hero atau kartu Informasi pribadi. |
| F56-M-10 | TERKONFIRMASI | poco-13; mock-P-01-light.png | Urutan teks hero: peran, nama, NIK, "Ubah foto" paling bawah; divisi dan lokasi tidak tampil. |
| F56-M-11 | TERKONFIRMASI | poco-14 | Teks "Keluar dari Akun" hitam; hanya ikon dan border berwarna bahaya. |
| F56-M-12 | TIDAK DICEK | - | Tombol DecisionBar di 360 belum diuji. |
| F56-B-07 | TIDAK DICEK | - | "Tim hari ini" tidak sempat dibuka (kartu "Seluruh karyawan hari ini" ada di Beranda; navigasi tidak dilanjutkan). |
| F56-m-04 | TERKONFIRMASI | poco-03; real-hrd-412-light-beranda.png | Tombol "Buka" pendek (sekitar 38 dp) dan label "Ke pusat" membungkus tiga baris (VMB-13). |
| F56-m-06 | TERKONFIRMASI | real-taiwan-412-light-akses-web.png | "Masuk sebagai Admin Perusahaan" tampil sebelum ada sesi. |
| F56-m-07 | TERKONFIRMASI | poco-13 | Judul besar dengan tombol kembali; tidak ada skeleton (data langsung). |
| F56-m-01..m-03, m-05, m-08..m-10 | BUKAN VISUAL / TIDAK DICEK | - | |


## (d) Tabel B. Temuan visual baru

Label status: HP = terlihat di foto HP; HEAD = masih ada di kode HEAD; EW = terlihat di Expo web.

| ID | Layar (code) | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| VMB-01 | Tab Ajukan (M-20) | Bug | Judul "Pengajuan" dan pill "+ Ajukan" menempel di status bar (jam, ikon baterai menimpa tombol). Di Expo web header berada di y=0. HP + HEAD. Akar RC2: `LeaveScreen.tsx:371-376` tanpa `paddingTop`, `ScreenHeader` tanpa inset. | poco-08; real-employee-412-light-tab-ajukan.png; real-employee-360-light-tab-ajukan.png; mock-M-20-light.png | `LeaveScreen.tsx`: `paddingTop: topInset + 8` seperti `ProfileScreen.tsx:32,74`. Lebih baik: hook `useTopInset()` bersama dan pakai di semua layar, hapus semua `paddingTop: 40` (daftar di RC2). Sama untuk `ClarificationScreen.tsx:275`. |
| VMB-02 | Login, Beranda, Profil, Ajukan, compact bar (M-02/05/P-01/M-20) | Bug | Gradien merah hanya menutupi sekitar 88% lebar dan tinggi kartu. Login: sisa krem di kanan. Beranda: gradien lebih sempit dari lapisan bayangan; tombol "Absen Masuk Sekarang" berada di luar gradien; tile Masuk/Pulang bergeser. Profil: "Ubah foto" putih di latar krem tidak terbaca. Ajukan: legenda "Terpakai/Menunggu/Sisa bersih" putih di krem tidak terbaca. Akar RC1. HP + HEAD (komponen tidak berubah sejak tag). Tidak terlihat di EW. | poco-01, 02, 03, 08, 13 vs real-employee-412-light-beranda.png (normal) | `BrandSurface.tsx`: ukur dengan `onLayout` dan beri `<Svg width={w} height={h}>` bernilai angka, atau pakai `viewBox="0 0 100 100" preserveAspectRatio="none"` untuk gradien dan lapisan terpisah ber-`onLayout` untuk pola garis. Fallback aman: beri `backgroundColor: colors.pr` pada `contentStyle` agar teks putih tak pernah di atas krem. Uji dulu di HP dengan satu build yang mengganti `"100%"` dengan angka dari `onLayout`. |
| VMB-03 | Beranda hero (M-05/M-07) | Bug | Monogram/foto 116 px menimpa jam "0j 00m" dan chip "+ Tambah foto" menimpa baris "sudah bekerja hari ini" (lebar 360, 412, 444 dan zoom 1,3x: jam terpotong total). Mockup: jam di kiri penuh, bulatan lebih kecil dengan chip di bawahnya. HEAD. Akar RC4. | real-employee-360-light-beranda.png; real-employee-412-light-beranda.png; real-employee-444-light-beranda.png; real-employee-412-dark-beranda.png; real-employee-360big-light-beranda.png; mock-M-07-light.png | `HeroCard.tsx:53-84`: ubah ke baris dua kolom (teks flex:1, kolom monogram lebar tetap 88 px), chip masuk alur normal di bawah bulatan, bukan `top:90` absolut; kecilkan jam bila lebar sempit (`adjustsFontSizeToFit`, `numberOfLines={1}`). |
| VMB-04 | Beranda scroll (compact bar) | Mayor | Compact bar melayang di `top: insets.top+64` tanpa latar solid; tile bento tampak di atas dan bawahnya dan terpotong; pill "Absen" keluar dari gradien (RC1). HP + HEAD. | poco-03; real-hrd-412-light-beranda-bottom.png | `HomeScreen.tsx:248,352-357`: beri `backgroundColor: colors.bg` pada wrapper (strip penuh dari bawah header), hitung offset dari tinggi header terukur (`onLayout`) bukan 64. |
| VMB-05 | Beranda dan Profil (foto cutout) | Mayor | Foto cutout karyawan keluar dari kartu sebagai persegi terpisah (tepi bawah foto lurus di luar gradien). Di EW foto menumpang rapi karena gradien penuh. Akar RC1 + `HeroCard.tsx:230` (`right:-6, top:-56`). HP. | poco-02, poco-13 | Perbaiki RC1 dulu; tambahkan `borderBottomRightRadius` atau masker pada foto; pastikan foto tidak melebihi sisi kanan kartu. |
| VMB-06 | Gaji (M-38) | Mayor | Bagan 6 bulan: hanya bulan berjalan yang berisi, jadi satu batang merah muda memenuhi 100% tinggi (pil raksasa) dan lima lainnya kosong. Mockup memperlihatkan bulan lampau dengan tinggi bertahap dan bulan berjalan putih. Baris titik "••••" membungkus dua baris pada font besar. HP + HEAD (`PayrollScreen.tsx:189-193,421-428`). | poco-11; real-employee-412-light-tab-gaji.png; real-employee-360big-light-tab-gaji.png; mock-M-38-light.png | Batasi tinggi maksimum batang (mis. `Math.min(…, 70%)`) dan tampilkan batang tipis untuk satu titik data; ganti bullet 12 titik dengan `Rp ••••••` bernilai tetap `numberOfLines={1}`. |
| VMB-07 | Scan absen (M-08) | Mayor | Chip lokasi hijau berisi "Mencari lokasi…" (hijau = sukses) padahal belum ada jarak. HP + HEAD: `AttendanceScanScreen.tsx:677` memakai `okPill` untuk semua kondisi non-outside. | poco-06 | Bila `distance === null` pakai warna netral (`overlay.w16`) dan ikon `Loader`; hijau hanya bila `distance !== null && !isOutside`. |
| VMB-08 | Persetujuan, toast (A-08) | Bug | Setelah Setuju, 5 detik kemudian toast "Gagal disetujui · Management / Coba lagi". Kode membuang pesan server: `ApprovalsScreen.tsx:172-182` hanya menampilkan teks umum untuk semua `ApiError` non-409. Server mengirim alasan spesifik (mis. `ReimbursementApprovalService.php:41` "Alur pengajuan ke pusat tidak aktif", `:98` "Hanya GM…", `:220` "Hanya Management / GM…"). Penyebab pasti di HP tidak bisa saya tentukan tanpa respons server; kemungkinan besar aturan peran/tahap atau fitur pusat mati pada tenant staging. Item dikembalikan ke daftar (`restoreItem`) sehingga tampak "tidak terjadi apa-apa". HP + HEAD. | poco-10 | `ApprovalsScreen.tsx`: tampilkan `e.message` dari `ApiError` (dipotong 2 baris) pada toast error; log `serverCode`. Cek log server untuk `POST /approvals/reimbursement/{id}/approve` pada akun GM staging. |
| VMB-09 | Persetujuan (A-02) | Minor | Subjudul kartu terpotong: "Reimburse · General Manager · Manageme…" (nama karyawan berisi "Management" sehingga baris panjang) dan "Cuti tahunan · Software Engineer · Technol…". Kartu terakhir tanpa jarak bawah terhadap bar navigasi (RC3: `ApprovalsScreen.tsx:363`). HP + EW. | poco-09; real-hrd-412-light-persetujuan.png; real-hrd-360-light-persetujuan.png | Pecah subjudul jadi dua baris (jenis; departemen), `numberOfLines={2}`. Tambah `paddingBottom: insets.bottom + 24` pada scrollContent. |
| VMB-10 | Profil bawah (P-01) | Bug | "KEAMANAN AKUN" dan baris "Versi 0.8.16 (102)" tertutup bar navigasi (konten di bawah bar transparan). Padding bawah 110 tetap, tidak memakai inset. Mungkin bukan ujung scroll; perlu uji. HP + HEAD (`ProfileScreen.tsx:78`). | poco-13, poco-14; real-employee-412-light-profil-bottom.png | `paddingBottom: insets.bottom + 32`; uji gulir sampai akhir di HP dengan 3-tombol dan gestur. |
| VMB-11 | Riwayat (M-14) | Minor | Baris terakhir kalender (27-30) tersebar melebar (EW) atau "30" berada di kolom tengah (HP), tidak sejajar kolom hari. Header "Kehadiran" tanpa latar sehingga teks legenda terpotong di bawahnya saat gulir. HP + EW. | poco-04, poco-05; real-employee-412-light-tab-riwayat.png | Pakai grid 7 kolom dengan sel kosong untuk sisa baris (`width: 14.28%`), beri latar `colors.bg` pada header. |
| VMB-12 | Beranda bento (M-05) | Mayor | Tile "Sisa cuti" setinggi dua tile di kolom kanan sehingga sebagian besar kosong (angka di dasar, ikon di atas). Mockup memakai tile kompak sama tinggi. Tidak berubah saat font besar. HP + EW. | poco-02, real-employee-412-light-beranda.png; mock-M-05-light.png | `BentoGrid`: `alignItems:'flex-start'` pada kolom, atau tinggi tile tetap 100-120 dp. |
| VMB-13 | Beranda approver (A-01) | Minor | Tile "Ke pusat" membungkus menjadi "Ke / pusat" tiga baris, tinggi tidak sama dengan tile lain. EW 412 dan 360. | real-hrd-412-light-beranda-bottom.png; mock-A-01-light.png | Label "Pusat" atau `numberOfLines={1}` + `adjustsFontSizeToFit`. |
| VMB-14 | Daftar wajah, Riwayat pengajuan (M-03, M-20) | Minor | Ikon tidak tampil di dalam lencana gradien (persegi merah kosong) pada Daftar wajah dan di tile ikon Riwayat pengajuan di EW. Di HP tile hijau "Cuti Sakit" menampilkan ikon (poco-08); lencana gradien belum terbukti di HP. Mungkin masalah EW + RC1; perlu cek di HP. | real-employee-412-light-daftar-wajah.png; real-employee-412-light-tab-ajukan.png | Cek `FaceEnrollScreen.tsx:368-370` (ikon `User` anak `BrandSurface`) di HP. Jika hilang, beri `zIndex` dan `position:'relative'` pada anak setelah perbaikan RC1. |
| VMB-15 | Zoom/font besar (Beranda, Ajukan, Profil) | Mayor | Pada skala 1,3x: nama pada header Beranda terpotong ("Muhammad Ar…"), jam hero tertimpa monogram, segmen Cuti/Izin/Lembur/Reimburse sesak (teks nyaris menyentuh tepi), tombol "Daftarkan Wajah Sekarang" tiga baris dengan teks melebihi tinggi tombol, judul "Profil & Penga…" terpotong, nama di hero Profil tertimpa monogram, "Gaji Pokok/Tunjangan/Potongan" membungkus. Zoom CSS melebih-lebihkan (ikut membesarkan dp), tetapi pola kegagalannya sama dengan Android "Ukuran font besar". | real-employee-360big-light-beranda.png; real-employee-360big-light-tab-ajukan.png; real-employee-360big-light-tab-gaji.png; real-employee-360big-light-profil.png | `maxFontSizeMultiplier={1.3}` di `Text` global (default via `Text.defaultProps` pada `App.tsx`), `minHeight` bukan `height` pada tombol, `numberOfLines={2}` plus `flexShrink:1` pada judul; layout hero RC4. |
| VMB-16 | Akses web (A-12) | Minor | Akun Taiwan: "Masuk sebagai Admin Perusahaan" (B8), baris "Kelola karyawan, jadwal, payroll, laporan da…" terpotong titik-titik, URL `127.0.0.1:8000` di kartu (lingkungan demo; HP akan menampilkan URL staging). Dark mode tampak benar. | real-taiwan-412-light-akses-web.png; real-taiwan-412-dark-akses-web.png; mock-A-12-light.png | Isi `webOnlyRole` dari `errors.account_role`; `numberOfLines={2}` pada baris fitur. |
| VMB-17 | Slip detail (M-40) | Bug | Data palsu dan emoji terlihat di HP: "BCA ••••4821", "PTI HRMS", emoji kartu kredit; nominal tampil walau daftar gaji tersembunyi. Sama dengan F4-B10, B11, m3, M10. | poco-12; real-employee-412-light-slip-gaji.png; mock-M-40-light.png | Lihat audit F4; hapus fallback bank dan nama tenant; ikon `CreditCard`. |
| VMB-18 | Tab Ajukan, sheet (M-21) | Minor | Sheet "Mau mengajukan apa?" menyisakan teks "Ketuk area gelap untuk menutup" tepat di atas tepi bawah; tidak ada area aman bawah terlihat di EW (inset 0), perlu cek di HP. | real-employee-412-light-form-cuti.png | Pastikan `RequestTypeSheet` memakai `BottomSheet` (sudah ada `insets.bottom`); cek di HP. |
| VMB-19 | Header antar layar | Minor | Judul layar turun pada ketinggian berbeda: Home/Profil/Persetujuan memakai `insets.top + 8`, Notifikasi/Lembur/Gaji/Riwayat memakai 40 tetap, Ajukan 0. Terlihat pada EW (inset 0) sebagai lompatan judul antar tab. | real-employee-412-light-notifikasi.png vs ...-profil.png vs ...-tab-ajukan.png | `useTopInset()` bersama (VMB-01). |
| VMB-20 | Reimburse hub dan form (M-31) | Minor | Chip status baris kedua ("Dikirim ke p…") terpotong di tepi kanan (scroll horizontal tanpa fade); tombol "Kirim · Rp 0" tersemat di bawah sementara keyboard Android tidak dikelola (RC6). | real-employee-412-light-tab-ajukan-reimburse.png; real-employee-412-light-form-reimburse.png | `behavior` Android `'height'` atau `KeyboardAvoidingView` tanpa kondisi; fade tepi pada chip. |
| VMB-21 | Dark mode (Beranda, Ajukan, Gaji, Profil, Persetujuan) | Minor | Tidak ada kegagalan kontras berat. Catatan: monogram putih di hero tetap menimpa jam (VMB-03); tile "Sisa cuti" kosong (VMB-12). | real-employee-412-dark-beranda.png; real-hrd-412-dark-beranda.png; real-hrd-412-dark-tolak-sheet.png | - |

Hitungan severity: Bug 6 (VMB-01, 02, 03, 08, 10, 17), Mayor 6 (VMB-04, 05, 06, 07, 12, 15), Minor 9 (sisanya).

## (e) Layar yang cocok dengan mockup

- Login (M-02): struktur form, Ingat saya, Lupa kata sandi, tombol Masuk (kecuali hero 88% di HP, VMB-02). real-employee-412-light-masuk.png.
- Form Ajukan cuti (M-23): jenis cuti, rentang tanggal, pilihan 1/2/3/5 hari, alur persetujuan satu keputusan. real-employee-412-light-form-cuti.png.
- Form Reimburse dan Pengajuan ke pusat (M-31/M-34): rincian biaya, total, metode bayar, alur. real-employee-412-light-form-reimburse.png, ...-form-pengajuan.png.
- Slip gaji (M-40): kartu pendapatan/potongan dan tombol Unduh (kecuali data palsu).
- Daftar approver, tombol Tolak/Setuju, sheet Tolak (A-02, A-07): chip alasan cepat, wajib alasan, tombol dinonaktifkan sebelum diisi. real-hrd-412-light-tolak-sheet.png (dark: ...-dark-tolak-sheet.png).
- Notifikasi kosong dan filter (M-43): sesuai.
- Layar web-only (A-12) selain peran dan teks terpotong.

## (f) Yang tidak bisa dicek dan checklist untuk pemilik (POCO X7)

Tidak bisa dicek di Expo web: kamera dan liveness (Absen, Daftar wajah pose, Verifying), GPS dan peta, inset sistem nyata (status bar punch-hole, bar navigasi gestur vs 3-tombol), `fontScale` Android, "Ukuran tampilan" (density), keyboard (`adjustResize` pada edge-to-edge), react-native-svg native (RC1), push dan widget (M-49), unduhan PDF. Tidak dibuka: Tim hari ini, detail Cuti/Lembur/Reimburse, Dokumen HR (menu tidak muncul di Beranda employee), Klarifikasi, layar Absen sukses/gagal/luar area (hanya poco-06, 07 untuk Scan dan Luar area).

Catatan: Android "Ukuran font" dan "Ukuran tampilan" memperbesar overflow pada Beranda, Profil, Ajukan, Gaji (VMB-15) karena kontainer dan overlay bertinggi tetap.

Checklist di POCO X7 (build baru setelah perbaikan):
1. Pengaturan > Tampilan > Ukuran font: Normal, Besar, Terbesar. Buka Beranda, Ajukan, Gaji, Profil. Periksa jam hero, chip Tambah foto, judul tidak terpotong.
2. Pengaturan > Tampilan > Ukuran tampilan (density): Kecil, Standar, Besar. Buka Login dan Beranda; periksa apakah gradien masih berhenti di sekitar 88% (uji RC1: jika rasio berubah mengikuti density, penyebabnya konversi dp/px di react-native-svg).
3. Navigasi sistem: 3-tombol dan gestur (Pengaturan > Layar penuh). Gulir Profil dan Persetujuan sampai paling bawah; elemen terakhir harus di atas bar.
4. Tab Ajukan: judul dan "+ Ajukan" di bawah status bar. Notifikasi, Lembur, Gaji, Riwayat: jarak judul seragam.
5. Beranda gulir ke bawah: compact bar tidak menimpa tile.
6. Form Reimburse dan Pengajuan ke pusat: ketik di kolom bawah dengan keyboard terbuka; tombol Kirim harus terlihat.
7. Scan absen: chip lokasi tidak hijau saat "Mencari lokasi…".
8. Persetujuan: setujui satu reimburse; catat pesan di toast setelah perbaikan VMB-08 dan cocokkan dengan log server.
9. Daftar wajah: ikon di lencana atas tampil (VMB-14).
10. Mode gelap pada Beranda dan Persetujuan.

## Bukti dari HP (POCO X7)

Foto ada di `evidence/mobile-device/`. Status: "HEAD" = bukti kode HEAD masih sama; "kemungkinan sudah diperbaiki" tidak ada yang memenuhi: semua gejala masih ada di HEAD karena layar terkait tidak berubah di sisi yang bermasalah.

| Foto | Temuan | ID | Status HEAD |
|---|---|---|---|
| poco-01-login | Hero merah berhenti sekitar 88% lebar | VMB-02, RC1 | masih ada di HEAD (komponen tidak berubah) |
| poco-02-beranda-hero | Gradien lebih sempit dari wadah, foto cutout lepas, tombol Absen di luar gradien, tile bergeser; tile Sisa cuti kosong | VMB-02, 05, 12 | masih ada di HEAD |
| poco-03-beranda-scroll-compactbar | Compact bar menimpa tile, pill Absen melayang | VMB-04, 02 | masih ada di HEAD |
| poco-04-riwayat-atas, poco-05-riwayat-daftar | Kalender baris terakhir, header menutup legenda, pill "Luar area" teks saja, chip Cuti tanpa huruf C di kalender | VMB-11, F3-B14, F3-M4 | masih ada di HEAD |
| poco-06-absen-scan | Chip hijau "Mencari lokasi…", layar tertahan di "MEMPERSIAPKAN" | VMB-07, F3-B2 | masih ada di HEAD |
| poco-07-absen-luar-area | Luar area sesuai mockup M-12, kartu Jarak/Radius baik | (cocok) | - |
| poco-08-ajukan | Header menabrak status bar, saldo gradien 88%, legenda putih di krem, Riwayat pengajuan tampil ikon | VMB-01, 02, 14 | masih ada di HEAD |
| poco-09-persetujuan | Subjudul terpotong, tombol Tolak/Setuju baik, tidak ada segmen Selesai | VMB-09, F56-M-01 | masih ada di HEAD |
| poco-10-persetujuan-toast-gagal | Toast "Gagal disetujui · Management / Coba lagi"; pesan server dibuang | VMB-08 | masih ada di HEAD |
| poco-11-gaji | Satu batang raksasa, dot nominal besar, judul "Penggajian" | VMB-06, F4-M8 | masih ada di HEAD |
| poco-12-slip-detail | BCA/PTI/emoji palsu | VMB-17, F4-B10, B11, m3 | masih ada di HEAD |
| poco-13-profil-atas | Hero profil gradien sempit, foto lepas, "Ubah foto" tak terbaca, urutan teks hero, tidak ada perusahaan | VMB-02, 05, F56-M-09, M-10 | masih ada di HEAD |
| poco-14-profil-bawah | "Versi" di bawah bar navigasi, "Keluar dari Akun" teks hitam | VMB-10, F56-M-11 | masih ada di HEAD (padding 110 tetap) |
