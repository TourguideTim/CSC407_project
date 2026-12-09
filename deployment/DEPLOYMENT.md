# CSC 407 — Cloud Deployment Overview (ChMS Lite)

## Live Application
- **Production URL:** https://timhollenbach.dev
- **Server IP:** 3.22.118.28
- **Repository:** CSC407_project

## Infrastructure & Architecture
- **Cloud Host:** AWS EC2 `t3.micro` running Ubuntu (`us-east-2`) with a 2 GB swap file configured for memory stability.
- **Containerization:** Docker & Docker Compose orchestrating two services:
  - `app`: Laravel PHP / Apache web container serving the application on Port 80.
  - `db`: MySQL 8.0 database container persisting relational data.
- **DNS & HTTPS:** Managed via Cloudflare DNS (`A` record pointing `@` to `3.22.118.28`) with Cloudflare Flexible SSL/TLS enabled for HTTPS support.

## Database Setup & Verification
- Imported `Project_Data.sql` into the `csc407project` MySQL database.
- Verified migrated record counts:
  - **People:** 300
  - **Donations:** 18,411
  - **Events:** 836
  - **Registrations:** 2,721

## Included Configuration Files
- `Dockerfile` — Builds the Laravel PHP/Apache application image.
- `docker-compose.yml` — Defines the `app` and `db` containers, networks, and port mappings.
- `.dockerignore` — Excludes local/vendor artifacts from the Docker build context.
- `.env.example` — Template of required Laravel and database environment variables.

## How to Run Locally or Redeploy
1. Copy `.env.example` to `.env` and configure `DB_HOST=db`, `DB_DATABASE=csc407project`, `DB_USERNAME`, and `DB_PASSWORD`.
2. Start the containers: `docker compose up -d --build`
3. Import `Project_Data.sql` into the `db` container to populate the dataset.
