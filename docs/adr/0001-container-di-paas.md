# 0001 · Sistem ojek kampus memakai container di PaaS

Status: Diusulkan · Tanggal: 2026-12-12

## Konteks
Tim 4 programmer harus merilis dalam 1 bulan. Pengguna sulit ditebak (200 sampai 5.000 bila viral), ramai pada jam masuk dan pulang kuliah, dan lokasi dikirim tiap beberapa detik selama perjalanan. Kriteria berbobot tertinggi: waktu rilis (30), lalu skalabilitas (25). Aplikasi dasar sudah berupa container Docker (P7).

## Keputusan
Kami memilih container di PaaS dengan model public cloud (skor matriks: 4,25).

## Alternatif yang ditolak
- Serverless (skor matriks: 3,55): aplikasi PHP harus dipecah dan ditulis ulang, berisiko melewati tenggat 1 bulan.
- Kubernetes (skor matriks: 3,05): skalabilitas tinggi, tetapi mengurus klaster terlalu berat untuk tenggat ini.
- VM / IaaS (skor matriks: 2,75): OS, patch, dan penambahan kapasitas harus diurus sendiri.

## Konsekuensi
- (+) Rilis cepat karena image Docker yang ada bisa dipakai.
- (+) Jumlah instance bisa ditambah otomatis saat jam ramai.
- (-) Kendali OS terbatas dan bergantung pada provider. Exit plan: pindahkan image ke layanan container lain.
- (-) Biaya naik bila viral, sehingga perlu batas maksimum instance dan peringatan anggaran.
- (-) Uji kepekaan: dengan bobot waktu rilis ±10 (selisihnya dipindah dari/ke skalabilitas), PaaS tetap menang. Serverless baru menang bila waktu rilis turun 18 poin (30 menjadi 12).
