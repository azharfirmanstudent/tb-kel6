# Runbook · Alert: error rate 5xx > 5% (pending 30 s)

**Pemilik:** Kelompok 6  
**Diperbarui:** 2026-12-21  
**Grafana:** Alerting › Alert rules › tb-kel6 › error rate 5xx > 5%

## 1. Gejala dan dasbor

- Alert berubah dari Pending menjadi Alerting (Firing) ketika error rate 5xx melebihi 5% selama 30 detik.
- Indikasi gangguan: `/health` menjawab 503 dan halaman `/` menjawab 500.
- Uji kelompok (D.2): db mati pada 20:34:30 → Pending +0 detik → Firing +30 detik (20:35:00).
- Pada 20:36:30 alert kembali Normal dengan nilai A=0.000000 dan C=0.000000.

## 2. Cek cepat (<= 5 menit)

Jalankan perintah berikut untuk memeriksa kondisi aplikasi:

```bash
curl -s -o /dev/null -w "%{http_code}\n" $URL/health

docker compose ps
# Periksa apakah db berstatus Up (healthy)

docker compose logs app --tail 20
# Periksa PHP Fatal error atau SQLSTATE
```

- Production: buka tab Logs Render untuk memeriksa error aplikasi.
- Periksa tab Actions GitHub untuk mengetahui apakah terdapat deploy dalam 1 jam terakhir.
- Periksa nilai error rate pada Grafana dan pastikan apakah masih melebihi 5%.

## 3. Mitigasi (jika ... maka ...)

- Jika database mati, maka nyalakan database menggunakan perintah:

```bash
docker compose start db
```

- Tunggu sampai database berstatus Up (healthy) dan endpoint `/health` menjawab HTTP 200.
- Jika terdapat deploy dalam 1 jam terakhir dan setelah deploy terjadi peningkatan error 5xx, maka lakukan rollback sesuai langkah 5.
- Jika error masih terjadi, periksa log aplikasi untuk menemukan penyebabnya.

## 4. Eskalasi

- Jika dalam 15 menit gangguan belum pulih, maka panggil IC (**NAMA**) melalui grup WhatsApp kelompok.
- Jika terdapat data pribadi yang terdampak, maka **NAMA** bertugas mengambil keputusan penanganan dan **NAMA** bertugas menulis pemberitahuan.
- Catat waktu kejadian, kondisi alert, dan tindakan mitigasi yang telah dilakukan.

## 5. Rollback

- Render: lakukan deploy ulang menggunakan tag image sebelumnya melalui fitur Rollback di Render.
- Setelah rollback, periksa kembali endpoint `/health`.
- Kondisi dinyatakan pulih apabila:
  - `/health` memberikan respons HTTP 200.
  - Error rate 5xx kembali di bawah 5%.
  - Alert Grafana kembali ke status Normal.

**Referensi hasil pengujian Grafana:**
- 20:34:10 — Pending, A=0.050798, C=1.000000.
- 20:34:20 — Normal, A=0.044361, C=0.000000.
- 20:34:30 — Pending, A=0.210512, C=1.000000.
- 20:35:00 — Alerting, A=1.000000, C=1.000000.
- 20:36:30 — Normal, A=0.000000, C=0.000000.
