<?php
require_once __DIR__ . '/../private/lib/app.php';

$list = projects();
usort($list, fn($a, $b) => ($b['status'] === 'ongoing') <=> ($a['status'] === 'ongoing'));
view('header', [
    'title' => 'Majumder Construction: promoter and builder since 2017',
    'description' => 'See Majumder Construction projects and the building stage each one has reached.',
]);
?>
<section class="hero">
  <img src="<?= e(art(['dusk' => 1, 'levels' => 6, 'bays' => 5])) ?>" width="1800" height="960" alt="" fetchpriority="high">
  <div class="wrap"><div class="hero-text">
    <h1>Watch your home get built, floor by floor</h1>
    <p>Majumder Construction shows the current stage of every project, with the date it was last updated.</p>
    <p class="actions"><a class="btn" href="<?= e(url('projects')) ?>">See projects</a><a class="btn ghost" href="#contact">Plan a site visit</a></p>
  </div></div>
</section>

<section id="projects"><div class="wrap">
  <div class="head"><h2>Our projects</h2><p>Open a project to see its flat sizes, RERA details and building progress.</p></div>
  <?php if ($list): ?><div class="cards"><?php foreach (array_slice($list, 0, 3) as $i => $p) view('card', ['p' => $p, 'lead' => $i === 0]) ?></div>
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
