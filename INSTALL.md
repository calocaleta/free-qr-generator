# Installation Guide

## Quick Start

### Step 1: Install Composer (if not already installed)

**Windows:**
Download and run the installer from [getcomposer.org](https://getcomposer.org/download/)

**Linux/Mac:**
```bash
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
php -r "unlink('composer-setup.php');"
sudo mv composer.phar /usr/local/bin/composer
```

### Step 2: Install Project Dependencies

Navigate to the project directory and run:

```bash
composer install
```

This will install the Endroid QR Code library and all dependencies.

### Step 3: Verify PHP Extensions

Make sure you have these PHP extensions enabled:
- `gd` or `imagick` (for image processing)
- `zip` (for batch generation)
- `mbstring` (for character encoding)

Check with:
```bash
php -m | grep -E 'gd|imagick|zip|mbstring'
```

Enable if missing (example for Ubuntu/Debian):
```bash
sudo apt-get install php-gd php-zip php-mbstring
sudo systemctl restart apache2
```

### Step 4: Set Permissions

```bash
# Make directories readable
chmod 755 .
chmod 755 assets
chmod 755 assets/css
chmod 755 assets/js

# Make files readable
chmod 644 *.php
chmod 644 assets/css/*.css
chmod 644 assets/js/*.js
```

### Step 5: Configure Web Server

#### Apache

The `.htaccess` file is already configured. Just make sure `mod_rewrite` is enabled:

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Nginx

Add this to your server configuration:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/qr;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    # Deny access to sensitive files
    location ~ /\.(ht|git|env) {
        deny all;
    }
}
```

### Step 6: Test Installation

1. Open your browser and navigate to your domain
2. Try generating a simple URL QR code
3. Test customization options
4. Try batch generation
5. Download in different formats

## Troubleshooting

### "Class not found" errors
Run `composer install` again

### "Permission denied" errors
Check file/directory permissions with `ls -la`

### QR codes not generating
- Check PHP error log: `tail -f /var/log/apache2/error.log`
- Verify GD/Imagick extension is loaded: `php -m | grep gd`
- Check tmp directory is writable: `ls -ld /tmp`

### Batch download not working
- Verify ZIP extension: `php -m | grep zip`
- Check disk space: `df -h`
- Verify tmp directory permissions

### Session errors
Create a sessions directory and make it writable:
```bash
mkdir sessions
chmod 700 sessions
```

Then update php.ini or add to your PHP files:
```php
session_save_path('./sessions');
```

## Production Deployment

### Security Checklist
- [ ] Enable HTTPS (Let's Encrypt/Certbot)
- [ ] Set `display_errors = Off` in php.ini
- [ ] Set `log_errors = On` in php.ini
- [ ] Configure firewall (UFW/iptables)
- [ ] Regular backups
- [ ] Keep dependencies updated (`composer update`)
- [ ] Monitor error logs

### Performance Optimization
- [ ] Enable OPcache in php.ini
- [ ] Configure Gzip compression
- [ ] Set up CDN for static assets (optional)
- [ ] Enable browser caching
- [ ] Consider adding Redis for session storage (high traffic)

### HTTPS Configuration (Let's Encrypt)

```bash
# Install Certbot
sudo apt-get install certbot python3-certbot-apache

# Get certificate
sudo certbot --apache -d yourdomain.com

# Auto-renewal (cron)
sudo crontab -e
# Add: 0 3 * * * certbot renew --quiet
```

### Environment Variables (Optional)

Create a `.env` file for sensitive configuration:

```env
APP_ENV=production
APP_DEBUG=false
SESSION_LIFETIME=120
MAX_BATCH_SIZE=100
```

Then load it in your PHP files:
```php
// Simple .env loader
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && $line[0] !== '#') {
            putenv($line);
        }
    }
}
```

## Updating

To update dependencies:

```bash
composer update
```

To update the application, pull latest changes:

```bash
git pull origin main
composer install
```

## Support

- Check README.md for documentation
- Review code comments
- Check PHP error logs
- Open an issue on GitHub

---

For more information, see [README.md](README.md)
