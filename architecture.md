# Architecture

## Stack
PHP 8, HTML, CSS, vanilla JS. Apache `.htaccess`. Local: XAMPP. Live: Hostinger shared hosting.

## Folders
```
private/                 not public
  config.example.php     copy to config.php
  data/site.json         company details
  data/projects.json     all projects
  includes/              header, footer, cards, form
  lib/                   data loading, URLs, email
  storage/               rate-limit files (git-ignored)
public_html/             document root
  index.php projects.php project.php about.php contact.php
  enquiry.php thank-you.php privacy.php rera-disclaimer.php
  404.php sitemap.php robots.txt .htaccess
  assets/css|js|fonts|img
```
PHP pages are created in their build phases.

## Project record
`projects.json` is a list of these. Example only, not a real project:
```json
{
  "slug": "example-name",
  "name": "Example Name",
  "published": false,
  "status": "ongoing",
  "rera_number": "",
  "rera_exempt_confirmed": false,
  "location": "",
  "map_url": "",
  "price": "",
  "possession": "",
  "stage": 3,
  "last_updated": "2026-12-03",
  "summary": "",
  "units": [{"type": "2 BHK", "size_sqft": 0}],
  "amenities": [],
  "images": [{"file": "", "alt": ""}],
  "floor_plans": [],
  "progress_photos": [{"file": "", "alt": "", "date": ""}]
}
```
- `status`: `ongoing`, `completed` or `upcoming`
- `stage`: 0 to 5 (number of stages finished): Foundation, Structure, Brickwork, Finishing, Handover. Names need client confirmation.
- Visibility rule: see CLAUDE.md. The loader enforces it in one place.

## URLs
`/`, `/projects`, `/projects/{slug}`, `/about`, `/contact`. Unknown slugs return a real 404.

## Deployment
See [docs/deployment.md](docs/deployment.md).
