# 0002 · Data disimpan di PostgreSQL terkelola

Status: Diusulkan · Tanggal: 2026-12-12

## Konteks
Sistem menyimpan akun, identitas pengemudi, pesanan, status pembayaran, dan riwayat lokasi. Data saling berhubungan (penumpang, pengemudi, perjalanan) dan pesanan tidak boleh diambil dua pengemudi. Perkiraan disk 1 tahun termasuk backup: 24 GB (1.000 pengguna) dan 240 GB (10.000 pengguna), dengan asumsi 1 MB per pengguna per bulan. Semua ini data pribadi (UU PDP). Tim tidak punya pengelola database khusus.

## Keputusan
Kami memilih PostgreSQL terkelola (Azure Database for PostgreSQL flexible server) dengan koneksi TLS dan backup otomatis.

## Alternatif yang ditolak
- PostgreSQL dalam container yang diurus sendiri: backup, patch, dan pemulihan menjadi beban tim; data berisiko hilang.
- Database NoSQL (mis. Azure Cosmos DB): cocok untuk tulis lokasi yang sangat sering, tetapi pesanan dan pembayaran butuh relasi dan transaksi, dan tim harus belajar model data baru.
- MySQL terkelola: mampu memenuhi kebutuhan, tetapi ekstensi lokasi PostGIS di PostgreSQL lebih cocok untuk mencari pengemudi terdekat.

## Konsekuensi
- (+) Transaksi mencegah satu pesanan diambil dua pengemudi.
- (+) Backup dan patch diurus provider; PostgreSQL bisa dipindah dengan pg_dump.
- (-) Ada biaya tetap bulanan walaupun sepi.
- (-) Tulis lokasi tiap beberapa detik bisa membebani database. Mitigasi: kirim tiap 5-10 detik, hapus riwayat lama, dan tinjau cache (mis. Redis) bila beban naik.
