<p class="rera"><?php if (!empty($p['sample'])): ?>RERA number will appear here<?php elseif (trim($p['rera_number'] ?? '') !== ''): ?>WBRERA: <?= e($p['rera_number']) ?><?php endif ?>
<?php if (!empty($p['sample']) || trim($p['rera_number'] ?? '') !== ''): ?><br><a href="https://rera.wb.gov.in">rera.wb.gov.in</a><?php endif ?></p>
