# Postmortem (latihan): /health gagal ±0,8 menit
2026-12-21 (tanggal diasumsikan, cek ulang) · SEV-1 · status: draf · tanpa menyalahkan

## Ringkasan
Database dihentikan 16:56:50 saat k6 20 VU berjalan; aplikasi menjawab 500/503. Alert "error rate 5xx > 5%" Pending 16:57:20 dan Firing 16:57:50, db dinyalakan 16:57:37, alert Normal 16:58:30.

## Dampak
- Permintaan gagal (k6): belum tercatat; isi dari ringkasan k6 latihan.
- db mati 47 detik (±0,8 menit) = ±0,4% dari 216 menit error budget (±0,8% sampai alert Normal, 100 detik).
- Tidak ada data pribadi bocor.

## Linimasa (WIB)
16:56:50 db dihentikan -> 16:57:20 Pending -> 16:57:37 `docker compose start db` (Operasi) -> 16:57:50 Firing -> 16:58:30 Normal.

## Akar masalah dan faktor pendukung
Akar (latihan): db sengaja dihentikan. Faktor: tidak ada fallback saat koneksi db gagal; db satu instance; contact point lab `empty` sehingga tidak ada notifikasi nyata.

## Yang berjalan baik / kurang / beruntung
- Baik: Firing 60 detik setelah gangguan (SLO ≤ 2 menit); mitigasi dimulai 47 detik setelah gangguan, sebelum Firing.
- Kurang: jam SEV dan /health 200 tidak dicatat; "+40 detik" di Tabel 5 tidak cocok dengan jam (60 detik).
- Beruntung: latihan di codespace sendiri, tanpa pengguna nyata.

## Tindak lanjut
| tindakan | pemilik | tenggat |
|---|---|---|
| Tambah contact point nyata (email/Telegram) | Operasi | 2026-12-28 |
| Catat jam SEV dan /health 200 saat latihan berikutnya | Notulis | latihan berikutnya |
| Samakan jam dan selisih di Tabel 5 dengan tab History | Notulis | 2026-12-28 |
| Perjelas runbook: kapan boleh memitigasi saat alert masih Pending | Pemilik runbook | 2026-12-28 |
