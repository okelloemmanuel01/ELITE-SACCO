# Elite SACCO - Troubleshooting Guide

This guide helps you resolve common issues with the Elite SACCO system.

---

## 🔧 Common Issues & Solutions

### 1. "Connection refused" or Server Won't Start

**Error Message:**
```
Error: connect ECONNREFUSED 127.0.0.1:8000
```

**Solution:**
```bash
# Start the server
cd /home/code-div/Projects/elite-sacco
php artisan serve

# Or start on a different port if 8000 is busy
php artisan serve --port=8001
```

---

### 2. Database Connection Error

**Error Message:**
```
SQLSTATE[HY000]: General error: 2006 MySQL server has gone away
```

**Solution:**
```bash
# Check if MySQL is running
sudo systemctl status mysql

# Start MySQL if not running
sudo systemctl start mysql

# Verify credentials in .env
cat .env | grep DB_

# Check database exists
mysql -u root -p'EliteSacco@2025' -e "SHOW DATABASES;"
```

---

### 3. "Class not found" Error

**Error Message:**
```
Class 'App\Models\User' not found
```

**Solution:**
```bash
# Regenerate autoloader
composer dump-autoload

# Or reinstall composer
composer install
```

---

### 4. Migration Errors

**Error Message:**
```
SQLSTATE[42S01]: Base table or view already exists
```

**Solution:**
```bash
# Check current migrations
php artisan migrate:status

# Reset all migrations (deletes data!)
php artisan migrate:refresh --force

# Or rollback specific migration
php artisan migrate:rollback
```

---

### 5. "File not found" - routes/auth.php

**Error Message:**
```
require(/path/to/routes/auth.php): Failed to open stream
```

**Solution:**
```bash
# File should exist - verify
ls -la routes/auth.php

# If missing, create it
touch routes/auth.php

# Check if routes/web.php has require statement
grep "require.*auth.php" routes/web.php
```

---

### 6. Storage Link Issues

**Error Message:**
```
Could not find a symlink for [public/storage]
```

**Solution:**
```bash
# Create the storage link
php artisan storage:link

# Verify link exists
ls -la public/storage

# If fails, remove and recreate
rm public/storage
php artisan storage:link
```

---

### 7. Permission Denied Errors

**Error Message:**
```
Permission denied (os error 13)
```

**Solution:**
```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache

# Fix file uploads
chmod -R 775 storage/app/public

# If needed, change owner
chown -R www-data:www-data storage bootstrap/cache
```

---

### 8. View Not Found Error

**Error Message:**
```
View [auth.login] not found
```

**Solution:**
```bash
# Check if view files exist
ls -la resources/views/auth/

# Clear view cache
php artisan view:clear

# Rebuild views
php artisan view:cache
```

---

### 9. Key Already Exists in Cache

**Error Message:**
```
Key already exists in cache
```

**Solution:**
```bash
# Clear all cache
php artisan cache:clear

# Clear specific caches
php artisan cache:forget key-name

# Clear routes cache
php artisan route:clear
```

---

### 10. CSRF Token Mismatch

**Error Message:**
```
419 | Page Expired or CSRF token mismatch
```

**Solution:**
```html
<!-- Ensure form includes @csrf token -->
<form method="POST" action="/path">
    @csrf
    <!-- form fields -->
</form>

<!-- Or clear session -->
```

```bash
# Clear sessions
php artisan session:table
php artisan migrate

# Clear browser cookies
# Open DevTools (F12) > Application > Cookies > Delete all
```

---

### 11. Login Not Working

**Problem:** Can't login even with correct credentials

**Solutions:**

```bash
# 1. Verify users exist in database
mysql -u root -p'EliteSacco@2025' elite_sacco
SELECT * FROM users;

# 2. Check password is hashed
# Password should start with $2y$

# 3. Reset user password via Tinker
php artisan tinker
> $user = User::find(1);
> $user->password = Hash::make('newpassword');
> $user->save();
> exit;

# 4. Clear session
php artisan session:table && php artisan migrate
```

---

### 12. Admin Dashboard Shows 404

**Error Message:**
```
404 | Not Found - /admin/dashboard
```

**Solution:**
```bash
# Verify routes are registered
php artisan route:list | grep admin

# Check middleware is registered
cat bootstrap/app.php | grep RoleMiddleware

# Clear route cache
php artisan route:clear

# Verify you're logged in as admin
# Check role in database: SELECT role FROM users WHERE id=YOUR_ID;
```

---

### 13. File Upload Fails

**Error Message:**
```
The file field is required or file too large
```

**Solution:**
```bash
# Check file size limit in .env
php -i | grep upload_max_filesize

# Update .env or php.ini if needed
# upload_max_filesize = 20M
# post_max_size = 25M

# Verify upload directory exists and is writable
ls -la storage/app/public/payment_proofs/
chmod -R 775 storage/app/public/

# Test upload
```

---

### 14. Email Not Sending

**Issue:** Email notifications not working

**Solution:**
```bash
# Check current email config in .env
MAIL_MAILER=log

# Emails are logged to: storage/logs/laravel.log

# To test email
php artisan tinker
> Mail::raw('Test email', function($m) {
    $m->to('test@test.com');
});

# To enable real email later, configure SMTP in .env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
```

---

### 15. Queue Jobs Not Processing

**Issue:** Jobs are queued but not executing

**Solution:**
```bash
# Check current queue driver in .env
QUEUE_CONNECTION=sync

# "sync" driver processes jobs immediately (fine for dev)
# For production, use database or Redis

# To manually process queued jobs
php artisan queue:work

# Monitor queue
php artisan queue:monitor
```

---

## 🔍 Debugging Tools

### View System Status
```bash
# Check Laravel version
php artisan --version

# List all routes
php artisan route:list

# Check migrations status
php artisan migrate:status

# View configuration
php artisan config:show
```

### Check Logs
```bash
# View recent logs
tail -f storage/logs/laravel.log

# Check specific log entries
grep ERROR storage/logs/laravel.log

# Clear logs (be careful!)
rm storage/logs/laravel.log
```

### Database Debugging
```bash
# Access MySQL CLI
mysql -u root -p'EliteSacco@2025' elite_sacco

# Common queries
SHOW TABLES;
DESC users;
SELECT COUNT(*) FROM users;
SELECT * FROM users WHERE email='test@test.com';
```

### Laravel Tinker
```bash
# Open interactive shell
php artisan tinker

# Check user
> $user = User::find(1);
> $user->toArray();

# Create test data
> User::create([...])

# Check relationships
> $user->memberships;
> $user->savings;

# Exit
> exit;
```

---

## 🆘 Still Having Issues?

### Step-by-Step Diagnostic

```bash
#!/bin/bash
echo "=== Elite SACCO Diagnostic ==="

echo "1. PHP Version:"
php --version

echo "2. MySQL Status:"
sudo systemctl status mysql

echo "3. MySQL Connection:"
mysql -u root -p'EliteSacco@2025' -e "SELECT 1;"

echo "4. Database Tables:"
mysql -u root -p'EliteSacco@2025' elite_sacco -e "SHOW TABLES;"

echo "5. Laravel Config:"
php artisan config:show | head -20

echo "6. Routes Count:"
php artisan route:list | wc -l

echo "7. Users Count:"
mysql -u root -p'EliteSacco@2025' elite_sacco -e "SELECT COUNT(*) FROM users;"

echo "8. Server Status:"
ps aux | grep "artisan serve"

echo "=== Diagnostic Complete ==="
```

Save as `diagnose.sh` and run:
```bash
bash diagnose.sh
```

---

## 💬 Getting Help

### Check These Resources

1. **Documentation**
   - SETUP_GUIDE.md
   - USER_GUIDE.md
   - API_DOCUMENTATION.md

2. **Code**
   - app/Http/Controllers/ - Business logic
   - app/Models/ - Data models
   - database/migrations/ - Database schema
   - resources/views/ - UI templates

3. **Logs**
   - storage/logs/laravel.log
   - Browser console (F12)
   - Network tab (F12)

4. **External Resources**
   - [Laravel Documentation](https://laravel.com/docs)
   - [MySQL Documentation](https://dev.mysql.com/doc/)
   - [Tailwind CSS](https://tailwindcss.com/docs)

---

## 🔐 Security Troubleshooting

### Suspicious Activity

**If you see unusual errors:**

```bash
# Check for hacks
grep -r "eval(" app/
grep -r "exec(" app/
grep -r "system(" app/

# Verify file permissions
find . -type f -perm 777 -ls

# Check recent file changes
find . -type f -newermt "1 hour ago" -ls
```

### Reset Security Keys
```bash
# Generate new APP_KEY
php artisan key:generate

# Verify in .env
grep APP_KEY .env
```

---

## 📞 Emergency Contacts

If system is down:

1. **Check Database**
   ```bash
   mysql -u root -p'EliteSacco@2025' -e "ping"
   ```

2. **Restart Services**
   ```bash
   sudo systemctl restart mysql
   sudo systemctl restart apache2  # if using Apache
   ```

3. **Backup Data**
   ```bash
   mysqldump -u root -p'EliteSacco@2025' elite_sacco > backup.sql
   ```

4. **Fresh Start**
   ```bash
   php artisan migrate:refresh --seed
   ```

---

## ✅ Health Check Commands

Run these regularly to ensure system health:

```bash
#!/bin/bash
echo "Elite SACCO Health Check"

# 1. Server is running
curl -s http://localhost:8000 > /dev/null && echo "✅ Server running" || echo "❌ Server down"

# 2. Database is responding
mysql -u root -p'EliteSacco@2025' -e "SELECT 1" > /dev/null && echo "✅ Database OK" || echo "❌ Database issue"

# 3. Storage is writable
touch storage/app/test.txt && rm storage/app/test.txt && echo "✅ Storage writable" || echo "❌ Storage permission issue"

# 4. Log file exists
[ -f storage/logs/laravel.log ] && echo "✅ Logs available" || echo "❌ No logs"

# 5. Configuration loaded
php artisan config:show APP_NAME | grep -q "Elite SACCO" && echo "✅ Config OK" || echo "❌ Config issue"

echo "Health check complete!"
```

---

**Last Updated:** December 27, 2025  
**Version:** 1.0  
**Status:** Ready for troubleshooting
