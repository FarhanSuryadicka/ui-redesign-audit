# F5 · Mobile — Profil & pengaturan (P-01 … P-11, + M-47)

Ikuti `00-aturan-dan-cara-kerja.md`. Token `01`. Komponen `02` (ID `A-n`, dibuat F2: **dipakai, tidak ditulis ulang**). Mockup: `final/mobile-profil.html` (P-01 … P-11) dan `final/mobile-pengajuan.html` M-47/M-48.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-1 (G6, G13, G17, G18) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G6 | Info perusahaan statis | Chip/info tenant dari profil | FB-1 |
| G13 | Pengaturan notifikasi persetujuan disembunyikan | Preferensi langsung/ringkasan, pengingat 07.00, sembunyikan isi | FB-1 |
| G17 | Pesan lupa sandi apa adanya | Pesan netral (tanpa bocor email terdaftar) + layar tautan kedaluwarsa | FB-1 |
| G18 | Profil tanpa foto/sesi/bahasa server | Foto profil, bahasa per akun, preferensi notifikasi | FB-1 |

**Tetap fallback:** G17 sub-item pesan "akun nonaktif" (TOLAK; pakai pesan generik).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang layar Profil & Pengaturan dengan bahasa visual Beranda (hero merah bertekstur) **memakai hanya apa yang sudah ada di kode**. Item bertanda `USULAN` di mockup (garis putus-putus, kelas `.usl`) = **jangan dibangun** (keputusan K4). Satu-satunya perubahan perilaku: `Keluar` memakai warna danger + lembar bawah konfirmasi, dan peringatan antrean belum terkirim dipertahankan.

## 2. Prasyarat

- F1, F2 selesai. Cek: `ls src/components/ui/{BrandSurface,BottomSheet,Toast,EmptyState}.tsx src/components/home/CutoutPhoto.tsx src/components/ui/LoginHero.tsx`.
- F3 dan F4 tidak wajib selesai (file berbeda). `LoginHero` dipakai ulang untuk P-10.
- Repo `C:\PROJECT\External\System HR\mobile`, branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat.
- **K4 berlaku**: item USULAN tidak dibangun (daftar lengkap bagian 6, "Tidak dibangun").

## 3. File wajib dibaca

Mockup `mobile-profil.html` P-01 … P-11 (terang + gelap; baca catatan "Dari kode / Usulan"), `mobile-pengajuan.html` M-47. `02` A-5b, A-6, A-7, A-8, A-10, A-12, A-14, A-18. Kode: `src/screens/{ProfileScreen,ForgotPasswordScreen,OfflineQueueScreen}.tsx`, `src/components/profile/*` (semua), `src/components/AttendanceReminderSettings.tsx`, `src/services/{profileForms,appUpdateService,deviceBinding,formValidation,queueSummary}.ts`, `src/context/{AuthContext,OfflineContext}.tsx`. Tes: `src/screens/__tests__/ProfileScreen.test.tsx`.

## 4. File yang boleh diubah / dibuat

Path dasar `C:\PROJECT\External\System HR\mobile\`.

**MODIFY**: `src/screens/ProfileScreen.tsx`, `src/screens/ForgotPasswordScreen.tsx`, `src/screens/OfflineQueueScreen.tsx`; `src/components/profile/{ProfileUserCard,PersonalInfoCard,FaceStatusCard,SecurityCard,AppSettingsCard,AppUpdateCard,SendQueueCard,EditProfileModal,ChangePasswordModal,ProfileSheetModal}.tsx`; `src/components/AttendanceReminderSettings.tsx` (gaya saja); tes `src/screens/__tests__/ProfileScreen.test.tsx` (ekspektasi teks).

**BARU**: tidak ada file baru wajib. (Opsional: `src/components/profile/LogoutSheet.tsx` bila `ProfileScreen.tsx` menjadi terlalu panjang.)

**JANGAN diubah**: `src/services/*` (logika), `services/api.ts`, `useProfilePhoto.ts` (logika unggah; hanya gaya pemanggil), `deviceBinding.ts`, `appUpdateService.ts`, `AuthContext.tsx`, `OfflineContext.tsx`, `AppNavigator.tsx`, `navigation/types.ts`. Jangan menambah dependensi (khususnya biometrik).

## 5. Langkah bernomor

Satu langkah = satu perubahan; setelah tiap langkah `npm run typecheck` hijau (cek). Gate penuh sebelum tiap commit.

### Grup A — kartu identitas (P-01, P-02, M-47)

1. Baca semua file `components/profile/*` dan `ProfileScreen.tsx` (154 baris). Catat props `ProfileUserCard` (`photoUrl, onPhotoError, uploadingPhoto, onPickPhoto, initials, name, roleDivision, employeeId`) — **props dipertahankan**.
2. `ProfileUserCard.tsx`: ganti dengan hero sesuai P-01/M-47: `BrandSurface variant="hero" rings="hero"` radius 28 padding 18; kiri teks: tombol pil `Ubah foto` (ikon `Camera`; **bukan** ikon kamera sebagai sumber foto — tetap membuka galeri, lihat langkah 3), `roleDivision` kecil (`heroSoft`), `name` (`tp.title`, `heroText`), `Engineering · Kantor` baris (`division · lokasi`), `NIK {employeeId}`; kanan: foto cutout (`CutoutPhoto`, sama dengan Beranda, `marginTop` negatif agar keluar dari atas kartu) bila `photoUrl`, **monogram** (`initials`) bila null. Saat `uploadingPhoto` tombol nonaktif + `ActivityIndicator`. `NIK`: ganti sumbernya di `ProfileScreen.tsx` dari `profile.id` menjadi `profile.employee_code ?? profile.id` dan label `NIK` (mockup: `NIK PTI-0187`; kode lama: `ID: ...`). **Ubah ekspektasi tes** `'ID: PTI-0241'` → `'NIK PTI-0241'` hanya bila data tes memakai `employee_code`; baca `ProfileScreen.test.tsx` dulu (variabel `employee`). cek: layar tampil; typecheck.
3. P-02 alur ganti foto: **tidak diubah** — ketuk foto/tombol `Ubah foto` langsung memanggil `photo.handlePickPhoto` (izin galeri → galeri crop 1:1, kualitas 0,8 → `api.updateEmployee({ photo_base64 })` = `POST /employee`; **bukan `PUT`** seperti tertulis di catatan mockup). Teks dialog lama dipertahankan: gagal `Gagal mengunggah foto profil. Coba lagi.` (atau pesan server), sukses `Foto profil berhasil diperbarui.`, izin ditolak `Aplikasi membutuhkan izin galeri untuk mengganti foto profil.` **Lembar pilihan sumber (kamera / hapus foto) = USULAN → jangan dibangun.**
4. `FaceStatusCard.tsx` (P-05): kartu dengan ikon status + judul + subteks + tombol. **Empat status dari `faceStatus.status`** (`none`/`pending`/`approved`/`rejected`) dengan teks **persis kode lama** (jangan diubah): `Belum Terdaftar` + tombol `Daftarkan Wajah Sekarang` → `navigation.navigate('daftar-wajah')`; `Menunggu Persetujuan HRD` + tombol ghost (alert info lama) ; `Wajah Terdaftar & Disetujui` + tombol `Daftar Ulang Wajah` (alert lama: minta HRD mereset); `Pendaftaran Ditolak` + tombol `Daftarkan Wajah Sekarang`. Subteks `Verifikasi biometrik server presensi`. Tombol segarkan (`RotateCw`) + `Diperbarui {jam}` (sudah ada). **Alasan penolakan HRD di kartu = USULAN → jangan dibangun.** Peninjau: tulis `HRD / admin` (bukan "General Manager"). Gagal memuat status: subteks `colors.dg` `Status belum dapat dimuat. Ketuk segarkan untuk mencoba lagi.` (pesan lama). cek: tes `'Wajah Terdaftar & Disetujui'` tetap lulus.

> Commit grup A.

### Grup B — informasi pribadi dan edit (P-03, P-04)

5. `PersonalInfoCard.tsx`: kartu `Card` judul `INFORMASI PRIBADI` + chip `Edit` (`Chip` aktif-kecil/`AppButton inline`). Lima baris label→nilai: `Nama Lengkap`, `Email`, `No. Telepon`, `Alamat Domisili` (maks 2 baris `numberOfLines={2}`), `Lokasi kerja`. Nilai kosong = `—`. Teks lokasi: dari kode (`Kantor PTI`/`Area Kantor` di `ProfileScreen.tsx` baris 49) → **ganti `Kantor PTI` menjadi `Kantor`** (tanpa nama tenant tertulis). **Baris `Perusahaan` (tenant) = USULAN (G6) → jangan dibangun.** **Kartu `Data pekerjaan · baca saja` (atasan, bergabung, status kepegawaian, shift, NIK) = USULAN → jangan dibangun** (dan data `atasan langsung`/`status` memang tidak ada di `EmployeeDto`). Kartu ajakan `Lengkapi data Anda — Telepon dan alamat masih kosong ("—"). Ketuk Edit untuk mengisi.` ditampilkan **hanya bila** telepon dan/atau alamat kosong (ini bukan USULAN; teks dari P-04 "Data kosong").
6. `EditProfileModal.tsx` → `BottomSheet` (A-10) (atau tetap `ProfileSheetModal` bila `BottomSheet` sulit: lihat langkah 11). Isian: `Nama Lengkap`, `Nomor Telepon / WhatsApp`, `Alamat Domisili` (multiline). Tombol `Simpan Perubahan` → saat jalan `Menyimpan…` (nonaktif). **Validasi tetap dialog lama**: nama kosong → `showAlert('Peringatan', 'Nama tidak boleh kosong.')` (**pesan inline merah di kolom = USULAN → jangan dibangun**). Sukses: dialog `Sukses` / `Profil berhasil diperbarui.` (lama); gagal: `Gagal memperbarui profil.` Panggilan: `api.updateEmployee(payload)` = `POST /employee` (ada); `profileUpdatePayload()` (di `services/profileForms.ts`) tidak diubah. **Catatan penjelasan "NIK, jabatan, divisi, email, dan atasan hanya dapat diubah HRD" = USULAN → jangan dibangun.**

> Commit grup B.

### Grup C — keamanan, pengaturan, update (P-06, P-07, P-08)

7. `SecurityCard.tsx` (P-06): judul `KEAMANAN AKUN`; baris `Ganti Password` / `Perbarui kata sandi akun {nama produk}` (nama dari `PRODUCT_NAME`, **bukan** "HRMS"/"Sapa" tertulis) → `onChangePassword`; baris perangkat: ikon + `Perangkat` + nama perangkat (`getDeviceBindingInfo().device_name`) + pil `Terikat` + sub `Single Device Binding aktif untuk presensi`; ketuk → dialog lama (**ganti** `Aplikasi Sapa terikat ...` dengan `Aplikasi terikat eksklusif ke perangkat ini ({nama}) untuk menjamin keaslian presensi karyawan. Bila Anda mengganti ponsel atau perangkat hilang, hubungi HRD / admin untuk reset binding perangkat.`). **Baris `Masuk dengan biometrik` dan tombol `Ajukan ganti perangkat` = USULAN → jangan dibangun.** Peninjau ganti perangkat: `HRD / admin` (00 §3 butir 9).
8. `ChangePasswordModal.tsx` (P-06): tiga isian `Password Saat Ini`, `Password Baru (Min. 8 Karakter)`, `Ulangi Password Baru` (aksi mata). Urutan cek **kode lama**: wajib → minimal 8 karakter → konfirmasi cocok → kirim `api.changePassword` = `POST /auth/change-password` (ada). Pesan = dialog lama (`passwordChangeIssue`); **pesan inline `Minimal 8 karakter.`/`Konfirmasi tidak cocok.` = USULAN → jangan dibangun.** Gagal: dialog `Gagal Ganti Password` / `Password saat ini salah atau terjadi kendala.` (atau pesan server), isian tetap terisi. Sukses: dialog `Berhasil` / `Password berhasil diperbarui. Silakan gunakan password baru untuk login berikutnya.`; lembar menutup, isian dikosongkan, sesi tetap berjalan. Tombol `Perbarui Password`. cek: tes `'validates the password form before calling the API'` lulus tanpa perubahan perilaku.
9. `AppSettingsCard.tsx` + `AttendanceReminderSettings.tsx` (P-07): urutan di layar: `PENGINGAT ABSENSI` (tiga pengingat: `Sebelum jam masuk` / `Diingatkan sebelum pukul {jam} bila belum absen.`; `Belum absen masuk` / `Diingatkan setelah pukul {jam}, sebelum dihitung terlambat.`; `Lupa absen pulang` / `Diingatkan setelah pukul {jam} bila belum absen pulang.`; jam dari `workSchedule`; sakelar `Switch` berwarna `colors.pr`) lalu `PENGATURAN APLIKASI` (`Mode Gelap` sakelar; `Bahasa` segmen `ID | EN`). **Tidak ada sakelar notifikasi push per jenis (pengajuan, slip) — jangan ditambah** (bukan di kode; juga G13 untuk approver). Gagal memuat: `Belum dapat dimuat` / `Pengaturan pengingat belum dapat dimuat. Ketuk untuk coba lagi.`; gagal simpan: dialog `Gagal menyimpan` / `Pengaturan pengingat belum tersimpan. Coba lagi.` Mode gelap/bahasa mengubah seluruh aplikasi (sudah lewat `ThemeContext`/`LanguageContext`; tidak diubah). EN: judul layar `Profile & Settings`.
10. `AppUpdateCard.tsx` (P-08): judul `INFORMASI APLIKASI`, baris `Versi Aplikasi` + `v{versi} (Build {n})` + tombol `Cek Update` (loading `Mengunduh…` + bilah progres `Mengunduh pembaruan · 64%`). Dialog lama dipertahankan (teks `Aplikasi Terkini` / `Aplikasi Anda sudah versi terbaru (v2.5.0).`; `Pembaruan Tersedia` dengan `Versi Baru`, `Versi Anda`, catatan rilis, petunjuk izin instal Android, tombol `Nanti` / `Unduh & Pasang`; `Pembaruan Gagal` / `Unduhan gagal. Periksa koneksi lalu coba lagi.` + `Tutup` / `Buka di browser`). Versi **dari `CURRENT_APP_VERSION`**, jangan tulis `2.5.0` beku. Tes `'v0.1.2 (Build 12)'` memakai mock `appUpdateService` → tetap.

> Commit grup C.

### Grup D — antrean, lupa sandi, keluar (P-09, P-10, P-11)

11. `SendQueueCard.tsx` + `OfflineQueueScreen.tsx` (P-09; route `antrean-kirim`; **tidak ada endpoint**: data dari `useOffline()`/`offlineQueue`): kartu `Antrean Kirim` + `{n} belum terkirim · {m} gagal` **hanya bila antrean tidak kosong** (kosong → kartu disembunyikan). Layar: header `Menunggu Dikirim`; catatan `Anda sedang offline. Pengajuan disimpan di perangkat ini dan dikirim otomatis saat koneksi kembali atau aplikasi dibuka lagi.` (online: `Pengajuan dikirim otomatis berurutan. Bila server menolak (mis. data tidak valid), ubah atau hapus pengajuan tersebut.`); kartu per item: label jenis (`CUTI`/`LEMBUR`/`REIMBURSE`/`PENGAJUAN KE PUSAT` dari `queueSummary.ts`), `StatusPill` (`Menunggu dikirim` warn ikon `Clock` / `Gagal dikirim` danger ikon `X`; gagal berbingkai `colors.dg`), judul, alasan, `Disimpan {waktu}` / `dicoba {waktu}`, pesan galat server, aksi `Kirim sekarang`, `Ubah` (hanya gagal), `Hapus` (`colors.dg`). Hapus → `BottomSheet` `Hapus pengajuan ini?` / `Pengajuan belum terkirim ke server dan akan dihapus dari perangkat ini.` / `Batal` (ghost) + `Hapus` (danger). Kosong: `Tidak ada pengajuan yang menunggu.` (`EmptyState`). **Logika antrean tidak diubah.**
12. `ForgotPasswordScreen.tsx` (P-10; **route `lupa-sandi`** — mockup menulis `lupa-kata-sandi`, nama route di kode **tidak diubah**; endpoint `POST /auth/forgot-password` → `api.forgotPassword(email)`, ada): layar **netral**: `LoginHero` (compact tidak dipakai; tinggi penuh) dengan `ProductMark`; tanpa nama tenant. Judul `Lupa kata sandi`, subjudul `Atur ulang lewat email`, paragraf `Masukkan email kantor Anda. Kami akan mengirim tautan untuk membuat kata sandi baru.`, `TextField` `Email kantor` (placeholder `nama@perusahaan.com`), tombol `Kirim tautan reset`. Validasi: kosong → `Masukkan email kantor Anda terlebih dahulu.` (pesan **di bawah kolom**; ini teks kode lama, dipertahankan). Sukses (pesan **sama** untuk email terdaftar maupun tidak): `Bila email tersebut terdaftar, kami sudah mengirim tautan reset kata sandi. Periksa kotak masuk dan folder spam Anda.` (kartu info). Gagal: `Permintaan reset kata sandi gagal. Coba lagi nanti.` (`colors.dg`). Footer `Versi {versi}`. **Halaman "Buat kata sandi baru" di peramban = USULAN → jangan dibangun di aplikasi.**
13. Keluar (P-11) di `ProfileScreen.tsx`: tombol `Keluar dari Akun` = `AppButton variant="ghost"` dengan teks + ikon `LogOut` berwarna `colors.dg` dan border `colors.dgs` (sudah mirip; pastikan token). Ketuk → `BottomSheet`: judul `Konfirmasi Keluar`, isi `Apakah Anda yakin ingin keluar dari akun?`; bila `queuedItems.length > 0` tambah kartu peringatan (ikon `AlertTriangle`, `colors.dg`/`dgs`): judul `{n} pengajuan belum terkirim`, isi `{n} pengajuan belum terkirim akan DIHAPUS dari perangkat ini bila Anda keluar.`; footer `Batal` (ghost, flex .6) + `Keluar` (**`variant="danger"`**, flex 1). Label `Keluar dan hapus antrean` = USULAN → pakai `Keluar`. Aksi: `await signOut()` lalu `navigation.replace('masuk')` (kode lama). Tombol tidak dinonaktifkan saat jalan; hindari ketuk ganda (state `busy`). Tidak ada geser/tahan.
14. `ProfileScreen.tsx` susunan kartu (dari atas, sesuai kode lama — **jangan menambah/mengurangi**): `ScreenHeader large` `Profil & Pengaturan` → `ProfileUserCard` → `FaceStatusCard` → `PersonalInfoCard` → `SecurityCard` → `SendQueueCard` → `AttendanceReminderSettings` → `AppSettingsCard` → `AppUpdateCard` → tombol Keluar → teks `Versi {versi}` kecil di dasar. `paddingBottom` memakai `useTabBarClearance()` bila layar dibuka dari tab; layar ini berada di Stack (`profil`) → `paddingBottom: 110` lama boleh dipertahankan.
15. Perbarui `ProfileScreen.test.tsx` (hanya teks yang sengaja berubah). Gate penuh. Screenshot terang + gelap tiap kode (bagian 8). Laporan format 00 §9.

## 6. Spesifikasi per layar

Role: semua role yang dapat login mobile melihat layar yang sama (Admin Perusahaan/Taiwan Account tidak sampai ke sini; F6 A-12).

### P-01 / M-47 · Profil utama
- **File**: `src/screens/ProfileScreen.tsx` (ada) + `components/profile/ProfileUserCard.tsx`. **Route**: `profil` (Stack). Navigasi dari: ikon/menu profil (Beranda `HomeHeader`/`QuickMenu` via `navigate('profil')`) dan pil `+ Foto profil` Beranda.
- **Endpoint**: `GET /employee` → `api.getEmployee()` (data profil via `useAuth`/`useData`); `GET /face/status` → `api.getFaceStatus()` (di `FaceStatusCard`).
- **Layout**: lihat langkah 14. **Copy**: `Profil & Pengaturan`; `Ubah foto`; `NIK {kode}`; `Software Engineer`-baris = `{role} · {division}` dari data.
- **State**: memuat (skeleton hero + kartu `colors.s3`), error (kartu `LoadErrorCard`), offline (data cache + banner), sukses/gagal unggah foto (dialog lama), tanpa foto → monogram + pil `Foto profil`/`+ Foto profil` (membuka galeri), wajah 4 status (P-05).
- **Dark**: hero sama; kartu lewat token.
- **Tidak dibangun (USULAN)**: baris `Perusahaan`, lembar pilihan sumber foto.

### P-02 · Ganti foto
- Bukan route; dialog/izin sistem. **Endpoint**: `POST /employee` (`photo_base64`) → `api.updateEmployee`. **State**: mengunggah (indikator, tombol nonaktif), gagal (`Gagal` / `Gagal mengunggah foto profil. Coba lagi.` + `OK`), sukses (`Foto profil berhasil diperbarui.`), izin ditolak (teks langkah 3). **Tidak dibangun**: kamera, hapus foto.

### P-03 · Edit profil
- `components/profile/EditProfileModal.tsx`. **Endpoint** `POST /employee` → `api.updateEmployee`. **Copy/State/Validasi**: langkah 6. Urutan validasi: nama kosong → kirim. Telepon/alamat opsional.

### P-04 · Informasi pribadi
- `components/profile/PersonalInfoCard.tsx`. Data dari `useAuth().employee`/`useData()`. **Copy/State**: langkah 5 (kosong → `—` + kartu ajakan). **Tidak dibangun**: `Perusahaan`, data pekerjaan.

### P-05 · Status wajah
- `components/profile/FaceStatusCard.tsx`. **Endpoint** `GET /face/status`. **Copy/State**: langkah 4. Role peninjau: HRD/admin.

### P-06 · Keamanan
- `components/profile/SecurityCard.tsx`, `ChangePasswordModal.tsx`. **Endpoint** `POST /auth/change-password` → `api.changePassword`. **Copy/State/Validasi**: langkah 7–8.

### P-07 · Pengaturan aplikasi
- `components/profile/AppSettingsCard.tsx`, `components/AttendanceReminderSettings.tsx`. **Endpoint**: `GET/POST /notifications/preferences` → `api.getNotificationPreferences`, `api.updateNotificationPreferences` (dipakai pengingat; ada). **Copy/State**: langkah 9.

### P-08 · Update aplikasi
- `components/profile/AppUpdateCard.tsx`. **Endpoint** `GET /app/version` → `api.getAppVersion()` (via `appUpdateService`). **Copy/State**: langkah 10 (sudah terbaru, ada update, mengunduh, gagal).

### P-09 · Antrean kirim
- `screens/OfflineQueueScreen.tsx` (route `antrean-kirim`), `components/profile/SendQueueCard.tsx`. **Endpoint**: tidak ada sendiri (kirim ulang memakai `api.postLeaveRequest`/`postOvertime`/`postReimbursement` lewat `OfflineContext`). **Copy/State**: langkah 11.

### P-10 · Lupa kata sandi
- `screens/ForgotPasswordScreen.tsx`. **Route**: `lupa-sandi`. **Endpoint** `POST /auth/forgot-password` → `api.forgotPassword`. **Copy/State/Validasi**: langkah 12. Netral.

### P-11 · Keluar
- `screens/ProfileScreen.tsx`. Aksi `signOut()` → `navigation.replace('masuk')`. **Copy/State**: langkah 13 (dua varian: tanpa/dengan antrean).

### Tidak dibangun (USULAN, K4 + tanda `.usl` di mockup)
Baris `Perusahaan` (tenant) di info pribadi · kamera/hapus foto di lembar foto · penjelasan baca-saja & data pekerjaan · garis merah/pesan inline pada nama kosong dan pada password (min 8 / konfirmasi) · alasan penolakan wajah di kartu profil · `Masuk dengan biometrik` · `Ajukan ganti perangkat` · halaman reset kata sandi di peramban · label `Keluar dan hapus antrean` · sakelar notifikasi push per jenis · data pekerjaan di M-47 (atasan langsung, status kepegawaian).

## 7. Potongan kode

**Kode 1 — lembar konfirmasi keluar** (`ProfileScreen.tsx`; `BottomSheet` dari F2):
```tsx
const [logoutOpen, setLogoutOpen] = useState(false);
const [busy, setBusy] = useState(false);
const confirmLogout = async () => {
  if (busy) return;
  setBusy(true);
  try { await signOut?.(); navigation.replace('masuk'); } finally { setBusy(false); }
};
<BottomSheet visible={logoutOpen} onClose={() => setLogoutOpen(false)} title={tx('Konfirmasi Keluar', 'Confirm Sign Out')}
  description={tx('Apakah Anda yakin ingin keluar dari akun?', 'Are you sure you want to sign out?')}
  footer={<>
    <View style={{ flex: 0.6 }}><AppButton title={tx('Batal', 'Cancel')} variant="ghost" size="compact" onPress={() => setLogoutOpen(false)} /></View>
    <View style={{ flex: 1 }}><AppButton title={tx('Keluar', 'Sign Out')} variant="danger" size="compact" loading={busy} onPress={() => void confirmLogout()} /></View>
  </>}>
  {queuedItems.length > 0 ? (/* kartu peringatan: warna dgs/dg, ikon AlertTriangle, teks langkah 13 */ null) : null}
</BottomSheet>
```
VERIFIKASI: `navigation.replace('masuk')` saat route `masuk` belum terdaftar (karena `employee` menjadi null, `AppNavigator` berganti stack) — kode lama memanggilnya sama; pertahankan urutan `await signOut()` lalu `replace`. Bila `replace` melempar karena route tidak ada, bungkus `try/catch` dan biarkan `AppNavigator` yang mengalihkan.

**Kode 2 — NIK** (`ProfileScreen.tsx`, ganti baris `const employeeId = ...`):
```tsx
const code = profile?.employee_code ?? profile?.id;
const employeeId = code ? `NIK ${code}` : '';
```

## 8. Cek lulus

Gate: [ ] `npm run typecheck` [ ] `npm run lint` [ ] `npx vitest run` [ ] `npx jest --ci`.

Grep (dari `mobile\`):
- [ ] `grep -rn "Sapa" src --include=*.tsx` → kosong.
- [ ] `grep -rniE "Perseverance|pti\.co\.id|Kantor PTI" src/components/profile src/screens/ProfileScreen.tsx src/screens/ForgotPasswordScreen.tsx` → kosong.
- [ ] `grep -rniE "biometrik|Ajukan ganti perangkat|Keluar dan hapus antrean|expo-local-authentication" src/components/profile src/screens/ProfileScreen.tsx package.json` → kosong (tidak ada USULAN yang dibangun; kata `biometrik` hanya boleh muncul pada teks `Verifikasi biometrik server presensi` di `FaceStatusCard`).
- [ ] `grep -rn "TierStepper" src/components/profile src/screens/Profile* src/screens/Forgot*` → kosong.
- [ ] `grep -rn "#[0-9A-Fa-f]\{6\}" src/components/profile src/screens/ProfileScreen.tsx src/screens/ForgotPasswordScreen.tsx src/screens/OfflineQueueScreen.tsx` → kosong.
- [ ] `grep -rniE "geser untuk|tahan untuk" src/components/profile src/screens` → kosong.
- [ ] Tombol Keluar: `grep -n "colors.dg" src/screens/ProfileScreen.tsx` ada; tidak memakai `colors.pr` untuk Keluar/Hapus.

Screenshot terang + gelap (360 px) vs mockup, centang per kode:
- [ ] P-01 (foto, monogram, gulir tengah, dasar) · [ ] P-02 (hanya tombol foto + status unggah + dialog gagal) · [ ] P-03 (form, menyimpan, validasi nama kosong **dialog**, tersimpan) · [ ] P-04 (lengkap, data kosong; tanpa `Perusahaan`) · [ ] P-05 (4 status) · [ ] P-06 (keamanan, form password, gagal, berhasil; tanpa biometrik/ajukan perangkat) · [ ] P-07 (pengaturan, EN, gagal muat/simpan) · [ ] P-08 (terkini, ada update, mengunduh, gagal) · [ ] P-09 (daftar, hapus, kosong) · [ ] P-10 (kosong, terkirim; netral) · [ ] P-11 (konfirmasi, dengan antrean) · [ ] M-47 (hero profil; tanpa baris data pekerjaan).
- [ ] Status selalu ikon + teks · [ ] Keluar/Hapus/gagal memakai `colors.dg`.

## 9. Commit

Di `mobile\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(profile): brand hero identity card and face status card` (grup A)
2. `feat(profile): personal info card and edit sheet in new style` (grup B)
3. `feat(profile): security, settings and update cards restyle` (grup C)
4. `feat(profile): send queue screen, neutral forgot-password and sign-out sheet` (grup D)
5. `test(profile): update expectations for NIK label` (bila terpisah)

## 10. Pitfalls

- **Tes lama** `ProfileScreen.test.tsx`: memeriksa `'ID: PTI-0241'`, `'Wajah Terdaftar & Disetujui'`, `'Pixel 8'`, `'v0.1.2 (Build 12)'`, tombol `'Ganti Password'` dan `'Perbarui Password'`, validasi password sebelum API. Ubah hanya `'ID: ...'` bila label sengaja menjadi `NIK`; teks lain dipertahankan. Mock `AuthContext` hanya menyediakan `{ employee, signOut, updateEmployee }`; jangan memakai konteks lain di `ProfileScreen` tanpa menambah mock.
- Mockup menulis `PUT /employee`; **API sebenarnya `POST /employee`** (`routes/api.php` baris 53). Jangan membuat `PUT`.
- Nama route `lupa-sandi` (bukan `lupa-kata-sandi`). Jangan mengubah route.
- **Netral pra-login**: `ForgotPasswordScreen` tidak boleh menyebut tenant/PTI/domain; dasar halaman = `ProductMark` saja.
- Foto profil `photo_url` bisa relatif → `resolvePhotoUrl(photo_url, api.baseUrl)` (di `useProfilePhoto`). `cutoutUrl` null → monogram (jangan foto contoh).
- `SendQueueCard` hanya tampil bila antrean tidak kosong; item ikut terhapus saat keluar (`signOut` memanggil `dropQueue`). Jangan memindahkan peringatan ini.
- Persetujuan wajah/ganti perangkat = **HRD/admin**; jangan menulis "General Manager" di teks wajah/perangkat.
- Skor/alasan penolakan wajah: `FaceStatusDto.rejection_reason` ada, tetapi menampilkannya di kartu profil = USULAN (K4). (Layar daftar wajah F3 boleh menampilkannya bila ada.)
- `fontSetup.ts` menambal `StyleSheet.create`; gaya inline butuh `tp.*`/`font.*` (01 §1.1).
- Deep link: tidak ada `scheme` di `app.json`/`app.config.js` dan tidak ada `ptihrms` di repo; jangan menambah (K3). Tautan reset kata sandi dibuka dari email di peramban (web), bukan lewat deep link aplikasi.
- `lint --max-warnings 0`: hapus impor tak terpakai (`ProfileSheetModal` bila diganti `BottomSheet`).
