<?php
require_once __DIR__ . '/../private/lib/app.php';

view('header', [
    'title' => 'Contact Majumder Construction',
    'description' => 'Call or email Majumder Construction to plan a site visit.',
    'page' => 'contact',
]);
view('contact', ['main' => true]);
?>
<?php if (site()['address'] !== ''): ?><section><div class="wrap"><h2>Office</h2><p><?= e(site()['address']) ?></p></div></section><?php endif ?>
<?php
view('footer');
