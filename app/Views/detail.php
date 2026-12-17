<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<a class="back" href="<?= site_url() ?>#pilihan">← Kembali ke katalog</a>
<div class="detail">
<section class="panel">
<?= view('art', ['p'=>$package]) ?>
<div class="copy">
<div class="meta"><?= esc($package['category']) ?> · <?= count($package['items']) ?> jenis barang</div>
<h2><?= esc($package['name']) ?></h2><p><?= esc($package['description']) ?></p>
<button class="saved" data-save="<?= $package['id'] ?>"><svg><use href="#bookmark"/></svg><span>Simpan paket</span></button>
</div>
</section>
<section id="estimate" data-url="<?= site_url('api/paket/' . $package['id'] . '/estimasi') ?>">
<h2>Isi paket</h2>
<p>Jumlah dihitung per kemasan. Pilihan awal memakai harga kemasan terendah. Periksa ukurannya sebelum belanja.</p>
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
<?= $this->endSection() ?>
