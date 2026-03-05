# PDF Platform (Shared-Hosting First)

This repository contains a shared-hosting-friendly foundation for a PDF SaaS platform with a web app and API.

## Current foundation

- PHP router bootstrap (`public/index.php`) with JSON API responses.
- Plan and quota domain services aligned with the master product brief.
- MySQL schema baseline for auth, jobs, billing, usage, API, security, and affiliate systems.
- Cron entry points for queue processing, retries, cleanup, and daily rollups.

## Quick start

1. Copy `config/app.example.php` to `config/app.php` and configure DB values.
2. Import `database/schema.sql` into MySQL.
3. Point webroot to `public/`.
4. Configure cron jobs from `docs/deployment.md`.

## API bootstrap endpoints

- `GET /health`
- `GET /api/v1/meta/plans`

## Next milestones

See `docs/roadmap.md` for incremental implementation steps from MVP to scale-out.
