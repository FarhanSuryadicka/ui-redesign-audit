# Hasil Akhir Audit Visual Web (VIS-10)

Tanggal: 1 Des 2026 · Repo: `hrms-system-web` (`dev` @ `79c2a2a`).
Bukti gambar berdampingan (`-light.png` & `-dark.png`) dan `report-web.json` tersimpan di `bukti-akhir/`.
Ringkasan `report-web.json`: **59 halaman web lintas 7 peran, semua HTTP 200, `errs: 0`, `overflow375: 0`**.

| Peran | Menu | Sesuai? | Selisih | Alasan | Tindak lanjut |
|---|---|---|---|---|---|
| Super Admin | Beranda | Ya | — | — | — |
| Super Admin | Perusahaan | Ya | — | — | — |
| Super Admin | Paket & kuota | Ya | — | — | — |
| Super Admin | Pengguna | Ya | — | — | — |
| Super Admin | Peran & izin | Ya | — | — | — |
| Super Admin | Audit trail | Ya | + kolom & filter Tenant | Sesuai VIS-9 | — |
| Super Admin | Status layanan | Ya | — | — | — |
| Super Admin | Integrasi | Ya | — | — | — |
| Super Admin | Pengaturan platform | Ya | — | — | — |
| Super Admin | Akun saya | Ya | — | — | — |
| Admin Perusahaan | Beranda | Ya | — | — | — |
| Admin Perusahaan | Pengguna | Ya | — | — | — |
| Admin Perusahaan | Peran & izin | Tidak ada | Menu tidak tampil di Admin | Keputusan pemilik K2 (`roles.*` khusus Super Admin) | — |
| Admin Perusahaan | Audit trail | Ya | — | — | — |
| Admin Perusahaan | Pendaftaran wajah | Ya | Skor anti-spoof `—` | DATA BELUM ADA | Tambah skor di tabel `employee_faces` bila diperlukan |
| Admin Perusahaan | Struktur organisasi | Ya | Jabatan tanpa rentang gaji | Keputusan pemilik (gaji khusus Management) | — |
| Admin Perusahaan | Kehadiran | Ya | — | — | — |
| Admin Perusahaan | Pengumuman | Ya | — | — | — |
| Admin Perusahaan | Dokumen | Ya | — | — | — |
| Admin Perusahaan | Pengaturan | Ya | NPWP belum diisi | Data demo VIS-0 | Isi NPWP di Profil perusahaan |
| Admin Perusahaan | Akun saya | Ya | — | — | — |
| Management (GM) | Beranda | Ya | — | — | — |
| Management (GM) | Persetujuan | Ya | Tarif lembur 2× / dibayar bersama | DATA BELUM ADA (disembunyikan) | Tambah field jika backend tersedia |
| Management (GM) | Kehadiran | Ya | — | — | — |
| Management (GM) | Cuti & izin | Ya | — | — | — |
| Management (GM) | Lembur | Ya | — | — | — |
| Management (GM) | Karyawan | Ya | Kolom Kepala departemen | DATA BELUM ADA atasan langsung (`head_employee_id`) | — |
| Management (GM) | Pendaftaran wajah | Ya | Skor anti-spoof `—` | DATA BELUM ADA | — |
| Management (GM) | Struktur organisasi | Ya | — | — | — |
| Management (GM) | Reimburse & ke pusat | Ya | Kolom Nomor (bukan Dibutuhkan) | DATA BELUM ADA tanggal dibutuhkan | — |
| Management (GM) | Penggajian | Ya | — | — | — |
| Management (GM) | Laporan | Ya | Tanpa tombol "Unduh semua" | DATA BELUM ADA ekspor gabungan | — |
| Management (GM) | Pengumuman | Ya | — | — | — |
| Management (GM) | Dokumen | Ya | — | — | — |
| Management (GM) | Akun saya | Ya | — | — | — |
| R&D Leader | Beranda | Ya | Tanpa tautan "Cuti tim"; tanpa tombol "Ajukan ke pusat" | Keputusan pemilik K5; route `reimbursements.create` belum ada | — |
| R&D Leader | Persetujuan | Ya | — | — | — |
| R&D Leader | Kehadiran tim | Ya | — | — | — |
| R&D Leader | Cuti tim | Tidak ada | Menu tidak tampil | Keputusan pemilik K5 | — |
| R&D Leader | Anggota tim | Ya | — | — | — |
| R&D Leader | Pengajuan ke pusat | Ya | — | — | — |
| R&D Leader | Dokumen | Ya | — | — | — |
| R&D Leader | Akun saya | Ya | — | — | — |
| CEO | Beranda | Ya | — | — | — |
| CEO | Persetujuan | Ya | — | — | — |
| CEO | Karyawan | Ya | — | — | — |
| CEO | Pengajuan ke pusat | Ya | — | — | — |
| CEO | Biaya gaji | Ya | Menuju `reports.payrolls` | Keputusan pemilik K4 | — |
| CEO | Laporan | Ya | — | — | — |
| CEO | Akun saya | Ya | — | — | — |
| Kantor Pusat Taiwan | Beranda | Ya | — | — | — |
| Kantor Pusat Taiwan | Persetujuan | Ya | — | — | — |
| Kantor Pusat Taiwan | Kehadiran (Rekap) | Ya | Hanya bulan terkunci | Keputusan pemilik (baca saja) | — |
| Kantor Pusat Taiwan | Karyawan | Ya | — | — | — |
| Kantor Pusat Taiwan | Penggajian | Ya | Baca saja | Keputusan pemilik | — |
| Kantor Pusat Taiwan | Pengajuan ke pusat | Ya | — | — | — |
| Kantor Pusat Taiwan | Laporan | Ya | — | — | — |
| Kantor Pusat Taiwan | Akun saya | Ya | — | — | — |
| Karyawan | Beranda | Ya | Kartu portal mobile | Keputusan pemilik (karyawan hanya mobile) | — |
| Karyawan | Aplikasi mobile | Ya | — | — | — |
| Karyawan | Akun saya | Ya | + Data kepegawaian baca saja | Sesuai VIS-9 | — |

## Pemeriksaan 12 Bug VIS-1a / VIS-1b
- **B1–B12**: Seluruh test regresi B1–B12 (`ReimbursementFourTierApprovalTest`, `AttendanceTodayBreakdownTest`, `ApprovalCountsConsistencyTest`, `AttendanceRecapTest`, `LeaveManagementTest`, `PayrollManagementTest`, `NotificationFeatureTest`, `RoleSplitAccessTest`, `AppShellLayoutTest`) lulus **114/114**.

## Kontras WCAG AA (`resources/css/clean-ui.css`)
- Mode Terang: tombol utama (`#FFFFFF` di `--pr #BE1E2D`) = **6.15:1**, `--mut` di `--sf` = **7.73:1**, `--fnt` di `--sf` = **5.28:1** (semua ≥ 4.5:1).
- Mode Gelap (diperbaiki di `79c2a2a`): tombol utama (`#FFFFFF` di `--pr #D12832`) = **5.17:1** (sebelumnya 3.91:1), `--mut` di `--sf` = **8.60:1**, `--fnt` (`#8E8E98`) di `--sf` = **5.46:1** dan di `--sf2` = **5.06:1** (semua ≥ 4.5:1).
