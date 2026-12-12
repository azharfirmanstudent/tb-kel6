# Startup Ojek Kampus · Kelompok 6
Platform yang menghubungkan penumpang dan pengemudi ojek di sekitar kampus (antar gedung, kos, stasiun), dengan pelacakan lokasi selama perjalanan dan pembayaran lewat dompet digital. Dibangun oleh tim kecil dan harus rilis dalam 1 bulan.

## Anggota
| NPM | Nama | Peran (Tabel 0) |
|-----|------|-----------------|
|24161562079|Azhar Firmansyah|Penulis ADR / koordinator|
|24161562074|Joevan Atha Dias Prasetya Putra|Analisis Kebutuhan|
|24161562021|Ahmad Ajiz Gus Wahdani|Analis solusi & biaya|
|24161562025|Wildan Ahmad Hibatullaah|Perancang diagram|

## Aplikasi dasar
Buku tamu dari repo cc-NIM-app milik azharfirmanstudent(Xwezee), dipilih karena paling rapi, docker compose jalan lancar, manifest P8 sudah teruji di kind.

## Cara menjalankan
- Docker compose (P7): docker compose up -d --build, buka localhost:8080
- Kubernetes (P8): manifest di k8s/app.yaml

## Dokumen desain
- [Kebutuhan](docs/kebutuhan.md) · [Keputusan](docs/keputusan.md)
- [Arsitektur](docs/arsitektur.md) · [ADR](docs/adr/)