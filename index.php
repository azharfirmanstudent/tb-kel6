<?php
// Buku tamu (aplikasi acuan P5 sampai Tugas Besar): PHP + PDO + PostgreSQL.
// Konfigurasi dari environment variable DATABASE_URL (P5 slide 24).
const PEMILIK = "Kelompok 6 - Startup ojek kampus"; // ganti dengan NIM dan nama sendiri
const VERSI = "2.0"; // dinaikkan saat rolling update (P8)

// DATABASE_URL = postgresql://user:pass@host:5432/db?sslmode=require
function db(int $timeout = 5): PDO {
    $u = parse_url(getenv("DATABASE_URL"));
    parse_str($u["query"] ?? "", $q);

    $dsn = sprintf(
        "pgsql:host=%s;port=%d;dbname=%s",
        $u["host"],
        $u["port"] ?? 5432,
        ltrim($u["path"], "/")
    );
    if (!empty($q["sslmode"])) $dsn .= ";sslmode=" . $q["sslmode"]; // TLS

    $pdo = new PDO($dsn, urldecode($u["user"]), urldecode($u["pass"] ?? ""), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // error jadi exception
        PDO::ATTR_TIMEOUT => $timeout,               // batas waktu koneksi
    ]);

    $pdo->exec("CREATE TABLE IF NOT EXISTS tamu (id serial PRIMARY KEY,
        nama text NOT NULL, waktu timestamptz DEFAULT now())");

    return $pdo;
}

function json(array $data, int $code = 200): void {
    http_response_code($code);
    header("Content-Type: application/json");
    echo json_encode($data);
}

$path   = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];

if ($path === "/healthz") { // dangkal: proses hidup
    json(["status" => "ok"]);

} elseif ($path === "/health") { // dalam: cek database, maks. 3 detik
    try {
        db(3)->query("SELECT 1");
        json(["status" => "ok", "db" => "ok"]);
    } catch (Throwable $e) {
        json(["status" => "error", "db" => "gagal"], 503);
    }

} elseif ($path === "/tamu" && $method === "POST") {
    $nama = $_POST["nama"] ?? "";
    $nama = is_string($nama) ? trim($nama) : ""; // F-04: array ditolak
    if ($nama === "") {
        http_response_code(400); echo "nama wajib diisi"; exit;
    }
    $st = db()->prepare("INSERT INTO tamu (nama) VALUES (?)"); // ? = parameter
    $st->execute([mb_substr($nama, 0, 80)]);
    header("Location: /", true, 302);

} elseif ($path === "/") {
    $sql  = "SELECT nama, waktu FROM tamu ORDER BY id DESC LIMIT 20";
    $rows = db()->query($sql)->fetchAll();
    $zona = new DateTimeZone("Asia/Jakarta"); // tampilkan jam WIB
    header("Content-Type: text/html; charset=utf-8");
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ojek Kampus - Kelompok 6</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; background: #f1f5f4; color: #17211f; }
        header { background: linear-gradient(135deg, #047857, #10b981); color: #fff; text-align: center; padding: 40px 16px 72px; }
        header .ikon { font-size: 48px; }
        header h1 { margin: 8px 0; font-size: 1.6rem; }
        header p { margin: 0; opacity: .9; }
        main { max-width: 520px; margin: -40px auto 24px; padding: 0 16px; }
        .kartu { background: #fff; border-radius: 14px; padding: 20px; margin-bottom: 16px; box-shadow: 0 6px 20px rgba(0,0,0,.08); }
        h2 { margin: 0 0 12px; font-size: 1.1rem; }
        form { display: flex; gap: 8px; }
        input { flex: 1; min-width: 0; padding: 12px; border: 1px solid #cbd5d1; border-radius: 8px; font-size: 1rem; }
        button { padding: 12px 20px; border: 0; border-radius: 8px; background: #047857; color: #fff; font-weight: 600; cursor: pointer; }
        button:hover { background: #065f46; }
        ul { list-style: none; margin: 0; padding: 0; }
        li { padding: 10px 0; border-bottom: 1px solid #e5ebe9; overflow-wrap: anywhere; }
        li:last-child { border-bottom: 0; }
        footer { text-align: center; font-size: .8rem; color: #64736f; padding: 16px; }
    </style>
</head>
<body>
    <header>
        <div class="ikon">🛵</div>
        <h1>Buku tamu <?= htmlspecialchars(PEMILIK) ?></h1>
        <p>Antar jemput mahasiswa, cepat dan hemat</p>
    </header>
    <main>
        <section class="kartu">
            <h2>Isi buku tamu</h2>
            <form method="post" action="/tamu">
                <input name="nama" placeholder="Nama kamu" maxlength="80" required>
                <button>Simpan</button>
            </form>
        </section>
        <section class="kartu">
            <h2>Tamu terbaru</h2>
            <ul>
            <?php foreach ($rows as $r): ?>
                <li><?= htmlspecialchars($r["nama"]) ?> · <?= (new DateTime($r["waktu"]))->setTimezone($zona)->format("d-m H:i") ?></li>
            <?php endforeach; ?>
            </ul>
        </section>
    </main>
    <footer>versi <?= VERSI ?> · server <?= htmlspecialchars(gethostname()) ?></footer>
</body>
</html>
    <?php

} elseif ($path === "/lambat") {
    $pdo = db();
    $pdo->query("SELECT pg_sleep(0.3)");
    $n = $pdo->query("SELECT count(*) FROM tamu")->fetchColumn();
    error_log("laporan lambat dibuat, $n tamu"); // log ikut trace_id
    json(["tamu" => (int) $n]);

} else {
    http_response_code(404);
    echo "Halaman tidak ditemukan";
}