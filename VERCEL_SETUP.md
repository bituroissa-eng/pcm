# Vercel Deployment Setup Guide

## Required Environment Variables

Set these in your Vercel Project Settings → Environment Variables:

```env
# Application
APP_NAME=PCM
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.vercel.app

# Database (SQLite for Vercel)
DB_CONNECTION=sqlite

# Session & Cache
SESSION_DRIVER=cookie
CACHE_STORE=array
QUEUE_CONNECTION=sync

# Logging
LOG_CHANNEL=stderr
LOG_LEVEL=error

# Mail (optional - use for notifications)
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME=PCM

# APP_KEY will be auto-generated during build
```

## Deployment Steps

1. **Set Environment Variables in Vercel Dashboard**
   - Go to Project Settings → Environment Variables
   - Add all variables from the list above
   - **DO NOT** include `APP_KEY` - it auto-generates during build

2. **Deploy**
   - Push to your Git repository
   - Vercel auto-deploys on push
   - Check Deployments tab for build logs

3. **Verify Deployment**
   - Visit `https://your-app.vercel.app/health` → Should return `{"status":"ok"}`
   - Visit `https://your-app.vercel.app/` → Should redirect to login
   - Check logs: Vercel Dashboard → Deployments → Functions

## Common Issues & Fixes

### Build Fails: "Class not found" or "Key already exists"
- **Cause**: APP_KEY not generated
- **Fix**: Already handled - auto-generates during build

### Database Errors
- **Cause**: Migrations not running
- **Fix**: Included in build command - runs `php artisan migrate --force`

### Static Files Not Loading (CSS/JS)
- **Cause**: Vite build output not in right location
- **Fix**: Check that `public/build/` contains your assets

### Session/Cookie Errors
- **Cause**: SESSION_DRIVER=database on Vercel (filesystem issue)
- **Fix**: Set to `cookie` in vercel.json (already done)

## Testing Locally (Before Deploy)

```bash
# Simulate Vercel build
composer install --no-dev --optimize-autoloader
npm install
npm run build
php artisan key:generate --force
php artisan migrate --force

# Run server
php -S localhost:8000 -t public

# Test health endpoint
curl http://localhost:8000/health
```

## Database & Migrations

**Current Setup**: SQLite (no external DB needed)

Migrations run automatically during:
- Build: `php artisan migrate --force`
- Deployment: Included in vercel.json buildCommand

If you need **external database** (PostgreSQL/MySQL):
1. Add DB_HOST, DB_PORT, DB_USERNAME, DB_PASSWORD to Vercel env vars
2. Update DB_CONNECTION in vercel.json env section
3. Ensure database is accessible from Vercel IPs

## Monitoring

- **Logs**: Vercel Dashboard → Deployments → [Latest] → Logs
- **Functions**: Vercel Dashboard → Functions tab
- **Health Check**: GET `/health` endpoint

## Rollback

```bash
vercel deploy --prod --prebuilt
# OR revert in Vercel Dashboard to previous deployment
```
