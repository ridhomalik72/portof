<?php
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['ok' => false, 'error' => 'Metode tidak diizinkan'], 405);
}

$name = trim((string)($_POST['name'] ?? ''));
$body = trim((string)($_POST['body'] ?? ''));
if ($name === '') $name = 'anonim';
if ($body === '') json_out(['ok' => false, 'error' => 'Isi komentar dulu ya'], 422);
$name = mb_substr($name, 0, 60);
$body = mb_substr($body, 0, 1000);

try {
    $pdo = db();

    $chk = $pdo->prepare('SELECT COUNT(*) FROM comments WHERE ip = ? AND created_at > (NOW() - INTERVAL 10 SECOND)');
    $chk->execute([client_ip()]);
    if ((int)$chk->fetchColumn() > 0) {
        json_out(['ok' => false, 'error' => 'Tunggu sebentar sebelum komentar lagi'], 429);
    }

    $avatar = null;
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['avatar'];
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > UPLOAD_MAX) {
            json_out(['ok' => false, 'error' => 'Foto gagal diunggah (maks 5MB)'], 422);
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
        if (!$ext) json_out(['ok' => false, 'error' => 'Format foto harus JPG, PNG, WEBP, atau GIF'], 422);
        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
        $fn = bin2hex(random_bytes(8)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $fn)) {
            json_out(['ok' => false, 'error' => 'Folder uploads tidak bisa ditulis'], 500);
        }
        $avatar = UPLOAD_URL . $fn;
    }

    $ins = $pdo->prepare('INSERT INTO comments (name, body, avatar, ip) VALUES (?, ?, ?, ?)');
    $ins->execute([$name, $body, $avatar, client_ip()]);
    $total = (int)$pdo->query('SELECT COUNT(*) FROM comments')->fetchColumn();

    json_out(['ok' => true, 'comment' => [$name, $body, fmt_date(date('Y-m-d H:i:s')), $avatar], 'total' => $total]);
} catch (Throwable $e) {
    json_out(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()], 500);
}
