# Deployment Guide - Growup Agro

## Table of Contents

- [Prerequisites](#prerequisites)
- [Server Requirements](#server-requirements)
- [Deployment Methods](#deployment-methods)
- [Manual Deployment](#manual-deployment)
- [Automated Deployment](#automated-deployment)
- [Environment Configuration](#environment-configuration)
- [Database Setup](#database-setup)
- [Web Server Configuration](#web-server-configuration)
- [SSL Certificate](#ssl-certificate)
- [Queue Configuration](#queue-configuration)
- [Cron Jobs](#cron-jobs)
- [Monitoring](#monitoring)
- [Backup Strategy](#backup-strategy)
- [Troubleshooting](#troubleshooting)

---

## Prerequisites

Before deploying, ensure you have:

- Server access (SSH)
- Domain name configured
- SSL certificate
- Database credentials
- API keys for third-party services (ShurjoPay, SMS service)
- Git access to repository

---

## Server Requirements

### Minimum Requirements

- **CPU:** 2 cores
- **RAM:** 4GB
- **Storage:** 20GB SSD
- **OS:** Ubuntu 20.04 LTS or higher
- **PHP:** 8.1 or higher
- **Web Server:** Apache 2.4+ or Nginx 1.18+
- **Database:** MySQL 8.0+ or MariaDB 10.3+
- **Node.js:** 16.x or higher

### Recommended for Production

- **CPU:** 4+ cores
- **RAM:** 8GB+
- **Storage:** 50GB+ SSD
- **Load Balancer:** For high traffic
- **CDN:** For static assets

---

## Deployment Methods

### 1. Manual Deployment
Step-by-step manual deployment process

### 2. Automated Deployment
Using deployment tools like Deployer, Envoyer, or CI/CD

### 3. Container Deployment
Using Docker and Docker Compose

---

## Manual Deployment

### Step 1: Server Setup

```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Install PHP 8.1 and extensions
sudo apt install php8.1 php8.1-fpm php8.1-cli php8.1-common \
php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl \
php8.1-gd php8.1-zip php8.1-bcmath -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js and npm
curl -fsSL https://deb.nodesource.com/setup_16.x | sudo -E bash -
sudo apt install -y nodejs

# Install MySQL
sudo apt install mysql-server -y
sudo mysql_secure_installation
```

### Step 2: Clone Repository

```bash
# Navigate to web root
cd /var/www

# Clone repository
git clone https://github.com/yourusername/growupagro.git
cd growupagro

# Set proper permissions
sudo chown -R www-data:www-data /var/www/growupagro
sudo chmod -R 755 /var/www/growupagro
sudo chmod -R 775 /var/www/growupagro/storage
sudo chmod -R 775 /var/www/growupagro/bootstrap/cache
```

### Step 3: Install Dependencies

```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install JavaScript dependencies
npm install

# Build assets
npm run build
```

### Step 4: Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Edit environment variables
nano .env
```

**Configure `.env` file:**

```env
APP_NAME="Growup Agro"
APP_ENV=production
APP_KEY=base64:GENERATED_KEY
APP_DEBUG=false
APP_URL=https://growupagro.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=growup_production
DB_USERNAME=growup_user
DB_PASSWORD=secure_password

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@growupagro.com
MAIL_FROM_NAME="${APP_NAME}"

# Payment Gateway
SHURJOPAY_USERNAME=your_username
SHURJOPAY_PASSWORD=your_password
SHURJOPAY_MERCHANT_ID=your_merchant_id

# SMS Service
SMS_API_KEY=your_sms_api_key
SMS_SENDER_ID=GrowupAgro
```

### Step 5: Database Setup

```bash
# Create database
mysql -u root -p

# In MySQL shell:
CREATE DATABASE growup_production;
CREATE USER 'growup_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON growup_production.* TO 'growup_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Run migrations
php artisan migrate --force

# Seed database (if needed)
php artisan db:seed --force
```

### Step 6: Create Storage Link

```bash
php artisan storage:link
```

### Step 7: Optimize Application

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

---

## Web Server Configuration

### Nginx Configuration

Create file: `/etc/nginx/sites-available/growupagro`

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name growupagro.com www.growupagro.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name growupagro.com www.growupagro.com;
    
    root /var/www/growupagro/public;
    index index.php index.html index.htm;

    # SSL Configuration
    ssl_certificate /etc/ssl/certs/growupagro.crt;
    ssl_certificate_key /etc/ssl/private/growupagro.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;

    # Logging
    access_log /var/log/nginx/growupagro-access.log;
    error_log /var/log/nginx/growupagro-error.log;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;

    # Gzip Compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/x-javascript application/xml+rss application/json;

    # Laravel Routes
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP Configuration
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        
        # Prevent PHP scripts from being executed in upload folder
        location ~ ^/storage/.*\.php$ {
            deny all;
        }
    }

    # Deny access to hidden files
    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Cache static assets
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

**Enable site:**

```bash
sudo ln -s /etc/nginx/sites-available/growupagro /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### Apache Configuration

Create file: `/etc/apache2/sites-available/growupagro.conf`

```apache
<VirtualHost *:80>
    ServerName growupagro.com
    ServerAlias www.growupagro.com
    Redirect permanent / https://growupagro.com/
</VirtualHost>

<VirtualHost *:443>
    ServerName growupagro.com
    ServerAlias www.growupagro.com
    DocumentRoot /var/www/growupagro/public

    # SSL Configuration
    SSLEngine on
    SSLCertificateFile /etc/ssl/certs/growupagro.crt
    SSLCertificateKeyFile /etc/ssl/private/growupagro.key
    
    <Directory /var/www/growupagro/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    # Logging
    ErrorLog ${APACHE_LOG_DIR}/growupagro-error.log
    CustomLog ${APACHE_LOG_DIR}/growupagro-access.log combined

    # Security Headers
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-XSS-Protection "1; mode=block"
</VirtualHost>
```

**Enable site and modules:**

```bash
sudo a2enmod rewrite ssl headers
sudo a2ensite growupagro.conf
sudo apache2ctl configtest
sudo systemctl restart apache2
```

---

## SSL Certificate

### Using Let's Encrypt (Free)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx -y

# For Nginx
sudo certbot --nginx -d growupagro.com -d www.growupagro.com

# For Apache
sudo certbot --apache -d growupagro.com -d www.growupagro.com

# Auto-renewal
sudo certbot renew --dry-run
```

### Manual SSL Certificate

Place certificate files in:
- Certificate: `/etc/ssl/certs/growupagro.crt`
- Private Key: `/etc/ssl/private/growupagro.key`

---

## Queue Configuration

### Install Redis

```bash
sudo apt install redis-server -y
sudo systemctl enable redis-server
sudo systemctl start redis-server
```

### Configure Supervisor for Queue Workers

Create file: `/etc/supervisor/conf.d/growupagro-worker.conf`

```ini
[program:growupagro-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/growupagro/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasign=TERM
stopwaitsecs=3600
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/growupagro/storage/logs/worker.log
stopwaitsecs=3600
```

**Start Supervisor:**

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start growupagro-worker:*
```

---

## Cron Jobs

Add to crontab:

```bash
sudo crontab -e -u www-data
```

Add this line:

```
* * * * * cd /var/www/growupagro && php artisan schedule:run >> /dev/null 2>&1
```

---

## Monitoring

### Application Monitoring

Install Laravel Telescope (for staging):

```bash
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

### Server Monitoring

```bash
# Install monitoring tools
sudo apt install htop iotop nethogs -y

# Check logs
tail -f /var/log/nginx/growupagro-error.log
tail -f /var/www/growupagro/storage/logs/laravel.log
```

---

## Backup Strategy

### Database Backup

Create backup script: `/usr/local/bin/backup-growupagro.sh`

```bash
#!/bin/bash

# Configuration
DB_NAME="growup_production"
DB_USER="growup_user"
DB_PASS="secure_password"
BACKUP_DIR="/backups/growupagro"
DATE=$(date +%Y%m%d_%H%M%S)

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Backup files
tar -czf $BACKUP_DIR/files_$DATE.tar.gz /var/www/growupagro/storage

# Delete backups older than 30 days
find $BACKUP_DIR -type f -mtime +30 -delete

echo "Backup completed: $DATE"
```

Make executable and add to cron:

```bash
sudo chmod +x /usr/local/bin/backup-growupagro.sh
sudo crontab -e

# Add daily backup at 2 AM
0 2 * * * /usr/local/bin/backup-growupagro.sh
```

---

## Troubleshooting

### Common Issues

**Issue: 500 Internal Server Error**

```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Check web server logs
sudo tail -f /var/log/nginx/growupagro-error.log

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

**Issue: Permission Denied**

```bash
sudo chown -R www-data:www-data /var/www/growupagro
sudo chmod -R 755 /var/www/growupagro
sudo chmod -R 775 /var/www/growupagro/storage
sudo chmod -R 775 /var/www/growupagro/bootstrap/cache
```

**Issue: Queue not processing**

```bash
# Check supervisor status
sudo supervisorctl status growupagro-worker:*

# Restart workers
sudo supervisorctl restart growupagro-worker:*

# Check worker logs
tail -f /var/www/growupagro/storage/logs/worker.log
```

**Issue: Database connection failed**

```bash
# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check MySQL is running
sudo systemctl status mysql

# Check credentials in .env file
```

---

## Security Checklist

- [ ] `APP_DEBUG=false` in production
- [ ] Strong database passwords
- [ ] SSL certificate installed
- [ ] Firewall configured (UFW)
- [ ] Regular backups enabled
- [ ] Security headers configured
- [ ] File permissions set correctly
- [ ] Rate limiting enabled
- [ ] Failed login attempts monitored
- [ ] Regular security updates

---

## Performance Optimization

```bash
# Enable OPcache
sudo nano /etc/php/8.1/fpm/php.ini

# Add/uncomment:
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
opcache.revalidate_freq=60

# Restart PHP-FPM
sudo systemctl restart php8.1-fpm

# Optimize Composer autoloader
composer dump-autoload --optimize --classmap-authoritative
```

---

## Rollback Procedure

If deployment fails:

```bash
# Revert to previous version
cd /var/www/growupagro
git log --oneline -5  # Find previous commit
git checkout <previous-commit-hash>

# Reinstall dependencies
composer install --no-dev
npm install && npm run build

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Restart services
sudo systemctl restart nginx
sudo supervisorctl restart growupagro-worker:*
```

---

**For support, contact:** devops@growupagro.com
