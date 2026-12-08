<?php
require_once __DIR__ . '/db.php';
try {
    $DATA = site_data();
} catch (Throwable $e) {
    http_response_code(500);
    ?><!doctype html><meta charset="utf-8"><title>Database belum siap</title>
<body style="font-family:system-ui;max-width:640px;margin:60px auto;line-height:1.6">
<h2>Database belum siap</h2>
<p>Website tidak bisa terhubung ke MySQL di <b>localhost</b>.</p>
<ol><li>Nyalakan Apache &amp; MySQL (XAMPP / Laragon).</li>
<li>Cek isi <code>config.php</code> (user &amp; password).</li>
<li>Buka <a href="install.php">install.php</a> sekali untuk membuat database.</li></ol>
<p style="color:#888;font-size:13px">Detail: <?= h($e->getMessage()) ?></p>
<?php
    exit;
}
$JSON = json_encode($DATA, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Ridho Praja Al-Malik | Portofolio</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav id="nav">
  <div class="mascot hero" id="ms"><i id="mf"><u class="ey"></u><u class="ey"></u></i><b></b></div>
  <a href="#home" class="on">Home</a>
  <a href="#about">About</a>
  <a href="#portfolio">Portfolio</a>
  <a href="#contact">Contact</a>
</nav>

<section id="home">
  <div class="stick">
    <img class="hero-img" id="hb" src="assets/hero-bg.jpg" alt="Ridho Praja Al-Malik">
    <div class="hero-t" id="ht">WELCOME TO RIDHO<br>PORTOFOLIO</div>
    <img class="hero-img" id="hp" src="assets/hero-person.webp" alt="">
    <img class="hero-img" id="htr" src="assets/hero-trees.webp" alt="">
    <div class="hov" id="hov"></div>
  </div>
</section>

<section id="about" class="dark">
  <h2 class="big rv">About Me</h2>
  <div class="intro rv">
    <div>
      <h3>Hi, I'm <span style="display:inline">&nbsp;</span><span style="color:#fff">Ridho Praja Al-Malik</span></h3>
    </div>
    <div class="portrait">
      <img src="assets/portrait.jpg" alt="Ridho Praja Al-Malik">
    </div>
    <div>
      <p>Sebagai siswa SMKN 11 Bandung jurusan Rekayasa Perangkat Lunak, Aku berfokus pada pengembangan perangkat lunak dan manajemen basis data yang tidak hanya fungsional, tetapi juga terstruktur menuju karier sebagai Database Administrator.</p>
      <a class="btn" href="#portfolio">&lt;&gt; View Projects</a>
    </div>
  </div>

  <div class="tl-wrap">
    <div class="tl rv">
      <h4>Education</h4>
      <div class="it">
        <div class="it-head">
          <img class="tl-logo" src="assets/logo-smkn11.jpg" alt="Logo SMKN 11 Bandung">
          <div class="it-body">
            <div class="row"><span>SMKN 11 Bandung</span><em>2024 – Present</em></div>
            <h5>Rekayasa Perangkat Lunak</h5>
            <small>Vocational High School<u>RPL</u></small>
          </div>
        </div>
      </div>
      <div class="it">
        <div class="it-head">
          <img class="tl-logo" src="assets/logo-smpn23.jpg" alt="Logo SMPN 23 Bandung">
          <div class="it-body">
            <div class="row"><span>SMPN 23 Bandung</span><em>2021 – 2024</em></div>
            <h5>Sekolah Menengah Pertama</h5>
            <small>Bandung, Jawa Barat<u>SMP</u></small>
          </div>
        </div>
      </div>
      <div class="it">
        <div class="it-head">
          <img class="tl-logo" src="assets/logo-sdn056.jpg" alt="Logo SDN 056 Garuda Dadali">
          <div class="it-body">
            <div class="row"><span>SDN 056 Garuda Dadali</span><em>2015 – 2021</em></div>
            <h5>Sekolah Dasar</h5>
            <small>Bandung, Jawa Barat<u>SD</u></small>
          </div>
        </div>
      </div>
    </div>

    <div class="tl rv">
      <h4>Experience</h4>
      <div class="exp-scroll" id="expScroll">
        <div class="it act">
          <div class="it-head">
            <img class="tl-logo" src="assets/logo-esspesia.jpg" alt="Logo Esspesia">
            <div class="it-body">
              <div class="row"><span>Esspesia Web Development</span><em>2026</em></div>
              <h5>Frontend &amp; UI Designer</h5>
              <small>SMKN 11 Bandung<u>Project</u></small>
            </div>
          </div>
        </div>
        <div class="it">
          <div class="it-head">
            <img class="tl-logo" src="assets/logo-dblab.jpg" alt="Logo Database Lab">
            <div class="it-body">
              <div class="row"><span>Sistem e-Perpustakaan SMKN 11</span><em>2026</em></div>
              <h5>PHP PDO &amp; Relational MySQL Developer</h5>
              <small>CRUD &amp; Search Engine<u>Database Lab</u></small>
            </div>
          </div>
        </div>
        <div class="it">
          <div class="it-head">
            <img class="tl-logo" src="assets/logo-gunung.jpg" alt="Logo Gunung">
            <div class="it-body">
              <div class="row"><span>Pendakian Gunung &amp; Eksplorasi Alam</span><em>2026</em></div>
              <h5>Solo Haiker &amp; Trail Navigator</h5>
              <small>Puncak Mega • Malabar • Artapela</small>
            </div>
          </div>
        </div>
        <div class="it">
          <div class="it-head">
            <img class="tl-logo" src="assets/logo-aafi.jpg" alt="Logo Liga AAFI">
            <div class="it-body">
              <div class="row"><span>Liga AAFI Bandung 1</span><em>2025</em></div>
              <h5>Kompetisi Futsal Pelajar</h5>
              <small>Bandung<u>Futsal</u></small>
            </div>
          </div>
        </div>
        <div class="it">
          <div class="it-head">
            <img class="tl-logo" src="assets/logo-nextgen.jpg" alt="Logo Liga Alezeea & NextGen">
            <div class="it-body">
              <div class="row"><span>Liga Alezeea &amp; Liga NextGen</span><em>2025</em></div>
              <h5>Tim Futsal Kompetitif</h5>
              <small>Bandung<u>Competition</u></small>
            </div>
          </div>
        </div>
      </div>
    </div>  </div>

  <div class="folders rv">
<?php
$folderDefs = [['projects','Projects'],['certificates','Certificates'],['skills','Skills']];
foreach ($folderDefs as $fi => [$key, $label]):
    $imgs = array_values(array_filter(array_column($DATA[$key], 'image')));
    $cnt  = count($DATA[$key]);
?>
    <div class="folder" data-t="<?= $fi ?>">
      <div class="bk"></div>
      <?php for ($k = 0; $k < 3; $k++): ?>
        <div class="pp"><?php if ($imgs): $src = $imgs[$k % count($imgs)]; ?><img src="<?= h($src) ?>" alt="<?= h($label) ?>" loading="lazy" draggable="false"><?php endif; ?></div>
      <?php endfor; ?>
      <div class="fr"><div><b><?= $cnt ?></b><span><?= h($label) ?></span></div><i>ooo</i></div>
    </div>
<?php endforeach; ?>
  </div>
</section>

<section id="portfolio">
  <div class="ptw" id="ptw">
    <div class="stick">
      <span id="pw">PORTOFOLIO</span>
      <div class="pfill" id="pfill"></div>
    </div>
  </div>

  <div id="pf" class="light">
    <div id="bub"></div>
    <h2 class="rv">Portofolio</h2>

    <!-- TAB PROJECTS, CERTIFICATES, AWARDS PERSIS FOTO KE-1 -->
    <div class="tabs rv" id="tabs">
      <button class="on">
        <span class="tico">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="8 7 3 12 8 17"></polyline><polyline points="16 7 21 12 16 17"></polyline></svg>
        </span>
        Projects
      </button>
      <button>
        <span class="tico">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"></circle><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path></svg>
        </span>
        Certificates
      </button>
      <button>
        <span class="tico">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
        </span>
        Skills
      </button>
    </div>

    <div class="car">
      <button class="ar l" id="pl">‹</button>
      <div class="trk" id="trk"></div>
      <button class="ar r" id="pr">›</button>
    </div>
  </div>
</section>

<!-- KUMPULAN FOTO STICKY ZOOM & PINDAH HALAMAN PERSIS VIDEO -->
<section id="gal">
  <div class="stick" id="gs"></div>
</section>

<section id="contact" class="light">
  <h2 class="rv">Hubungi Saya</h2>
  <div class="cg">
    <div>
      <div class="box rv">
        <h3>Hubungi</h3>
        <p>Ada yang mau didiskusikan? Langsung kirim pesan aja ya..!</p>
        <input class="f" id="mn" placeholder="👤  Nama Anda">
        <input class="f" id="me" placeholder="✉  Email Anda">
        <textarea class="f" id="mm" rows="5" placeholder="💬  Pesan Anda"></textarea>
        <button class="btn" id="msend">➤ Kirim Pesan</button>
      </div>

      <div class="box find rv">
        <h3 style="color:#111;font-size:17px">Find Me</h3>
        <a href="www.linkedin.com/in/ridho-praja-almalik" target="_blank" rel="noopener"><span class="ic" style="background:#0a66c2"><svg viewBox="0 0 24 24" fill="#fff"><rect x="3" y="9" width="4" height="12" rx=".6"/><circle cx="5" cy="4.6" r="2.4"/><path d="M10 9h3.8v1.7c.6-1.1 2-2 3.9-2 3.6 0 4.3 2.4 4.3 5.4V21h-4v-6c0-1.4 0-3.2-2-3.2s-2.2 1.5-2.2 3.1V21H10z"/></svg></span><div>Let's Connect<small>Ridho Praja Al-Malik</small></div></a>
        <a href="https://www.instagram.com/idho.a.m/?__pwa=1#" target="_blank" rel="noopener"><span class="ic" style="background:linear-gradient(45deg,#fd5,#e1306c,#515bd4)"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1.1" fill="#fff" stroke="none"/></svg></span><div>Instagram<small>@idho.a.m</small></div></a>
        <a href="https://github.com/ridhomalik72" target="_blank" rel="noopener"><span class="ic" style="background:#111"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"/></svg></span><div>GitHub<small>@ridhomalik72</small></div></a>
        <a href="https://www.tiktok.com/@bukannidhoo?is_from_webapp=1&sender_device=pc" target="_blank" rel="noopener"><span class="ic" style="background:#111"><svg viewBox="0 0 24 24" fill="#fff"><path d="M19.6 6.7a4.8 4.8 0 0 1-3.8-4.2V2h-3.4v13.4a2.9 2.9 0 1 1-2-2.8V9.2a6.3 6.3 0 1 0 5.4 6.2V9a8.2 8.2 0 0 0 4.8 1.5V7.1a4.8 4.8 0 0 1-1-.4z"/></svg></span><div>TikTok<small>@bukanidho</small></div></a>
        <div class="me" style="background:url('assets/gal-5.svg') center/cover"></div>
      </div>
    </div>

    <div>
      <div class="box rv">
        <div class="hd">💬 Tulis Komentar</div>
        <label>Nama</label>
        <input class="f" id="cn" placeholder="Masukkan nama kamu">
        <label>Komentar</label>
        <textarea class="f" id="cc" rows="3" placeholder="Tulis komentar kamu di sini..."></textarea>
        <label>Foto Profil <span style="font-weight:400">(opsional)</span></label>
        <label class="f" style="text-align:center;cursor:pointer" id="flbl">🖼 Choose Profile Photo<input type="file" id="ca" accept="image/*" hidden></label>
        <small style="display:block;text-align:center;font-size:10px;margin-bottom:10px">Max file size: 5MB</small>
        <button class="btn" id="cs">➤ Kirim Komentar</button>
      </div>

      <div class="box rv">
        <div class="hd">💬 Komentar <b id="cnt">(<?= (int)$DATA['commentTotal'] ?>)</b></div>
        <div id="cl"></div>
      </div>
    </div>
  </div>
</section>

<footer class="light">© 2026 <b>Ridho Praja Al-Malik™</b>. All Rights Reserved.</footer>

<div id="toast"></div>

<script>window.SITE_DATA = <?= $JSON ?>;</script>
<script src="script.js"></script>
</body>
</html>
