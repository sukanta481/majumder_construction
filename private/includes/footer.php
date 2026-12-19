</main>
<footer class="foot"><div class="wrap">
  <div class="foot-grid">
    <div><p class="foot-name"><?= e(site()['name']) ?></p><p>Promoter and builder since <?= e(site()['since']) ?>.<br>Owner: <?= e(site()['owner']) ?></p></div>
    <div><h2>Website</h2><a href="<?= e(url('projects')) ?>">Projects</a><a href="<?= e(url('#progress')) ?>">Building progress</a><a href="<?= e(url('about')) ?>">About</a><a href="<?= e(url('contact')) ?>">Contact</a></div>
    <div><h2>Contact</h2><a href="tel:<?= e(site()['phone']) ?>"><?= e(site()['phone_display']) ?></a><a href="mailto:<?= e(site()['email']) ?>"><?= e(site()['email']) ?></a><?php if (site()['address'] !== ''): ?><p><?= e(site()['address']) ?></p><?php endif ?><?php if (!empty(site()['office_map'])): ?><a href="<?= e(site()['office_map']) ?>" target="_blank" rel="noopener">Office on Google Maps</a><?php endif ?></div>
    <div><h2>RERA</h2><p>Check a project's registration on the West Bengal RERA website.</p><a href="https://rera.wb.gov.in">rera.wb.gov.in</a></div>
  </div>
  <p class="legal">&copy; <?= date('Y') ?> <?= e(site()['name']) ?>. Drawings and the stage photos on the home page are illustrations. <a href="<?= e(url('privacy')) ?>">Privacy</a> <a href="<?= e(url('rera-disclaimer')) ?>">RERA disclaimer</a></p>
</div></footer>
<div class="bar"><a href="tel:<?= e(site()['phone']) ?>"><?= icon('phone') ?>Call</a>
<?php if (site()['whatsapp'] !== ''): ?><a href="https://wa.me/<?= e(ltrim(site()['whatsapp'], '+')) ?>?text=<?= e(rawurlencode('Hello, I saw your website and would like to know about your projects.')) ?>"><?= icon('chat') ?>WhatsApp</a><?php else: ?><a href="<?= e(url('contact')) ?>"><?= icon('mail') ?>Enquire</a><?php endif ?></div>
</body>
</html>
