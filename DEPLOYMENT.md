# Deployment Guide for BukuKu Digital

## Server Requirements

- PHP >= 8.2
- MySQL >= 8.0 or MariaDB >= 10.2
- Composer
- Node.js and NPM
- Apache or Nginx web server

## Deployment Steps

### 1. Clone the Repository

```bash
git clone <repository-url> bukuku-digital
cd bukuku-digital
```

### 2. Install PHP Dependencies

```bash
composer install --optimize-autoloader --no-dev
```

### 3. Install JavaScript Dependencies

```bash
npm install
npm run build
```

### 4. Environment Configuration

Copy the `.env.example` file to `.env`:

```bash
cp .env.example .env
```

Configure the following environment variables in `.env`:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `DB_DATABASE=` (your database name)
- `DB_USERNAME=` (your database username)
- `DB_PASSWORD=` (your database password)

Generate application key:

```bash
php artisan key:generate
```

### 5. Database Setup

Run database migrations:

```bash
php artisan migrate --force
```

### 6. Storage Link

Create symbolic link for storage:

```bash
php artisan storage:link
```

### 7. Cache Optimization

Optimize the application:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 8. Web Server Configuration

#### Apache

Ensure mod_rewrite is enabled and use the provided `.htaccess` file.

#### Nginx

Use the following configuration:

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/bukuku-digital/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 9. File Permissions

Ensure the following directories are writable by the web server:

- `storage/`
- `bootstrap/cache/`

```bash
chmod -R 775 storage bootstrap/cache
```

### 10. SSL Certificate (Recommended)

For production environments, configure SSL certificate using Let's Encrypt or similar service.

## Post-Deployment Checklist

- [ ] Verify application loads correctly
- [ ] Test user registration and login
- [ ] Test all major features (transactions, categories, reports, insights)
- [ ] Verify file uploads work correctly
- [ ] Test PDF export functionality
- [ ] Confirm email notifications function (if implemented)
- [ ] Check mobile responsiveness
- [ ] Verify analytics/tracking scripts (if implemented)
- [ ] Test backup procedures
- [ ] Document deployment in version control

## Maintenance

Regular maintenance tasks:

```bash
# Clear caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Update dependencies
composer update
npm update

# Run migrations (if any)
php artisan migrate --force
```

## Backup Strategy

Regular backups should include:

1. Database dump
2. Storage directory contents (uploaded files)
3. Application code (Git repository)

## Monitoring

Recommended monitoring tools:

- Server monitoring (CPU, memory, disk space)
- Application performance monitoring
- Error tracking (e.g., Sentry)
- Uptime monitoring