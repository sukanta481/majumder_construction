<figure class="pic"><?php if (!empty($p['images'][0]['file'])): $img = $p['images'][0]; ?>
<img src="<?= e(asset('img/projects/' . $img['file'])) ?>" alt="<?= e($img['alt']) ?>" width="1200" height="800" <?= !empty($eager) ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
<?php if (!empty($img['render'])): ?><figcaption>Artist's impression, not the actual building</figcaption><?php endif ?>
<?php else: ?>
<img src="<?= e(project_art($p)) ?>" alt="Drawing of a building with <?= (int) $p['stage'] ?> of 5 stages complete" width="1200" height="800" <?= !empty($eager) ? '' : 'loading="lazy"' ?>>
<figcaption>Illustration, not the actual building</figcaption>
<?php endif ?>
<p class="tags"><span class="tag <?= e($p['status']) ?>"><?= e(STATUSES[$p['status']]) ?></span><?php if (!empty($p['sold_out'])): ?><span class="tag sold">Sold out</span><?php endif ?><?php if (!empty($p['sample'])): ?><span class="tag sample">Sample</span><?php endif ?></p>
</figure>
