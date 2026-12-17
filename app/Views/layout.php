<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($title) ?> · PaketKu</title>
<link rel="stylesheet" href="<?= base_url('assets/site.css') ?>">
<script src="<?= base_url('assets/site.js') ?>" defer></script>
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<symbol id="bag" viewBox="0 0 24 24"><path d="M4 8h16l1 13H3L4 8Z M8 10V7a4 4 0 0 1 8 0v3 M9 14q3 4 6 0"/></symbol>
<symbol id="bookmark" viewBox="0 0 24 24"><path d="M6 4q0-1 1-1h10q1 0 1 1v17l-6-4-6 4Z"/></symbol>
<symbol id="search" viewBox="0 0 24 24"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></symbol>
<symbol id="arrow" viewBox="0 0 24 24"><path d="M4 12h16m-7-7 7 7-7 7"/></symbol>
</svg>
<header><div class="wrap line">
<a class="brand" href="<?= site_url() ?>"><span><svg><use href="#bag"/></svg></span>PaketKu</a>
<nav><a href="<?= site_url() ?>">Katalog</a><a href="<?= site_url('panduan') ?>">Panduan API</a></nav>
<a class="saved" href="<?= site_url() ?>?simpan=1"><svg><use href="#bookmark"/></svg>Tersimpan <span id="counter">0</span></a>
</div></header>
<main class="wrap"><?= $this->renderSection('main') ?></main>
<footer class="wrap line"><b>PaketKu</b><span><?= env('PAKET_DEMO') ? 'Simulasi lokal · Harga contoh' : 'Sumber harga · API Toko Sembako' ?></span><a href="<?= site_url('admin') ?>">Admin</a></footer>
</body>
</html>
