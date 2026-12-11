# Planex

Planex is a cabinet appointment and team management application built with Laravel.

## Main pages

- Public pages: `/`, `/about`, `/pricing`, and `/contact`.
- Team sign-in: `/login`; authenticated users can sign out from the header.
- Team workspace: appointments (`/rdvs`), clients (`/clients`), and the admin pages for cabinets, users, roles, and AI agents.

Team accounts are managed by a cabinet administrator. There is no public account registration page.

## Local setup

Copy `.env.example` to `.env`, generate an app key, configure the database, then run migrations. Use `php artisan db:seed` if you want the sample cabinets and team accounts for local development. The seeded password is `password123`; replace sample credentials before using any seeded account outside local development.

The app uses database-backed sessions by default. The included sessions migration creates the required table.

## Contact form

Set `CONTACT_EMAIL` to the mailbox that should receive contact requests. Configure Laravel's mail settings with a real delivery mailer before enabling the form; the default `log` mailer is deliberately treated as not connected, so submissions won't be reported as sent while they are only written to a log.
