<div class="track"><ol aria-label="Building stages"><?php foreach (STAGES as $i => $s): ?><li class="<?= $i < $p['stage'] ? 'done' : '' ?>"><?= e($s) ?><span class="sr"><?= $i < $p['stage'] ? ', done' : ', not yet' ?></span></li><?php endforeach ?></ol>
<p><strong><?= e(stage_text($p)) ?></strong><br><span class="muted">Updated <?= e(show_date($p['last_updated'])) ?></span></p></div>
