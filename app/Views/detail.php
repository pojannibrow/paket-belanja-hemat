<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<div class="wrap">
<a class="back" href="<?= site_url() ?>"><svg class="reverse"><use href="#arrow"/></svg>Kembali ke katalog</a>
<div class="detail">
<section class="panel">
<div class="cover"><?= view('art', ['p'=>$package, 'wide'=>true, 'priority'=>true]) ?></div>
<div class="copy">
<div class="meta"><span><?= esc($package['category']) ?></span><i></i><?= count($package['items']) ?> jenis barang</div>
<h1><?= esc($package['name']) ?></h1>
<p><?= esc($package['description']) ?></p>
<button class="saved" data-save="<?= $package['id'] ?>"><svg><use href="#bookmark"/></svg><span>Simpan paket</span></button>
</div>
</section>
<section id="estimate" data-url="<?= site_url('api/paket/' . $package['id'] . '/estimasi') ?>">
<h2>Isi paket</h2>
<p>Pilih kemasan dan atur jumlahnya. Harga awal memakai kemasan termurah untuk tiap barang.</p>
<?php if (env('PAKET_DEMO')): ?><strong class="demo">Simulasi lokal · Harga contoh</strong><?php endif ?>
<?php foreach ($package['items'] as $i => $item): ?>
<div class="row">
<label for="item<?= $i ?>"><?= esc($item['name']) ?></label>
<div class="stepper"><button aria-label="Kurangi <?= esc($item['name']) ?>">−</button><b data-original="<?= $item['quantity'] ?>"><?= $item['quantity'] ?></b><button aria-label="Tambah <?= esc($item['name']) ?>">+</button></div>
<select id="item<?= $i ?>" disabled><option>Harga belum tersedia</option></select><strong>—</strong>
</div>
<?php endforeach ?>
<div class="line sum" aria-live="polite"><b>Estimasi total</b><strong>—</strong></div>
<p id="status" role="status">Mengambil harga dari toko…</p>
<button id="retry" hidden>Coba lagi</button>
<noscript>Aktifkan JavaScript untuk melihat estimasi.</noscript>
</section>
</div>
</div>
<?= $this->endSection() ?>
