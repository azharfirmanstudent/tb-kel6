# Pengujian · Kelompok 6 · Startup Ojek Kampus

## Tabel 1. Kebutuhan → kriteria lulus

| Kebutuhan (P9) | Skenario uji | Kriteria lulus |
|---|---|---|
| Fitur dasar berfungsi: simpan, tampil, tolak input salah | Uji fungsional dengan curl, kasus positif dan negatif (D) | Semua test case lulus |
| Melayani 100 pengguna bersamaan saat puncak | k6: 25 → 50 → 100 VU, masing-masing 1 menit, hanya ke compose lokal (E) | p95 halaman utama < 2 detik pada 100 VU |
| Jarang gagal | http_req_failed saat load test | Error rate < 1% |
| Selalu bisa diakses | Uptime monitor ke /health tiap 5 menit, minimal 24 jam (F) | Uptime ≥ 99,5% (jendela 24 jam = 288 cek, maksimal 1 cek gagal) |
| Pulih bila ada gangguan | Hentikan DB lokal 3 kali, catat jam gangguan dan jam 200 pertama (F.3) | MTTR < 5 menit |
| Pembaruan lokasi pengemudi cepat | Tidak dapat diuji: aplikasi acuan belum memiliki fitur lokasi | p95 ≤ 3 detik (belum diuji) |

Catatan: angka diambil dari bagian "Target layanan" di docs/kebutuhan.md.

## Tabel 2. Hasil uji fungsional (compose lokal)

| ID | Langkah | Diharapkan | Aktual | Status |
|---|---|---|---|---|
| F-01 | Buka halaman utama | 200, judul tampil | 200 | Lulus |
| F-02 | Simpan nama "Ani" | 302, Ani muncul di daftar | 302, Ani muncul | Lulus |
| F-03 | Simpan nama kosong (curl) | ditolak, 400 | 400 | Lulus |
| F-04 | Kirim nama[]=x (curl) | ditolak, 400 | 500, lalu 400 setelah perbaikan | Gagal; lulus setelah PR #11 |
| F-05 | Buka /tidak-ada | 404 | 404 | Lulus |
| F-06 | /health saat DB normal | 200, db ok | 200, db ok | Lulus |
| F-07 | /health saat DB mati (lokal) | 503, tanpa detail rahasia | 503, {"status":"error","db":"gagal"} | Lulus |

## Tabel 4. Availability dan reliability (bagian reliability)

| Pengukuran | Hasil | Bukti |
|---|---|---|
| Waktu pulih uji 1 / 2 / 3 | 21 / 21 / 20 detik | log pantau.sh |
| MTTR | 21 detik (target < 5 menit: Lulus) | (21+21+20) / 3 |
| Deploy: kode selain 200 | belum diuji | menunggu layanan deploy |
