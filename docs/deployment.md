# Hostinger deployment

Live site: https://majumderconstruction.in (Business plan)

Every push to `main` on GitHub (`sukanta481/majumder_construction`) goes live by itself. Test locally before pushing.

## How it stays safe
The whole repo sits in the domain's web root. The root `.htaccess` sends every request into `public_html/`, so `private/`, docs and `.git` cannot be opened. Never remove it or `private/.htaccess`.

`private/config.php` is not in Git. It was uploaded to the server by hand; edit it in hPanel > File Manager. Keep `preview` and `debug` false.

## After a push
1. Open the site and check the change.
2. Open `/private/data/site.json` and `/CLAUDE.md`: neither must load.
3. If it says "Website setup is not complete.", `private/config.php` is missing. Copy `config.example.php` and set `base_url` to `https://majumderconstruction.in`.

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
