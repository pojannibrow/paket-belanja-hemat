<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<?php $saved = service('request')->getGet('simpan') === '1'; ?>
<?php if (!$saved): ?>
<section class="hero">
<div><span class="kicker">Paket belanja hemat</span>
<h1>Belanja pas,<br>kantong <em>lega.</em></h1>
<p>Pilih paket, sesuaikan isi keranjang, dan cek estimasi biaya sebelum belanja.</p>
</div>
<img src="<?= base_url('assets/keranjang.webp') ?>" alt="" fetchpriority="high">
</section>
<?php endif ?>
<section id="pilihan" data-saved="<?= (int) $saved ?>">
<div class="heading line"><h2><?= $saved ? 'Paket tersimpan' : 'Jelajahi paket' ?></h2>
<form class="search" action="<?= site_url() ?>#pilihan">
<?php if ($saved): ?><input type="hidden" name="simpan" value="1"><?php endif ?>
<?php if ($slug): ?><input type="hidden" name="kategori" value="<?= esc($slug) ?>"><?php endif ?>
<button aria-label="Cari"><svg><use href="#search"/></svg></button>
<input type="search" name="q" value="<?= esc($query) ?>" placeholder="Cari paket..." aria-label="Cari paket">
</form></div>
<div class="chips">
<?php foreach (array_merge([['name'=>'Semua paket','slug'=>'']], $categories) as $c):
    $params = array_filter(['kategori'=>$c['slug'], 'q'=>$query, 'simpan'=>$saved ? '1' : '']); ?>
<a class="<?= $slug === $c['slug'] ? 'chosen' : '' ?>" href="<?= site_url() . '?' . esc(http_build_query($params)) ?>#pilihan"><?= esc($c['name']) ?></a>
<?php endforeach ?>
</div>
<div class="grid">
<?php foreach ($packages as $p): ?>
<article data-card="<?= $p['id'] ?>">
<a href="<?= site_url('paket/' . $p['id']) ?>">
<?= view('art', ['p'=>$p]) ?>
<div class="copy">
<div class="meta"><?= esc($p['category']) ?> <span>·</span> <?= count($p['items']) ?> jenis barang</div>
<h3><?= esc($p['name']) ?></h3>
<p><?= esc($p['description']) ?></p>
<div class="line more">Lihat paket <svg><use href="#arrow"/></svg></div>
</div></a>
<button class="mark" data-save="<?= $p['id'] ?>" aria-label="Simpan <?= esc($p['name']) ?>"><svg><use href="#bookmark"/></svg></button>
</article>
<?php endforeach ?>
</div>
<p id="empty" <?= $packages ? 'hidden' : '' ?>><?= $saved ? 'Belum ada paket tersimpan yang cocok.' : 'Paket tidak ditemukan.' ?> <a href="<?= site_url() ?>">Lihat semua paket</a></p>
</section>
<?= $this->endSection() ?>
