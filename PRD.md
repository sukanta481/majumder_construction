# PRD: Majumder Construction website

## Goal
Show the builder's projects and their construction status, build trust, and bring in calls, WhatsApp messages and site-visit enquiries.

## Users
- Home buyers, mostly on mobile
- Existing buyers checking progress
- Landowners considering a joint development (confirm with client)

## Pages
| Page | Content |
|---|---|
| Home | Hero, proven numbers, ongoing projects with progress, completed projects, company story, enquiry |
| Projects | Filter: All, Ongoing, Completed, Upcoming |
| Project detail | Photos, RERA, status, 5-stage progress, last updated date, unit sizes, floor plans, amenities, map, enquiry |
| About | Owner, since 2017, way of working |
| Contact | Form, phone, email, map |
| Privacy, RERA disclaimer, Thank you, 404 | Supporting pages |

## Enquiry
Fields: name, phone, project, consent. The server emails the client through SMTP. Spam honeypot and rate limit. On failure, show an error with the phone number; never show false success.

## RERA
Each project shows its registration number and the WBRERA website address near the top right, at least one-third of the project name's font size. A lawyer must check this before launch.

## Not included
Admin panel, database, login, CRM, online payment, blog.

## Done when
- All pages work at 375, 768, 1024 and 1440px
- Status changes from one data file
- Enquiry email reaches the client
- WCAG AA contrast, keyboard use, mobile LCP under 2.5s
