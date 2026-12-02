# Plan Sinkronisasi UI Live (`http://127.0.0.1:8000`) vs Prototipe

**Referensi prototipe:**
- `ui-redesign-audit/prototipe-web.html`
- `ui-redesign-audit/prototipe-laporan.html`

**Cakupan audit:** Semua 7 role (`super_admin`, `company_admin`, `manager_hrd`, `ceo`, `rd_leader`, `taiwan_account`, `employee`).
**Bukti screenshot:** `./evidence/audit-live-vs-prototipe/`

---

## Ringkasan Prioritas

| Prioritas | Fokus | Dampak |
| :--- | :--- | :--- |
| **P0** | Fitur/menu hilang, bug tampilan rusak, empty state ganda, halaman Laporan belum sesuai `prototipe-laporan.html` | Navigasi & alur kerja utama terputus |
| **P1** | Konsistensi shell global (sidebar footer, breadcrumb, banner read-only, link header kartu, hierarki tombol) | Keseragaman visual lintas 7 role |
| **P2** | Copywriting, typo label, kode mentah (`User #2`, slug modul/role), lebar input & grid simetris | Kebersihan & keterbacaan UI |

---

## P0 — Bug Tampilan, Menu Hilang & Fitur Belum Sinkron

### 1. Menu Sidebar Hilang di Beberapa Role
- [ ] **Admin Perusahaan** (`/dashboard`): Tambahkan menu `Peran & izin` (grup `AKSES`) serta `Pendaftaran wajah` & `Struktur organisasi` (grup `SISTEM`), dan pindahkan `Pengaturan` ke footer sidebar (sebelum kartu profil).
  - Bukti: ![Admin Perusahaan Live](./evidence/audit-live-vs-prototipe/admin-perusahaan-dashboard-live.png)
- [ ] **Management** (`/dashboard`): Tambahkan `Pendaftaran wajah` & `Struktur organisasi` di grup `DATA`.
  - Bukti: ![Management Live](./evidence/audit-live-vs-prototipe/management-dashboard-live.png)
- [ ] **R&D Leader** (`/dashboard`): Tambahkan menu `Cuti tim` di grup `TIM TECHNOLOGY`, dan tambahkan tombol primer `+ Ajukan ke pusat` di header halaman.
  - Bukti: ![R&D Leader Live](./evidence/audit-live-vs-prototipe/rd-leader-dashboard-live.png)

### 2. Halaman Laporan (`/reports`) vs `prototipe-laporan.html`
- [ ] Ganti tampilan `/reports` (saat ini masih ringkasan 6 stat card polos) menjadi struktur `prototipe-laporan.html`:
  - Bagian **Rekap** (6 kartu: `Kehadiran`, `Cuti & izin`, `Lembur`, `Penggajian`, `Reimburse & ke pusat`, `Turnover`) lengkap dengan deskripsi, angka ringkas, tombol **`Buka`**, tombol **`Unduh`**, dan badge format **`XLSX` / `PDF` / `CSV`**.
  - Bagian **Dokumen** (3 kartu: `Slip gaji`, `Kartu absensi bulanan`, `Surat peringatan`) dengan tombol **`Lihat contoh`**.
  - Tombol **`Jadwal kirim`** di header halaman.
  - Bukti: ![Laporan Live](./evidence/audit-live-vs-prototipe/management-reports-live.png)

### 3. Bug UI Spesifik
- [ ] **Admin Perusahaan — `/settings`**: Kartu `Pengaturan payroll` memiliki kotak ikon merah muda kosong tanpa ikon SVG. Tambahkan ikon yang sesuai.
  - Bukti: ![Settings Live](./evidence/audit-live-vs-prototipe/admin-perusahaan-settings-live.png)
- [ ] **Management — `/approvals`**: Saat antrean kosong, panel kiri dan panel kanan menampilkan empty state yang sama secara ganda (`Semua sudah diputuskan`). Tampilkan satu empty state terpusat atau kosongkan panel detail kanan dengan state netral.
  - Bukti: ![Approvals Live](./evidence/audit-live-vs-prototipe/management-approvals-live.png)

---

## P1 — Penyelarasan Shell & Hierarki Komponen Global

- [ ] **Footer Sidebar (Semua Role)**: Hapus tombol `Keluar` di luar kartu profil (atau rapikan layout kartu profil) agar nama panjang seperti `Admin Perusaha...` / `Audit Managem...` tidak terpotong, dan sesuaikan dengan prototipe (aksi keluar di dalam menu/halaman akun).
- [ ] **Breadcrumb Topbar (Semua Role)**: Hilangkan prefix `Beranda >` dan tombol `<` jika halaman saat ini adalah halaman tingkat atas di sidebar (prototipe menampilkan langsung nama halaman, mis. `Pengguna`, `Audit trail`, `Laporan`).
- [ ] **Link Header Kartu**: Ubah tombol bordered (`Audit trail`, `Buka semua`, `Lihat kehadiran`, `Rekap bulanan`, `Buka`, `Laporan`, `Semua pengajuan`, `Penggajian`) menjadi text link merah (`.lk`) sesuai prototipe agar tidak menumpuk visual tombol.
- [ ] **Posisi Banner Read-Only (CEO & Taiwan Account)**: Pindahkan banner `Pantau saja ...` / `Mode baca saja ...` ke **atas topbar** (full-width area konten utama) seperti di prototipe.
  - Bukti: ![CEO Live](./evidence/audit-live-vs-prototipe/ceo-dashboard-live.png) | ![Taiwan Live](./evidence/audit-live-vs-prototipe/taiwan-dashboard-live.png)
- [ ] **Hierarki Tombol**:
  - **Super Admin `/platform/settings`**: 3 kartu masing-masing memakai tombol merah primer (`Simpan Identitas`, `Simpan Kebijakan Sandi`, `Simpan Masa Berlaku Token`). Pertimbangkan 1 aksi primer atau tombol sekunder per kartu.
    - Bukti: ![Platform Settings Live](./evidence/audit-live-vs-prototipe/super-admin-platform-settings-live.png)
  - **Super Admin `/roles`**: 2 tombol setara (`Detail`, `Atur Izin Role`) per kartu; buat 1 aksi utama yang jelas.
    - Bukti: ![Roles Live](./evidence/audit-live-vs-prototipe/super-admin-roles-live.png)
  - **Employee `/dashboard`**: `Aplikasi mobile` di sidebar belum aktif merah, breadcrumb masih `Beranda` (seharusnya `Aplikasi mobile`), dan tombol `Ke Akun saya` dibuat netral sejajar dengan `Aplikasi mobile` & `Keluar` (search & bell opsional konsisten).
    - Bukti: ![Employee Live](./evidence/audit-live-vs-prototipe/employee-dashboard-live.png)

---

## P2 — Copywriting, Typo, Data Mentah & Grid

- [ ] **Typo & Label**:
  - **R&D Leader `/dashboard`**: Subtitle tertulis `Tim Tim · 0 orang` → perbaiki menjadi `Tim Technology · {n} orang`.
  - **CEO `/dashboard`**: Label departemen tertulis `Marketting` (double `t`) → perbaiki menjadi `Marketing` di data/seeder/tampilan.
  - **Super Admin `/dashboard`**: Judul H1 `Beranda` → `Platform` dan brand `PL Platform SaaS` → `HR HRMS Platform / Penyedia layanan`; pindahkan `Pengaturan platform` ke footer sidebar; lebarkan input `Cari tenant atau dom...` agar placeholder tidak terpotong; baris tenant aktif gunakan `...` (bukan `Detail`).
    - Bukti: ![Super Admin Dashboard Live](./evidence/audit-live-vs-prototipe/super-admin-dashboard-live.png)
  - **Nama Tenant di Sidebar**: `Perseverance Technology Indonesia` wrap 2 baris pada Management/CEO/R&D/Taiwan/Employee; gunakan `truncate` 1 baris seperti prototipe (`Perseverance Technol...`).
- [ ] **Istilah & Kode Mentah**:
  - **Admin Perusahaan `/audit-logs`**: `Aktivitas terbaru` masih menampilkan `User #2` dan panel kanan menampilkan `User` mentah → ubah ke nama pengguna & label entitas Bahasa Indonesia (`Pengguna`).
    - Bukti: ![Audit Logs Live](./evidence/audit-live-vs-prototipe/admin-perusahaan-audit-logs-live.png)
  - **Super Admin `/platform/plans`**: Hilangkan slug mentah `lifetime-free-internal` dan daftar modul mentah `employees attendance schedules leave overtime payroll reimbursements reports shared_files announcements` → tampilkan sebagai chip/badge berlabel Bahasa Indonesia, dan perbaiki grid agar 1 kartu tidak meninggalkan 2/3 ruang kosong.
    - Bukti: ![Plans Live](./evidence/audit-live-vs-prototipe/super-admin-plans-live.png)
  - **Super Admin `/roles`**: Sembunyikan atau rapikan slug teknis (`company_admin`, `super_admin`, dll.) di bawah judul kartu.
- [ ] **Filter Ganda & Grid Asimetris**:
  - **Super Admin `/companies`**: Hilangkan salah satu dari filter ganda (pil `Semua / Aktif / Uji coba / Ditangguhkan` + dropdown `Semua status` bersebelahan).
    - Bukti: ![Companies Live](./evidence/audit-live-vs-prototipe/super-admin-companies-live.png)
  - **Super Admin `/settings/integrations`**: `Aplikasi mobile & token` berada sendirian di kolom kiri baris 2 sebelum kartu full-width `Email Keluar` → jadikan grid seimbang (2x2 atau full-width konsisten).
    - Bukti: ![Integrations Live](./evidence/audit-live-vs-prototipe/super-admin-integrations-live.png)

---

## Daftar Lengkap Bukti Screenshot

| Role | Halaman | File |
| :--- | :--- | :--- |
| Super Admin | Beranda | [super-admin-dashboard-live.png](./evidence/audit-live-vs-prototipe/super-admin-dashboard-live.png) |
| Super Admin | Perusahaan | [super-admin-companies-live.png](./evidence/audit-live-vs-prototipe/super-admin-companies-live.png) |
| Super Admin | Paket & kuota | [super-admin-plans-live.png](./evidence/audit-live-vs-prototipe/super-admin-plans-live.png) |
| Super Admin | Peran & izin | [super-admin-roles-live.png](./evidence/audit-live-vs-prototipe/super-admin-roles-live.png) |
| Super Admin | Integrasi | [super-admin-integrations-live.png](./evidence/audit-live-vs-prototipe/super-admin-integrations-live.png) |
| Super Admin | Pengaturan platform | [super-admin-platform-settings-live.png](./evidence/audit-live-vs-prototipe/super-admin-platform-settings-live.png) |
| Admin Perusahaan | Beranda | [admin-perusahaan-dashboard-live.png](./evidence/audit-live-vs-prototipe/admin-perusahaan-dashboard-live.png) |
| Admin Perusahaan | Audit trail | [admin-perusahaan-audit-logs-live.png](./evidence/audit-live-vs-prototipe/admin-perusahaan-audit-logs-live.png) |
| Admin Perusahaan | Pengaturan | [admin-perusahaan-settings-live.png](./evidence/audit-live-vs-prototipe/admin-perusahaan-settings-live.png) |
| Management | Beranda | [management-dashboard-live.png](./evidence/audit-live-vs-prototipe/management-dashboard-live.png) |
| Management | Persetujuan | [management-approvals-live.png](./evidence/audit-live-vs-prototipe/management-approvals-live.png) |
| Management | Penggajian | [management-payrolls-live.png](./evidence/audit-live-vs-prototipe/management-payrolls-live.png) |
| Management | Laporan | [management-reports-live.png](./evidence/audit-live-vs-prototipe/management-reports-live.png) |
| CEO | Beranda | [ceo-dashboard-live.png](./evidence/audit-live-vs-prototipe/ceo-dashboard-live.png) |
| R&D Leader | Beranda | [rd-leader-dashboard-live.png](./evidence/audit-live-vs-prototipe/rd-leader-dashboard-live.png) |
| Taiwan Account | Beranda | [taiwan-dashboard-live.png](./evidence/audit-live-vs-prototipe/taiwan-dashboard-live.png) |
| Employee | Beranda | [employee-dashboard-live.png](./evidence/audit-live-vs-prototipe/employee-dashboard-live.png) |
