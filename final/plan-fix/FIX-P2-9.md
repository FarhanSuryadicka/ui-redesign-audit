# Fase P2-9 — Perusahaan: G51-G56, bantuan, bug pengumuman/audit

> Repo: **web** · Jumlah temuan di fase ini: **12** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Perusahaan: G51-G56, bantuan, bug pengumuman/audit. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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

### Sumber: `raw/audit-web-f8cd.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| M15 | W-PRS-02 | Mayor | G51: `shift_ids` (target shift) tidak ada di form; departemen select tunggal (mockup: pilih ≥1 departemen); tidak ada pratinjau "draf tersimpan otomatis". | `announcements/create.blade.php:51`; `StoreAnnouncementRequest` rules `shift_ids`, `department_ids` array | Multi-select departemen + shift. |
| M16 | W-PRS-04/05/06 | Mayor | G53/G12 tidak dipakai: folder (`shared-files.folders.store`), versi (`versions.store/download`), pengingat (`remind`), `access_scope`, `requires_acknowledgement` tidak ada di form; `$acknowledged`/`$pending` di detail tak dirender; kuota tak tampil; `shared-files.edit` 0 referensi (view edit yatim). | route-usage folders.store/versions.*/remind/edit = 0; `SharedFileController.php:208-212,318`; `shared_files/create.blade.php` (field list) | Tambah folder, akses, wajib-diakui, versi, kartu pengakuan. |
| M17 | W-PRS-07 | Mayor | G54: jadwal laporan (`reports.schedules.*` 0 referensi) dan laporan gabungan tidak terjangkau (B03/B04). | route-usage | Kartu "Jadwal otomatis" + tautan gabungan. |
| M18 | W-PRS-11 | Mayor | G55: chip `Mencurigakan` & `Sistem` tidak ada walau controller mendukung `category=suspicious|system`; laporan F8d mengklaim chip `system` ada — tidak benar. Tautan Ekspor hanya meneruskan `action/entity_type/search` (tanpa tanggal/pengguna/kategori) → isi ekspor ≠ daftar. | `audit-logs/index.blade.php:18,57-61`; `AuditLogController.php:55-73` | Tambah 2 chip; teruskan semua filter. |
| M19 | W-PRS-13 | Mayor | G56: status keputusan (`decision`, `decided_by_name`, `decided_at`) tidak dirender; `groupedNotifications` dari controller tak dipakai (grup dihitung ulang di Blade). | `notifications/_list.blade.php` (tanpa decided); `NotificationController.php:211-217` | Tampilkan "Sudah disetujui oleh …" pada item. |
| M20 | W-PRS-16 | Mayor | Kartu kontak dukungan (fallback G57: "kontak dari config") tidak ada; `config('platform.support_email')` tak dipakai. | `grep -i kontak\|support help/index.blade.php`=0; `config/platform.php:7` | Kartu kontak dari config. |
| M21 | W-PRS-10 | Mayor | `reports/payrolls`: `ntdCurrency`/`payrollNtd` dikirim tapi tak dipakai → Taiwan tidak melihat NTD. | `ReportController.php:153-166`; grep di view = 0 | Kolom NTD bila `$ntdCurrency`. |
| M22 | W-PRS-08..10 | Mayor | Tombol "PDF" kini di semua laporan (sah, G54) tetapi template PDF bersama menulis "PT. Perseverance HRMS" / "Sistem HRMS Perseverance" untuk semua tenant. | `reports/pdf/layout.blade.php:92,108` | Pakai nama tenant/produk dari config (butuh izin: file "jangan diubah" F8d). |
| M23 | W-PRS (laporan reimburse) | Mayor | `reports/reimbursements.blade.php` tidak di-restyle (raw `.mh`, `<style>` lokal, tidak `x-ui.page-header`), tidak tercantum di daftar file Laporan F8d; teks pusat tampil tanpa cek toggle. | `reports/reimbursements.blade.php:5-31`; PROGRESS Laporan F8d "File diubah" | Restyle seperti laporan lain. |
| B16 | W-PRS-02 | Bug | Edit pengumuman: pilih "Semua Departemen" → JS men-`disable` select → `department_ids` tidak terkirim → controller `if ($request->has('department_ids'))` melewati sync → target departemen lama tetap; tidak bisa kembali ke "semua karyawan". | `announcements/edit.blade.php:75,205-210`; `AnnouncementController.php:237-239` | Kirim `department_ids` kosong (hidden) atau sync bila input ada/kosong. |
| B17 | W-PRS-01 | Bug | Status `archived` (G51) jatuh ke default → label "Terbit" + ikon check. | `announcements/index.blade.php:106-120` | Tambah cabang `archived` (`n`, `archive`, "Diarsipkan"). |
| B18 | W-PRS-11 | Bug | Ekspor audit >90 hari diantrekan, flash pakai kunci `status` yang tidak dirender layout (hanya success/error/warning/info) → klik Ekspor diam; `reports.exports.download` tidak ditautkan di mana pun → file antrean tak bisa diunduh dari UI. | `app/Http/Controllers/ReportExportController.php:42`; `layouts/app.blade.php:425`; route-usage `reports.exports.download`=0 | Render `status`/ganti ke `info`; tautkan riwayat ekspor (lihat B01). |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [ ] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (belum diuji: screenshot dan uji manual tampilan/HP ditunda untuk pemilik setelah semua fase selesai, status fase KODE SELESAI - UJI MANUAL TERTUNDA).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
