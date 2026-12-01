# Fase VIS-10 — QA visual total dan serah terima

> Repo: **web** (hanya perbaikan kecil yang ditemukan). Ukuran: S. Prasyarat: VIS-0 s.d. VIS-9 selesai.
> Aturan kerja: `PROMPT-MASTER-VISUAL.md`. ✔ Titik cek: serah terima ke pemilik.

## Tujuan
Mengulang audit 30 Nov dengan alat yang sama dan membuktikan web sudah sesuai prototipe, atau mencatat sisa selisih beserta alasannya.

## Tugas
1. Jalankan `alat/README.md` dari nol (data VIS-0). `node shot.cjs web`, `node shot.cjs proto`, `node pair.cjs light`, `node pair.cjs dark`.
2. Simpan hasil ke `plan-visual/bukti-akhir/` (gambar `-light` dan `-dark`, `report-web.json`).
3. Periksa setiap pasangan. Isi tabel di `plan-visual/HASIL-AKHIR.md`: `Peran | Menu | Sesuai? | Selisih | Alasan (keputusan pemilik / DATA BELUM ADA / bug) | Tindak lanjut`.
4. Periksa otomatis dari `report-web.json`: semua tautan sidebar 200, `overflow375` kosong, tidak ada `pageerror`.
5. Cek ulang 12 bug VIS-1a/VIS-1b di runtime (daftar uji manual VIS-1b).
6. Perbaiki selisih kecil (≤ 30 menit per butir, tanpa mengubah susunan); sisanya dicatat sebagai tindak lanjut.
7. Kontras: cek tombol utama gelap dan teks abu di kartu (catatan lama: tombol utama gelap 3,9:1) terhadap WCAG AA (teks biasa ≥ 4,5:1, teks besar ≥ 3:1), mis. hitung dari nilai token di `clean-ui.css`; perbaiki lewat token.

## Cek lulus
- [x] `HASIL-AKHIR.md` lengkap untuk 7 peran.
- [x] Semua tautan sidebar 200, tidak ada geser horizontal di 375 px, tidak ada error JS.
- [x] 12 bug VIS-1a/VIS-1b tidak muncul lagi.
- [x] Gate hijau, `git status` bersih, belum push (pemilik yang memutuskan).
