<?php
require_once __DIR__ . '/config.php';

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('install.php hanya boleh dijalankan dari localhost.');
}

function run_sql_file(PDO $pdo, string $file): int {
    $sql = file_get_contents($file);
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);          // buang komentar
    $n = 0;
    foreach (preg_split('/;\s*\n/', $sql) as $stmt) {
        $stmt = trim($stmt);
        if ($stmt === '') continue;
        $pdo->exec($stmt);
        $n++;
    }
    return $n;
}

header('Content-Type: text/html; charset=utf-8');
echo '<!doctype html><meta charset="utf-8"><title>Install</title>';
echo '<body style="font-family:system-ui;max-width:640px;margin:40px auto;line-height:1.6">';
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4', DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `' . DB_NAME . '`');

    $t = run_sql_file($pdo, __DIR__ . '/sql/schema.sql');
    echo "<p>✅ Database <b>" . htmlspecialchars(DB_NAME) . "</b> siap ($t perintah skema dijalankan).</p>";

    $count = (int)$pdo->query('SELECT COUNT(*) FROM portfolio_items')->fetchColumn();
    if ($count === 0) {
        $s = run_sql_file($pdo, __DIR__ . '/sql/seed.sql');
        echo "<p>✅ Data awal dimasukkan ($s perintah).</p>";
    } else {
        echo "<p>ℹ️ Data sudah ada ($count item), seed dilewati agar data kamu tidak tertimpa.</p>";
    }
    echo '<p><a href="index.php">Buka website →</a></p>';
    echo '<p style="color:#b45309">Setelah berhasil, hapus file <code>install.php</code>.</p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<p>❌ Gagal: ' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p>Pastikan MySQL di XAMPP/Laragon sudah menyala dan isi <code>config.php</code> sesuai.</p>';
}
