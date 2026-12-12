# Kebutuhan Sistem · Ojek Kampus (Kasus No. 6)

## 1. Workload

- **Jenis:** Web, data, dan streaming. Web digunakan untuk proses pemesanan ojek, login, dan pembayaran. Data digunakan untuk menyimpan informasi pengguna, pengemudi, perjalanan, dan transaksi. Streaming digunakan untuk mengirim pembaruan lokasi pengemudi setiap beberapa detik selama perjalanan.
- **Pola beban:** Lonjakan. Beban meningkat pada jam masuk dan pulang kuliah karena banyak mahasiswa memesan ojek dalam waktu bersamaan. Puncak diperkirakan sekitar 5× beban normal (asumsi perencanaan).
- **Paling dulu habis:** Jaringan dan CPU, karena aplikasi menerima pembaruan lokasi GPS secara berkala dari banyak pengemudi dan harus memproses permintaan pencarian serta pencocokan pengemudi dengan penumpang.
- **Strategi kapasitas:** Auto scaling untuk menambah kapasitas ketika jumlah permintaan meningkat, serta antrean untuk menangani proses notifikasi dan pemrosesan transaksi agar tidak membebani aplikasi utama.

## 2. Asumsi

| Asumsi | Nilai | Sumber / alasan |
|---|---:|---|
| Pengguna bersamaan saat puncak | 10% | Asumsi perencanaan berdasarkan kemungkinan pengguna aktif pada jam masuk dan pulang kuliah. |
| Jeda antar request | 5 detik | Asumsi interval pembaruan lokasi pengemudi dan aktivitas aplikasi. |
| Waktu CPU per request | 50 ms (0,05 detik) | Asumsi sesuai arahan modul jika hasil pengukuran P8 belum lengkap. |
| RAM aplikasi saat dibebani | 600 MB | Asumsi awal untuk perencanaan; perlu disesuaikan dengan hasil docker stats P8. |
| Data per pengguna per bulan | 3 MB | Asumsi penyimpanan profil, riwayat perjalanan, lokasi, dan informasi transaksi. |
| Headroom | 30% | Mengikuti ketentuan modul untuk menyediakan kapasitas tambahan saat beban meningkat. |
| Ukuran halaman/request | 200 KB | Asumsi awal mengikuti contoh perhitungan modul; perlu diverifikasi melalui DevTools Network. |
| RAM sistem operasi | 500 MB | Mengikuti asumsi perhitungan RAM pada modul P09. |
| Data awal | 0 MB | Asumsi perencanaan awal sebelum data pengguna dan transaksi terkumpul. |

## 3. Tabel kebutuhan

| Kebutuhan | 1.000 pengguna | 10.000 pengguna |
|---|---:|---:|
| Bersamaan saat puncak | 100 pengguna | 1.000 pengguna |
| Request per detik | 20 RPS | 200 RPS |
| vCPU (+ headroom) | 1,3 → 2 vCPU | 13 → 4 × 4 vCPU |
| RAM | 2 GB | 4 × 2 GB |
| Disk 1 tahun (+ backup) | 72 GB | 720 GB |
| Bandwidth puncak | 32 Mbps | 320 Mbps |

### Langkah hitungan

**A. Untuk 1.000 pengguna**

1. Bersamaan = 1.000 × 10% = 100 pengguna.
2. Request per detik = 100 ÷ 5 = 20 RPS.
3. vCPU kerja = 20 × 0,05 = 1 vCPU.
4. vCPU dengan headroom = 1 × 1,3 = 1,3 → dibulatkan menjadi 2 vCPU.
5. RAM = (600 MB + 500 MB) × 1,3 = 1.430 MB → dibulatkan menjadi 2 GB.
6. Disk 1 tahun = 0 + (1.000 × 3 MB × 12) = 36.000 MB = 36 GB.
7. Disk dengan backup = 36 × 2 = 72 GB.
8. Bandwidth = 20 × 200 KB × 8 = 32 Mbps.

**B. Untuk 10.000 pengguna**

1. Bersamaan = 10.000 × 10% = 1.000 pengguna.
2. Request per detik = 1.000 ÷ 5 = 200 RPS.
3. vCPU kerja = 200 × 0,05 = 10 vCPU.
4. vCPU dengan headroom = 10 × 1,3 = 13 vCPU → dibagi menjadi 4 server × 4 vCPU.
5. RAM per server = (600 MB + 500 MB) × 1,3 = 1.430 MB → dibulatkan menjadi 2 GB.
6. Total RAM = 4 server × 2 GB = 8 GB.
7. Disk 1 tahun = 0 + (10.000 × 3 MB × 12) = 360.000 MB = 360 GB.
8. Disk dengan backup = 360 × 2 = 720 GB.
9. Bandwidth = 200 × 200 KB × 8 = 320 Mbps.

## 4. Target layanan

- **Uptime:** 99,5% per bulan, sehingga sistem tetap dapat digunakan oleh penumpang dan pengemudi dengan gangguan layanan seminimal mungkin.
- **Latency:** p95 halaman utama di bawah 2 detik, sehingga 95% permintaan halaman utama dapat ditampilkan dalam waktu kurang dari 2 detik.
- **Pembaruan lokasi:** p95 pembaruan lokasi pengemudi diterima dan ditampilkan dalam waktu maksimal 3 detik pada kondisi jaringan normal.

## 5. Kebutuhan fungsional

1. Sistem dapat melakukan registrasi dan login bagi penumpang maupun pengemudi menggunakan identitas masing-masing.
2. Sistem dapat menampilkan lokasi penumpang dan pengemudi serta membantu penumpang menemukan pengemudi di sekitar kampus.
3. Sistem dapat melakukan pemesanan ojek, menerima pesanan dari pengemudi, dan menampilkan status perjalanan.
4. Sistem dapat memperbarui serta menampilkan lokasi pengemudi secara berkala selama perjalanan berlangsung.
5. Sistem dapat memproses pembayaran perjalanan melalui dompet digital dan menyimpan riwayat transaksi pengguna.