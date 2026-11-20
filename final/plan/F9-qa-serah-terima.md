# F9 · QA akhir & serah terima

## 1. Tujuan
Memastikan seluruh redesign (F1–F8) cocok dengan mockup, tidak ada regresi izin/role, tidak ada sisa merek PTI sebelum login, dan dokumentasi serah terima lengkap. Setelah itu minta izin pemilik untuk merge/push.

## 2. Prasyarat
- F1–F8h selesai dan masing-masing sudah disetujui pemilik.

## 3. File wajib dibaca
- `plan/00-aturan-dan-cara-kerja.md` §3 (keputusan final), §7 (cara membandingkan)
- Laporan akhir setiap fase (F1–F8h)
- `web/HANDOVER.md`, `mobile/HANDOVER.md`

## 4. File boleh diubah / dibuat
- `web/HANDOVER.md`, `mobile/HANDOVER.md` (tambah bagian "Redesign UI v2")
- Perbaikan kecil yang ditemukan QA (satu commit per perbaikan, sebut kode layar)
- **JANGAN:** fitur baru, refactor besar, perubahan policy.

## 5. Langkah bernomor
1. Jalankan semua gate web & mobile. cek: hijau (kecuali xlsx bawaan).
2. Login web dengan setiap role (super_admin, company_admin, manager_hrd, ceo, rd_leader, taiwan_account, employee). Untuk setiap menu di sidebar: buka halaman. cek: tidak ada 500; 403 hanya di tempat yang memang dilarang (bandingkan dengan screenshot lama di `ui-redesign-audit/screens/web/<role>/`).
3. Mobile: login sebagai employee dan manager_hrd/ceo/rd_leader. Lewati semua tab dan alur absen. Login sebagai company_admin & taiwan → harus layar A-12. cek: tidak ada crash.
4. Untuk setiap kode layar di mockup (`final/index.html`): ambil screenshot aplikasi terang & gelap, bandingkan dengan daftar cek 00 §7. Catat selisih di tabel (kode · selisih · disengaja/perlu perbaikan).
5. Grep sisa merek sebelum login:
   - `grep -rniE "PTI|Perseverance|pti\.co\.id" web/resources/views/auth web/resources/views/layouts/auth.blade.php web/resources/views/errors`
   - `grep -rniE "PTI|Perseverance" mobile/src/screens/LoginScreen.tsx mobile/src/screens/ForgotPasswordScreen.tsx`
   cek: kosong.
6. Grep aturan persetujuan: `grep -rniE "Tier [123]" web/resources/views mobile/src` → hanya boleh muncul di konteks pengajuan ke pusat (dan lebih baik sudah "Tahap"). cek: setiap sisa dijelaskan.
7. Grep larangan absen: `grep -rniE "geser untuk|tahan untuk|slide to" mobile/src` → kosong.
8. Grep hex merah lama (01 §10) di kedua repo → kosong kecuali pengecualian.
9. Kontras: cek teks kecil di atas kartu merah dan di tombol danger (≥ 4.5:1) memakai DevTools.
10. Perbarui `HANDOVER.md` kedua repo: ringkasan perubahan, daftar fase + commit, keputusan terbuka tersisa (K#, G#), cara menjalankan, daftar test yang ekspektasinya diubah dan alasannya.
11. Tulis laporan akhir (format 00 §9) + tabel selisih dari langkah 4. **Minta izin pemilik** untuk push/merge. Jangan push sebelum diizinkan.

## 6. Spesifikasi per layar
Semua kode layar di `final/index.html` (W-UM, W-SA, W-ADM, W-SDM, W-WKT, W-KEU, W-PRS, W-TW, W-KRY, M, A, P).

## 7. Potongan kode
Tidak ada.

## 8. Cek lulus
- [ ] Gate hijau di kedua repo.
- [ ] Semua role web & mobile diuji, tidak ada 500/crash.
- [ ] Tabel selisih mockup lengkap; semua "perlu perbaikan" sudah diperbaiki atau disetujui pemilik.
- [ ] Grep langkah 5–8 bersih.
- [ ] HANDOVER diperbarui.

## 9. Commit
- `fix(ui): <kode layar> <perbaikan>` per perbaikan QA
- `docs: redesign ui v2 handover`

## 10. Pitfalls
- Akun seed untuk ceo/rd_leader/company_admin mungkin tidak ada di README — lihat `web/database/seeders`.
- Kamera, biometrik, push hanya bisa diuji di HP sungguhan; tulis "belum diuji di perangkat" bila tidak bisa.
- Jangan menutup selisih dengan mengubah mockup; mockup adalah acuan. Bila selisih disengaja, tulis alasannya.
