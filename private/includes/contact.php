<?php
require_once __DIR__ . '/../lib/enquiry.php';
$show_form = smtp_ready() || config('preview') === true;
?>
<section class="contact" id="contact"><div class="wrap contact-grid <?= $show_form ? '' : 'single' ?>">
  <div><?= !empty($main) ? '<h1>Come and see the site</h1>' : '<h2>Come and see the site</h2>' ?>
  <p>Tell us which project you want to see. We will arrange a time with you.</p>
  <ul class="ways">
    <li><?= icon('phone') ?><span>Call<a href="tel:<?= e(site()['phone']) ?>"><?= e(site()['phone_display']) ?></a></span></li>
    <li><?= icon('mail') ?><span>Email<a href="mailto:<?= e(site()['email']) ?><?= !empty($subject) ? '?subject=' . e(rawurlencode($subject)) : '' ?>"><?= e(site()['email']) ?></a></span></li>
  </ul></div>
  <?php if ($show_form) require __DIR__ . '/form.php' ?>
</div></section>
