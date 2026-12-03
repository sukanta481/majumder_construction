<?php
require_once __DIR__ . '/../private/lib/app.php';
http_response_code(404);
view('header', ['title' => 'Page not found: Majumder Construction', 'description' => '', 'noindex' => true]);
?>
<section><div class="wrap"><h1>Page not found</h1><p>This page may have moved.</p><p><a class="btn" href="<?= e(url('projects')) ?>">See projects</a></p></div></section>
<?php
view('contact');
view('footer');
