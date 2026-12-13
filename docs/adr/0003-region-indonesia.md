# 0003 · Sistem ditempatkan di Azure region Indonesia Central

Status: Diusulkan · Tanggal: 2026-12-12

## Konteks
Startup ini lingkup privat, sehingga PP 71/2019 (Pasal 21) membolehkan data di luar negeri asal pengawasan tetap efektif. Namun sistem menyimpan data lokasi dan identitas (UU PDP), wajib daftar PSE privat sebelum dibuka, dan semua pengguna berada di sekitar kampus di Indonesia.

## Keputusan
Kami memilih Microsoft Azure, region Indonesia Central (kode: indonesiacentral), untuk aplikasi (App Service) dan database.

## Alternatif yang ditolak
- Azure Southeast Asia, Singapura (southeastasia): sah untuk lingkup privat, tetapi menambah urusan transfer data pribadi ke luar negeri.
- AWS Asia Pacific Jakarta (ap-southeast-3): juga di Indonesia, tetapi tim memilih Azure agar sejalan dengan materi praktikum.

## Konsekuensi
- (+) Data tetap di Indonesia dan dekat dengan pengguna.
- (+) Region memiliki tiga availability zone.
- (-) Backup geo-redundant PostgreSQL belum tersedia di region ini, sehingga gangguan seluruh region belum tercakup.
- (-) Pilihan layanan dan harga bisa berbeda dari region yang lebih lama; harus dicek di kalkulator harga.
- (-) Latihan Tugas Besar (laptop, kind, layanan gratis) hanya memakai data contoh, bukan data pribadi sungguhan.
