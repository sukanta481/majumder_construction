<?php
require_once __DIR__ . '/../private/lib/app.php';

$all = projects();
$filter = $_GET['status'] ?? '';
$filter = is_string($filter) && isset(STATUSES[$filter]) ? $filter : '';
$list = $filter === '' ? $all : array_values(array_filter($all, fn($p) => $p['status'] === $filter));
$count = array_count_values(array_column($all, 'status'));

view('header', [
    'title' => 'Projects: Majumder Construction',
    'description' => 'Ongoing, completed and upcoming projects by Majumder Construction.',
    'page' => 'projects',
]);
?>
<div class="wrap page">
  <h1>Projects</h1>
  <nav class="filter" aria-label="Filter projects by status">
    <a href="<?= e(url('projects')) ?>" <?= $filter === '' ? 'aria-current="true"' : '' ?>>All <span><?= count($all) ?></span></a>
    <?php foreach (STATUSES as $key => $label): if (empty($count[$key]) && $filter !== $key) continue; ?><a href="<?= e(url('projects?status=' . $key)) ?>" <?= $filter === $key ? 'aria-current="true"' : '' ?>><?= $label ?> <span><?= $count[$key] ?? 0 ?></span></a><?php endforeach ?>
  </nav>
  <?php if ($list): ?><h2 class="sr">Project list</h2><div class="cards"><?php foreach ($list as $p) view('card', ['p' => $p]) ?></div>
  <?php else: ?><p class="empty">There are no <?= $filter === '' ? '' : e(strtolower(STATUSES[$filter])) . ' ' ?>projects to show right now. <a href="tel:<?= e(site()['phone']) ?>">Call us</a> to ask what is coming.</p><?php endif ?>
</div>
<?php
view('contact');
view('footer');
