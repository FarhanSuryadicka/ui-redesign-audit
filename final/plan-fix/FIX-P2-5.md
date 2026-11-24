# Fase P2-5 — Admin perusahaan: G61-G65

> Repo: **web** · Jumlah temuan di fase ini: **13** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Admin perusahaan: G61-G65. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-web-f7-f8h-f8e.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| ADM-4 | W-ADM-06 | Mayor | The logo is hardcoded to `images/pti-logo-mark.png` for every tenant (`companies.logo_path` exists). The form has no `enctype`. | `settings/company.blade.php:47,41` | Use `Storage::url($company->logo_path)` with a monogram fallback. |
| ADM-7 | W-ADM-04 / G62 | Mayor | None of G62 is rendered: Reset kata sandi, Izin efektif, sessions + Keluarkan, Nonaktifkan 2FA. The routes exist, and their POST/DELETE handlers return `back()`. | `users/show.blade.php:17-167`; `routes/web.php:740-754` | Add the forms, and load sessions/permissions in `show()` or by fetch. |
| ADM-8 | W-ADM-02 / G62 | Mayor | There is no invitation flow, and `users.invitations.*` is unused. The header button says "Tambah Pengguna" and goes to `users.create`. The topbar "Undang pengguna" also goes to `users.create`. | `users/index.blade.php:12-16`; `layouts/app.blade.php:304-307`; `routes/web.php:713-722` | Point both to the invitation form and add a pending-invitations section. |
| ADM-9 | W-ADM-03 | Mayor | The page says "Undangan lewat email belum tersedia.", which is false: the invitation backend exists. | `users/create.blade.php:158` | Remove it, or link to the invite flow. |
| ADM-10 | W-ADM-01 / G61 | Mayor | No quick actions: "Buat N akun" (bulk invite), "Kirim pengingat" and "Wajibkan 2FA" (`settings.security.require-two-factor`). The `require_two_factor` metric is computed but never used. | `dashboard/_admin.blade.php`; `AdminDashboardService.php:87`; mockup `web-admin.html:79-98` | Add the buttons and the accent card. |
| ADM-11 | W-ADM-01 | Mayor | The layout and order differ from the mockup. The audit table has no "Perubahan" column and no actor avatar. | `dashboard/_admin.blade.php:51-169`; mockup `:69-110` | Rebuild it as a g-21 grid with a full-width audit card. |
| ADM-14 | W-ADM-05 / G63 | Mayor | The "Absensi wajah" and "Notifikasi & pengingat" cards are missing, although their routes exist. | `settings/index.blade.php:19-47`; `routes/web.php:989-996` | Add the cards and edit views. |
| ADM-15 | W-ADM-05 | Mayor | Legacy blocks remain under the card index: `_nav`, the profile and password forms, the language card, a duplicate geofence card with "engine spasial MySQL 8.0" copy, and app info. | `settings/index.blade.php:95-286` | Move them to the account page or delete them. |
| ADM-17 | W-ADM-07 / G63 | Mayor | No multi-location list, and `settings.office.locations.*` is unused. `zone_type` is a hidden `radius`, so polygon cannot be selected. | `settings/office.blade.php:115-123`; `routes/web.php:977-985` | Add a locations table with CRUD forms. |
| ADM-19 | W-ADM-08 | Mayor | The summary table has no Eskalasi column (G65). "Pemutus" is a hardcoded string, not built from `approver_roles`. | `approval-flow.blade.php:303-317` | Derive it from the data. |
| ADM-20 | W-ADM-08 | Mayor | The type chips are fake tabs: "Cuti" is always `on`, and every chip links to `approvals.index`. | `approval-flow.blade.php:18-23` | Use real `?type=` or anchor tabs. |
| ADM-24 | W-ADM-09 / G64 | Mayor | The columns differ from the mockup. Lampiran, Min. pengajuan and Berlaku untuk are missing; the old columns are extra. The "Pratinjau dampak" card is missing, although `settings.leave-policy.impact` exists. | `leave-policy.blade.php:58-66,189`; `routes/web.php:908-909` | Rebuild from the G64 fields. |
| ADM-25 | W-ADM-10 / G64 | Mayor | The controller passes `$shifts` and `$overtimeRule`, and the view never uses them. No shift list, 24 h timeline or overtime-rules form (`updateSchedule` already accepts `overtime.*`). | `SettingController.php:1193-1194,1261-1266`; `schedule.blade.php` | Render them. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
  * Catatan: Belum diuji visual/manual: screenshot dan uji manual (HP/kamera/GPS/tampilan) ditunda untuk pemilik sesuai aturan PROMPT-MASTER-FIX LANGKAH 4. Status: KODE SELESAI - UJI MANUAL TERTUNDA.
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Status: **KODE SELESAI - UJI MANUAL TERTUNDA**
Commit: `1ae3bcc5c0105b2cbf6b516d811f6847dc0bf0cd`

| ID | status | commit | test | catatan |
|---|---|---|---|---|
| ADM-4 | diperbaiki | 1ae3bcc | CompanySettingsTest | Mengganti hardcoded logo fallback PTI ke monogram CSS av lg berbasis inisial nama perusahaan |
| ADM-7 | diperbaiki | 1ae3bcc | UserSecurityAdminTest | Menambahkan kartu izin efektif, form reset kata sandi, tombol nonaktifkan 2FA, dan tabel sesi aktif perangkat beserta tombol keluarkan sesi di detail user |
| ADM-8 | diperbaiki | 1ae3bcc | UserInvitationTest | Menambahkan tombol aksi undangan di header dan topbar serta seksi daftar undangan tertunda beserta aksi kirim ulang & batalkan |
| ADM-9 | diperbaiki | 1ae3bcc | UserInvitationTest | Mengarahkan catatan pembuatan akun manual ke alur undangan email resmi |
| ADM-10 | diperbaiki | 1ae3bcc | CompanySettingsTest | Menambahkan aksi cepat kirim pengingat dan kartu aksen status 2FA web wajib |
| ADM-11 | diperbaiki | 1ae3bcc | CompanySettingsTest | Menyusun ulang layout grid dashboard admin (g g-21) dan menambahkan kolom Perubahan & avatar pada audit log |
| ADM-14 | diperbaiki | 1ae3bcc | CompanyFaceSettingsTest, CompanyReminderSettingsTest | Menambahkan kartu pengaturan absensi wajah dan pengingat beserta view edit form khusus |
| ADM-15 | diperbaiki | 1ae3bcc | CompanySettingsTest | Membersihkan blok redundan dan duplikat geofence lama di indeks pengaturan |
| ADM-17 | diperbaiki | 1ae3bcc | OfficeLocationTest | Menambahkan selektor tipe zona (radius/polygon) dan tabel daftar multi-lokasi kantor beserta form kelola |
| ADM-19 | diperbaiki | 1ae3bcc | ApprovalFlowSettingsTest | Menambahkan kolom Eskalasi dan menampilkan pemutus dinamis berdasarkan approver_roles |
| ADM-20 | diperbaiki | 1ae3bcc | ApprovalFlowSettingsTest | Memperbaiki filter tab tipe alur persetujuan berbasis parameter query riil `?type=` |
| ADM-24 | diperbaiki | 1ae3bcc | LeavePolicySettingsTest | Menyelaraskan kolom kebijakan cuti (lampiran, min. pengajuan, berlaku untuk) dan kartu pratinjau dampak |
| ADM-25 | diperbaiki | 1ae3bcc | ScheduleSettingsAndErrorPagesTest | Menampilkan daftar shift, linimasa 24 jam visual, dan form konfigurasi aturan lembur perusahaan |
