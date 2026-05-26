# Elite SACCO - Hostinger hPanel Deployment Guide

## Pre-Deployment Checklist

Before uploading to Hostinger, ensure:
- [ ] All zip files are created and ready
- [ ] Database credentials are prepared
- [ ] SSL certificate is configured in hPanel
- [ ] Domain is pointing to correct nameservers

## Deployment Steps

### Step 1: Upload Files to Hostinger

1. **Access File Manager** in Hostinger hPanel
2. **Upload `elite-sacco-app.zip`** to your home directory
3. **Extract the zip file** in File Manager:
   - Right-click the zip → Extract
   - Choose destination as home directory (`/home/your_username/`)

### Step 2: Configure Directory Structure

After extraction, ensure the following directory structure:
```
public_html/          ← Your public web root (point to elite-sacco/public)
elite-sacco/          ← Application root
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env
├── artisan
├── composer.json
└── ...
```

### Step 3: Set Public Root in hPanel

1. Go to **Hosting → Domains** in hPanel
2. Click your domain
3. Set **Document Root** to: `elite-sacco/public`
4. Save changes

### Step 4: Create `.env` File

1. In File Manager, navigate to `elite-sacco/` folder
2. Create new file `.env` with this content:

```env
APP_NAME=EliteSACCO
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=cookie

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"

VITE_APP_NAME="${APP_NAME}"
```

### Step 5: Generate Application Key

1. Connect via **SSH Terminal** in hPanel:
   ```bash
   cd elite-sacco
   php artisan key:generate
   ```

2. This updates the `APP_KEY` in your `.env` file

### Step 6: Database Setup

1. Create database and user in hPanel **MySQL Manager**:
   - Database name: `elite_sacco`
   - Username: `elite_user`
   - Password: Use a strong password

2. Run migrations via SSH:
   ```bash
   cd elite-sacco
   php artisan migrate --force
   ```

3. Seed database (optional):
   ```bash
   php artisan db:seed --class=DatabaseSeeder
   ```

### Step 7: File Permissions

Via SSH, set correct permissions:

```bash
cd elite-sacco
chmod -R 755 bootstrap/cache storage
chmod -R 777 bootstrap/cache storage/logs storage/app
chown -R nobody:nobody bootstrap/cache storage public
```

### Step 8: Optimize for Production

Via SSH:

```bash
cd elite-sacco
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 9: Enable HTTPS/SSL

1. In hPanel → **Security → SSL**
2. Use **Let's Encrypt** (usually free with Hostinger)
3. Force HTTPS by updating `.env`:
   ```
   APP_URL=https://yourdomain.com
   ```

### Step 10: Verify Deployment

1. Visit your domain: `https://yourdomain.com`
2. Check admin login: `https://yourdomain.com/admin`
3. Check member login: `https://yourdomain.com/login`

## Troubleshooting

### 500 Internal Server Error
- Check `storage/logs/laravel.log` for errors
- Verify database connection in `.env`
- Ensure `public/` folder is the document root

### Database Connection Error
- Verify DB credentials in `.env`
- Check database exists in MySQL Manager
- Ensure user has all privileges

### Assets Not Loading (CSS/JS Missing)
- Run: `php artisan optimize`
- Clear cache: `php artisan cache:clear`
- Check `public/build/` folder exists

### Blank Page
- Enable debug mode temporarily: `APP_DEBUG=true`
- Check `storage/logs/laravel.log`
- Verify PHP version is 8.1+

## Post-Deployment

1. **Monitor Logs**: Check `storage/logs/laravel.log` regularly
2. **Backup Database**: Set up automated backups in hPanel
3. **Update .env**: Change `APP_DEBUG=false` after verification
4. **Monitor Performance**: Use hPanel performance tools

## Support Resources

- Laravel Docs: https://laravel.com/docs
- Hostinger Help: https://support.hostinger.com
- Elite SACCO GitHub: [Your Repository]

## Emergency Procedures

### If Site Goes Down
1. Check `storage/logs/laravel.log`
2. SSH into server and run:
   ```bash
   cd elite-sacco
   php artisan config:cache
   php artisan cache:clear
   ```
3. Check if database is accessible

### Database Backup
```bash
mysqldump -u user -p database_name > backup.sql
```

### Rolling Back
If issues occur:
1. Restore previous version from backup
2. Run migrations: `php artisan migrate:rollback`
3. Restore database from backup
