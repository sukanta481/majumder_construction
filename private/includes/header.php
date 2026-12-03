<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<?php if (config('preview') === true || !empty($noindex)): ?><meta name="robots" content="noindex, nofollow"><?php endif ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600&family=PT+Serif:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/site.css')) ?>?v=<?= filemtime(__DIR__ . '/../../public_html/assets/css/site.css') ?>">
<script>document.documentElement.classList.add('js')</script>
<script src="<?= e(url('assets/js/site.js')) ?>?v=<?= filemtime(__DIR__ . '/../../public_html/assets/js/site.js') ?>" defer></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="strip"><div class="wrap"><span>Promoter and builder since <?= e(site()['since']) ?></span><span class="strip-links"><a href="mailto:<?= e(site()['email']) ?>"><?= icon('mail') ?><?= e(site()['email']) ?></a></span></div></div>
<header class="top"><div class="wrap">
  <a class="logo" href="<?= e(url()) ?>"><img src="<?= e(url('assets/img/brand/logo.png')) ?>" width="480" height="236" alt="Majumder Construction, home"></a>
  <button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu" aria-label="Menu"><span></span><span></span><span></span></button>
  <nav id="menu" aria-label="Main">
<?php foreach (['projects' => 'Projects', '#progress' => 'Progress', 'about' => 'About', 'contact' => 'Contact'] as $path => $label): ?>
    <a href="<?= e(url($path)) ?>" <?= ($page ?? '') === $path ? 'aria-current="page"' : '' ?>><?= $label ?></a>
<?php endforeach ?>
  </nav>
  <a class="btn call" href="tel:<?= e(site()['phone']) ?>"><?= icon('phone') ?><?= e(site()['phone_display']) ?></a>
</div></header>
<main id="main">
