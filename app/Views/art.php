<?php
$photos = [
    'Anak Kos Seminggu' => 'kos', 'Dapur Keluarga' => 'dapur',
    'Kedai Kopi Susu' => 'kopi', 'Berbagi Sembako' => 'sembako',
    'Gerobak Gorengan' => 'gorengan', 'Teman Begadang' => 'begadang',
    'Akhir Pekan Manis' => 'kue', 'Dapur Umum' => 'umum',
    'Sarapan Praktis' => 'sarapan', 'Warung Mi' => 'mi',
    'Bingkisan Warga' => 'bingkisan', 'Bekal Sekolah' => 'bekal',
];
$defaults = ['keluarga'=>'dapur', 'donasi'=>'sembako', 'umkm'=>'kopi', 'mahasiswa'=>'kos'];
$photo = $photos[$p['name']] ?? $defaults[$p['category_slug']] ?? 'dapur';
if ($wide && in_array($photo, ['kos', 'kopi', 'begadang'], true)) {
    $photo .= '-lebar';
}
?>
<img class="photo <?= $photo ?>" src="<?= base_url('assets/photos/' . $photo . '.webp') ?>"
    alt="" decoding="async" <?= $priority ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
