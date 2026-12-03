<?php
require_once __DIR__ . '/../private/lib/app.php';

view('header', [
    'title' => 'About Majumder Construction',
    'description' => 'Majumder Construction is a promoter and builder led by Bappa Majumder since 2017.',
    'page' => 'about',
]);
?>
<div class="wrap page about-grid">
  <div><h1>Promoter and builder since <?= e(site()['since']) ?></h1>
  <p>Majumder Construction is led by <?= e(site()['owner']) ?>.</p>
  <p>On this website, each project has its own page with its stage, flat sizes, RERA details and the date it was last updated. For anything else, call us directly.</p>
  <p><a class="btn" href="<?= e(url('projects')) ?>">See projects</a></p></div>
  <?php view('facts') ?>
</div>
<?php
view('steps');
view('contact');
view('footer');
