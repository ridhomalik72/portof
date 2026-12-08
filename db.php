<?php
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

function h($s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function json_out(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function client_ip(): string {
    return substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45);
}

function fmt_date(string $dt): string {
    return date('M d, Y', strtotime($dt));
}

// Semua data yang dipakai halaman utama (diambil dari MySQL)
function site_data(): array {
    $pdo = db();

    $tech = [];
    foreach ($pdo->query('SELECT item_id, name FROM item_tech ORDER BY item_id, sort_order') as $t) {
        $tech[$t['item_id']][] = $t['name'];
    }

    $data = ['projects' => [], 'certificates' => [], 'skills' => []];
    foreach ($pdo->query('SELECT * FROM portfolio_items ORDER BY type, sort_order, id') as $r) {
        $data[$r['type']][] = [
            'title'    => $r['title'],
            'desc'     => $r['description'],
            'fullDesc' => $r['full_description'],
            'tech'     => $tech[$r['id']] ?? [],
            'image'    => $r['image'],
            'demoUrl'  => $r['demo_url'],
            'repoUrl'  => $r['repo_url'],
        ];
    }

    $data['gallery'] = [];
    foreach ($pdo->query('SELECT * FROM gallery ORDER BY sort_order, id') as $g) {
        $data['gallery'][] = [
            'img' => $g['img'], 'cap' => $g['caption'],
            'x' => (float)$g['pos_x'], 'y' => (float)$g['pos_y'],
            'z' => (float)$g['pos_z'], 'r' => (float)$g['rot'],
        ];
    }

    $data['comments'] = [];
    foreach ($pdo->query('SELECT name, body, avatar, created_at FROM comments ORDER BY created_at DESC, id DESC LIMIT 100') as $c) {
        $data['comments'][] = [$c['name'], $c['body'], fmt_date($c['created_at']), $c['avatar']];
    }
    $data['commentTotal'] = (int)$pdo->query('SELECT COUNT(*) FROM comments')->fetchColumn();

    return $data;
}
