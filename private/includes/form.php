<?php
require_once __DIR__ . '/../lib/enquiry.php';
$v = $values ?? [];
$errors = $errors ?? [];
$chosen = $v['project'] ?? ($project ?? '');
$bad = fn($k) => isset($errors[$k]) ? 'aria-invalid="true" aria-describedby="err-' . $k . '"' : '';
$say = fn($k) => isset($errors[$k]) ? '<span class="err" id="err-' . $k . '">' . e($errors[$k]) . '</span>' : '';
?>
<form class="form" id="form" method="post" action="<?= e(url('enquiry')) ?>#form" aria-label="Site visit request" toolname="request_site_visit" tooldescription="Ask Majumder Construction to call back and arrange a visit to a project site" novalidate>
  <?php if ($errors): ?><p class="alert" role="alert"><?= e($errors['form'] ?? 'Please fix the marked fields.') ?><?php if (isset($errors['form'])): ?> <a href="tel:<?= e(site()['phone']) ?>">Call <?= e(site()['phone_display']) ?></a><?php endif ?></p><?php endif ?>
  <label>Your name<input name="name" type="text" autocomplete="name" maxlength="80" required value="<?= e($v['name'] ?? '') ?>" <?= $bad('name') ?>><?= $say('name') ?></label>
  <label>Mobile number<input name="phone" type="tel" autocomplete="tel" maxlength="20" required value="<?= e($v['phone'] ?? '') ?>" <?= $bad('phone') ?>><?= $say('phone') ?></label>
  <label>Project<select name="project" <?= $bad('project') ?>><option value="">Not sure yet</option><?php foreach (array_filter(projects(), fn($o) => empty($o['sold_out'])) as $o): ?><option value="<?= e($o['slug']) ?>" <?= $chosen === $o['slug'] ? 'selected' : '' ?>><?= e($o['name']) ?></option><?php endforeach ?></select><?= $say('project') ?></label>
  <label class="check"><input name="consent" type="checkbox" value="1" required <?= ($v['consent'] ?? '') === '1' ? 'checked' : '' ?> <?= $bad('consent') ?>><span>You may call or message me about this request. <a href="<?= e(url('privacy')) ?>">Privacy</a><?= $say('consent') ?></span></label>
  <div class="trap" aria-hidden="true"><label>Website<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
  <button class="btn" type="submit">Request a site visit</button>
  <?php if (!smtp_ready()): ?><p class="note">Preview only. Email is not set up yet, so this form cannot send.</p><?php endif ?>
</form>
