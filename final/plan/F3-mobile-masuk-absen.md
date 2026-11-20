# F3 · Mobile — Masuk & Absen (M-02 … M-15)

Ikuti `00-aturan-dan-cara-kerja.md`. Token: `01`. Komponen: `02` (dirujuk dengan ID `A-n`; F2 sudah membuatnya — **pakai, jangan menulis ulang**). Mockup: `final/mobile-karyawan.html`.

## Pembaruan 18 Nov — gap yang kini dibangun

Keputusan pemilik 18 Nov: gap yang dibutuhkan **dibangun** di fase backend (FB) sebelum fase ini. Daftar lengkap: `FB-00-triase-gap.md`.

**Prasyarat backend:** FB-1 (G6, G7, G8) dan FB-2a (G4, untuk status koreksi di riwayat) selesai.

| G | Layar / fallback lama | Kini dibangun penuh | FB |
|---|---|---|---|
| G6 | Chip perusahaan dari data lokal | Chip nama perusahaan dari info tenant di profil API | FB-1 |
| G7 | Bug lama dibiarkan | Perbaiki bug audit yang menyentuh M-02…M-15 | FB-1 |
| G8 | 403 dikenali dari teks pesan | Layar web-only memakai kode `web_only_role` dari login | FB-1 |
| G4 | Koreksi absen tanpa status | Status/ajukan koreksi absen di riwayat bila endpoint tersedia | FB-2a |

**Tetap fallback:** G1 **TOLAK** (login email saja; M-02 tanpa isian kode perusahaan/NIK).

Teks lama di bawah yang berbunyi "jangan dibangun / pakai fallback" untuk G yang BANGUN dianggap digantikan oleh bagian ini; bila ragu, ikuti bagian ini dan `FB-00-triase-gap.md`.

## 1. Tujuan

Menggambar ulang layar masuk, daftar wajah, Beranda, alur absen (scan → memverifikasi → hasil), klarifikasi, riwayat kehadiran, dan kondisi khusus (offline/GPS/kamera) sesuai mockup, **tanpa mengubah logika bisnis absen**. Aturan keras (00 §3 butir 6): alur = **tombol → kamera liveness → "Memverifikasi" → hasil**. Dilarang menambah "geser untuk absen", "tahan untuk absen", atau layar konfirmasi.

## 2. Prasyarat

- F1 dan F2 selesai. Cek: `ls src/components/ui/BrandSurface.tsx src/components/ui/BottomSheet.tsx src/components/ui/Toast.tsx src/components/ui/LoginHero.tsx src/components/ui/ProductMark.tsx src/components/home/{WeekStrip,BentoTiles,AnnounceCard,HeroCompactBar,CutoutPhoto,deriveHero}.ts*` → semua ada. Kalau ada yang tidak ada: **berhenti, lapor**.
- Repo `C:\PROJECT\External\System HR\mobile`, branch `redesign/ui-v2`, `git status` bersih, gate baseline dicatat (`npm run typecheck; npm run lint; npx vitest run; npx jest --ci`).
- Keputusan terbuka yang berlaku di fase ini (default dipakai kecuali pemilik memutuskan lain): **K1** login = email saja (sembunyikan kode perusahaan/NIK); **K3** tidak mengubah skema deep link; **K5** foto cutout hanya dari server (`cutoutUrl`), fallback monogram.

## 3. File wajib dibaca

Mockup `mobile-karyawan.html` (buka di browser, terang + gelap): M-02 … M-15 dan catatan "Kenapa begini/Perilaku/State". Dokumen: `02` A-1, A-2, A-2b, A-2c, A-3, A-4, A-5a, A-16, A-16b, A-17, A-18. Kode: `src/screens/{LoginScreen,FaceEnrollScreen,HomeScreen,AttendanceScanScreen,AttendanceSuccessScreen,AttendanceFailedScreen,AttendanceOutsideScreen,ClarificationScreen,AttendanceHistoryScreen}.tsx`, `src/context/AuthContext.tsx`, `src/components/{FaceCameraCard,FaceGuideOverlay,FaceStepCard,FaceEnrollCamera,OfflineBanner,GeofenceMap}.tsx`, `src/components/home/*`, `src/components/attendance/*`, `src/services/{attendanceFeedback,faceEnrollCapture,faceGuide,earlyClockOut,homeDashboard,attendanceSummary,attendanceHistory,serverErrorCode,formValidation}.ts`, `src/navigation/types.ts`, tes `src/screens/__tests__/{LoginScreen,HomeScreen}.test.tsx`.

## 4. File yang boleh diubah / dibuat

Path dasar `C:\PROJECT\External\System HR\mobile\`.

**MODIFY**
- `src/screens/LoginScreen.tsx`, `src/screens/FaceEnrollScreen.tsx`, `src/screens/HomeScreen.tsx`, `src/screens/AttendanceScanScreen.tsx`, `src/screens/AttendanceSuccessScreen.tsx`, `src/screens/AttendanceFailedScreen.tsx`, `src/screens/AttendanceOutsideScreen.tsx`, `src/screens/ClarificationScreen.tsx`, `src/screens/AttendanceHistoryScreen.tsx`
- `src/context/AuthContext.tsx` — **hanya** menambah `status` ke nilai balik `signIn` (langkah 2)
- `src/components/FaceGuideOverlay.tsx`, `src/components/FaceCameraCard.tsx`, `src/components/FaceStepCard.tsx`, `src/components/OfflineBanner.tsx`, `src/components/GeofenceMap.tsx` (hanya gaya/warna)
- `src/components/home/{HomeHeader,AnnouncementSection,MonthSummaryCard,PendingRequestsCard,QuickMenu,ManagementCard,FaceStatusBanner}.tsx` (gaya; logika tetap)
- `src/components/attendance/{HistoryCalendarCard,AttendanceDayList,DayStatusPill,AttendanceDayModal}.tsx`
- Tes: `src/screens/__tests__/LoginScreen.test.tsx`, `HomeScreen.test.tsx` (ekspektasi teks saja)

**BARU**
- `src/components/attendance/LivenessDock.tsx` (A-16)
- `src/components/attendance/VerifyingView.tsx` (A-16b)
- `src/components/attendance/AttendanceBlockedView.tsx` (M-15: lokasi mati / izin kamera ditolak)
- `src/components/attendance/OutsideReasonSheet.tsx` (M-12: pilih alasan)
- `src/components/attendance/MonthSummary.tsx` (M-14: 4 tile ringkasan) — boleh memakai `SummaryRow` dari `BentoTiles` (lebih disukai; tidak perlu file baru bila cukup)
- `src/screens/__tests__/AttendanceScanScreen.test.tsx` **tidak** dibuat (kamera native tidak bisa diuji di jest)

**JANGAN diubah**
- `src/components/home/useAbsenAction.ts`, `src/services/*` (kecuali yang disebut), `services/api.ts`, `src/components/LivenessCamera.tsx` (kamera native), `src/services/liveness.ts`, `faceEnrollCapture.ts` (logika), `earlyClockOut.ts`, `offlineQueue.ts`
- `AppNavigator.tsx` dan `navigation/types.ts` (route tidak berubah)
- Jangan mengubah aturan geofence, idempotency (`createRequestId()`), sampel GPS, `liveness`, `face_verification_id`.

## 5. Langkah bernomor

Aturan: satu langkah = satu perubahan; setelah tiap langkah `npm run typecheck` hijau (cek). Gate penuh sebelum tiap commit.

### Grup A — Masuk (M-02)

1. Baca `LoginScreen.tsx` penuh. Rencana: buang `heroHeader` + gaya lingkaran lokal, ganti `LoginHero` (A-18); kartu form mengambang `top: 244`.
2. `src/context/AuthContext.tsx`: tambah `status?: number | null` pada tipe balik `signIn` (baris 47 tipe, 115 fungsi) dan isi di `catch` dengan `e instanceof ApiError ? e.status : null` (`ApiError` diimpor dari `../services/api`; lihat `ApiError.status`). Tidak ada perubahan lain. cek: typecheck; `LoginScreen.test.tsx` masih hijau (mock `signIn` mengembalikan objek tanpa `status`).
3. `LoginScreen.tsx` — struktur sesuai A-18: `<LoginHero compact={keyboardOpen}/>` + kartu form + catatan versi. Deteksi keyboard dengan `Keyboard.addListener('keyboardDidShow'|'keyboardDidHide')` (iOS `keyboardWillShow/Hide`); animasi 180 ms dilewati bila `useReducedMotion()`. cek: layar tampil, header 330 → 100 saat mengetik.
4. Field: **hanya** `Email kantor` (ikon `Mail`) dan `Kata sandi` (aksi mata). **Jangan** menampilkan isian "Kode perusahaan" atau "NIK" (K1 default; field itu ditunda sampai G1 disetujui). Placeholder dan validasi lama dipertahankan (teks `Email kantor wajib diisi.`, `Format email tidak valid.`, `Kata sandi wajib diisi.` — dipakai tes).
5. Kotak "Ingat saya" (kotak 18 radius 6, tercentang = `colors.pr`) dan tautan `Lupa kata sandi?` → `navigation.navigate('lupa-sandi')`. cek: tautan membuka layar lupa sandi.
6. **Pesan gagal generik.** Aturan di `handleLogin`: bila `res.success === false`:
   - `res.serverCode === 'device_mismatch'` → dialog yang sudah ada (dipertahankan), dan **tidak** menampilkan alert merah (hanya dialog).
   - `res.status === 401` atau `res.status === 422` → `setLocalError('Email atau kata sandi tidak sesuai.')` (EN: `Incorrect email or password.`). **Jangan** menampilkan `res.error` dari server (bisa membocorkan field mana yang salah).
   - status lain (403 akun nonaktif, 5xx, jaringan/timeout) → tampilkan pesan dari `res.error` (sudah ramah) dalam alert yang sama.
   Alert = komponen sendiri sesuai A-18 "Alert galat": bg `colors.dgs`, ikon `CircleAlert` 18, judul `Gagal masuk` (13/700), pesan 12.5, **di atas form**; tidak ada pesan galat di bawah field untuk kasus ini; formulir **tetap terisi**. Gunakan warna `colors.dg` (bukan merah produk).
7. Tombol `Masuk` (`AppButton primary`, `loading={isSubmitting}`; saat loading field `disabled`). Perilaku `lock.current` lama dipertahankan.
8. Catatan bawah: `Versi {CURRENT_APP_VERSION} · {Bahasa}` (tautan bahasa tetap berfungsi) dan baris `Butuh akun? Hubungi HRD perusahaan.` Nama produk **dari `ProductMark`/`PRODUCT_NAME`**, bukan teks "Sapa". cek: `grep -n "Sapa" src/screens/LoginScreen.tsx` → kosong.
9. **Pengguna kembali (M-02 HP3).** Tampilkan varian ini **hanya** bila `await offlineCache.lastUser()` tidak null **dan** `offlineCache.read(userId, 'employee')` mengembalikan profil (impor `offlineCache` dari `../services/offlineCache`). Varian: judul header `Halo,\n{nama depan}` dan keterangan `Selamat datang kembali`; email terisi dari profil tersimpan; tautan `Bukan Anda? Ganti akun` (menghapus isian + kembali ke tampilan netral; **tidak** memanggil `clearUser`). **Tombol "Masuk dengan sidik jari" TIDAK dibangun** (butuh `expo-local-authentication` + penyimpanan kredensial; paket itu tidak ada di `package.json`; USULAN, keputusan pemilik). Catatan: `signOut()` memanggil `offlineCache.clearUser` sehingga varian ini praktis hanya muncul setelah sesi kedaluwarsa. cek: tanpa data tersimpan layar **netral** (tanpa nama, tanpa tenant).
10. Perbarui `LoginScreen.test.tsx`: tes `'shows the server message when sign-in fails'` (menunggu `'Email atau kata sandi salah.'`) → ubah mock `signIn` agar mengembalikan `{ success:false, error:'x', status:401 }` dan ekspektasi `'Email atau kata sandi tidak sesuai.'`; tambah satu tes: status 500 menampilkan pesan server. cek: `npx jest --ci src/screens/__tests__/LoginScreen.test.tsx` hijau.

> Commit grup A.

### Grup B — Daftar wajah (M-03, M-04)

11. Baca `FaceEnrollScreen.tsx` (421 baris) sampai paham state: intro? kamera? pose (`POSE_KEYS`), `advanceAutoCapture`, unggah (`api.enrollFace`, `consent_version: '1'` baris ~149), layar selesai. **Logika pengambilan otomatis tidak diubah.**
12. Tambah state `consented: boolean` (default `false`) dan layar intro **sebelum** kamera menyala bila belum ada: judul `Daftarkan wajah`, subjudul `3 foto, sekitar 30 detik`, paragraf `Wajah dipakai untuk memastikan absen benar-benar dilakukan oleh Anda.`, 3 baris pose (`1 Lihat lurus` / `Wajah di tengah bingkai`; `2 Toleh sedikit ke kiri` / `Sekitar 15°, tahan sebentar`; `3 Toleh sedikit ke kanan` / `Foto diambil otomatis`), kotak centang `Saya setuju data wajah diproses untuk verifikasi absensi perusahaan.` (**tanpa nama perusahaan tertulis**; hanya teks tetap), tombol `Mulai & izinkan kamera` **nonaktif sampai dicentang**. `consent_version` **tetap `'1'`** di payload (backend `FaceApiController` default `'1'`; mockup menulis "v1.2" — **jangan** diubah; tautan "Baca kebijakan" **tidak ada** tujuannya → jangan dibuat; VERIFIKASI & lapor). cek: tombol tidak bisa ditekan sebelum dicentang.
13. Layar kamera pose: sesuai mockup M-03/M-04 — judul `Daftarkan wajah`, penanda 3 pose `Depan / Kiri / Kanan` (selesai = ikon `Check`), eyebrow `POSE {n} DARI 3`, judul pose (`Lihat lurus ke kamera`, `Toleh sedikit ke kiri`, `Toleh sedikit ke kanan`), `Tahan posisi, foto diambil otomatis`, 4 cek kualitas (`Satu wajah`, `Jarak pas`, `Cahaya cukup`, `Tidak buram`; masing-masing ikon `Check`/`AlertTriangle` + teks; cek yang belum terpenuhi berubah kuning), catatan `Data wajah disimpan sebagai kode angka terenkripsi di server perusahaan, bukan foto.` Gunakan `FaceGuideOverlay` (A-16). Petunjuk dinamis diambil dari `faceEnrollCapture` yang ada (`hint`).
14. Layar selesai: judul `Wajah terkirim`, `Menunggu persetujuan HRD sebelum bisa dipakai absen.`, tiga baris: `3 pose terkirim` (dengan tanggal/jam kirim), `Ditinjau HRD / admin` (**bukan** nama orang, **bukan** "Management" — persetujuan wajah = HRD/admin, 00 §3 butir 9), `Aktif untuk absen · Anda dapat notifikasi saat disetujui`. Tombol `Ke Beranda`. cek: tidak ada nama pemutus tertulis.
15. Izin kamera ditolak → tampilkan `AttendanceBlockedView kind="camera"` (langkah 33), bukan alert.

> Commit grup B.

### Grup C — Beranda (M-05, M-06, M-07)

16. `HomeScreen.tsx`: susun ulang urutan (A-2 …). Urutan dari atas: `HomeHeader` → `SyncErrorNotice` → `HeroCard` (sudah dari F2) → `FaceStatusBanner` (bila wajah belum disetujui, lihat M-07 varian 2) → `WeekStrip` → `BentoGrid` (3 tile) → `ManagementCard` (hanya approver; gaya F6) → `Pengumuman` (pakai `AnnounceCard`) → `Ringkasan {Bulan}` (`SummaryRow` 4 kolom: `Hadir`, `Terlambat`, `Cuti`, `Alpa`; label `Ringkasan November`; tautan `Lihat semua` → tab `kehadiran`) → `Pengajuan saya` (`AnnounceCard` + `StatusPill`; tautan `Semua` → tab `pengajuan-cuti`). `QuickMenu` lama **dihapus dari Beranda** (digantikan tile bento dan tab bar); jangan menghapus filenya. `TeamStatusCard` (cuti rekan hari ini) dipertahankan **di bawah** Pengumuman (data `teamLeaves` sudah ada; mockup tidak menampilkannya — selisih disengaja, lapor).
17. `WeekStrip`: bangun `days` 7 hari terakhir (hari ini paling kanan) dari `data.attendance` + `data.leaves`: `ok` bila ada check-in tanpa terlambat; `late` bila `late_minutes > 0`; `leave` bila ada cuti disetujui yang mencakup tanggal itu; `absent` hanya untuk hari kerja yang sudah lewat tanpa absen dan tanpa cuti (pakai `work_days` dari `data.work_schedule` bila ada; bila tidak ada → jangan beri `absent`, pakai `none`); `none` lainnya. Gunakan `dateKey(date, timeZone)` dari `services/attendanceSummary.ts`. `a11y` tiap sel: `"{Hari} {tanggal} {Bulan}, {status}"` (A-3). Ketuk sel → tidak ada aksi (`onPressDay` tidak diberikan).
18. `BentoGrid` isi data: kiri `Sisa cuti` (`value` = `leave_quota.remaining_days` bila ada, lewat `services/leaveQuota.ts`; unit `hari`; `sub` = `{n} menunggu` bila ada cuti pending, kalau tidak `sub` kosong); kanan atas `Lembur` (`value` = jam disetujui bulan ini dari `approvedOvertimeHoursInMonth`, format `14,5`; unit `/40 j`; **40 dari konstanta** `OVERTIME_MONTHLY_LIMIT_HOURS = 40` yang kamu tambahkan di `src/services/overtime.ts` — nilai sama dengan `OvertimeController::MONTHLY_LIMIT` di web; VERIFIKASI); kanan bawah `Slip {Bulan}` (sub `Siap dilihat` bila slip bulan lalu ada di `data.payroll`; **ingat `data.payroll` dikosongkan oleh cache offline** (`offlineCache` menyimpan `payroll: []`) → bila kosong sub = `Lihat slip`). Ketuk tile → `navigation.navigate('tabs', { screen: 'pengajuan-cuti', params: { tab: 'cuti' } })`, `{ tab: 'lembur' }`, dan tab `penggajian`. **Jangan** menampilkan angka gaji di Beranda.
19. `HeroCompactBar`: pasang sesuai A-2c. `ScrollView` memakai `onScroll` (`scrollEventThrottle={16}`), `heroBottom` dari `onLayout` hero. `visible = scrollY > heroBottom - 24 && heroButton.mode !== 'disabled'`. Letakkan **di luar** `ScrollView` (elemen lengket) tepat di bawah `HomeHeader`: struktur `View(flex:1)` → `HomeHeader` → `HeroCompactBar` (absolute `top: insets.top + 56`) → `ScrollView`.
20. `deriveHero` input: `hasShiftToday` dihitung dari `data.work_schedule.work_days` (bila ada; angka hari 1=Senin…7=Minggu — **VERIFIKASI** pemetaan angka di `services/shiftSchedule.ts`; bila tidak yakin, `true`). `distanceMeters` tetap `null` (Beranda tidak membaca GPS; selisih disengaja: chip "Di area kantor · 42 m" belum tampil). `allowEarlyCheckOut: true` (lihat F2 Pitfalls).
21. Monogram (M-07): `HeroCard` sudah menanganinya; pastikan `cutoutUrl` null → `monogram={initials}`. Pil `+ Foto profil` hanya bila `onAddPhoto` diberikan: berikan `onAddPhoto={() => navigation.navigate('profil')}` (ketuk membuka Profil, tempat unggah foto). Varian wajah belum disetujui (M-07 HP2): bila `faceStatus?.status === 'pending'` → chip dan tombol sesuai `deriveHero` **tidak** diubah; tampilkan `FaceStatusBanner` (gaya baru) dengan teks mockup: judul `Absen aktif setelah wajah disetujui`, isi `Dikirim hari ini {jam}. Hubungi HRD bila mendesak; HRD dapat mencatat absen manual.` Tombol hero tetap memanggil `onPressAbsen` (hook lama menampilkan dialog "Menunggu Persetujuan HRD").
22. State Beranda: memuat (`loading` && tanpa `data`) → hero skeleton 4 balok `overlay.w14` (A-2 `loading`) + tile `colors.s3`; **error** (`SyncErrorNotice` bila data lama ada; bila tidak ada data sama sekali → `LoadErrorCard` menggantikan hero, jangan hero palsu); offline → `OfflineBanner` global (sudah ada) + label `Terakhir diperbarui {jam}` lewat `LastUpdated` (komponen lama di `QueuedSubmissions`).
23. Perbarui `HomeScreen.test.tsx` bila ada teks yang hilang: `'Semua rekan hadir di kantor hari ini.'` (TeamStatusCard dipertahankan, jadi tetap), `'3 menunggu Anda'` (ManagementCard; teks diubah F6 → di F3 **jangan** ubah ManagementCard). Jalankan tes dan ubah hanya yang gagal karena struktur/teks yang sengaja berubah. cek: jest HomeScreen hijau.

> Commit grup C.

### Grup D — Alur absen (M-08 … M-12)

24. `AttendanceScanScreen.tsx` **layar penuh** (A-16): latar `fixed.camera`, bar atas (`X` kiri, judul `Absen Masuk`/`Absen Pulang`, pil lokasi `Kantor · 38 m` / `Luar area · 180 m`), oval 180×230 dengan cincin progres (ubah `FaceGuideOverlay.tsx` sesuai A-16; props lama dipertahankan), dock bawah `LivenessDock`. Hapus `ScreenHeader` + `ScrollView` + `FaceStepCard` dari layar ini. **Logika `init()`, `startLiveness`, `onLivenessPassed`, `submitAttendance`, `createRequestId()`, penanganan error, dan `navigation.replace(...)` tidak diubah.**
25. `LivenessDock.tsx` (BARU, A-16): props `{ eyebrow: string; title: string; subtitle?: string; rows: { icon: LucideIcon; title: string; sub?: string; status: 'pass'|'active'|'next'|'warn'|'fail'; statusLabel: string }[]; locationText?: string }`. Teks (dari mockup M-08): eyebrow `TANTANGAN 1 DARI 2`, `TANTANGAN 2 DARI 2`, `TANTANGAN DIJEDA`; judul = instruksi gerakan (`Toleh ke kanan`, `Kedipkan mata`) atau `Wajah tidak terdeteksi`; sub `Sisa waktu sesi 01.12` / `Dekatkan wajah ke bingkai dan pastikan cahaya cukup`; status baris: `Lolos` (ikon `Check`), `Aktif`, `Berikutnya`, `Periksa posisi`. Sumber: `livenessView` (`title`, `detail`, `label`, `progress`, `phase`) yang sudah ada di state layar + `livenessAction`; **jangan** mengubah penghitungan.
26. **Tidak ada tombol "Mulai", "Kirim", atau "Konfirmasi"** di layar scan. Liveness mulai otomatis (efek `step === 'ready'` yang sudah ada). Tombol pada dock hanya `Batal` teks kecil (kembali) dan `Coba lagi` saat `liveness-failed` (memanggil `restart` yang sudah ada). cek: `grep -n "Mulai Verifikasi\|Kirim Absen\|Konfirmasi" src/screens/AttendanceScanScreen.tsx -i` → tidak ada tombol konfirmasi (teks hint lama "Tekan 'Mulai Verifikasi Wajah'" **dihapus**).
27. State layar scan: menunggu (`preparing`: pill `Mencari lokasi…`, dock `MEMPERSIAPKAN`), `ready/liveness`, `liveness-failed` (oval `colors.dg`, dock `TANTANGAN DIJEDA`, ikon + teks), kamera tidak tersedia → `LoadErrorCard` layar penuh. Izin ditolak/GPS mati → langkah 33.
28. **Memverifikasi (M-09)**: saat `step === 'capturing' || 'submitting'` render `VerifyingView` (A-16b) menggantikan seluruh layar. Teks (mockup M-09): judul `Memverifikasi wajah…` (pulang: `Mengirim absen pulang…`), keterangan `Mencocokkan dengan data terdaftar dan cek lokasi`; kartu 4 langkah: (1) `Liveness 2/2` sub `Toleh kanan, kedip` — `Lolos`; (2) `Lokasi terkirim` sub `{Kantor} · {jarak} m` — `Lolos`; (3) `Foto terkirim` sub `Selfie 1 berkas` — `Lolos`; (4) `Hasil server` sub `Cocok dan asli?` — `Menunggu` (spinner). Baris info: `Jangan tutup aplikasi. Bila koneksi putus, pengiriman diulang dengan kunci yang sama sehingga absen tidak tercatat ganda.` (pulang: `Jangan tutup aplikasi. Kiriman memakai kunci yang sama bila diulang.`). Tombol tutup **nonaktif** sampai respons. Mode lambat (bila request > 8 dtk): judul `Sinyal lemah, mencoba lagi`, langkah 3 `Menunggu jaringan` + pill `Lambat`, langkah 4 `Antre`. VERIFIKASI: kode tidak punya hitung "percobaan 2 dari 3" (retry di `api.ts` hanya untuk GET); **jangan** menampilkan teks `Percobaan kirim ulang 2 dari 3` kecuali ada datanya. Foto di lingkaran: **tanpa foto** bila tidak ada (pakai monogram), jangan memakai foto lain.
29. **Berhasil (M-10)** `AttendanceSuccessScreen.tsx` (A-17): latar `BrandSurface variant='success'` (hijau) / `'review'` (kuning) bila `isOutside`; foto `CutoutPhoto` 212×280 dari `resolvePhotoUrl(employee.photo_url, api.baseUrl)` (bila null → monogram bulat besar, **tanpa foto orang lain**); lencana `Check` 54×54; judul `Absen masuk berhasil` / `Absen pulang berhasil` / `Absen tercatat` (luar area); jam `07.53` + detik `:12` (`tp.successTime`); pil: `Tepat waktu` / `Terlambat {n} m` dari `lateStatus` (+ ` · {n} menit lebih awal` hanya bila datanya ada), pulang: `Lembur terdeteksi {x}` hanya bila dihitung; luar area: `Di luar kantor · menunggu review Management` (**ganti "HRD" lama menjadi "Management"**, sesuai mockup). Grid bukti 2×2: `Lokasi` (`{kantor} {jarak} m · radius {radius} m`), `Verifikasi wajah` (`Cocok {faceScore}`; **`Asli 0,99` hanya bila datanya ada** — route params tidak membawa skor anti-spoof; jangan mengarang), `Shift` (`{mulai}–{selesai}`), `Akurasi GPS` (`±{n} m`, hanya bila ada). Tombol bawah: `Kembali ke Beranda` (`variant="white"`, → `navigation.replace('tabs', { screen: 'beranda' })`) + `Klarifikasi` (`variant="glass" inline`, → `navigation.navigate('klarifikasi', { attendance, context: 'outside' })` hanya bila `isOutside` atau ada masalah). Varian pulang menambah `Ajukan lembur {x}` **hanya bila** lembur terdeteksi (dan → `navigation.navigate('lembur')`). Animasi `PopIn` 0,9 dtk (lewati bila reduce motion).
30. **Gagal (M-11)** `AttendanceFailedScreen.tsx` (A-17 bagian Gagal): latar `colors.bg`, kartu `BrandSurface variant='failed'`; judul dari `code` (`FACE_MISMATCH` → `Wajah belum terverifikasi` dkk., **pakai pemetaan yang sudah ada di `services/attendanceFeedback.ts`**; jangan membuat tabel kode baru); lencana ✕ `fixed.dangerFill`; daftar lapis (`Lokasi`, `Kemiripan`, `Wajah asli`) dengan skor & ambang **hanya bila `similarityScore`/`threshold` ada di route params**; bila tidak ada → tampilkan lapis tanpa bar. Chip `Percobaan {n} dari 3` dari `attemptCount`. Tombol: `Coba lagi` (primary → `navigation.replace('absen-scan', ...)`) + `Klarifikasi` (ghost). Pada `attemptCount >= 3` tombol utama menjadi `Ajukan klarifikasi` dan `Beranda` (ghost); teks `Ajukan klarifikasi agar GM / Management meninjau absen Anda hari ini.` dan `Diputuskan GM / Management (satu keputusan).`. Semua warna error = `colors.dg`/`fixed.dangerFill` (bukan merah produk).
31. **Di luar area (M-12)** `AttendanceOutsideScreen.tsx`: peta `GeofenceMap` (lingkaran radius putus-putus, pin kantor, titik posisi, garis jarak — komponen sudah ada; restyle warna token). Lembar bawah: `Anda di luar area kantor` (tetap dari kode: `Anda di luar area kantor`), `Absen terbuka saat Anda masuk radius kantor.`, dua statistik `Jarak ke kantor {x} m` / `Radius absen {y} m`, `Akurasi GPS ±{n} m`. Tombol: `Perbarui lokasi` (primary; logika `refresh` lama), `Dinas luar? Tetap absen (ditinjau Management)` (ghost → membuka `OutsideReasonSheet`), `Ajukan klarifikasi` (ghost → `navigation.navigate('klarifikasi', { context: 'outside' })`). **Ganti** teks "ditinjau HRD" menjadi "ditinjau Management". Tombol `Izin Datang Terlambat (Maks 2 Jam)` **dipertahankan** (fitur lama; letakkan sebagai tautan teks di bawah) — jangan dihapus (00 §8).
32. `OutsideReasonSheet.tsx` (BARU; `BottomSheet` A-10): judul `Tetap absen di luar area?`, deskripsi `Absen tercatat Di luar kantor dan menunggu review Management. Pilih alasan:`; 3 pilihan radio: `Dinas luar` (sub `Tugas di luar kantor dari atasan`), `Kunjungan pelanggan / vendor`, `Lainnya` (sub `Jelaskan di klarifikasi`). Footer: `Batal` (ghost) + `Lanjut ke kamera` (primary, nonaktif sampai ada pilihan). Aksi: `navigation.replace('absen-scan', { type, outsideConfirmed: true, purpose })` dengan `purpose`: `field_duty` / `customer_visit` / `other`. VERIFIKASI: backend (`AttendanceApiController` baris ~285) menerima `attendance_purpose` string bebas ≤ 50 dan hanya membedakan `late_permission`; nilai baru aman, tetapi lapor ke pemilik. Ini **mengganti** dialog sistem `Konfirmasi Absen Dinas Luar` (baris ~104) agar tidak ada dialog konfirmasi ganda.

> Commit grup D (pecah per layar: scan+dock, verifying, success, failed, outside).

### Grup E — Klarifikasi, riwayat, kondisi khusus (M-13, M-14, M-15)

33. `AttendanceBlockedView.tsx` (BARU) dengan `kind: 'location' | 'camera' | 'offline'`. Teks (M-15): **lokasi** — judul `Lokasi perangkat mati`, isi `Absen butuh lokasi untuk memastikan Anda di area kantor (radius {r} m).`, 3 langkah `Nyalakan Lokasi dari panel cepat` / `Pilih mode Akurasi tinggi` / `Kembali ke aplikasi, lokasi dicek ulang`, tombol `Nyalakan lokasi` (`Linking.openSettings()`) + `Coba lagi`. **kamera** — judul `Izin kamera ditolak`, isi `Absen dan daftar wajah memakai kamera depan. Foto tidak disimpan di galeri.`, langkah `Buka Pengaturan aplikasi {PRODUCT_NAME}` / `Pilih Izin → Kamera` / `Pilih "Izinkan saat aplikasi digunakan"`, tombol `Buka Pengaturan` (`Linking.openSettings()`) + `Ke Beranda`. Panggil dari `AttendanceScanScreen.init()`: ganti `showAlert('Izin Ditolak', ...)` (baris ~203) dengan `setBlocked(!camPerm.granted ? 'camera' : 'location')`; cek `Location.hasServicesEnabledAsync()` **sebelum** `getCurrentPositionAsync` (VERIFIKASI: sudah ada impor `expo-location`). cek: izin ditolak menampilkan layar ini, bukan alert.
34. Offline (M-15 HP1): Beranda memakai `OfflineBanner` (restyle token; tinggi 36, ikon `WifiOff`, teks `Tidak ada koneksi`). **Absen offline TIDAK didukung** oleh kode (`useAttendanceOnlineCheck` memblokir; antrean hanya cuti/lembur/reimburse/ke-pusat — `QUEUE_KINDS` di `offlineQueue.ts`). Maka **jangan** membangun kartu `1 absen dalam antrean` / chip `Menunggu koneksi` (di mockup itu butuh keputusan backend G4-terkait). Tampilkan dialog lama saat absen ditekan offline. Catat sebagai selisih.
35. `ClarificationScreen.tsx` (M-13): `ScreenHeader` `Klarifikasi absen`; kartu ringkas absen terkait (jenis + tanggal + lokasi); **Jenis masalah** = `Chip` (`Terlambat`, `Lupa absen`, `Dinas luar`, `Gagal verifikasi wajah`) — **gunakan opsi `type` yang sudah dikirim kode** (baca daftar di file; jangan menambah opsi yang tidak ada di kode); `Penjelasan` = `TextField multiline` dengan penghitung `{n}/500`; `Foto pendukung (opsional, maks. 3)` memakai `AttachmentPickerRow` yang ada; kalimat `Diputuskan GM / Management (satu keputusan).`; tombol `Kirim klarifikasi`. Validasi: penjelasan wajib → pesan di bawah kolom `Harap isi uraian penjelasan klarifikasi.` (bukan dialog). Sukses → `navigation.replace('tabs', { screen: 'kehadiran' })` + `useToast().show({ message: 'Keterangan berhasil dikirim', aboveTabBar: true })` (**ganti** dialog `Klarifikasi Terkirim`). Endpoint: `POST /attendance/clarification` = `api.postAttendanceClarification(payload, createRequestId())` (ada, tidak diubah). **Detail/timeline klarifikasi ("Status klarifikasi", `#KLR-…`, keputusan GM lengkap) TIDAK dibangun**: tidak ada endpoint daftar/detail klarifikasi (`GET` tidak ada) → **TIDAK ADA — lihat G4**.
36. `AttendanceHistoryScreen.tsx` (M-14): `ScreenHeader large` `Kehadiran` + tombol unduh PDF (`api.getMonthlyAttendancePdf`, sudah ada). Ringkasan 4 tile `SummaryRow`: `Hadir`, `Terlambat`, `Cuti`, `Alpa` (sumber `monthlyStats` + `leaves`; kode lama menampilkan `Hari Hadir/Terlambat/Luar Area` → **ganti** `Luar Area` dengan `Cuti`, tambah `Alpa` hanya bila `monthlyStats` menyediakannya (VERIFIKASI `services/attendanceSummary.ts`); bila tidak ada → hitung tile 3 saja dan lapor). Kalender: `HistoryCalendarCard` (**sudah Senin-pertama**, `DAYS_OF_WEEK = ['Sen',...,'Min']`); tambahkan **huruf** di tiap sel: `H` hadir, `T` telat, `C` cuti, `L` luar kantor, kosong = libur; legenda `H Hadir · T Telat · C Cuti · L Luar kantor · Libur`; hari ini bercincin `colors.pr` 2px. Daftar harian: baris `17 Sel` + `07.53 → belum pulang` + sub `Kantor · 38 m` + `StatusPill` (`Tepat` ok, `Telat 12 m` warn, `Luar kantor · review` warn ikon `MapPin`, `Cuti` info, `Menunggu` bila ada review pending). Chip filter `Semua / Telat / Luar kantor / Cuti` (hitungan dalam chip). Ketuk baris → `AttendanceDayModal` jadi `BottomSheet` (A-10) berisi detail hari (jam masuk/pulang, skor wajah bila ada, durasi, catatan review `review_note` dengan label `Catatan Management`), tombol `Ajukan klarifikasi` hanya bila hari bermasalah. Kosong: `EmptyState kind="empty"` `Belum ada catatan absen bulan ini`. Error: `LoadErrorCard`. **Rata-rata masuk** (`Rata-rata masuk 07.54`) tetap dari kode lama.

> Commit grup E.

### Penutup
37. Gate penuh + screenshot (terang/gelap) semua kode M-02…M-15 vs mockup (bagian 8). Perbaiki selisih > 4 px / urutan elemen.
38. Uji alur end-to-end di Expo (perangkat sungguhan untuk kamera): login → Beranda → absen → Memverifikasi → hasil; **hitung ketukan: harus 1 ketuk (tombol absen) sebelum kamera, tanpa dialog konfirmasi** (kecuali dialog lama bisnis: wajah belum terdaftar, pulang lebih awal, offline).
39. Laporan format 00 §9.

## 6. Spesifikasi per layar

Notasi: **State** memuat: memuat · kosong · error · offline · izin ditolak · sukses · beda role. Role: semua layar di fase ini sama untuk semua role yang bisa login mobile; approver melihat `ManagementCard` tambahan di Beranda (F6).

### M-02 · Masuk
- **File**: `src/screens/LoginScreen.tsx` (ada, MODIFY). **Route**: `masuk` (Stack, hanya saat `employee` null). Navigasi ke `lupa-sandi`.
- **Endpoint**: `POST /auth/login` → `api.login(email, password, device)` (ada, dipanggil lewat `AuthContext.signIn`); lalu `GET /employee` (`api.getEmployee`). 2FA: backend memakai `two_factor_code` untuk akun ber-2FA; `api.login` **tidak** mengirimnya → akun ber-2FA tidak bisa masuk di HP; di luar lingkup (catat). Kode perusahaan/NIK: **TIDAK ADA — lihat G1** (K1 default email saja).
- **Layout (atas→bawah)**: `LoginHero` (gradasi, logo `ProductMark`, `Masuk ke\nHRMS`, `Absen dan pengajuan karyawan`) → kartu form (alert galat bila ada → `Email kantor` → `Kata sandi` → baris `Ingat saya` + `Lupa kata sandi?` → `Masuk`) → catatan bawah.
- **Copy**: judul `Masuk ke HRMS` (nama dari `PRODUCT_NAME`); `Absen dan pengajuan karyawan`; `Email kantor`; `Kata sandi`; `Ingat saya`; `Lupa kata sandi?`; `Masuk`; `Versi 2.5.0 (412) · Bahasa Indonesia` (versi dari `CURRENT_APP_VERSION`, jangan tulis beku); `Butuh akun? Hubungi HRD perusahaan.`; galat `Gagal masuk` / `Email atau kata sandi tidak sesuai.`.
- **State**: memuat (tombol `loading`, field `disabled`); galat 401/422 (alert generik, form terisi); galat lain (pesan server); `device_mismatch` (dialog lama); offline/timeout (pesan dari `api.ts`, ramah); keyboard terbuka (header 100); pengguna kembali (langkah 9); gelap (header sama persis, kartu & field token).
- **Perilaku**: validasi lokal dulu (`validateLoginForm`) → pesan **di bawah field** untuk format/kosong (itu berbeda dari galat kredensial); kirim → sukses `navigation.reset({ index: 0, routes: [{ name: 'tabs' }] })`. Urutan validasi: email kosong → format email → sandi kosong → kirim.
- **Dilarang**: foto, jam, nama/domain/logo PTI, angka, daftar fitur, biometrik di layar netral.

### M-03 / M-04 · Daftar wajah
- **File**: `src/screens/FaceEnrollScreen.tsx` (MODIFY), `components/FaceEnrollCamera.tsx`, `FaceStepCard.tsx`, `FaceGuideOverlay.tsx`. **Route**: `daftar-wajah` (Stack, `slide_from_bottom`).
- **Endpoint**: `POST /attendance/challenge` → `api.getAttendanceChallenge()`; `POST /face/enroll` → `api.enrollFace(payload, idempotencyKey)`; status: `GET /face/status` → `api.getFaceStatus()` (semua ada).
- **Layout**: intro (judul, 3 pose, kotak centang, tombol) → kamera pose (penanda 3 pose, oval, eyebrow, 4 cek, catatan privasi) → selesai.
- **Copy**: lihat langkah 12–14.
- **State**: memuat (mengambil sesi), kualitas belum terpenuhi (cek kuning, foto tidak diambil), unggah gagal (pesan server + `Coba lagi`), layanan wajah tidak tersedia (`LoadErrorCard`), **izin kamera ditolak** (`AttendanceBlockedView kind="camera"`), sukses (`Wajah terkirim`), status `rejected` (saat login ulang diarahkan ke layar ini oleh kode lama — dipertahankan; teks alasan **tidak** ditampilkan karena `FaceStatusDto.rejection_reason` memang ada tetapi kartu profil lama tidak menampilkannya: tampilkan `rejection_reason` bila tidak null — field ada di `FaceStatusDto`, aman).
- **Perilaku**: tombol utama nonaktif sampai dicentang; foto diambil otomatis (logika lama); `consent_version: '1'` tidak diubah.
- **Dark**: kamera selalu gelap; kartu pose token.

### M-05 / M-06 / M-07 · Beranda
- **File**: `src/screens/HomeScreen.tsx` (MODIFY) + komponen `components/home/*`. **Route**: tab `beranda`. **Endpoint**: `GET /dashboard` → `api.getDashboard()` lewat `useData()` (ada); pengumuman `GET /announcements` → `api.getAnnouncements()` (ada, `useHomeFeed`); cuti rekan `GET /team/leaves/today` → `api.getTeamLeavesToday()` (ada); `GET /face/status` (di `useData`).
- **Layout**: lihat langkah 16. **Copy**: `Selamat pagi,`/`siang`/`sore`/`malam` (fungsi `greetingPeriod`) + nama; saat `working` sapaan `Selamat bekerja,`; tombol/teks hero (F2 §6); `Ringkasan {Bulan}`; `Lihat semua`; `Pengajuan saya`; `Semua`; `Pengumuman`; tile `Sisa cuti` / `Lembur` / `Slip {Bulan}`; subteks `1 menunggu`, `Siap dilihat`.
- **State**: memuat (skeleton), kosong (tidak ada pengumuman → bagian disembunyikan; tidak ada pengajuan → bagian disembunyikan, bukan kartu kosong), error (lihat langkah 22), offline (banner + `Terakhir diperbarui`), wajah belum terdaftar/pending/ditolak (banner + dialog lama pada tombol), libur/akhir pekan (state `off`), sukses (n/a), role approver (+`ManagementCard`).
- **Perilaku**: ketuk tombol absen = `useAbsenAction` (lama): selesai → `absen-scan {type:'completed'}`; wajah belum OK → dialog lama; lain → `absen-scan`. Ketuk lonceng → `notifikasi`. Ketuk pengumuman → `AnnouncementModal` (dipertahankan; `BottomSheet` bukan syarat). Tarik-segarkan → `refresh(true)`.
- **Dark**: hero tidak berganti; tile memakai token `tile*`.

### M-08 · Scan wajah + liveness
- **File**: `src/screens/AttendanceScanScreen.tsx` (MODIFY), `components/attendance/LivenessDock.tsx` (BARU), `FaceGuideOverlay.tsx`. **Route**: `absen-scan` (params `outsideConfirmed?, type?, isLatePermission?, purpose?`).
- **Endpoint**: `POST /attendance/challenge` → `api.getAttendanceChallenge()` (ada); `GET /company/geofence` — **tidak dipanggil** dari mobile (`OfficeDto` datang dari challenge); lainnya lihat M-09.
- **Layout/Copy**: A-16 + langkah 24–27. **State**: lihat langkah 27; izin/GPS → `AttendanceBlockedView`; sesi kedaluwarsa (400) → ambil tantangan baru (logika lama `restart`); mock GPS → dialog lama (dipertahankan).
- **Perilaku**: liveness mulai otomatis; semua tantangan lolos → auto-capture → kirim → `VerifyingView`.

### M-09 · Memverifikasi
- **File**: bagian dari `AttendanceScanScreen.tsx` (+ `components/attendance/VerifyingView.tsx` BARU). **Route**: `absen-scan` (state `capturing/submitting`; **tidak ada route `absen-kirim`**). **Endpoint**: `POST /attendance` → `api.postAttendance(payload, createRequestId())` (ada; idempotent).
- **Copy/State**: langkah 28. Hasil → `replace('absen-sukses'|'absen-gagal'|'absen-luar-area')` (logika lama).
- **Aturan**: tidak ada tombol konfirmasi; tombol tutup nonaktif sampai respons.

### M-10 · Berhasil
- **File**: `src/screens/AttendanceSuccessScreen.tsx` (MODIFY). **Route**: `absen-sukses`. **Endpoint**: tidak ada (data dari route params hasil `POST /attendance`). Foto: `profile.photo_url` lewat `resolvePhotoUrl`.
- **Copy/State**: langkah 29; varian `isOutside` (kuning), `type: 'check-out'`. **Dark**: sama (layar gradasi).

### M-11 · Gagal
- **File**: `src/screens/AttendanceFailedScreen.tsx`. **Route**: `absen-gagal`. **Endpoint**: tidak ada. **Copy/State**: langkah 30.

### M-12 · Di luar area
- **File**: `src/screens/AttendanceOutsideScreen.tsx`, `components/attendance/OutsideReasonSheet.tsx` (BARU), `components/GeofenceMap.tsx(.web)`. **Route**: `absen-luar-area`. **Endpoint**: tidak ada sendiri; lanjut ke `absen-scan` dengan `outsideConfirmed: true`. **Copy/State**: langkah 31–32. Lokasi diperbarui gagal: dialog lama `Lokasi Gagal Diperbarui`.

### M-13 · Klarifikasi
- **File**: `src/screens/ClarificationScreen.tsx`. **Route**: `klarifikasi` (params `attendance?, defaultType?, context?`). **Endpoint**: `POST /attendance/clarification` → `api.postAttendanceClarification` (ada). Daftar/detail klarifikasi: **TIDAK ADA — lihat G4**. **Copy/State**: langkah 35; kosong (`attendance` tidak ada) → `EmptyState` `Belum ada catatan absen` + tombol `Lihat Kehadiran`; teks lama `Ditinjau atasan dan HRD…` **diganti** `Diputuskan GM / Management (satu keputusan). Status muncul di Kehadiran dan dikirim lewat notifikasi.`.

### M-14 · Riwayat kehadiran
- **File**: `src/screens/AttendanceHistoryScreen.tsx` + `components/attendance/*`. **Route**: tab `kehadiran`. **Endpoint**: `GET /attendance` → `api.getAttendance()` (ada, lewat `useData`); cuti `GET /leave-requests` → `api.getLeaveRequests()` (ada); PDF `GET /attendance/monthly-pdf` → `api.getMonthlyAttendancePdf` (ada). **Copy/State**: langkah 36; offline: data cache + `Terakhir diperbarui`.

### M-15 · Kondisi khusus
- **File**: `components/attendance/AttendanceBlockedView.tsx` (BARU), `components/OfflineBanner.tsx`. Bukan route sendiri (dirender di `absen-scan`/`daftar-wajah`/Beranda). **Endpoint**: tidak ada. **Copy/State**: langkah 33–34. Antrean absen offline = **tidak dibangun** (lihat langkah 34, G4-terkait).

## 7. Potongan kode

**Kode 1 — galat login generik** (`LoginScreen.tsx`, ganti blok setelah `res.success`):
```tsx
if (res.serverCode === 'device_mismatch') {
  showAlert(/* dialog lama, tidak diubah */);
  return;
}
const generic = res.status === 401 || res.status === 422;
setLocalError(generic
  ? tx('Email atau kata sandi tidak sesuai.', 'Incorrect email or password.')
  : (res.error || authError || tx('Gagal masuk. Coba lagi nanti.', 'Sign in failed. Try again later.')));
```
VERIFIKASI: `status` baru dari langkah 2; bila `res.status` undefined (mock lama) perilaku jatuh ke cabang kedua.

**Kode 2 — pil sapaan `working`** (di `HomeHeader` pemanggil): `greeting = isCheckedIn && !isCompletedToday ? tx('Selamat bekerja','Have a good shift') : <sapaan jam>`; teks akhir mockup `Selamat bekerja, Haryanto` (koma ditambahkan oleh komponen).

**Kode 3 — `VerifyingView` mode lambat** (kerangka):
```tsx
const [slow, setSlow] = useState(false);
useEffect(() => { const t = setTimeout(() => setSlow(true), 8000); return () => clearTimeout(t); }, []);
// steps[2].status = slow ? 'slow' : 'done'; judul = slow ? tx('Sinyal lemah, mencoba lagi','Weak signal, retrying') : tx('Memverifikasi wajah…','Verifying face…')
```
VERIFIKASI: 8000 ms adalah usulan; tidak ada nilai di mockup.

## 8. Cek lulus

Gate: [ ] `npm run typecheck` [ ] `npm run lint` [ ] `npx vitest run` [ ] `npx jest --ci` (hanya kegagalan bawaan).

Grep (dari `mobile\`):
- [ ] `grep -rniE "geser untuk|tahan untuk|slide to|hold to|swipe" src/screens src/components --include=*.tsx` → tidak ada hasil terkait absen.
- [ ] `grep -rn "Mulai Verifikasi\|Konfirmasi Absen" src --include=*.tsx` → tidak ada (dialog `Konfirmasi Absen Dinas Luar` diganti sheet).
- [ ] `grep -rn "TierStepper" src/screens/Attendance* src/screens/Home* src/screens/Login*` → kosong.
- [ ] `grep -rn "Sapa" src --include=*.tsx` (di file yang kamu sentuh) → kosong.
- [ ] `grep -rniE "PTI|Perseverance|pti\.co\.id" src/screens/LoginScreen.tsx src/screens/ForgotPasswordScreen.tsx src/components/ui/LoginHero.tsx` → kosong.
- [ ] `grep -rn "ditinjau HRD\|Ditinjau HRD" src/screens` → kosong untuk absen luar area (ganti Management); teks HRD tetap hanya untuk persetujuan wajah.
- [ ] `grep -rn "#[0-9A-Fa-f]\{6\}" src/screens/{Login,Home,Attendance,Clarification,FaceEnroll}*.tsx src/components/attendance src/components/home` → tidak ada hex mentah.

Screenshot (terang + gelap, 360 px; simpan di luar repo) dibandingkan dengan mockup — centang per kode:
- [ ] M-02 (pertama, gagal generik, pengguna kembali [bila ada data], keyboard terbuka)
- [ ] M-03/M-04 (intro, pose depan/kiri/kanan, cahaya kurang, selesai)
- [ ] M-05 (belum absen, scroll + bar ringkas, sudah masuk/progres, menjelang pulang)
- [ ] M-06 (selesai, libur, di luar area [bila `distanceMeters` tersedia di tes `deriveHero`])
- [ ] M-07 (monogram, wajah pending)
- [ ] M-08 (tantangan 1, 2, wajah tidak terdeteksi)
- [ ] M-09 (masuk, pulang, lambat)
- [ ] M-10 (masuk, pulang, luar kantor)
- [ ] M-11 (gagal 1, 2, 3x)
- [ ] M-12 (peta, sheet alasan)
- [ ] M-13 (form, terkirim → toast)
- [ ] M-14 (kalender, daftar, detail hari)
- [ ] M-15 (GPS mati, kamera ditolak, offline banner)

Aturan produk: [ ] ketukan dari Beranda ke kamera = 1, tanpa layar konfirmasi · [ ] tidak ada tombol "Kirim/Konfirmasi" di scan · [ ] status selalu ikon + teks · [ ] error memakai `colors.dg` bukan `colors.pr`.

## 9. Commit

Di `mobile\` branch `redesign/ui-v2`, tanpa `Co-Authored-By`, tanpa push:
1. `feat(login): brand hero, generic sign-in error and returning-user header` (grup A)
2. `feat(face-enroll): consent step and pose cards in new style` (grup B)
3. `feat(home): week strip, bento tiles and compact hero bar` (grup C; pecah bila besar)
4. `feat(attendance): full-screen liveness with dock and verifying view` (grup D scan + verifying)
5. `feat(attendance): success, failure and outside-area screens in new style` (grup D lain)
6. `feat(attendance): blocked views, clarification form and history heatmap` (grup E)
7. `test(ui): update login and home expectations` (bila terpisah)

## 10. Pitfalls

- **Tes lama menyatakan teks lama**: `LoginScreen.test.tsx` menunggu `'Email atau kata sandi salah.'` (pesan server) → ubah (langkah 10). `HomeScreen.test.tsx` menunggu `'Selamat pagi,'`, nama, `'Belum absen hari ini'`, `'Semua rekan hadir di kantor hari ini.'`, `'3 menunggu Anda'`; tombol `'Absen Masuk Sekarang'` — pertahankan teks itu.
- **Absen luar area**: scan screen `navigation.replace('absen-luar-area')` dahulu; layar itu **kembali** ke `absen-scan` dengan `outsideConfirmed`. Jangan membuat rute baru. Jangan menghapus `Izin Datang Terlambat`.
- `Dialog 'Pulang lebih awal'` (`earlyClockOut`) = aturan bisnis; bukan "layar konfirmasi" yang dilarang; tetap. Lapor ke pemilik.
- **`cutoutUrl` null** → monogram (Beranda) / monogram besar (sukses). Jangan pakai foto contoh dari `mobile/mockup/assets/photos`. `photo_url` bisa relatif: selalu lewat `resolvePhotoUrl(..., api.baseUrl)`.
- **Sampel GPS & mock**: jangan mengubah `assessDeviceIntegrity`, `isWithinOfficeZone`. Peta `GeofenceMap` punya versi `.web.tsx` — ubah keduanya hanya jika gayanya disentuh.
- **Offline**: `data.payroll` dikosongkan di cache (`offlineCache` tidak menyimpan gaji) → tile `Slip` tidak boleh mengandalkannya; **jangan** menambah penyimpanan nominal gaji di cache.
- **Idempotency**: `createRequestId()` dipanggil sekali per percobaan di `submitAttendance`; jangan memindahkannya ke render.
- Skor wajah/anti-spoof (`Cocok 0,82 · Asli 0,99`) **tidak ada di respons** yang dibawa route params (`faceScore` saja). Tampilkan hanya yang ada.
- Dua baris waktu: tanggal Beranda `Selasa, 17 Nov 2026` dibuat `toLocaleDateString(locale, {weekday:'long', day:'numeric', month:'short', year:'numeric'})`; jam memakai `hour12:false` dan titik pemisah (`07.52`) di locale `id-ID`; jangan mengganti ke `:`.
- `ManagementCard` dan `QuickMenu`: teks "khusus Management" dst. diubah di F6; di F3 hanya gaya.
- Nama produk dan versi: `CURRENT_APP_VERSION` dari `services/appUpdateService`; nama produk dari `ProductMark`. Jangan menulis "Sapa", "PTI", "HRMS PTI" di layar pra-login atau dialog izin kamera (`Izinkan HRMS PTI ...` di mockup adalah dialog **sistem** OS, bukan kode kita).
- Deep link: tidak ada `scheme` di `app.json`/`app.config.js`; push memakai payload `screen`. Jangan menambah skema (K3).
