<?php
$uri = uri_string();
$isSaved = $uri === '' && service('request')->getGet('simpan') === '1';
$catalogActive = !$isSaved && ($uri === '' || str_starts_with($uri, 'paket/'));
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#101012">
<title><?= esc($title) ?> · PaketKu</title>
<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/paketku.svg') ?>">
<link rel="preload" as="font" href="<?= base_url('assets/anton.woff2') ?>" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= base_url('assets/site.css?v=2') ?>">
<script src="<?= base_url('assets/site.js?v=2') ?>" defer></script>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<symbol id="bookmark" viewBox="0 0 24 24"><path d="M5 5q0-2 2-2h10q2 0 2 2v16l-7-4-7 4Z"/></symbol>
<symbol id="search" viewBox="0 0 24 24"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></symbol>
<symbol id="arrow" viewBox="0 0 24 24"><path d="M4 12h16m-7-7 7 7-7 7"/></symbol>
<symbol id="diagonal" viewBox="0 0 24 24"><path d="M5 19 19 5M6 5h13v13"/></symbol>
<symbol id="code" viewBox="0 0 24 24"><path d="m7 7-5 5 5 5m10-10 5 5-5 5m-3-14-4 18"/></symbol>

<symbol id="grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></symbol>
<symbol id="list" viewBox="0 0 24 24"><path d="M8 5h13M8 12h13M8 19h13M3 5h.5M3 12h.5M3 19h.5"/></symbol>
<symbol id="star" viewBox="0 0 24 24"><path d="M12 1v22M1 12h22M4 4l16 16M4 20 20 4" stroke-width="3"/></symbol>
<symbol id="close" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></symbol>
</svg>
<header><div class="wrap bar">
<a class="brand" href="<?= site_url() ?>"><img src="<?= base_url('assets/paketku.svg') ?>" width="35" height="35" alt="">PaketKu</a>
<nav aria-label="Menu utama">
<a <?= $catalogActive ? 'aria-current="page"' : '' ?> href="<?= site_url() ?>">Katalog</a>
<a <?= $isSaved ? 'aria-current="page"' : '' ?> href="<?= site_url() ?>?simpan=1"><svg><use href="#bookmark"/></svg>Tersimpan<span id="counter" hidden>0</span></a>
<a <?= $uri === 'panduan' ? 'aria-current="page"' : '' ?> href="<?= site_url('panduan') ?>"><svg><use href="#code"/></svg>Panduan API</a>
</nav>
<form class="search" action="<?= site_url() ?>" role="search">
<?php if ($isSaved): ?><input type="hidden" name="simpan" value="1"><?php endif ?>
<?php if (!empty($slug)): ?><input type="hidden" name="kategori" value="<?= esc($slug) ?>"><?php endif ?>
<button aria-label="Cari"><svg><use href="#search"/></svg></button>
<input type="search" name="q" value="<?= esc($query ?? '') ?>" placeholder="Cari paket..." aria-label="Cari paket" maxlength="100">
<kbd>/</kbd>
</form>
</div></header>
<main><?= $this->renderSection('main') ?></main>
<footer class="wrap line"><a href="<?= site_url() ?>" class="brand"><img src="<?= base_url('assets/paketku.svg') ?>" width="23" height="23" alt="">PaketKu</a>
<span><?= env('PAKET_DEMO') ? 'Simulasi lokal · Harga contoh' : 'Harga dari API Toko Sembako' ?></span><a href="<?= site_url('admin') ?>">Admin</a></footer>
</body>
</html>
