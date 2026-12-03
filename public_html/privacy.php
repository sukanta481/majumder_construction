<?php
require_once __DIR__ . '/../private/lib/app.php';

view('header', ['title' => 'Privacy: Majumder Construction', 'description' => 'How this website handles your information.']);
?>
<div class="wrap page prose">
  <h1>Privacy</h1>
  <h2>What we receive</h2>
  <p>If you call or email us, we receive the details you choose to share, such as your name, phone number and message. We use them to answer you and arrange a site visit.</p>
  <p>The site visit form sends us your name, mobile number and chosen project by email. We use them to call or message you about your request.</p>
  <h2>What this website stores</h2>
  <p>The pages of this website do not set cookies. To stop spam, the form keeps a coded form of your IP address with the time of your request. It is cleared when the form is next used after one day. Our hosting company may keep standard server records, such as your IP address and the pages you opened.</p>
  <h2>Other services</h2>
  <p>This website loads its fonts from Google, so Google receives your IP address when you open a page. Links to other websites follow their own privacy rules.</p>
  <h2>Ask us</h2>
  <p>To ask about your details or have them removed, email <a href="mailto:<?= e(site()['email']) ?>"><?= e(site()['email']) ?></a>.</p>
</div>
<?php
view('footer');
