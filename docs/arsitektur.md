# Arsitektur Sistem · OjekKampus (Kasus No. 6)

OjekKampus adalah startup mahasiswa yang menghubungkan penumpang dan pengemudi ojek di sekitar kampus (antar gedung, kos, dan stasiun). Pengguna utamanya penumpang, pengemudi, dan admin dari tim startup. Jumlah pengguna sulit ditebak (200 sampai 5.000 bila viral) dan ramai pada jam masuk serta pulang kuliah. Sistem dikerjakan 4 programmer, harus rilis dalam 1 bulan, menerima lokasi tiap beberapa detik selama perjalanan, dan memproses pembayaran lewat dompet digital.

Dokumen terkait: [Kebutuhan](kebutuhan.md) · [Keputusan](keputusan.md) · [ADR](adr/)

## 1. Diagram konteks (C4 level 1)

```mermaid
flowchart LR
  penumpang["Penumpang<br/>memesan dan membayar ojek"]
  pengemudi["Pengemudi<br/>menerima pesanan dan mengantar"]
  admin["Admin startup<br/>memverifikasi pengemudi"]
  sistem["OjekKampus<br/>mempertemukan penumpang dan pengemudi"]
  dompet["Dompet digital<br/>memproses pembayaran"]
  peta["Layanan peta<br/>peta, rute, dan jarak"]
  notif["Layanan notifikasi<br/>pemberitahuan ke HP"]

  penumpang -- "pesan ojek, pantau posisi, bayar" --> sistem
  pengemudi -- "terima pesanan, kirim lokasi" --> sistem
  admin -- "verifikasi pengemudi, pantau pesanan" --> sistem
  sistem -- "minta pembayaran" --> dompet
  dompet -- "kabar status bayar" --> sistem
  sistem -- "minta rute dan jarak" --> peta
  sistem -- "kirim pemberitahuan" --> notif
  notif -. "status pesanan" .-> penumpang
  notif -. "pesanan baru" .-> pengemudi

  classDef kita fill:#0B1250,stroke:#0B1250,color:#fff
  classDef luar fill:#EEF0F8,stroke:#8A8FA0,color:#111,stroke-dasharray: 5 5
  class sistem kita
  class dompet,peta,notif luar
```

## 2. Diagram container (C4 level 2)

```mermaid
flowchart LR
  penumpang["Penumpang<br/>browser di HP"]
  pengemudi["Pengemudi<br/>browser di HP"]
  admin["Admin startup<br/>browser di laptop"]

  subgraph cloud["Google Cloud · Jakarta (asia-southeast2)"]
    web["Aplikasi web dan API<br/>PHP + Apache · container di Cloud Run"]
    db[("Database<br/>Cloud SQL for PostgreSQL<br/>akun, pesanan, pembayaran")]
    cache[("Cache lokasi<br/>Memorystore for Redis<br/>posisi terakhir pengemudi")]
    file[("Object storage<br/>Cloud Storage<br/>foto SIM, STNK, profil")]
  end

  dompet["Dompet digital<br/>payment gateway"]
  peta["Google Maps Platform<br/>peta, rute, jarak"]
  notif["Firebase Cloud Messaging<br/>push notification"]

  penumpang -- "HTTPS" --> web
  pengemudi -- "HTTPS, lokasi tiap 5 detik" --> web
  admin -- "HTTPS" --> web
  web -- "SQL, TLS" --> db
  web -- "RESP (Redis), TLS" --> cache
  web -- "API, HTTPS" --> file
  web <-- "API dan webhook, HTTPS" ---> dompet
  web -- "API, HTTPS" ---> peta
  web -- "API, HTTPS" ---> notif
  notif -. "Web Push, HTTPS" .-> penumpang
  notif -. "Web Push, HTTPS" .-> pengemudi

  classDef luar fill:#EEF0F8,stroke:#8A8FA0,color:#111,stroke-dasharray: 5 5
  class dompet,peta,notif luar
```

### Catatan rancangan

- **Lokasi pengemudi** disimpan sementara di Redis karena sering berubah, sehingga database utama tidak ditulisi tiap beberapa detik. Riwayat perjalanan yang perlu disimpan masuk ke PostgreSQL.
- **Aplikasi web dan API** dibuat satu container agar sederhana untuk tim 4 orang dengan tenggat 1 bulan.
- **Cloud Run** menambah dan mengurangi instance mengikuti beban, sesuai jumlah pengguna yang sulit ditebak.
- **Keterbatasan:** aplikasi berbasis browser dapat berhenti mengirim lokasi saat layar HP mati atau browser di latar belakang. Untuk versi awal, pengemudi harus membiarkan halaman tetap terbuka.
- **Status komponen:** aplikasi dasar masih buku tamu PHP. Cache lokasi, object storage, dan integrasi sistem luar masih berupa rencana.
