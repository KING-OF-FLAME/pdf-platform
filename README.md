# PDF Platform

Shared-hosting-friendly PHP scaffold for a PDF platform.

## Project Structure

- `public/` web root and front controller.
- `app/Controllers`, `app/Services`, `app/Middleware`, `app/Models` for application classes.
- `routes/web.php` and `routes/api.php` for route declarations.
- `config/` for environment-driven configuration.
- `database/migrations/` for SQL/PHP migrations.
- `scripts/cron/` for cron entry scripts.
- `storage/` for runtime files.
- `lang/` for translation resources.

## cPanel / Shared Hosting Setup

1. **Upload files**
   - Upload this repository into a folder outside your document root if possible (for example `/home/<cpanel-user>/pdf-platform`).

2. **Set web root**
   - Point your domain/subdomain document root to the repo `public/` directory.
   - If your host does not allow changing document root, copy only `public/*` into `public_html/` and update paths in `public/index.php` to point to the app root.

3. **Install dependencies**
   - SSH into the account and run:
     ```bash
     composer install --no-dev --optimize-autoloader
     ```

4. **Environment setup**
   - Copy `.env.example` to `.env` and fill in app, database, Stripe, Razorpay, mail, and storage settings.

5. **Permissions**
   - Ensure `storage/` is writable by PHP (`755` directories / `644` files is typical, adjust for host policy).

6. **Database**
   - Create a MySQL database and user in cPanel.
   - Update `.env` values: `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

7. **Cron jobs**
   - Add cPanel cron entries to execute scripts from `scripts/cron/` as needed.

8. **Verify**
   - Visit `/` and `/health` to confirm app availability.
