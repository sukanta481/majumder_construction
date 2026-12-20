# Memory

## Done
- 2026-12-03: Research report (`docs/research/report.html`)
- 2026-12-03: Chose PHP + data file. Planning files and folders created.
- 2026-12-03: Phase 2 preview: home, project page, 404. Sample projects were deleted on 2026-12-06.
- 2026-12-03: User found the first design generic. Redesigned around drawings of the building at each stage.
- 2026-12-03: User approved the redesign. Phase 3 pages built. Email changed to majumdarconstruction20@gmail.com.
- 2026-12-03: Hamburger menu. Enquiry form built with PHPMailer 6.12.0 and tested with a fake mail server. Real mailbox not tested.
- 2026-12-03: Installed the Hostinger plugin 1.2.0 for Claude Code (user scope).
- 2026-12-03: Code on GitHub: sukanta481/majumder_construction. User chose to keep it public, so never commit secrets or private client data.
- 2026-12-03: Live at majumderconstruction.in. Pushing to `main` deploys by itself (docs/deployment.md). Live config has no SMTP yet, so the form is hidden.
- 2026-12-03: Speed and AI fixes: fonts no longer block the page, WebP logo, year-long file cache, robots.txt, sitemap, llms.txt, JSON-LD, canonical and share tags. Before: mobile 96, desktop 100, AI scan 48.
- 2026-12-03: Fonts self-hosted in `assets/fonts/`. Privacy page updated.
- 2026-12-05: Added 5 completed projects (Alpona, Swarno, Arpita 1 and 2, Swarnabha), all sold out. On 2026-12-05 the user confirmed none needs RERA, so they are live. Ongoing projects and photos to come.
- 2026-12-05: Photos added for Alpona, Swarno, Arpita 1 and 2 (name banner cropped off, WebP). Swarnabha still uses the drawing.
- 2026-12-05: Five-stage section now uses sample photos the user made with AI (labelled as sample images).
- 2026-12-05: New hero: banner built from the 4 real project photos (no AI), text and figures (buildings, flats, areas) come from projects.json.
- 2026-12-05: Home page projects in a slider; all cards the same size.
- 2026-12-06: Added 2 ongoing projects, Swarnabha Enclave (render image, labelled artist's impression) and Swarnabha Apartment 2. Both stay hidden until the client gives RERA numbers (rera_exempt_confirmed is false). Cards and pages now show price and towers.
- 2026-12-19: Office map pin added (site.json office_map, office_geo): contact box, footer, JSON-LD geo and hasMap, llms.txt. Written address still to come.
- 2026-12-20: Office address added: 226/A Bagmari Road, Bagmari, Kolkata 700054 (site.json address, plus postal for a JSON-LD PostalAddress).
- 2026-12-20: Removed the hero stats line ("5 buildings completed · 58 flats · all sold") at the user's request.

## Decisions
- Spelling "Majumder"
- No database, no admin panel; we edit the JSON data
- Vivanta's planning files are the model, not its Laravel code

## Next
Phase 4: real mailbox test, then SEO. Legal text needs a lawyer. Local address is 127.0.0.1 (localhost has too many cookies in the user's Chrome). Still open: light logo for footer.

## Waiting on the client
See `docs/client-info.md`.
