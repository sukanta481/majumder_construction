<?php
require_once __DIR__ . '/../private/lib/app.php';
view('header', ['title' => 'Request sent: Majumder Construction', 'description' => '', 'noindex' => true]);
?>
<div class="wrap page prose"><h1>Your request has been sent</h1>
<p>We will call you to arrange a time. If it is urgent, call <a href="tel:<?= e(site()['phone']) ?>"><?= e(site()['phone_display']) ?></a>.</p>
<p><a class="btn" href="<?= e(url('projects')) ?>">See projects</a></p></div>
<?php
view('footer');
