# Plan Pembagian Peran: Admin perusahaan vs Management (30 Nov 2026)

Folder ini memuat fase kerja untuk memindahkan pekerjaan HR (data karyawan, penggajian, persetujuan) dari **Admin perusahaan** ke **Management**, dan merapikan akses Taiwan Account. Repo: `hrms-system-web` saja. Satu agen satu fase, sama seperti `../plan-fix/`.

## Isi folder
| File | Fungsi |
|---|---|
| `PROMPT-MASTER-PERAN.md` | **Prompt yang ditempel ke agen pelaksana** (satu fase per percakapan) |
| `PROGRESS-PERAN.md` | Catatan progres (agen menulis di sini) |
| `PERAN-<n>.md` | Dokumen fase: fakta kode, tugas, test, cek lulus |

## Keputusan pemilik (wajib diikuti, jangan ditawar ulang)
1. **Admin perusahaan = kontrol sistem.** Akun login dan undangan, peran pengguna, audit trail, pengaturan perusahaan (profil, lokasi kantor, jam kerja, jenis cuti dan hari libur, absen wajah, alur persetujuan, pengingat), struktur organisasi, pendaftaran wajah, pengumuman, dokumen, lihat kehadiran.
   Admin **tidak** mengelola data karyawan, **tidak** melihat nominal gaji, **tidak** memproses payroll, dan **tidak** memutuskan cuti, lembur, atau reimburse.
2. **Management (role `manager_hrd`, GM/AGM)** = operasional HR: tambah, ubah, hapus karyawan, impor, resign; **menyiapkan payroll** dan komponen gaji; semua persetujuan lokal; laporan.
3. **Pendaftaran wajah**: Admin **dan** Management. Satu daftar yang sama (sinkron otomatis), setiap aksi tercatat di audit trail dengan nama pelaku.
4. **Payroll tanpa penyetuju.** Management menyiapkan dan memfinalisasi sendiri; setelah finalisasi rekap/laporan langsung tersedia. Alur ini **sudah ada** di kode (`payrolls.period.finalize` → tombol Rekap dan File bank di `payrolls/period-show.blade.php:17-21,57-61`, ekspor `reports.payrolls.export`), jadi tidak perlu dibangun ulang. Jangan menambah tahap persetujuan payroll.
5. CEO tetap hanya melihat biaya gaji (KPI beranda), tidak memutuskan payroll.
6. **Taiwan Account** (khusus tenant PTI, web saja): boleh melihat rincian gaji setiap karyawan **dan** totalnya, murni baca (tanpa ubah/aksi/ekspor). Kehadiran **hanya rekap bulanan yang sudah dikunci (final)**, tanpa absen harian. **Tidak** punya akses pendaftaran wajah.
7. **Karyawan** (role `employee`): tidak berubah. Tetap mobile saja (absen, ajukan, slip, dokumen, profil); tidak login web.

Acuan tampilan: `../../prototipe-web.html`. Klik tombol peran di atas (Admin perusahaan, Management, CEO). Tabel izin lengkap ada di halaman Super admin → "Peran & izin".

## Urutan fase
Kerjakan berurutan. **Jangan push sebelum PERAN-2 selesai**: setelah PERAN-1 saja, menu Admin masih menautkan halaman yang sudah 403.

| Fase | File | Isi | Ukuran | Titik cek |
|---|---|---|---|---|
| PERAN-1 | `PERAN-1.md` | Izin baru, default izin per peran, migrasi data izin, policy dan route, sapu pengecekan `company_admin`, update test | L | — |
| PERAN-2 | `PERAN-2.md` | Sidebar, beranda, dan pengaturan per peran sesuai prototipe | M | ✔ demo 3 peran ke pemilik |
| PERAN-3 | `PERAN-3.md` | Taiwan Account: payroll baca-saja (rincian + total) dan kehadiran hanya rekap bulan yang sudah dikunci | M | — |

## Di luar lingkup (jangan dikerjakan)
- Tahap persetujuan payroll (oleh CEO atau siapa pun): pemilik memutuskan tidak ada.
- Aplikasi mobile: tidak diubah.
- Izin per tenant (role masih global di tabel `roles`). Perubahan default berlaku untuk semua tenant; itu sesuai keputusan pemilik.
- Halaman "Peran & izin" untuk Admin perusahaan (route `roles.*` tetap khusus super admin).
- Perbaikan bug audit lain dari `../plan-fix/`.
