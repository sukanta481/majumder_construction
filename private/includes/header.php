<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<?php if (config('preview') === true || !empty($noindex)): ?><meta name="robots" content="noindex, nofollow"><?php endif ?>

<?php if (empty($noindex)): ?><link rel="canonical" href="<?= e(canonical()) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="<?= e(site()['name']) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e(canonical()) ?>">
<meta property="og:image" content="<?= e(url('assets/img/brand/logo.png')) ?>">
<script type="application/ld+json"><?= business_json() ?></script>
<?php endif ?>
<link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="48x48">
<link rel="icon" href="<?= e(asset('img/brand/icon-192.png')) ?>" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="<?= e(url('apple-touch-icon.png')) ?>">
<link rel="manifest" href="<?= e(url('site.webmanifest')) ?>">
<meta name="theme-color" content="#CD4B03">
<link rel="preload" href="<?= e(url('assets/fonts/pt-serif-700.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(url('assets/fonts/hind-siliguri-400.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<script>document.documentElement.classList.add('js')</script>
<script src="<?= e(asset('js/site.js')) ?>" defer></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="strip"><div class="wrap"><span>Promoter and builder since <?= e(site()['since']) ?></span><span class="strip-links"><a href="mailto:<?= e(site()['email']) ?>"><?= icon('mail') ?><?= e(site()['email']) ?></a></span></div></div>
<header class="top"><div class="wrap">
  <a class="logo" href="<?= e(url()) ?>"><img src="<?= e(asset('img/brand/logo.webp')) ?>" width="264" height="130" alt="Majumder Construction, home"></a>
  <button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu" aria-label="Menu"><span></span><span></span><span></span></button>
  <nav id="menu" aria-label="Main">
<?php foreach (['projects' => 'Projects', '#progress' => 'Progress', 'about' => 'About', 'contact' => 'Contact'] as $path => $label): ?>
    <a href="<?= e(url($path)) ?>" <?= ($page ?? '') === $path ? 'aria-current="page"' : '' ?>><?= $label ?></a>
<?php endforeach ?>
  </nav>
  <a class="btn call" href="tel:<?= e(site()['phone']) ?>"><?= icon('phone') ?><?= e(site()['phone_display']) ?></a>
</div></header>
<main id="main">
