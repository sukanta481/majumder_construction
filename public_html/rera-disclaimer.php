<?php
require_once __DIR__ . '/../private/lib/app.php';

view('header', ['title' => 'RERA disclaimer: Majumder Construction', 'description' => 'Important information about the projects on this website.']);
?>
<div class="wrap page prose">
  <h1>RERA disclaimer</h1>
  <p>Registered projects show their West Bengal RERA registration number. Please check it on <a href="https://rera.wb.gov.in">rera.wb.gov.in</a> before you book.</p>
  <h2>Drawings and photos</h2>
  <p>Drawings on this website are illustrations. They do not show the actual building, its floors, colours or surroundings.</p>
  <p>The photos of the five building stages are sample images. They do not show a Majumder Construction site.</p>
  <h2>Sizes, prices and dates</h2>
  <p>Please confirm flat sizes, prices, amenities and possession dates with us. Your signed agreement and the approved plans set out the final details.</p>
  <h2>Progress</h2>
  <p>The building stage was correct on the update date shown beside it. Work may have moved ahead since then.</p>
</div>
<?php
view('footer');
