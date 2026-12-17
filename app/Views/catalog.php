<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<?php
$saved = service('request')->getGet('simpan') === '1';
$featured = [];
if (!$saved && $query === '' && $slug === '') {
    $byName = array_column($packages, null, 'name');
    foreach (['Anak Kos Seminggu', 'Kedai Kopi Susu', 'Teman Begadang'] as $name) {
        if (isset($byName[$name])) {
            $featured[] = $byName[$name];
        }
    }
}
?>
<?php if ($featured): ?>
<section class="feature" aria-label="Paket pilihan" aria-roledescription="karusel">
<div aria-live="polite">
<?php foreach ($featured as $index => $p): ?>
<div class="slide" <?= $index ? 'hidden' : '' ?>>
<?= view('art', ['p'=>$p, 'wide'=>true, 'priority'=>$index===0]) ?>
<div class="wrap story">
<span class="kicker"><svg><use href="#star"/></svg>Paket pilihan</span>
<h1><?= esc(substr($p['name'], 0, strrpos($p['name'], ' '))) ?><br><em><?= esc(trim(strrchr($p['name'], ' '))) ?></em></h1>
<p><?= esc($p['description']) ?></p>
<div class="actions">
<a class="primary" href="<?= site_url('paket/' . $p['id']) ?>">Lihat paket <svg><use href="#arrow"/></svg></a>
<button class="mark" data-save="<?= $p['id'] ?>" aria-label="Simpan <?= esc($p['name']) ?>"><svg><use href="#bookmark"/></svg></button>
</div>
</div>
</div>
<?php endforeach ?>
</div>
<?php if (count($featured)>1): ?>
<div class="wrap controls" hidden>
<div class="ticks" aria-hidden="true"><b id="current">01</b><i></i>0<?= count($featured) ?></div>
<button data-step="-1" aria-label="Paket sebelumnya"><svg class="reverse"><use href="#arrow"/></svg></button>
<button data-step="1" aria-label="Paket berikutnya"><svg><use href="#arrow"/></svg></button>
</div>
<?php endif ?>
</section>
<?php endif ?>
<section class="wrap collection" data-saved="<?= (int) $saved ?>">
<div class="line heading">
<<?= $featured ? 'h2' : 'h1' ?>><?= $saved ? 'Paket tersimpan' : 'Jelajahi paket' ?></<?= $featured ? 'h2' : 'h1' ?>>
<div class="modes" hidden>
<button type="button" data-mode="grid" aria-label="Tampilan kisi" aria-pressed="true"><svg><use href="#grid"/></svg></button>
<button type="button" data-mode="list" aria-label="Tampilan daftar" aria-pressed="false"><svg><use href="#list"/></svg></button>
</div>
</div>
<div class="filters">
<?php foreach (array_merge([['name'=>'Semua paket','slug'=>'']], $categories) as $c):
    $params = array_filter(['kategori'=>$c['slug'], 'q'=>$query, 'simpan'=>$saved ? '1' : ''], static fn ($v)=>$v!==''); ?>
<a <?= $slug === $c['slug'] ? 'aria-current="true"' : '' ?> href="<?= site_url() . ($params ? '?' . esc(http_build_query($params)) : '') ?>"><?= esc($c['name']) ?></a>
<?php endforeach ?>
<?php if ($query !== ''): ?><a class="reset" href="<?= site_url() . ($saved ? '?simpan=1' : '') ?>">Hapus pencarian <svg><use href="#close"/></svg></a><?php endif ?>
</div>
<div id="packages">
<?php foreach ($packages as $p): ?>
<article data-card="<?= $p['id'] ?>">
<a class="item" href="<?= site_url('paket/' . $p['id']) ?>">
<div class="cover"><?= view('art', ['p'=>$p, 'wide'=>false, 'priority'=>false]) ?></div>
<div class="caption">
<div class="meta"><span><?= esc($p['category']) ?></span><i></i><?= count($p['items']) ?> jenis barang</div>
<div class="line"><h3><?= esc($p['name']) ?></h3><svg><use href="#diagonal"/></svg></div>
<p><?= esc($p['description']) ?></p>
</div>
</a>
<button class="mark" data-save="<?= $p['id'] ?>" aria-label="Simpan <?= esc($p['name']) ?>"><svg><use href="#bookmark"/></svg></button>
</article>
<?php endforeach ?>
</div>
<p id="empty" <?= $packages ? 'hidden' : '' ?>><?= $saved ? 'Belum ada paket tersimpan yang cocok.' : 'Paket tidak ditemukan.' ?> <a href="<?= site_url() ?>">Lihat semua paket</a></p>
</section>
<?= $this->endSection() ?>
