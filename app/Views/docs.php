<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<section class="narrow">
<span class="kicker">Integrasi aplikasi</span><h1>API PaketKu</h1>
<p>Gunakan GET dari server aplikasi kamu. Semua endpoint ini hanya untuk membaca data dan mengembalikan JSON. Token toko disimpan di server PaketKu.</p>
<?php if (env('PAKET_DEMO')): ?><strong class="demo">Mode simulasi · Harga contoh</strong><?php endif ?>
<?php foreach ([
'api/kategori'=>'Daftar kategori dan slug untuk filter.',
'api/paket'=>'Semua paket beserta isi dan jumlah kemasan.',
'api/paket?kategori=mahasiswa'=>'Filter kategori. Gunakan q untuk mencari nama atau deskripsi.',
'api/paket/1'=>'Komposisi satu paket tanpa meminta harga toko.',
'api/paket/1/estimasi'=>'Semua pilihan produk, subtotal, dan estimasi total dalam rupiah.',
] as $path=>$text): ?>
<div class="doc"><a class="endpoint" href="<?= site_url($path) ?>"><b>GET</b><code><?= esc(site_url($path)) ?></code><svg><use href="#diagonal"/></svg></a><p><?= esc($text) ?></p></div>
<?php endforeach ?>
<h3>Membaca hasil estimasi</h3>
<p>Gunakan <code>data.items[].products</code> untuk pilihan kemasan. Subtotal tiap baris memakai produk pertama, diurutkan dari harga terendah. Jika <code>missing</code> lebih dari nol, <code>total</code> bernilai null dan <code>subtotal</code> hanya menghitung barang yang ditemukan.</p>
<p>HTTP 404 berarti paket tidak ditemukan. HTTP 503 berarti harga belum tersedia. Isi paket tetap ada di <code>data</code>.</p>
</section>
<?= $this->endSection() ?>
