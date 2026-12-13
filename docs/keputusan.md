# Keputusan Solusi · Ojek Kampus (Kasus No. 6)

## 1. Cek regulasi (syarat wajib dulu)

| Pertanyaan | Kasus kami | Regulasi → perlakuan |
|---|---|---|
| Ada data pribadi? | Ya: identitas penumpang dan pengemudi, lokasi, riwayat transaksi | UU PDP 27/2022 + PP 33/2026 (berlaku 16 Januari 2027) → masuk bobot kepatuhan |
| Instansi pemerintah? | Tidak, startup swasta | PP 71/2019 Pasal 21 (lingkup privat): data boleh di luar negeri asal pengawasan tetap efektif → bukan syarat wajib lokasi |
| Kesehatan atau bank? | Tidak; pembayaran diproses penyedia dompet digital | Permenkes / POJK 11/2022 → tidak berlaku |
| Dibuka online? | Ya | Daftar PSE lingkup privat (Permenkominfo 5/2020 jo. 10/2021) → langkah wajib sebelum layanan dibuka |

Kesimpulan: tidak ada aturan mutlak yang menggugurkan alternatif. Region luar negeri tetap diperbolehkan.

## 2. Alternatif

Dasar ukuran: 1.000 pengguna (20 RPS puncak, 2 vCPU, disk 72 GB), provider acuan Azure.

| Alternatif | Layanan + padanan (2 provider) | Biaya/bulan | Lolos? |
|---|---|---|---|
| ALT 1: VM / IaaS | Azure VM · AWS EC2 | US$111,95 | Ya |
| ALT 2: Container di PaaS | Azure App Service · AWS Elastic Beanstalk | US$197,50 | Ya |
| ALT 3: Kubernetes | Azure AKS · AWS EKS | US$146,63 | Ya |
| ALT 4: Serverless | Azure Functions · AWS Lambda | US$97,77 | Ya |

Rincian biaya (Azure Pricing Calculator, region Indonesia Central, pay as you go, diakses 13 Desember 2026):

| Komponen (US$/bulan) | VM | PaaS | Kubernetes | Serverless |
|---|---:|---:|---:|---:|
| Komputasi | 34,68 (1 × B2s) | 120,23 (2 × P0v3) | 69,36 (2 × B2s, control plane tier Free) | 20,50 (Flex Consumption) |
| Database PostgreSQL B2s | 68,33 | 68,33 | 68,33 | 68,33 |
| Penyimpanan database 72 GB | 8,94 | 8,94 | 8,94 | 8,94 |
| Total | 111,95 | 197,50 | 146,63 | 97,77 |

Asumsi: transfer data keluar maksimal 100 GB/bulan (dianggap gratis); serverless 10 juta request/bulan, 0,1 detik per request, memori 512 MB. Belum termasuk load balancer, monitoring, pajak, dan waktu kerja tim untuk merawat server.

## 3. Kriteria dan bobot (total 100)

| Kriteria | Bobot | Alasan |
|---|---:|---|
| Waktu rilis | 30 | Harus rilis dalam 1 bulan |
| Skalabilitas | 25 | Pengguna sulit ditebak (200 sampai 5.000) dan ramai di jam kuliah |
| Biaya | 15 | Startup mahasiswa dengan dana terbatas |
| Keahlian tim | 15 | Hanya 4 programmer, tanpa tim operasional khusus |
| Keamanan | 10 | Menyimpan lokasi, identitas, dan transaksi |
| Kepatuhan | 5 | Wajib UU PDP, tetapi tidak ada syarat lokasi data |

Bobot tertinggi: waktu rilis, karena kalau terlambat dari tenggat 1 bulan, startup kehilangan kesempatan melayani mahasiswa lebih dulu.

## 4. Matriks keputusan (skor 1–5)

| Kriteria | Bobot | ALT 1 VM | ALT 2 PaaS | ALT 3 Kubernetes | ALT 4 Serverless |
|---|---:|---:|---:|---:|---:|
| Waktu rilis | 30 | 2 | 5 | 2 | 2 |
| Skalabilitas | 25 | 2 | 4 | 5 | 5 |
| Biaya | 15 | 4 | 2 | 3 | 5 |
| Keahlian tim | 15 | 3 | 5 | 2 | 3 |
| Keamanan | 10 | 2 | 4 | 3 | 4 |
| Kepatuhan | 5 | 3 | 4 | 3 | 3 |
| Nilai total | 100 | 2,50 | 4,15 | 3,05 | 3,60 |

Alasan skor:

| Kriteria | VM | PaaS | Kubernetes | Serverless |
|---|---|---|---|---|
| Waktu rilis | Server harus disiapkan sendiri | Image Docker yang ada bisa langsung dipakai | Klaster harus disiapkan dulu | Aplikasi PHP harus ditulis ulang |
| Skalabilitas | Penambahan server diatur sendiri | Auto scaling tersedia, dengan batas instance per paket | Skala pod dan node sangat luwes | Skala otomatis mengikuti request |
| Biaya | ± US$112 per bulan | ± US$198, paling mahal | ± US$147 per bulan | ± US$98, paling murah |
| Keahlian tim | Programmer masih harus mengurus OS | Cukup mengurus aplikasi dan konfigurasi | Perlu keahlian mengelola klaster | Perlu belajar pola berbasis fungsi |
| Keamanan | Patch OS tanggung jawab tim | OS ditambal provider | Konfigurasi klaster rawan keliru | OS ditambal provider |
| Kepatuhan | Pencatatan audit dipasang sendiri | Log dan enkripsi bawaan memudahkan audit | Audit perlu konfigurasi tambahan | Log tersebar di banyak fungsi |

## 5. Uji kepekaan

Bobot waktu rilis digeser ±10 poin (dipindah dari/ke skalabilitas):

| Bobot waktu rilis / skalabilitas | VM | PaaS | Kubernetes | Serverless |
|---|---:|---:|---:|---:|
| 40 / 15 | 2,50 | 4,25 | 2,75 | 3,30 |
| 20 / 35 | 2,50 | 4,05 | 3,35 | 3,90 |
| 16 / 39 | 2,50 | 4,01 | 3,47 | 4,02 |

Pemenang tetap PaaS pada geseran ±10. Serverless baru menang bila bobot waktu rilis turun 14 poin (30 menjadi 16), sehingga keputusan cukup kuat.


## 6. Keputusan

- **Alternatif:** ALT 2, container di PaaS (Azure App Service), nilai 4,15.
  1. Waktu rilis: image Docker dari P7 bisa langsung dipakai, sehingga target 1 bulan realistis.
  2. Keahlian tim: 4 programmer cukup mengurus aplikasi, tanpa mengelola OS atau klaster.
  3. Skalabilitas: auto scaling menambah instance saat jam masuk dan pulang kuliah.
- **Model deployment:** public cloud.
- **Provider & region:** Microsoft Azure, Indonesia Central (kode region: `indonesiacentral`). Regulasi tidak mewajibkan lokasi di Indonesia; region ini dipilih karena dekat dengan pengguna dan data tetap di dalam negeri.
- **Risiko lock-in & exit plan:** fitur dan konfigurasi App Service mengikat ke Azure. Exit plan: aplikasi tetap dikemas sebagai image Docker, database memakai PostgreSQL standar (bisa diekspor dengan `pg_dump`), sehingga bisa dipindah ke layanan container lain.
- **Ditinjau ulang bila:** pengguna melebihi 5.000 atau biaya melebihi US$250 per bulan.
