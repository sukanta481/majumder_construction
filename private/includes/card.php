<article class="card">
  <?php view('photo', ['p' => $p]) ?>
  <div class="card-body">
    <?php view('rera', ['p' => $p]) ?>
    <h3><a href="<?= e(url('projects/' . $p['slug'])) ?>"><?= e($p['name']) ?></a></h3>
    <p class="facts"><span><?= icon('pin') ?><?= e($p['location']) ?></span><?php foreach (building_facts($p) as $f): ?><span><?= e($f) ?></span><?php endforeach ?></p>
    <?php if (!empty($p['price'])): ?><p class="price"><?= e($p['price']) ?></p><?php endif ?>
    <?php view('track', ['p' => $p]) ?>
    <p class="more" aria-hidden="true">View project <?= icon('arrow') ?></p>
  </div>
</article>
