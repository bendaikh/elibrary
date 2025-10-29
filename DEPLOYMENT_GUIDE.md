# 🚀 eLibrary Deployment Guide for Hostinger

This guide will help you deploy your Laravel eLibrary application to Hostinger shared hosting.

## 📋 Prerequisites

- Hostinger hosting account with PHP 8.1+ support
- File Manager access or FTP client
- Domain name configured

## 📁 File Structure for Production

```
your-domain.com/
├── index.html              # Main redirect page
├── .htaccess              # Main server configuration
├── public/                # Laravel public directory
│   ├── .htaccess         # Laravel routing rules
│   ├── index.php         # Laravel entry point
│   └── build/            # Compiled assets
├── app/                   # Application code
├── config/                # Configuration files
├── database/              # Migrations and seeds
├── resources/             # Views, CSS, JS
├── routes/                # Route definitions
├── storage/               # Logs, cache, sessions
├── vendor/                # Composer dependencies
├── .env                   # Environment variables
├── artisan                # Laravel command line tool
└── composer.json          # Dependencies
```

## 🔧 Step-by-Step Deployment

### 1. Prepare Your Local Project

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Generate application key (if not set)
php artisan key:generate

# Clear and cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Build assets (if using Vite/Mix)
npm run build
```

### 2. Upload Files to Hostinger

#### Option A: Using File Manager
1. Login to your Hostinger control panel
2. Go to File Manager
3. Navigate to `public_html` directory
4. Upload all project files (except `node_modules` and `.git`)

#### Option B: Using FTP
1. Connect to your hosting via FTP
2. Upload all files to the root directory
3. Ensure proper file permissions (755 for directories, 644 for files)

### 3. Configure Environment Variables

Create/update `.env` file on your server:

```env
APP_NAME="eLibrary"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 4. Set Up Database

1. Go to Hostinger control panel
2. Navigate to MySQL Databases
3. Create a new database
4. Create a database user with full privileges
5. Update your `.env` file with database credentials

### 5. Run Database Migrations

Access your server via SSH or use Hostinger's terminal:

```bash
# Navigate to your project directory
cd public_html

# Run migrations
php artisan migrate --force

# Seed initial data (optional)
php artisan db:seed --force
```

### 6. Set File Permissions

```bash
# Set proper permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod 644 .env
```

### 7. Configure Web Server

The included `.htaccess` files will handle:
- URL rewriting for Laravel routes
- Security headers
- File compression
- Cache optimization
- Error handling

## 🔒 Security Considerations

### Files to Protect
- `.env` - Contains sensitive configuration
- `storage/` - Contains logs and cache
- `vendor/` - Contains dependencies
- `database/` - Contains migrations

### Security Features Included
- Blocked access to sensitive files
- Security headers (XSS protection, clickjacking prevention)
- MIME type sniffing prevention
- Directory traversal protection

## 🚀 Performance Optimization

### Included Optimizations
- Gzip compression for text files
- Browser caching for static assets
- Optimized autoloader
- Cached configurations
- Minified assets

### Additional Recommendations
1. Enable OPcache in PHP settings
2. Use a CDN for static assets
3. Implement database query optimization
4. Consider Redis for caching (if available)

## 🐛 Troubleshooting

### Common Issues

#### 1. 500 Internal Server Error
- Check file permissions
- Verify `.env` configuration
- Check error logs in `storage/logs/`

#### 2. Database Connection Error
- Verify database credentials in `.env`
- Ensure database exists and user has permissions
- Check if MySQL service is running

#### 3. CSS/JS Not Loading
- Clear browser cache
- Check if assets are in `public/build/`
- Verify file permissions

#### 4. Routes Not Working
- Ensure `.htaccess` files are uploaded
- Check if mod_rewrite is enabled
- Verify `APP_URL` in `.env`

### Debug Mode
To enable debug mode temporarily:
```env
APP_DEBUG=true
APP_ENV=local
```

**Remember to disable debug mode in production!**

## 📞 Support

If you encounter issues:
1. Check the error logs in `storage/logs/laravel.log`
2. Verify all files are uploaded correctly
3. Ensure proper file permissions
4. Contact Hostinger support for server-related issues

## ✅ Post-Deployment Checklist

- [ ] All files uploaded successfully
- [ ] Database configured and migrated
- [ ] Environment variables set correctly
- [ ] File permissions configured
- [ ] Website loads without errors
- [ ] All features working correctly
- [ ] SSL certificate installed (if using HTTPS)
- [ ] Debug mode disabled
- [ ] Error logging enabled
- [ ] Backup strategy in place

---

**Note**: This deployment guide is specifically tailored for Hostinger shared hosting. For VPS or dedicated servers, additional configuration may be required.
