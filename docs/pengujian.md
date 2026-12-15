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
