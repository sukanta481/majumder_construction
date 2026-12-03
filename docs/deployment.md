# Hostinger deployment

1. Upload the contents of `public_html/` to the domain's `public_html/`.
2. Upload `private/` beside it, not inside it.
3. Copy `private/config.example.php` to `private/config.php` on the server and fill it in.
4. Choose PHP 8.2 or newer and turn on SSL.
5. Check `preview` and `debug` are false. Do not upload `projects.sample.json`.
6. Open `/private/data/site.json` in a browser: it must not load.
7. Send a test enquiry.

Do not deploy the repo straight into `public_html` with Git: that would put the docs and `private/` in the public folder. Test any Git setup on a subdomain first.

## Email setup (`private/config.php`)
Type the password yourself, on the server. Never put it in chat or Git.

| Setting | Gmail | Hostinger mailbox |
|---|---|---|
| host | smtp.gmail.com | smtp.hostinger.com (check in hPanel) |
| port / secure | 465 / ssl | 465 / ssl |
| username, from | the Gmail address | the mailbox address |
| password | a Google App Password | the mailbox password |
| to | majumdarconstruction20@gmail.com | majumdarconstruction20@gmail.com |

The form stays hidden on the live site until `host`, `from` and `to` are filled in. `private/storage/` must be writable.
PHPMailer 6.12.0 is in `private/lib/phpmailer/`, from its official GitHub.
