<?php
$what = [
    'Site cleared and the base goes in.',
    'Columns, beams and slabs go up.',
    'Walls close in, with window openings.',
    'Plaster, windows, paint and railings.',
    'Final checks, then you get the keys.',
];
?>
<section class="steps" id="progress"><div class="wrap">
  <div class="head"><h2>Five stages, from base to keys</h2><p>Every project moves through the same five stages. Its drawing changes as the work moves ahead.</p></div>
  <ol><?php foreach (STAGES as $i => $s): ?><li><img src="<?= e(art(['stage' => $i + 1])) ?>" width="1200" height="800" loading="lazy" alt="Drawing of the <?= e(strtolower($s)) ?> stage"><h3><span><?= $i + 1 ?></span><?= e($s) ?></h3><p><?= e($what[$i]) ?></p></li><?php endforeach ?></ol>
</div></section>
