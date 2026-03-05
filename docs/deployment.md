# Shared Hosting Deployment

## Directory layout

- Document root: `public/`
- Non-public paths: `config/`, `database/`, `scripts/`, storage directories

## Cron entries

```cron
* * * * * php /path/to/project/scripts/cron/queue_run.php
*/5 * * * * php /path/to/project/scripts/cron/retry_jobs.php
*/15 * * * * php /path/to/project/scripts/cron/cleanup_temp.php
0 2 * * * php /path/to/project/scripts/cron/daily_rollups.php
```

## Logging recommendations

- Keep independent logs for app, queue, webhook, and security streams.
- Rotate daily with retention windows based on plan and compliance obligations.
