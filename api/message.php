<?php
require_once __DIR__ . '/../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(['ok' => false, 'error' => 'Metode tidak diizinkan'], 405);
}

$name    = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 80);
$email   = mb_substr(trim((string)($_POST['email'] ?? '')), 0, 120);
$message = mb_substr(trim((string)($_POST['message'] ?? '')), 0, 3000);

if ($name === '' || $email === '' || $message === '') {
    json_out(['ok' => false, 'error' => 'Lengkapi nama, email, dan pesan dulu ya'], 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_out(['ok' => false, 'error' => 'Format email tidak valid'], 422);
}

try {
    $st = db()->prepare('INSERT INTO messages (name, email, message, ip) VALUES (?, ?, ?, ?)');
    $st->execute([$name, $email, $message, client_ip()]);
    json_out(['ok' => true]);
} catch (Throwable $e) {
    json_out(['ok' => false, 'error' => 'Database error: ' . $e->getMessage()], 500);
}
