# Fase P0-9 — Layout/ikon/CSS rusak: div berlebih, sprite, clean-ui.css, tone tidak valid, form bersarang

> Repo: **web** · Jumlah temuan di fase ini: **13** · Dasar: audit 24 Nov 2026 (`LAPORAN-AUDIT.md`)
> Aturan kerja: `PROMPT-MASTER-FIX.md` (wajib dibaca dulu) dan `../plan/00-aturan-dan-cara-kerja.md`.

## Tujuan
Layout/ikon/CSS rusak: div berlebih, sprite, clean-ui.css, tone tidak valid, form bersarang. Perbaiki **hanya** temuan yang tercantum di bawah. Jangan merapikan hal lain.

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
| ADM-1 | W-ADM-08 | Bug | The approval-flow view has one more `</div>` than `<div>` (44 vs 45). The pre-F8e version was balanced at 41/41. The stray close around l.222 closes the layout container early, so the later type cards, the central card and the summary render outside the grid. | `settings/approval-flow.blade.php:113-222` | Remove the stray `</div>`. |
| F7-4 | Shell sprite | Bug | Icons used in the views are missing from the `layouts/app` sprite and render blank: `i-briefcase` (Perusahaan & Klien, Dokumen Bersama, Dokumen Perusahaan), `i-link` (Integrasi Gateway & API) and `i-arrow-left` (back link on the 2FA setup page). F7 step 1 also never added `moonClock, shieldCheck, moreV, calCheck, fileText, alertC`. | `components/sidebar.blade.php:140,161,565,620`; `settings/two-factor-setup.blade.php:8`; the sprite in `layouts/app.blade.php` has 78 symbols and none of these | Add the `<symbol>`s from `final/assets/hr.js` object `I`. |
| F7-5 | W-UM-02 429 | Bug | The 429 page uses `#i-info` in the "Lupa kata sandi?" alert, but the `errors/guest-layout` sprite has no `i-info` (it has only home, lock, search, phone, logout, refresh, left, alert, clock, mail). The icon renders blank. | `errors/429.blade.php:21`; `errors/guest-layout.blade.php:19-30` | Add `i-info` to the guest sprite. |
| F7-6 | Invitation accept (pre-login, FB-6a G62) | Bug | The page is unstyled. It links `asset('css/clean-ui.css')`, and no `public/css/` directory exists. It uses shadcn utility classes that are not defined anywhere (`bg-card`, `text-muted-foreground`, `bg-primary`, `border-input`). It does not use `layouts.auth` or the product mark. It hard-codes "HRMS" instead of `config('product.name')`. | `auth/invitation-accept.blade.php:6-7,9-47` | Rebuild it on `@extends('layouts.auth')` with the `.fld`/`.inp`/`.btn` classes. |

### Sumber: `raw/audit-web-f8ab.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| A04 | W-SDM-14 | Bug | Unbalanced markup: stray `</div>` closes the layout content wrapper early. | face-enrollments/show.blade.php:83 (div count 23 open / 24 close) | Delete line 83 |
| A07 | W-WKT-15 | Bug | Overtime status tone `wr` is not a valid `x-ui.status` tone (CSS has only `.st.warn`), so "Menunggu" renders without colour. Cancelled rows fall to `default => 'wr'` and get the `x` icon. | overtimes/index.blade.php:96-100,122,125; resources/css/clean-ui.css (`.st.*` = br,cur,dg,done,dot,info,n,ok,rej,vi,warn) | Use `warn`. Map cancelled to `['n','minus']` |
| A08 | W-WKT-13 | Bug | Same invalid tone `wr` for pending rows. No icon is passed, so the status is colour-only text. The `Jenis` column prints the raw `leave_type` code. | leave_requests/quota_detail_modal.blade.php:36-46 | Use `x-ui.status` with tone+icon map (Kode 1 F8b). Show `leave_type_label` |

### Sumber: `raw/audit-web-f8fg.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| F03 | Shell SA + TW | Bug | The sidebar uses icon ids that are not in the sprite: `#i-briefcase` (SA "Perusahaan & Klien", RD "…", Taiwan "Dokumen Perusahaan") and `#i-link` (SA "Integrasi Gateway & API"). The sprite only has `i-brief`, and has no `i-link`, so these items render with an empty icon. | components/sidebar.blade.php:140,161,565,620; layouts/app.blade.php (sprite: `i-brief`, `i-plug`, `i-folder`; no `i-briefcase`/`i-link`) | Use `#i-build` for tenants, `#i-plug` for integrations, `#i-folder` for documents (mockup icons building/plug/folder). |

### Sumber: `raw/audit-web-f8cd.md`

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| B07 | W-KEU-02 | Bug | `<form GET periodFilterForm>` bersarang di dalam `<form POST periodForm>`; parser mengabaikan form dalam (diverifikasi chrome headless: `select.form.id=outer`). Ganti bulan/tahun (`onchange=this.form.submit()`) men-POST ke `payrolls.period.store` tanpa `employee_ids` → galat validasi, pratinjau bulan tidak berganti. | `resources/views/payrolls/period.blade.php:37,45-56` | Pindahkan form filter ke luar form POST atau pakai atribut `form=`. |
| B11 | W-KEU-01 | Bug | Kelas tone tidak valid: `tile sm {{ $stepStatusTone }}` memakai `warn/info/n` (tile hanya `ok/wr/dg/in/mt/vi`) → jatuh ke tile merah produk; `#spStatus class="st in dot"` (`.st.in` tidak ada; benar `info`). (lesson 6) | `payrolls/index.blade.php:32,69,479`; `resources/css/clean-ui.css:193,1010-1011,1157` | Map ke `wr/in/mt` untuk tile, `info` untuk `.st`. |
| B12 | W-PRS-01 | Bug | `x-ui.status :tone="$catClass"` dengan `'policy' => 'wr'` → `.st.wr` tidak ada (st memakai `warn`). | `announcements/index.blade.php:103,152`; `clean-ui.css:1010-1011,1157` | `'policy' => 'warn'`. |


### Tambahan dari audit visual — `VISUAL-web-sisa.md` (ikon kosong di rd_leader/Taiwan/super_admin)

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| VWS-53 | Shell rd_leader dan Taiwan (ikon) | Bug | `#i-briefcase` tidak ada di sprite: pada semua halaman rd_leader (52 dari 52) dan Taiwan (90 dari 92), serta super_admin (155 dari 158) juga `#i-link`, satu item sidebar tampil tanpa ikon (rd_leader: "Anggota Tim ..."; Taiwan: "Company Documents"; super_admin: "Perusahaan & Klien" dan "Integrasi Gateway & API"). | real-rd_leader-d-light-dashboard.png; real-taiwan_account-d-light-dashboard.png; real-super_admin-d-light-dashboard.png | Tambah symbol `i-briefcase`, `i-link` ke sprite global di `resources/views/components/icons.blade.php`. |


### Tambahan dari audit visual — `VISUAL-web-umum.md` (bukti visual ADM-1)

| ID | Layar | Severity | Temuan | Bukti | Usulan perbaikan |
|---|---|---|---|---|---|
| VWU-03 | Alur persetujuan (W-ADM-08) | Bug | Konfirmasi ADM-1 secara visual: setelah kartu Lembur, kartu Koreksi absen dan seterusnya bergeser keluar kolom. Tombol "Simpan aturan" menjadi pil vertikal merah raksasa. Kartu Alur ke pusat dan Ringkasan melebar penuh. Mockup memakai tab jenis, kartu alur reimburse, kartu Alur ke pusat dan Eskalasi berdampingan. | real-company_admin-d-light-approval-flow.png; mock-W-ADM-08-light.png | Hapus `</div>` ekstra di `settings/approval-flow.blade.php` (~l.222), lalu cocokkan ke tab per jenis. |

## Cek lulus (centang satu per satu di laporan)
- [x] Setiap ID di atas punya status: **diperbaiki** (commit + test), **tidak terbukti** (alasan), atau **ditunda** (alasan + butuh keputusan siapa).
- [x] Test baru ada dan lulus; gate repo hijau.
- [x] Screenshot Terang dan Gelap layar yang disentuh sudah dibandingkan dengan mockup (atau tertulis "belum diuji: <alasan>" dan status fase BELUM SELESAI).
- [x] Tidak ada hex warna baru di layar/komponen, tidak ada string "PTI", "Perseverance", "Sapa", "BCA", "4821" yang baru.
- [x] Tidak ada file di luar kebutuhan temuan yang berubah.

## Laporan akhir
Format `../plan/00-aturan-dan-cara-kerja.md` §9, ditambah tabel: `ID | status | commit | test | catatan`.
