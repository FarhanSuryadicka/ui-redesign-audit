# Fase SYNC-3 — Copywriting, Typo, Data Mentah, Filter & Grid

> Repo: **web** (`hrms-system-web`) · Ukuran: M · Acuan: `../../prototipe-web.html`
> Aturan kerja: `PROMPT-MASTER-SYNC.md` (wajib dibaca dulu).

## Tujuan
Membersihkan typo label, istilah/kode mentah di tampilan, filter ganda, grid asimetris, dan detail tampilan Super Admin agar siap pakai.

## Temuan Audit & Bukti
1. **Typo & Copywriting**:
   - **R&D Leader `/dashboard`** (`./bukti/rd-leader-dashboard-live.png`): subtitle tertulis `Tim Tim · 0 orang` → ubah menjadi `Tim Technology · {n} orang` (atau nama departemen dinamis tanpa kata `Tim` ganda).
   - **CEO `/dashboard`** (`./bukti/ceo-dashboard-live.png`): departemen tertulis `Marketting` (double `t`) → perbaiki menjadi `Marketing` di view/seeder/DB.
   - **Management `/leave-requests`** (`./bukti/management-leave-requests-live.png`): empty state masih hardcode `"karyawan PTI"`.
   - **Management `/reimbursements`** (`./bukti/management-reimbursements-live.png`): empty state pakai kata Inggris `"reimbursement"`, dan Taiwan Account masih melihat tombol `Ekspor`.
   - **Admin `/settings/office`** (`./bukti/admin-settings-office-live.png`): breadcrumb `Kantor & aturan absen` tidak seragam dengan H1 `Lokasi kantor`.
   - **Struktur Organisasi `/departments/structure`** (`./bukti/management-departments-structure-live.png`): typo `Marketting` (departemen & jabatan) dan `Assiten Manager` → `Asisten Manager`; breadcrumb duplikat `Beranda > Struktur organisasi > Struktur Organisasi`; `Kepala: -` selalu kosong di semua kartu.
   - **Matriks Bulanan `/attendances/matrix`** (`./bukti/management-attendances-matrix-live.png`): filter pakai `Filter` merah + `Reset` dan 3 tombol di header (`Evaluasi keterlambatan`, `Cetak`, `Ekspor Excel`).
   - **Error 500 `/teams`**: sama seperti `/employees`, gagal `no such table: teams` di SQLite lokal.
2. **Super Admin `/dashboard` (`./bukti/super-admin-dashboard-live.png`)**:
   - H1 tertulis `Beranda` (prototipe `Platform`), brand `PL Platform SaaS` (prototipe `HR HRMS Platform / Penyedia layanan`), `Pengaturan platform` di grup `SISTEM` (prototipe di footer).
   - Input pencarian `Cari tenant atau dom...` placeholder-nya terpotong (perlebar input).
   - Kolom aksi baris tenant aktif menampilkan `Detail` (prototipe `...` untuk aktif, tombol aksi khusus untuk percobaan).
3. **Istilah & Kode Mentah**:
   - **Admin Perusahaan `/audit-logs`** (`./bukti/admin-perusahaan-audit-logs-live.png`): `Aktivitas terbaru` tampilkan `User #2` dan panel kanan tampilkan `User` mentah → ubah ke nama pengguna dan label terjemahan (`Pengguna`).
   - **Super Admin `/platform/plans`** (`./bukti/super-admin-plans-live.png`): slug mentah `lifetime-free-internal` dan daftar modul mentah `employees attendance schedules leave overtime payroll reimbursements reports shared_files announcements` → tampilkan label Bahasa Indonesia dalam chip/pill dan rapikan layout agar 1 kartu tidak meninggalkan 2/3 ruang kosong.
   - **Super Admin `/roles`** (`./bukti/super-admin-roles-live.png`): rapikan slug teknis (`company_admin`, `super_admin`, dll.) dan bedakan hierarki 2 tombol (`Detail`, `Atur Izin Role`).
4. **Filter & Grid & Hierarki Tombol**:
   - **Super Admin `/companies`** (`./bukti/super-admin-companies-live.png`): hapus duplikasi filter (pil `Semua / Aktif / Uji coba / Ditangguhkan` + dropdown `Semua status`).
   - **Super Admin `/settings/integrations`** (`./bukti/super-admin-integrations-live.png`): `Aplikasi mobile & token` sendirian di kolom kiri baris 2 → buat grid simetris.
   - **Super Admin `/platform/settings`** (`./bukti/super-admin-platform-settings-live.png`): 3 tombol merah primer sekaligus → terapkan hierarki 1 aksi utama atau tombol sekunder per bagian.

## Tugas
1. Perbaiki typo `Tim Tim` dan `Marketting`.
2. Rapikan `/dashboard` Super Admin (H1, brand, footer `Pengaturan platform`, lebar input search, aksi baris).
3. Ganti label mentah di `/audit-logs`, `/platform/plans`, dan `/roles` ke label manusiawi (ID/EN).
4. Hapus filter ganda di `/companies`, seimbangkan grid `/settings/integrations`, dan perbaiki hierarki tombol `/platform/settings`.

## Cek Lulus
- [x] `./vendor/bin/pint --test` lulus
- [ ] `./vendor/bin/phpstan analyse --memory-limit=2G` lulus (1 error pre-existing di `app/Http/Controllers/Api/ApprovalApiController.php:177`; file yang diubah 0 error)
- [x] `php artisan test` lulus (62/62 test terkait lulus: `P210SuperAdminEnhancementsTest`, `RoleSplitAccessTest`, `LocalizationTest`, `ReimbursementManagementTest`, `EnterpriseOverhaulRegressionTest`)
- [x] `npm run build` lulus
- [x] Audit ulang seluruh 7 role di browser mengonfirmasi 0 selisih P0/P1/P2 tersisa (diverifikasi via `chrome-devtools-full` pada `http://127.0.0.1:8000`: Super Admin `/dashboard`, `/platform/plans`, `/roles`, `/companies`, `/settings/integrations`, `/platform/settings`; Company Admin `/audit-logs`, `/settings/office`; Management `/leave-requests`, `/reimbursements`; R&D Leader `/dashboard`; Taiwan `/reimbursements` tanpa `Ekspor`)
