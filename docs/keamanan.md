## 6. Risiko Keamanan yang Diterima

Bagian ini mencatat risiko keamanan yang untuk sementara diterima oleh tim.
Penerimaan risiko bukan berarti masalah diabaikan. Setiap risiko memiliki
alasan, alternatif yang ditolak, dampak, dan jadwal peninjauan ulang.

| ID Temuan | Keputusan | Alternatif yang Ditolak | Akibat/Risiko yang Diterima | Tinjau Ulang |
|---|---|---|---|---|
| T-04 – Password latihan di repository | Menerima sementara hanya untuk lingkungan praktikum/lokal. Kredensial wajib diganti sebelum digunakan di production. | Menghapus seluruh konfigurasi latihan sehingga pengujian lokal memerlukan konfigurasi tambahan. | Kredensial latihan dapat diketahui pengguna repository dan berisiko disalahgunakan jika digunakan di lingkungan production. | Sebelum deployment production dan setiap akhir praktikum. |
| AWS-0089 – S3 bucket logging disabled | Menerima sementara untuk bucket latihan yang tidak menyimpan data penting. Logging wajib diaktifkan sebelum digunakan untuk data production. | Mengaktifkan logging sekarang, yang membutuhkan konfigurasi bucket tujuan dan tambahan penyimpanan. | Aktivitas akses bucket lebih sulit ditelusuri apabila terjadi insiden keamanan. | Sebelum deployment production. |
| AWS-0090 – S3 bucket versioning disabled | Menerima sementara untuk bucket latihan yang datanya dapat dibuat ulang. | Mengaktifkan versioning sejak awal, yang dapat menambah kebutuhan penyimpanan. | File yang tertimpa atau terhapus tidak dapat dipulihkan melalui riwayat versi bucket. | Sebelum bucket menyimpan data penting. |
| AWS-0132 – S3 bucket tidak menggunakan customer-managed key | Menerima sementara untuk bucket latihan dengan data non-sensitif. Enkripsi menggunakan customer-managed key akan diterapkan sebelum menyimpan data sensitif. | Menggunakan customer-managed key sejak awal, yang membutuhkan pengelolaan key dan kebijakan akses tambahan. | Pengelolaan kontrol kunci enkripsi belum sepenuhnya berada di bawah kendali tim. | Sebelum deployment production atau penyimpanan data sensitif. |

### Ketentuan

1. Tidak boleh mencantumkan nilai password, token, API key, atau secret
   dalam dokumentasi ini.
2. Password latihan tidak boleh digunakan untuk production.
3. Risiko yang diterima harus ditinjau kembali sesuai jadwal yang ditentukan.
4. Apabila kondisi berubah atau risiko meningkat, tim wajib memperbaiki
   konfigurasi dan memperbarui dokumentasi.
5. Temuan yang sudah diperbaiki harus diverifikasi kembali menggunakan
   pemindaian keamanan.