# PHP Native OOP - FreshStock Tsukamoto

## Fitur
- Login berbasis tabel `users`
- Role `Pemilik` dan `Manajer Produksi`
- Dashboard
- Perhitungan produksi dengan metode Tsukamoto
- Simpan hasil ke tabel `production_histories`
- Riwayat produksi sesuai akses role

## Struktur singkat
- `public/` = entry point aplikasi
- `app/` = class OOP untuk database, auth, model, service, controller
- `views/` = file tampilan
- `database/aiprak.sql` = schema dan seed data

## Cara menjalankan
1. Import `database/aiprak.sql` ke MySQL.
2. Pastikan database bernama `aiprak`.
3. Taruh folder project ke `htdocs` atau jalankan server bawaan PHP:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Buka `http://localhost:8000`
5. Login dengan akun seed yang ada di SQL.

## Catatan password
Versi ini memakai password plain text `12345` supaya gampang dites saat demo atau tugas.

## Alur Tsukamoto yang dipakai
Variabel input:
- Permintaan
- Persediaan

Output:
- Produksi

Rule:
- Permintaan rendah & persediaan banyak -> produksi berkurang
- Permintaan rendah & persediaan sedikit -> produksi berkurang
- Permintaan tinggi & persediaan banyak -> produksi bertambah
- Permintaan tinggi & persediaan sedikit -> produksi bertambah

Hasil akhir dihitung dengan metode rata-rata terbobot:
`Σ(alpha_i * z_i) / Σ(alpha_i)`
