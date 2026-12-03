<?php
require_once __DIR__ . "/../private/lib/app.php";

$p = find_project((string) ($_GET['slug'] ?? ''));
if (!$p) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
view('header', ['title' => $p['name'] . ': Majumder Construction', 'description' => $p['summary']]);
?>
<div class="wrap project">
  <p class="crumb"><a href="<?= e(url('projects')) ?>">Projects</a> / <?= e($p['name']) ?></p>
  <div class="project-head">
    <div><h1><?= e($p['name']) ?></h1><p class="facts"><span><?= icon('pin') ?><?= e($p['location']) ?></span><span><?= icon('date') ?>Possession: <?= e($p['possession']) ?></span></p></div>
    <?php view('rera', ['p' => $p]) ?>
  </div>
  <div class="project-main">
    <?php view('photo', ['p' => $p, 'eager' => true]) ?>
    <aside><h2>Building progress</h2><?php view('track', ['p' => $p]) ?>
    <a class="btn" href="#contact">Plan a site visit</a><a class="btn dark" href="tel:<?= e(site()['phone']) ?>"><?= icon('phone') ?>Call us</a></aside>
  </div>
</div>
<section class="info"><div class="wrap two">
  <div><h2>About the project</h2><p><?= e($p['summary']) ?></p>
  <?php if (!empty($p['price'])): ?><p>Price: <?= e($p['price']) ?></p><?php endif ?>
  <?php if (!empty($p['map_url'])): ?><p><a href="<?= e($p['map_url']) ?>">Open in Google Maps</a></p><?php endif ?></div>
  <?php if (!empty($p['units'])): ?><div><h2>Flat sizes</h2><table><thead><tr><th scope="col">Type</th><th scope="col">Size</th></tr></thead><tbody>
  <?php foreach ($p['units'] as $u): ?><tr><td><?= e($u['type']) ?></td><td><?= e(number_format($u['size_sqft'])) ?> sq ft</td></tr><?php endforeach ?></tbody></table></div><?php endif ?>
  <?php if (!empty($p['amenities'])): ?><div><h2>Amenities</h2><ul class="plain"><?php foreach ($p['amenities'] as $a): ?><li><?= e($a) ?></li><?php endforeach ?></ul></div><?php endif ?>
</div></section>
<?php foreach (['floor_plans' => 'Floor plans', 'progress_photos' => 'Site photos'] as $key => $label): if (empty($p[$key])) continue; ?>
<section><div class="wrap"><h2><?= $label ?></h2><div class="cards"><?php foreach ($p[$key] as $img): ?><figure><img class="photo" loading="lazy" width="1200" height="800" src="<?= e(url('assets/img/projects/' . $img['file'])) ?>" alt="<?= e($img['alt']) ?>"><?php if (!empty($img['date'])): ?><figcaption><?= e(show_date($img['date'])) ?></figcaption><?php endif ?></figure><?php endforeach ?></div></div></section>
<?php endforeach;
view('contact', ['subject' => 'Enquiry: ' . $p['name'], 'project' => $p['slug']]);
view('footer');
