# YouTube Analytics & Metadata Dashboard

This Laravel app includes a production-ready foundation for a secure YouTube Analytics and Metadata dashboard using only official Google APIs.

## Stack

- Laravel 13.8 in this workspace, written to be compatible with Laravel 12 style conventions
- PHP 8.3+
- MySQL
- Blade + Tailwind CSS
- Chart.js
- Laravel queues and scheduler
- Official YouTube Data API v3
- Official YouTube Analytics API
- Google OAuth 2.0

## Google Cloud Setup

1. Open Google Cloud Console and create a project.
2. Enable these APIs:
   - YouTube Data API v3
   - YouTube Analytics API
3. Configure OAuth consent screen.
4. Create OAuth Client ID credentials for a web app.
5. Add authorized redirect URI:
   - Local: `http://127.0.0.1:8000/admin/youtube/oauth/callback`
   - Production: `https://your-domain.com/admin/youtube/oauth/callback`
6. Add these values to `.env`:

```env
YOUTUBE_API_KEY=
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI="${APP_URL}/admin/youtube/oauth/callback"
QUEUE_CONNECTION=database
```

## OAuth Scopes

The integration requests:

- `https://www.googleapis.com/auth/youtube.readonly`
- `https://www.googleapis.com/auth/yt-analytics.readonly`
- `openid`
- `email`
- `profile`

Tokens are stored with Laravel encrypted casts in `youtube_accounts`.

## Database

Run:

```bash
php artisan migrate --seed
```

Core tables:

- `youtube_accounts`
- `youtube_channels`
- `youtube_videos`
- `video_analytics`
- `api_tokens`
- `sync_logs`
- `activity_logs`

## Admin Usage

1. Start the app:

```bash
php artisan serve
```

2. Login at:

```text
http://127.0.0.1:8000/login
```

Default seeded user:

```text
Email: test@example.com
Password: password
```

3. Open:

```text
http://127.0.0.1:8000/admin/youtube
```

4. Connect Google account, then fetch a channel using:

- YouTube channel URL
- YouTube channel ID
- Channel handle
- Video URL
- Shorts URL

## Queue And Scheduler

Run a queue worker locally:

```bash
php artisan queue:work
```

Production cron:

```cron
* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
```

The scheduler queues channel sync jobs hourly for stale channels.

## REST API

Create rows in `api_tokens` using a SHA-256 hash of the plain bearer token. Then call:

```http
GET /api/youtube/dashboard
GET /api/youtube/channels
GET /api/youtube/videos?search=music&shorts=1
POST /api/youtube/channels/{channel}/sync
```

Use:

```http
Authorization: Bearer YOUR_PLAIN_TOKEN
```

## Security Notes

- No password collection for Google accounts.
- No scraping or bypassing YouTube restrictions.
- CSRF protection applies to web forms.
- OAuth state is validated.
- Access and refresh tokens are encrypted at rest.
- API endpoints use bearer token middleware and rate limiting.
- Sync failures are stored in `sync_logs`.

## Deployment Checklist

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart
```

Set a real queue backend, HTTPS `APP_URL`, secure session cookies, Google OAuth production redirect URI, and a process monitor for `queue:work`.
