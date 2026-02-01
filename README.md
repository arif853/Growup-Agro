# 🌾 Growup Agro - Agricultural Investment & E-commerce Platform

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)

**A comprehensive multi-module Laravel application for agricultural business management, investment tracking, and e-commerce operations.**

[Features](#-features) • [Installation](#-installation) • [Documentation](#-documentation) • [Architecture](#-architecture) • [Tech Stack](#-tech-stack)

</div>

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Key Features](#-features)
- [Technology Stack](#-tech-stack)
- [System Requirements](#-system-requirements)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Module Overview](#-module-overview)
- [Database Schema](#-database-schema)
- [API Documentation](#-api-documentation)
- [Architecture](#-architecture)
- [Security](#-security)
- [Testing](#-testing)
- [Deployment](#-deployment)
- [Contributing](#-contributing)
- [License](#-license)

---

## 🎯 Overview

**Growup Agro** is a sophisticated enterprise-level Laravel application designed to manage agricultural investment projects, e-commerce operations, property management, and comprehensive accounting systems. The platform serves multiple stakeholders including administrators, investors, farmers, and customers through distinct modules and role-based access control.

### 🎪 Live Demo
> Add your live demo link here

### 📸 Screenshots
> Add screenshots of your application here

---

## ✨ Features

### 🔐 Authentication & Authorization
- **Multi-Guard Authentication System**
  - Admin authentication with separate dashboard
  - Investor portal with dedicated authentication
  - Customer/User authentication for e-commerce
- **Role-Based Access Control (RBAC)** using Spatie Laravel Permission
- **Password Reset** functionality for all user types
- **Email Verification** system
- **Login Activity Tracking** for security monitoring

### 💼 Investment Management Module
- **Project Management**
  - Create and manage agricultural investment projects
  - Project categorization and configuration
  - Business types and investment types
  - Project status tracking and reporting
- **Investor Portal**
  - Complete investor registration and KYC
  - Dashboard with investment overview
  - Investment history tracking
  - Certificate generation (PDF)
  - Digital wallet system
- **Wallet & Transaction System**
  - Deposit and withdrawal requests
  - Transaction history
  - Wallet recharge functionality
  - Admin approval workflow
- **Investment Reporting**
  - Comprehensive financial reports
  - Project-wise investor lists
  - Investment analytics

### 🛒 E-commerce Module
- **Product Management**
  - Product catalog with categories and brands
  - Multiple product images
  - Inventory management
  - Product variants and pricing
- **Order Management**
  - Complete order processing workflow
  - Order status tracking (Pending, Completed, Returned, Cancelled)
  - Order details and history
- **Customer Management**
  - Customer profiles
  - Order history
  - Loyalty points system
- **Payment Integration**
  - ShurjoPay payment gateway integration
  - SMS notifications via Shurjomukhi

### 🏢 Property Management Module
- **Property Listing**
  - Create and manage properties
  - Property categorization
- **Property Packages**
  - Package creation with details
  - Pricing and availability
  - Order tracking
- **Property Orders**
  - Customer order management
  - Order status tracking

### 📊 Accounting Module
- **Chart of Accounts (COA)**
  - Hierarchical account structure
  - Master COA management
  - Project-specific COA assignment
- **Cash & Bank Management**
  - Cash account tracking
  - Bank account management
  - Account reconciliation
- **Expense Management**
  - Expense recording and categorization
  - Expense voucher generation
  - Expense reports with PDF export
  - Budget tracking
- **Financial Reporting**
  - Comprehensive financial statements
  - Currency type management

### 🌐 Website/CMS Module
- **Content Management**
  - About Us pages with keypoints
  - Company history timeline
  - Purpose and achievements
  - FAQ management
- **Blog System**
  - Blog posts with categories
  - Rich text content
  - Featured images
- **News & Articles**
  - News management with categories
  - Publication scheduling
- **Gallery & Media**
  - Photo albums
  - Gallery management
  - Plastic gallery (specialized content)
- **Team Management**
  - Board of Directors
  - Advisory Committee
  - Governing Body
  - Staff members
- **NGO Activities**
  - Activity tracking and showcasing
  - Impact stories
- **Frontend Pages**
  - Dynamic homepage with sliders
  - Testimonials
  - Client logos
  - Counters and achievements
  - Contact form with message management
- **SEO Management**
  - Meta tags configuration
  - Social media integration

### 📜 Certificate Management
- **Digital Certificates**
  - Project investment certificates
  - Tax certificates
  - PDF generation with custom templates
  - Certificate verification system

### 👨‍🌾 Farmer Management
- **Farmer Registry**
  - Complete farmer profiles
  - Contact information
  - Location tracking (Division, District, Upazila)
  - NID verification
  - Document management

### ⚙️ System Configuration
- **Branch Management**
  - Multi-branch support
  - Branch-specific configurations
- **Prefix Configuration**
  - Invoice number prefixes
  - Certificate prefixes
  - Custom number series
- **Additional Setups**
  - System-wide configurations
  - Company information
  - General settings

### 📧 Notifications
- **Email Notifications**
  - Investment confirmations
  - Order notifications
  - Password resets
  - System alerts
- **SMS Integration**
  - Transaction alerts
  - OTP verification

### 🔍 Additional Features
- **Location Management**
  - Bangladesh administrative divisions
  - Districts and Upazilas
  - Location-based filtering
- **Cover Images**
  - Dynamic cover images for different pages
  - Image management system
- **Terms & Privacy**
  - Terms and Conditions
  - Privacy Policy management
- **Contact Messages**
  - Contact form submissions
  - Message management system
- **Advertisement Management**
  - Banner management
  - Ad placement control

---

## 🛠 Tech Stack

### Backend
- **Framework:** Laravel 10.x
- **Language:** PHP 8.1+
- **Authentication:** Laravel Sanctum, Laravel Breeze
- **Database ORM:** Eloquent
- **Migrations:** Laravel Migrations
- **Queue:** Laravel Queue

### Frontend
- **CSS Framework:** TailwindCSS 3.x
- **JavaScript Framework:** Alpine.js 3.x
- **Build Tool:** Vite 4.x
- **Icons:** TailwindCSS Forms

### Database
- **Primary:** MySQL 8.0
- **Query Builder:** Laravel Eloquent ORM

### Key Packages
- **spatie/laravel-permission** (v6.16) - Role and permission management
- **yajra/laravel-datatables** (v10) - Server-side DataTables
- **carlos-meneses/laravel-mpdf** (v2.1) - PDF generation
- **butschster/meta-tags** (v3.2) - SEO meta tags management
- **shurjomukhi/shurjopay-plugin-php** - Payment gateway
- **xenon/laravelbdsms** - SMS service

### Development Tools
- **laravel/tinker** - REPL for Laravel
- **laravel/pint** - PHP code style fixer
- **phpunit/phpunit** - Testing framework
- **fakerphp/faker** - Data generation

---

## 💻 System Requirements

- **PHP:** >= 8.1
- **Composer:** >= 2.x
- **Node.js:** >= 16.x
- **NPM/Yarn:** Latest stable version
- **MySQL:** >= 8.0 or MariaDB >= 10.3
- **Web Server:** Apache/Nginx
- **Extensions:**
  - OpenSSL PHP Extension
  - PDO PHP Extension
  - Mbstring PHP Extension
  - Tokenizer PHP Extension
  - XML PHP Extension
  - Ctype PHP Extension
  - JSON PHP Extension
  - BCMath PHP Extension
  - GD PHP Extension

---

## 📥 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/growupagro.git
cd growupagro
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install JavaScript Dependencies

```bash
npm install
```

### 4. Environment Configuration

```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Configure Database

Edit your `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=growup-v2
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 6. Run Migrations

```bash
# Run all migrations
php artisan migrate

# (Optional) Seed the database with sample data
php artisan db:seed
```

### 7. Storage Link

```bash
# Create symbolic link for storage
php artisan storage:link
```

### 8. Build Frontend Assets

```bash
# For development
npm run dev

# For production
npm run build
```

### 9. Start Development Server

```bash
# Start Laravel development server
php artisan serve

# The application will be available at http://localhost:8000
```

### 10. Configure Additional Services

#### Payment Gateway (ShurjoPay)
```env
SHURJOPAY_USERNAME=your_username
SHURJOPAY_PASSWORD=your_password
SHURJOPAY_MERCHANT_ID=your_merchant_id
```

#### SMS Service
```env
SMS_API_KEY=your_sms_api_key
SMS_SENDER_ID=your_sender_id
```

#### Mail Configuration
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@growupagro.com
MAIL_FROM_NAME="${APP_NAME}"
```

---

## ⚙️ Configuration

### File System Configuration

The application uses Laravel's file system. Configure in `config/filesystems.php`:

```php
'disks' => [
    'public' => [
        'driver' => 'local',
        'root' => storage_path('app/public'),
        'url' => env('APP_URL').'/storage',
        'visibility' => 'public',
    ],
],
```

### Queue Configuration

For asynchronous job processing:

```bash
# Start queue worker
php artisan queue:work

# For production (use Supervisor)
# See: https://laravel.com/docs/10.x/queues#supervisor-configuration
```

### Cache Configuration

```bash
# Clear all caches
php artisan optimize:clear

# Cache routes, config, and views
php artisan optimize
```

---

## 📦 Module Overview

### Directory Structure

```
growupagro/
├── app/
│   ├── Console/          # Artisan commands
│   ├── Exceptions/       # Exception handlers
│   ├── Helpers/          # Helper functions
│   ├── Http/
│   │   ├── Controllers/  # Application controllers
│   │   ├── Middleware/   # HTTP middleware
│   │   └── Requests/     # Form request validation
│   ├── Models/           # Eloquent models
│   │   ├── Admin/        # Admin models
│   │   ├── Ecommerce/    # E-commerce models
│   │   ├── Investment/   # Investment models
│   │   └── Website/      # Website/CMS models
│   ├── Notifications/    # Notification classes
│   ├── Providers/        # Service providers
│   ├── Services/         # Business logic services
│   └── View/             # View composers
├── config/               # Configuration files
├── database/
│   ├── migrations/       # Database migrations
│   ├── seeders/          # Database seeders
│   └── factories/        # Model factories
├── public/               # Public assets
├── resources/
│   ├── css/              # CSS files
│   ├── js/               # JavaScript files
│   └── views/            # Blade templates
│       ├── admin/        # Admin views
│       ├── investor/     # Investor portal views
│       ├── frontend/     # Public website views
│       └── pdfs/         # PDF templates
├── routes/               # Route definitions
│   ├── web.php           # Web routes
│   ├── api.php           # API routes
│   ├── investment.php    # Investment routes
│   ├── ecommerce.php     # E-commerce routes
│   ├── properties.php    # Property routes
│   └── accounting.php    # Accounting routes
├── storage/              # File storage
└── tests/                # Test files
```

### Route Modules

The application uses modular routing:

- **web.php** - Main website and frontend routes
- **investment.php** - Investment management routes
- **ecommerce.php** - E-commerce routes
- **properties.php** - Property management routes
- **accounting.php** - Accounting and finance routes
- **api.php** - RESTful API routes

---

## 🗄️ Database Schema

### Key Models and Relationships

#### Investment Module
- **Investor** - Investor profile and authentication
- **Project** - Agricultural investment projects
- **ProjectInvestment** - Investor-Project relationship
- **Certificate** - Investment certificates
- **Wallet** - Investor wallet balances
- **Transaction** - Financial transactions

#### E-commerce Module
- **Product** - Product catalog
- **Category** - Product categories
- **Brand** - Product brands
- **ProductOrder** - Customer orders
- **Customer** - Customer profiles
- **LoyaltyPoints** - Loyalty program

#### Property Module
- **Property** - Property listings
- **PropertyPackage** - Property packages
- **PropertyOrder** - Property purchase orders

#### Accounting Module
- **ChartOfAccount** - COA hierarchy
- **Expense** - Expense records
- **ExpenseCategory** - Expense categorization
- **CashAndBankAccount** - Account management

#### Website/CMS Module
- **Blog** - Blog posts
- **News** - News articles
- **Slider** - Homepage sliders
- **Testimonial** - Customer testimonials
- **Gallery** - Photo galleries
- **Contact** - Contact information

#### Core Models
- **User** - System users
- **UserRole** - User roles
- **Permission** - System permissions
- **Division/District/Upazila** - Location data
- **Farmer** - Farmer profiles

### Database Diagram
> Consider adding an ER diagram here using tools like dbdiagram.io or MySQL Workbench

---

## 🔌 API Documentation

### Authentication Endpoints

```
POST /api/login              - User authentication
POST /api/register           - User registration
POST /api/logout             - User logout
POST /api/password/forgot    - Password reset request
POST /api/password/reset     - Password reset
```

### Investment API

```
GET  /api/projects           - List all projects
GET  /api/projects/{id}      - Project details
POST /api/investments        - Create investment
GET  /api/investments        - List user investments
GET  /api/wallet             - Wallet balance
POST /api/wallet/deposit     - Deposit request
```

### E-commerce API

```
GET  /api/products           - List products
GET  /api/products/{id}      - Product details
POST /api/cart/add           - Add to cart
POST /api/orders             - Create order
GET  /api/orders             - List user orders
GET  /api/orders/{id}        - Order details
```

> Full API documentation available at `/api/documentation` (coming soon)

---

## 🏗 Architecture

### Design Patterns

- **MVC Pattern** - Model-View-Controller architecture
- **Repository Pattern** - Data abstraction layer (in services)
- **Service Pattern** - Business logic separation
- **Observer Pattern** - Event-driven notifications
- **Middleware Pattern** - Request filtering and authentication

### Authentication Architecture

```
┌─────────────┐
│   Browser   │
└──────┬──────┘
       │
       ▼
┌─────────────────────────────────────┐
│         Route Middleware             │
│  ┌──────────┬──────────┬──────────┐ │
│  │  Guest   │   Auth   │   Role   │ │
│  └──────────┴──────────┴──────────┘ │
└────────────┬────────────────────────┘
             │
    ┌────────┴────────┐
    │                 │
    ▼                 ▼
┌──────────┐    ┌──────────┐
│  Admin   │    │ Investor │
│  Guard   │    │  Guard   │
└──────────┘    └──────────┘
```

### Multi-Tenancy Support

The application supports multi-branch operations with centralized administration.

### Security Features

- **CSRF Protection** - All forms protected
- **SQL Injection Prevention** - Eloquent ORM parameterized queries
- **XSS Protection** - Blade templating auto-escaping
- **Password Hashing** - Bcrypt algorithm
- **API Rate Limiting** - Throttle middleware
- **Role-Based Access Control** - Spatie Permission package
- **Input Validation** - Form Request validation
- **Secure Password Reset** - Token-based reset

---

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage

# Run PHPUnit directly
./vendor/bin/phpunit
```

### Test Structure

```
tests/
├── Feature/          # Feature tests
│   ├── AuthTest.php
│   ├── InvestmentTest.php
│   └── EcommerceTest.php
└── Unit/             # Unit tests
    ├── ModelTest.php
    └── ServiceTest.php
```

---

## 🚀 Deployment

### Production Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Generate new `APP_KEY`
- [ ] Configure proper database credentials
- [ ] Set up SSL certificate (HTTPS)
- [ ] Configure mail service
- [ ] Set up queue worker (Supervisor)
- [ ] Configure backup system
- [ ] Set up monitoring (Laravel Telescope/Horizon)
- [ ] Optimize application:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

### Server Configuration

#### Apache

```apache
<VirtualHost *:80>
    ServerName growupagro.com
    DocumentRoot /var/www/growupagro/public

    <Directory /var/www/growupagro/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx

```nginx
server {
    listen 80;
    server_name growupagro.com;
    root /var/www/growupagro/public;

    add_header X-Frame-Options "SAMEORIGIN";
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
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Queue Worker (Supervisor)

```ini
[program:growupagro-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/growupagro/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/growupagro/storage/logs/worker.log
stopwaitsecs=3600
```

### Backup Strategy

```bash
# Database backup
php artisan backup:run

# Schedule automatic backups in Console/Kernel.php
$schedule->command('backup:clean')->daily()->at('01:00');
$schedule->command('backup:run')->daily()->at('02:00');
```

---

## 🤝 Contributing

We welcome contributions! Please follow these guidelines:

### Development Workflow

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Coding Standards

- Follow PSR-12 coding standards
- Use Laravel best practices
- Write meaningful commit messages
- Add tests for new features
- Update documentation

### Code Style

```bash
# Run PHP CS Fixer
./vendor/bin/pint

# Run static analysis
./vendor/bin/phpstan analyse
```

For detailed guidelines, see [CONTRIBUTING.md](CONTRIBUTING.md)

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👨‍💻 Author

**Your Name**
- GitHub: [@yourusername](https://github.com/yourusername)
- LinkedIn: [Your Profile](https://linkedin.com/in/yourprofile)
- Email: your.email@example.com

---

## 🙏 Acknowledgments

- Laravel Framework Team
- Spatie for amazing Laravel packages
- TailwindCSS Team
- The open-source community

---

## 📞 Support

For support, email support@growupagro.com or join our Slack channel.

---

## 🗺️ Roadmap

### Version 2.0 (Planned)
- [ ] Mobile application (Flutter/React Native)
- [ ] Real-time notifications using WebSockets
- [ ] Advanced analytics dashboard
- [ ] Multi-language support
- [ ] Cryptocurrency payment integration
- [ ] AI-powered investment recommendations
- [ ] Farmer mobile app
- [ ] Advanced reporting with charts
- [ ] Integration with accounting software
- [ ] WhatsApp notification integration

### Version 1.5 (In Progress)
- [ ] API documentation with Swagger
- [ ] Advanced search and filtering
- [ ] Export functionality for all modules
- [ ] Automated testing coverage > 80%

---

## 📊 Project Statistics

- **Models:** 40+
- **Controllers:** 60+
- **Routes:** 200+
- **Migrations:** 50+
- **Blade Templates:** 100+

---

## 🔗 Related Projects

- [Project Name](https://github.com/link) - Description

---

<div align="center">

**⭐ Star this repo if you find it useful!**

Made with ❤️ for the agricultural community

[Report Bug](https://github.com/yourusername/growupagro/issues) • [Request Feature](https://github.com/yourusername/growupagro/issues)

</div>
