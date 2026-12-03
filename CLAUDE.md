# Majumder Construction: rules for Claude

Website for Majumder Construction, a promoter and builder (owner Bappa Majumder, since 2017). Spelling is always "Majumder".

## Read first
- [PRD.md](PRD.md): what we build
- [architecture.md](architecture.md): stack, folders, data format
- [design.md](design.md): colours, fonts, layout
- [phases.md](phases.md): build order
- [memory.md](memory.md): status. Read at session start, update after every task.
- [docs/client-info.md](docs/client-info.md): client facts and what is still missing

## Hard limits
- Plain PHP (code must run on 8.0, the local XAMPP version) + HTML, CSS and vanilla JS. No database, framework, Node or build step.
- Must run on Hostinger shared hosting and local XAMPP.
- Only `public_html/` is public. Data, config and includes stay in `private/`.
- No secrets in the repo. `private/config.php` is git-ignored.
- Ask before adding any library. PHPMailer (for SMTP) is the only one planned.

## Content
- Never invent projects, numbers, reviews, addresses or RERA numbers. Hide a section until its content is real.
- A project shows publicly only when `published` is true AND either it has a RERA number or `rera_exempt_confirmed` is true.
- Project photos must be real and permitted by the client.

## Code
- Escape all output with `htmlspecialchars`. Validate forms on the server.
- Use design tokens from `design.md`; no raw hex in components.
- Build URLs with the base URL from config, so subfolder (XAMPP) and domain root (Hostinger) both work.
