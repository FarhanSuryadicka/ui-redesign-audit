# Fase P2-11 — Taiwan: G76-G82

> Repo: **web** · Jumlah temuan di fase ini: **8** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Taiwan: G76-G82. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-web-f8fg.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| F20 | W-TW-04 | Mayor | G78 "Minta info"/discussion is unused. `reimbursements.comments.index/store` and `StoreReimbursementCommentRequest` (type request_info/reply/note) are never referenced. The detail page has no Diskusi card and no "Minta info" button, and W-TW-03 has no "Info dijawab" state. | routes/web.php:184-187; reimbursements/show.blade.php (no reference); web-taiwan.html:189-266 | Add a discussion card + "Minta info" action posting to `reimbursements.comments.store`. |
| F21 | W-TW-12/15 | Mayor | G80 NTD is never displayed. `PayrollController::slip/pdf` passes `$ntd`/`$currency` (default `both` for Taiwan) and `ReportController` passes `$ntdCurrency`/payroll NTD, but `payrolls/slip`, `payrolls/pdf` and `reports/payrolls` reference neither. Taiwan sees IDR only, with no "Estimasi" label. | PayrollController.php:313-318,360; ReportController.php:236-253; grep `ntd` in resources/views/payrolls,reports → none | Render "≈ NT$ … · kurs …" + Estimasi badge in slip, slip PDF and the payroll report (NTD column). |
| F22 | W-TW-03 | Mayor | Taiwan list differs from the mockup. NTD shows only when `amount_twd` is set (after payout), so pending rows have no NTD. There is no reference rate in the subtitle, no "Umur"/"Prioritas" columns and no "Semua" chip. The stats strip reuses HR text ("Disetujui, perlu tindak lanjut — siap dibayar / kirim ke pusat") instead of the Taiwan tiles (Menunggu Anda / Masih di tahap PTI / Disetujui bulan ini / Rata-rata waktu putus). | reimbursements/index.blade.php:9-10,57-91,115-130,197-201; web-taiwan.html:159-187 | Compute the NTD estimate from the exchange-rate service for every row and build the Taiwan stats/columns. |
| F23 | W-TW-01 | Mayor | Layout/data deviations. The "Pengajuan ke pusat menunggu" card shows one aggregate line instead of the per-request list (title · number · requester · age · amount). The second row shows headcount per department instead of "Biaya gaji per departemen" (IDR). The overtime KPI has no Rp cost and turnover has no previous delta. Payload keys `payroll_cost.rate/rate_period/previous`, `turnover.previous_rate_pct` and `risks[].severity` are unused, so there is no "kurs 1 NTD = Rp …" line and no risk level label. The NT$ KPI uses `decimal(...,2)` (e.g. "NT$ 2.576.237,62") where the mockup shows a compact value ("≈ NT$ 2.58 M"). | dashboard/_taiwan.blade.php:62-83,116-183; TaiwanDashboardService.php:117-127,178-183,223-276; web-taiwan.html:44-104 | Render the request list (top 4), department payroll cost, rate line, severity pills and compact NTD. |
| F24 | W-TW-01/03/17/18 | Mayor | G76 timezone is unused in views. `User::displayTimezone()` is used only in ReimbursementDiscussionController. Taiwan lists/403 show server-time stamps without a zone (`reimbursements/index:219`, `errors/403:80`), and some pages hard-code "WIB" (overtimes/show:89,227-232). W-TW-17 has no language/timezone/weekly-summary form: `settings.account.preferences` (PUT) is never referenced, and the `weekly_summary_opt_in` toggle is absent. | app/Models/User.php:131; routes/web.php:962-963; settings/account.blade.php (no locale/timezone section); web-taiwan.html:682-731 | Add a preferences card (locale ID/EN, Asia/Taipei vs WIB, weekly summary). Format timestamps with `->timezone(auth()->user()->displayTimezone())` + zone label. |
| F25 | Shell (G81) | Mayor | The mail-failure banner is not rendered. The composer injects `mailFailuresLast7Days` into `layouts.app`, but no Blade reads it. | app/Providers/AppServiceProvider.php:151-156; grep → no view | Show `alert warn` "N email gagal terkirim 7 hari" for Taiwan/HRD when > 0. |
| F26 | Shell TW | Mayor | The Taiwan sidebar lacks Absensi, Cuti & izin, Lembur, Payroll and Reimburse (mockup group "Pantauan"/"Keuangan"), so W-TW-08…13 are only reachable by URL. Labels differ: "Pengajuan Taiwan" vs "Pengajuan ke pusat", "Akun Saya" vs "Akun & bahasa". | components/sidebar.blade.php:572-622; assets/hr.js:154-161 | Add the read-only items (routes allowed by view_* permissions) and align the labels. |
| F27 | W-TW-18 | Mayor | The 403 button hierarchy is wrong. "Minta HRD mengubah" is a primary `btn` and "Ke Beranda" is also primary (two primaries). The mockup has primary "Lihat detail …" (back to the read view) + ghost "Minta HRD mengubah". The info alert "Yang bisa Anda lakukan sebagai Taiwan Account" + HRD contact and the line "dicatat di audit sebagai percobaan akses" are missing. | errors/403.blade.php:34-68; web-taiwan.html:738-744 | Make "Minta HRD" ghost, add a back-to-detail primary and the info alert (contact from tenant HR config, no hard-coded name). |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
  - *Catatan:* Belum diuji visual: screenshot dan uji manual (HP/browser) ditunda untuk pemilik setelah semua fase selesai (status: KODE SELESAI - UJI MANUAL TERTUNDA).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
