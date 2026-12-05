<?php
require_once __DIR__ . '/../private/lib/app.php';

header('Vary: Accept');
header('Link: <' . url('llms.txt') . '>; rel="alternate"; type="text/plain"');
if (stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'text/markdown') !== false) {
    $markdown = true;
    require __DIR__ . '/llms.php';
    exit;
}

$list = projects();
usort($list, fn($a, $b) => ($b['status'] === 'ongoing') <=> ($a['status'] === 'ongoing'));

// Hero figures come from the real projects, never from samples.
$done = array_values(array_filter($list, fn($p) => $p['status'] === 'completed' && empty($p['sample'])));
$flats = array_sum(array_map(fn($p) => (int) ($p['flats'] ?? 0), $done));
$all_sold = $done && count(array_filter($done, fn($p) => !empty($p['sold_out']))) === count($done);
view('header', [
    'title' => 'Majumder Construction: promoter and builder since 2017',
    'description' => 'Majumder Construction is a real estate promoter and builder in Kolkata, led by Bappa Majumder since 2017. See each project and the building stage it has reached.',
]);
?>
<section class="hero">
  <picture>
  <source media="(max-width:1023px)" srcset="<?= e(asset('img/brand/hero-m-720.webp')) ?> 720w, <?= e(asset('img/brand/hero-m.webp')) ?> 972w" sizes="100vw" width="972" height="960">
  <img src="<?= e(asset('img/brand/hero.webp')) ?>" srcset="<?= e(asset('img/brand/hero-900.webp')) ?> 900w, <?= e(asset('img/brand/hero.webp')) ?> 1800w" sizes="100vw" width="1800" height="960" alt="Four completed buildings by Majumder Construction: Swarno, Alpona and Arpita Apartments 1 and 2" fetchpriority="high">
  </picture>
  <div class="wrap"><div class="hero-text">
    <p class="eyebrow">Promoter and builder since <?= e(site()['since']) ?></p>
    <?php if ($done): ?><h1>Homes we have built across <?= e(site()['area']) ?></h1>
    <p class="stats"><?= count($done) ?> buildings completed<?php if ($flats): ?> · <?= $flats ?> flats<?php endif ?><?php if ($all_sold): ?> · all sold<?php endif ?></p>
    <?php else: ?><h1>Homes built with care, floor by floor</h1><?php endif ?>
    <p>Each project page shows the building, its flats and the stage it has reached.</p>
    <p class="actions"><a class="btn" href="<?= e(url('projects')) ?>">See our projects</a><a class="btn ghost" href="tel:<?= e(site()['phone']) ?>"><?= icon('phone') ?>Call us</a></p>
  </div></div>
</section>

<section id="projects"><div class="wrap">
  <div class="head slide-head"><div><h2>Our projects</h2><p>Open a project to see its flat sizes, RERA details and building progress.</p></div>
  <?php if (count($list) > 1): ?><div class="slide-nav" hidden><button type="button" class="slide-btn prev" data-dir="-1" aria-controls="project-slider" aria-label="Previous projects"><?= icon('arrow') ?></button><button type="button" class="slide-btn" data-dir="1" aria-controls="project-slider" aria-label="Next projects"><?= icon('arrow') ?></button></div><?php endif ?></div>
  <?php if ($list): ?><div class="cards slider" id="project-slider" role="region" aria-label="Projects" tabindex="0"><?php foreach ($list as $p) view('card', ['p' => $p]) ?></div>
  <p class="all"><a class="btn dark" href="<?= e(url('projects')) ?>">All projects</a></p>
  <?php else: ?><p>Project details are coming soon. Please call us to ask about current projects.</p><?php endif ?>
</div></section>

<?php view('steps') ?>

<section id="about"><div class="wrap about-grid">
  <div><h2>A builder you can call directly</h2>
  <p>Majumder Construction is a promoter and builder, led by <?= e(site()['owner']) ?> since <?= e(site()['since']) ?>.</p>
  <p><a class="btn" href="tel:<?= e(site()['phone']) ?>"><?= icon('phone') ?>Call us</a></p></div>
  <?php view('facts') ?>
</div></section>
<?php
view('contact');
view('footer');
