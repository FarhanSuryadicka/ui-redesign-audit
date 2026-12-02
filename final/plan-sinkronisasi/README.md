# Plan Sinkronisasi Live (`http://127.0.0.1:8000`) vs Prototipe

Folder ini memuat fase kerja untuk menyelaraskan seluruh selisih layout, navigasi, komponen, dan copywriting yang ditemukan pada audit live browser (2 Des 2026) di `hrms-system-web` terhadap `../../prototipe-web.html` dan `../../prototipe-laporan.html`. Satu agen satu fase, sama seperti `../plan-peran/` dan `../plan-visual/`.

## Isi folder
| File | Fungsi |
|---|---|
| `PROMPT-MASTER-SYNC.md` | **Prompt yang ditempel ke agen pelaksana** (satu fase per percakapan) |
| `PROGRESS-SYNC.md` | Catatan progres (agen menulis di sini) |
| `SYNC-<n>.md` | Dokumen fase: temuan audit + bukti, tugas, test, cek lulus |
| `bukti/` | 17 screenshot live hasil audit (`super_admin`, `company_admin`, `manager_hrd`, `ceo`, `rd_leader`, `taiwan_account`, `employee`) |

## Acuan tampilan
- `../../prototipe-web.html` (seluruh 7 role)
- `../../prototipe-laporan.html` (halaman `/reports` dan pratinjau dokumen)
- `../plan/00-aturan-dan-cara-kerja.md`, `01-token-desain.md`, `02-komponen.md`

## Urutan fase
Kerjakan berurutan. Setiap fase hanya menyentuh `hrms-system-web`.

| Fase | File | Isi | Ukuran | Titik cek |
|---|---|---|---|---|
| SYNC-1 | `SYNC-1.md` | Shell global, sidebar per role (menu hilang, footer, brand wrap), breadcrumb, banner read-only CEO/Taiwan, link header kartu, Employee aktif/tombol | M | — |
| SYNC-2 | `SYNC-2.md` | Halaman `/reports` sesuai `prototipe-laporan.html` (Rekap + Dokumen + Jadwal kirim), ikon kosong `/settings`, empty state ganda `/approvals` | L | ✔ demo `/reports` & `/approvals` |
| SYNC-3 | `SYNC-3.md` | Typo (`Tim Tim`, `Marketting`), data mentah (`User #2`, modul `/platform/plans`, slug `/roles`), filter ganda `/companies`, grid `/settings/integrations`, tombol `/platform/settings`, Super Admin `/dashboard` | M | ✔ audit ulang 7 role |

## Di luar lingkup (jangan dikerjakan)
- Perubahan izin/policy RBAC yang sudah dikunci di `../plan-peran/`.
- Aplikasi mobile (`hrms-system-mobile`).
