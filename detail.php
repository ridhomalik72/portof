<?php
require_once __DIR__ . '/db.php';

$labels = ['projects' => 'Projects', 'certificates' => 'Certificates', 'skills' => 'Skills'];
$type = $_GET['type'] ?? 'projects';
if (!isset($labels[$type])) $type = 'projects';
$idx = max(0, (int)($_GET['i'] ?? 0));

try {
    $st = db()->prepare('SELECT * FROM portfolio_items WHERE type = ? ORDER BY sort_order, id LIMIT 1 OFFSET ?');
    $st->bindValue(1, $type);
    $st->bindValue(2, $idx, PDO::PARAM_INT);
    $st->execute();
    $item = $st->fetch();
    if (!$item) {
        $st->bindValue(2, 0, PDO::PARAM_INT);
        $st->execute();
        $item = $st->fetch();
    }
    if (!$item) { http_response_code(404); exit('Data tidak ditemukan. Jalankan install.php terlebih dahulu.'); }
    $tq = db()->prepare('SELECT name FROM item_tech WHERE item_id = ? ORDER BY sort_order');
    $tq->execute([$item['id']]);
    $tech = $tq->fetchAll(PDO::FETCH_COLUMN);
} catch (Throwable $e) {
    http_response_code(500);
    exit('Database tidak bisa diakses: ' . h($e->getMessage()));
}
$icon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>';
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($item['title']) ?> | Detail</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{
    font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Verdana,sans-serif;
    background:radial-gradient(circle at 18% 22%,#091326 0%,#030712 65%,#02050d 100%);
    color:#fff;
    min-height:100vh;
    padding:48px 6vw 80px;
  }
  .wrap{max-width:1220px;margin:0 auto}
  .top{display:flex;align-items:center;gap:18px;margin-bottom:44px;flex-wrap:wrap}
  .back{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);
    color:#fff;text-decoration:none;font-size:13px;font-weight:600;
    padding:10px 18px;border-radius:10px;transition:.2s;
  }
  .back:hover{background:rgba(255,255,255,.12);transform:translateX(-2px)}
  .crumb{display:flex;align-items:center;gap:10px;font-size:13px;color:#64748b}
  .crumb a{color:#64748b;text-decoration:none}
  .crumb a:hover{color:#cbd5e1}
  .crumb strong{color:#fff;font-weight:600}

  .grid{display:grid;grid-template-columns:1fr 1.05fr;gap:56px;align-items:start}
  h1{font-size:clamp(2.2rem,4vw,3.2rem);font-weight:800;line-height:1.15;margin-bottom:22px;letter-spacing:-.02em}
  .desc{color:#cbd5e1;font-size:15px;line-height:1.75;margin-bottom:14px}
  .desc.clamp{display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}
  .more{
    display:inline-flex;align-items:center;gap:6px;
    background:none;border:0;color:#3b82f6;font-size:13px;font-weight:600;
    cursor:pointer;margin-bottom:34px;padding:0;
  }
  .more:hover{text-decoration:underline}

  .th{display:flex;align-items:center;gap:10px;font-size:16px;font-weight:700;margin-bottom:18px;color:#f8fafc}
  .th svg{width:18px;height:18px;color:#64748b}
  .badges{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:32px}
  .pill{
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.12);
    color:#e2e8f0;font-size:13px;font-weight:500;padding:9px 14px;border-radius:10px;
    transition:.2s;
  }
  .pill:hover{border-color:#3b82f6;background:rgba(59,130,246,.1)}
  .pill svg{width:15px;height:15px;color:#94a3b8}

  .acts{display:flex;flex-wrap:wrap;gap:12px}
  .btn-demo{
    display:inline-flex;align-items:center;gap:8px;background:#2f5fe3;color:#fff;
    text-decoration:none;font-size:13px;font-weight:700;padding:11px 20px;border-radius:10px;transition:.2s;
  }
  .btn-demo:hover{background:#234cc0;transform:translateY(-2px)}
  .btn-repo{
    display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.07);
    border:1px solid rgba(255,255,255,.14);color:#fff;text-decoration:none;
    font-size:13px;font-weight:700;padding:11px 20px;border-radius:10px;
  }
  .btn-repo:hover{background:rgba(255,255,255,.12)}

  .preview{
    background:#e2f1f8;border-radius:18px;overflow:hidden;
    box-shadow:0 24px 60px rgba(0,0,0,.55);border:1px solid rgba(255,255,255,.15);
  }
  .preview img{width:100%;height:auto;display:block;object-fit:cover}
  @media(max-width:900px){.grid{grid-template-columns:1fr;gap:32px}}
</style>
</head>
<body>
<div class="wrap">
  <div class="top">
    <a href="index.php#portfolio" class="back">&larr; Back</a>
    <div class="crumb">
      <a href="index.php#portfolio"><?= h($labels[$type]) ?></a>
      <span>&rsaquo;</span>
      <strong><?= h($item['title']) ?></strong>
    </div>
  </div>

  <div class="grid">
    <div>
      <h1><?= h($item['title']) ?></h1>
      <p class="desc clamp" id="dDesc"><?= h($item['full_description'] ?: $item['description']) ?></p>
      <button class="more" id="moreBtn">Lihat selengkapnya &#8964;</button>

      <div class="th">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
        <span><?= $type === 'projects' ? 'Technologies Used' : 'Informasi &amp; Kategori' ?></span>
      </div>
      <div class="badges">
        <?php foreach ($tech as $t): ?><span class="pill"><?= $icon . h($t) ?></span><?php endforeach; ?>
      </div>
      <div class="acts">
        <?php if ($item['demo_url']): ?><a href="<?= h($item['demo_url']) ?>" target="_blank" rel="noopener" class="btn-demo">Live Demo &nearr;</a><?php endif; ?>
        <?php if ($item['repo_url']): ?><a href="<?= h($item['repo_url']) ?>" target="_blank" rel="noopener" class="btn-repo">Source Code (GitHub)</a><?php endif; ?>
      </div>
    </div>

    <div class="preview">
      <img src="<?= h($item['image']) ?>" alt="<?= h($item['title']) ?>">
    </div>
  </div>
</div>

<script>
  const descEl = document.getElementById('dDesc');
  const moreBtn = document.getElementById('moreBtn');
  moreBtn.onclick = () => {
    const expanded = !descEl.classList.toggle('clamp');
    moreBtn.innerHTML = expanded ? 'Sembunyikan &#8963;' : 'Lihat selengkapnya &#8964;';
  };
</script>
</body>
</html>
