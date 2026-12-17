<?= $this->extend('layout') ?>
<?= $this->section('main') ?>
<section class="narrow">
<span class="kicker">Admin PaketKu</span>
<div class="line"><h1>Kelola paket</h1>
<?php if ($active): ?><form method="post" action="<?= site_url('admin/logout') ?>"><?= csrf_field() ?><button>Keluar</button></form><?php endif ?>
</div>
<p role="status"><?= esc(session('error') ?? session('notice') ?? '') ?></p>
<?php if (!$active): ?>
<form class="editor" action="<?= site_url('admin/login') ?>" method="post">
<?= csrf_field() ?>
<label>Sandi admin<input type="password" name="password" autocomplete="current-password" required></label>
<button class="primary">Masuk</button>
</form>
<?php else: ?>
<form class="editor" action="<?= site_url('admin/simpan') ?>" method="post">
<?= csrf_field() ?>
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
<label>Nama paket<input name="name" maxlength="100" value="<?= old('name', esc($edit['name'] ?? '')) ?>" required></label>
<label>Kategori<select name="category_id">
<?php foreach ($categories as $c): ?>
<option value="<?= $c['id'] ?>" <?= old('category_id', $edit['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
<?php endforeach ?>
</select></label>
<label>Deskripsi<textarea name="description" maxlength="500" required><?= old('description', esc($edit['description'] ?? '')) ?></textarea></label>
<label>Isi paket · Satu barang per baris, pisahkan jumlah dengan |
<textarea name="items" rows="6" placeholder="Beras | 2&#10;Minyak Goreng | 1" required><?= old('items', esc(implode(PHP_EOL, array_map(static fn ($i) => $i['name'].' | '.$i['quantity'], $edit['items'] ?? [])))) ?></textarea></label>
<button class="primary"><?= $edit ? 'Simpan perubahan' : 'Tambah paket' ?></button>
<?php if ($edit): ?><a href="<?= site_url('admin') ?>">Batal</a><?php endif ?>
</form>
<?php foreach ($packages as $p): ?>
<div class="line doc"><a href="<?= site_url('admin/edit/' . $p['id']) ?>">Edit · <?= esc($p['name']) ?></a>
<form method="post" action="<?= site_url('admin/hapus/' . $p['id']) ?>" onsubmit="return confirm('Hapus paket ini?')"><?= csrf_field() ?><button>Hapus</button></form></div>
<?php endforeach ?>
<?php endif ?>
</section>
<?= $this->endSection() ?>
