# Fase P0-7 — Absen: peringatan pulang awal, restart() melewati cek, fallback kamera, attemptCount

> Repo: **mobile** · Jumlah temuan di fase ini: **5** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Absen: peringatan pulang awal, restart() melewati cek, fallback kamera, attemptCount. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-mobile-f3.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B1 | M-08 | Bug | The early clock-out warning was removed. Checking out before shift end now goes straight to the camera with no warning. This contradicts the decision "allowed, with warning". | Commit c795097 deleted the `earlyClockOutWindow` import and the dialog block (old AttendanceScanScreen ~182-210 "Absen pulang lebih awal?"). `grep earlyClockOutWindow src` now finds only tests. | Restore the old block in `init()` before the permission requests when `attendanceType==='check-out'`. |
| B2 | M-08 | Bug | No native liveness camera (Expo Go, old build, or `onLivenessUnavailable`) leaves the screen stuck forever on "MEMPERSIAPKAN TANTANGAN / Posisikan wajah". There is no capture button and no explanation. The old "Verifikasi gerakan belum tersedia / perbarui aplikasi" alert was removed. | AttendanceScanScreen.tsx:485-490 sets step `ready`. The auto-start at 520-527 requires `useLiveness`. No other path reaches capture. | Render a full-screen `LoadErrorCard` / blocked state when `!nativeLiveness` (spec step 27). |
| B3 | M-08/M-12 | Bug | `restart()`, called by "Coba lagi" on the blocked location/camera view, skips the mock-GPS check and the outside-area redirect. The payload then sets `outside_office_confirmed` automatically, so an outside attendance is sent without the reason sheet or a purpose. | `restart` 125-171 (no `assessDeviceIntegrity`, no `replace('absen-luar-area')`) vs `init` 225-243. Payload `outside_office_confirmed: isOutsideZone` ~322. | Factor `init()` into a single function and call it from both places. |
| B4 | M-11 | Bug | `attemptCount` is never passed. The screen always shows "Percobaan 1 dari 3", so the 3x state ("Batas percobaan", primary "Ajukan klarifikasi") can never be reached. "Coba lagi" also drops the counter. | Scan `handleFailure` replace('absen-gagal') ~420-429 has no attemptCount. AttendanceFailedScreen.tsx:39, 54, 247. | Pass `attemptCount` through absen-scan params and increment it on each failure. |
| B5 | M-11 | Bug | The layer statuses are made up. "Kemiripan" is always "Gagal", even for spoof or location failures (mockup: "tidak dinilai"). "Wajah asli" shows "Lolos" for every non-spoof code. Location shows "Lolos / Terbaca akurat" when distance is unknown. The threshold falls back to 0.8 and is shown as a %, while the mockup uses "0,31 · ambang 0,45". | AttendanceFailedScreen.tsx:45, ~118-205. | Derive each layer from `code`. Show "Tidak dinilai" or hide a layer when there is no data. Use decimal format. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji di HP: verifikasi alur kamera liveness native, GPS, dan interaksi perangkat fisik memerlukan pengujian langsung di HP oleh pemilik).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
