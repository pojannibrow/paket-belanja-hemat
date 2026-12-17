<?php
$sprites = ['beras'=>0, 'minyak'=>1, 'telur'=>2, 'bawang merah'=>3, 'tomat'=>4, 'bawang putih'=>5,
    'cabai'=>6, 'wortel'=>7, 'gula'=>8, 'garam'=>8, 'tepung'=>9, 'susu'=>13, 'mie'=>18,
    'kecap'=>23, 'kopi'=>24, 'teh'=>25, 'air mineral'=>26];
?>
<div class="art <?= esc($p['category_slug']) ?>" aria-hidden="true">
<?php foreach (array_slice($p['items'], 0, 3) as $item):
    $n = 15;
    foreach ($sprites as $word => $index) {
        if (str_starts_with(mb_strtolower($item['name']), $word)) {
            $n = $index;
            break;
        }
    } ?>
<i class="<?= $n >= 16 ? 'pantry' : '' ?>" style="--x:<?= $n % 4 ?>;--y:<?= intdiv($n % 16, 4) ?>"></i>
<?php endforeach ?>
</div>
