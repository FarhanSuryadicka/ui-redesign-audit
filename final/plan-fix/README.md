# Plan Perbaikan Hasil Audit Redesign HRMS (24 Nov 2026)

Folder ini melanjutkan `../plan/` (fase F0–F9, FB-x). Hasil audit menunjukkan banyak fase UI ditandai SELESAI padahal belum diverifikasi visual dan banyak fitur backend belum tersambung. Folder ini memuat laporan audit, bukti, dan fase perbaikan yang dikerjakan **satu agen per fase**, sama seperti sebelumnya.

## Isi folder
| File | Fungsi |
|---|---|
| `PROMPT-MASTER-FIX.md` | **Prompt yang ditempel ke agen eksekutor** (satu fase per percakapan) |
| `PROGRESS-FIX.md` | Catatan progres (agen menulis di sini) |
| `LAPORAN-AUDIT.md` | Ringkasan audit, bug kritis, keputusan pemilik, batasan |
| `PLAN-LANJUTAN.md` | Rencana bertahap P0–P3 dan prasyarat |
| `TUTORIAL-SETUP-RUNTIME.md` | Cara memasang dan menjalankan web + mobile lokal |
| `demo-seed.php` | Data demo lokal (25 karyawan, absensi, cuti, dll.) |
| `raw/*.md` | 7 tabel temuan rinci (ID, bukti `file:line`, usulan perbaikan) |
| `FIX-<fase>.md` | Dokumen fase: temuan + cara kerja + cek lulus |
| `VISUAL-*.md` | Hasil audit visual (screenshot app nyata vs mockup) per bagian; bukti gambar di `evidence/<bagian>/` |

## Urutan fase
Kerjakan berurutan; satu agen satu fase; berhenti setelah laporan. **Urutan sengaja memprioritaskan mobile** (P0-10, P0-7, P0-8) karena pemilik menguji di HP; web menyusul.

| Fase | File | Repo | Isi | Temuan | Titik cek |
|---|---|---|---|---|---|
| P0-10 | `FIX-P0-10.md` | mobile | Mobile: layout, tumpang tindih, dan safe-area (POCO X7) — **prioritas pemilik** | 8 | ✔ uji di HP |
| P0-7 | `FIX-P0-7.md` | mobile | Absen: peringatan pulang awal, restart() melewati cek, fallback kamera, attemptCount | 5 | — |
| P0-8 | `FIX-P0-8.md` | mobile | Inbox approver: tipe baru, hitungan badge, refetch, undo global, super admin tahap Taiwan | 7 | — |
| P0-1 | `FIX-P0-1.md` | web | Data hilang saat simpan (profil perusahaan, jenis cuti, atasan langsung, komponen gaji) | 5 | — |
| P0-2 | `FIX-P0-2.md` | mobile + web | Alamat profil terhapus saat simpan (GET /employee tanpa address) | 1 | — |
| P0-3 | `FIX-P0-3.md` | web | Halaman error 500 / view tidak ada (reports, pengumuman stats, jadwal laporan, payroll_overtime, koreksi absen) | 5 | — |
| P0-4 | `FIX-P0-4.md` | web | Area /platform/* super admin: 12 view tidak ada | 1 | — |
| P0-5 | `FIX-P0-5.md` | web + mobile | Form yang selalu 422 (category reimburse, rejection_category, override lembur 40 jam, cuti mundur/lampiran, validasi jam lembur) | 6 | — |
| P0-6 | `FIX-P0-6.md` | web | Navigasi ke 403 dan izin tombol/menu | 7 | — |
| P0-9 | `FIX-P0-9.md` | web | Layout/ikon/CSS rusak: div berlebih, sprite, clean-ui.css, tone tidak valid, form bersarang | 11 | ✔ demo semua peran di web & mobile |
| P0-11 | `FIX-P0-11.md` | web | Web: 500 berulang, matriks tak terbaca, halaman stub tanpa gaya | 5 | — |
| P0-12 | `FIX-P0-12.md` | web | Web: CSS global (kartu kosong, tabel terpotong, topbar 375 px) | 16 | ✔ cek visual |
| P1-1 | `FIX-P1-1.md` | web + mobile | Data palsu dan branding (BCA/4821, PTI HRMS, Perseverance, Sapa, 中文) | 4 | — |
| P1-2 | `FIX-P1-2.md` | mobile | Data asli di layar absen dan Beranda | 3 | — |
| P1-3 | `FIX-P1-3.md` | mobile | Status dan hitungan pengajuan (cuti/lembur/reimburse, hari kerja) | 9 | — |
| P1-4 | `FIX-P1-4.md` | web | KPI dan hitungan salah (kartu CEO, KPI pengumuman, chip Taiwan, paket tenant) | 7 | — |
| P1-5 | `FIX-P1-5.md` | web + mobile | i18n dan teks mentah | 3 | — |
| P1-6 | `FIX-P1-6.md` | mobile + web | Toggle alur ke pusat per perusahaan (G2) | 2 | — |
| P1-7 | `FIX-P1-7.md` | mobile | Akun Taiwan mendapat teks Admin (account_role) | 2 | ✔ review pemilik |
| P2-1 | `FIX-P2-1.md` | mobile | Pengajuan: G14/G37, G11, G15, detail reimburse, G47, notifikasi | 18 | — |
| P2-2 | `FIX-P2-2.md` | mobile | Dokumen wajib-setujui (G12), slip offline, mode sembunyi nominal | 1 | — |
| P2-3 | `FIX-P2-3.md` | mobile | Approver: riwayat/filter, G9/G10, detail tunggal, ringkasan, Tim hari ini, G13, G6 | 10 | — |
| P2-4 | `FIX-P2-4.md` | web | Akun dan karyawan: G18, G84, G83, G86 | 5 | — |
| P2-5 | `FIX-P2-5.md` | web | Admin perusahaan: G61-G65 | 13 | ✔ |
| P2-6 | `FIX-P2-6.md` | web | SDM: dashboard (G21), inbox (G22), resign (G25), impor (G23), dept/posisi (G26/27), skor wajah (G29) | 9 | — |
| P2-7 | `FIX-P2-7.md` | web | Waktu: G40, G33, G34, G35, G36, G37, G38, lembur | 12 | — |
| P2-8 | `FIX-P2-8.md` | web | Keuangan: G41-G49 | 14 | — |
| P2-9 | `FIX-P2-9.md` | web | Perusahaan: G51-G56, bantuan, bug pengumuman/audit | 12 | — |
| P2-10 | `FIX-P2-10.md` | web | Super admin: tangguhkan/pulihkan, G66-G75, banner, menu | 12 | — |
| P2-11 | `FIX-P2-11.md` | web | Taiwan: G76-G82 | 8 | ✔ |
| P3-1 | `FIX-P3-1.md` | mobile | Deviasi visual dan minor mobile (sisa temuan F3/F4/F5-F6) | 70 | — |
| P3-2 | `FIX-P3-2.md` | web | Deviasi visual dan minor web: shell, login, akun, admin (sisa temuan) | 30 | — |
| P3-3 | `FIX-P3-3.md` | web | Deviasi visual dan minor web: modul SDM, waktu, keuangan, perusahaan, super admin, Taiwan (sisa temuan) | 31 | ✔ serah terima |
| P3-4 | `FIX-P3-4.md` | mobile | Mobile: sisa temuan visual (gaji, scan, toast persetujuan, font besar, minor) | 13 | — |
| P3-5 | `FIX-P3-5.md` | web | Web: sisa temuan visual (deviasi dari mockup dan minor) | 47 | — |

Prasyarat sebelum P0: runtime siap (lihat `TUTORIAL-SETUP-RUNTIME.md`), branch `fix/audit-2026-11` dari `main` di kedua repo.
Catatan: P2-2 hanya memuat satu temuan terbukti; baca juga bagian G12/slip offline di `raw/audit-mobile-f4.md` dan "Pembaruan 18 Nov" di `../plan/F4-mobile-layanan.md`.

## Prompt untuk agen
Tempel isi `PROMPT-MASTER-FIX.md` ke percakapan baru. Agen memilih fase berikutnya sendiri dari tabel di atas dan `PROGRESS-FIX.md`.

## Status audit visual (screenshot nyata vs mockup)
| Bagian | File | Status |
|---|---|---|
| Web umum, karyawan, admin perusahaan (F7, F8h, F8e) | `VISUAL-web-umum.md` | selesai 24 Nov 2026 — 18 temuan baru (3 Bug, 2 Mayor, 13 Minor), 45 temuan statis terkonfirmasi |
| Mobile (F3–F6), fokus overlap/safe-area di HP | `VISUAL-mobile.md` | selesai 24 Nov 2026 — 21 temuan baru (6 Bug, 6 Mayor, 9 Minor); 29 temuan statis terkonfirmasi; 14 screenshot POCO X7 dipetakan |
| Web sisa: SDM & waktu, keuangan & perusahaan, super admin & Taiwan (F8a–F8d, F8f, F8g) | `VISUAL-web-sisa.md` | selesai 24 Nov 2026 — 53 temuan baru (7 Bug, 25 Mayor, 21 Minor); 85 dari 119 temuan statis terkonfirmasi di layar |
