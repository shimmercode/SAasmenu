# Digital Menu SaaS Platform

A complete multi-tenant SaaS platform for digital QR menu management.

## Features

- ✅ Multi-tenant architecture with complete data isolation
- ✅ Subscription & billing system
- ✅ 13 unique professional themes
- ✅ Customer dashboard for menu management
- ✅ Super admin panel
- ✅ QR code generation
- ✅ Domain management (subdomain + custom domain)
- ✅ Media library with image management
- ✅ Payment gateway integration (Zarinpal, IDPay)
- ✅ Persian RTL support
- ✅ cPanel compatible deployment

## Requirements

- PHP 8.2+ (8.3 recommended)
- MySQL 8.0+
- Apache with mod_rewrite
- Node.js 20+ (for development only)

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/yourusername/digital-menu-saas.git
cd digital-menu-saas
```

### 2. Install PHP dependencies

```bash
composer install --no-dev --optimize-autoloader
```

### 3. Install Node dependencies

```bash
npm install
```

### 4. Configure environment

```bash
cp .env.example .env
```

Edit `.env` and set your database credentials and other settings.

### 5. Run database migrations

```bash
php scripts/migrate.php
```

### 6. Build frontend assets

```bash
npm run build
```

### 7. Set permissions

```bash
chmod -R 775 storage
chmod -R 775 public/uploads
```

### 8. Configure Apache

Add this to your Apache configuration:

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias *.yourdomain.com
    DocumentRoot /path/to/project/public
    
    <Directory /path/to/project/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### 9. Setup cron job

```bash
# Check subscription expiry every hour
0 * * * * cd /path/to/project && php scripts/check-subscriptions.php >> /dev/null 2>&1
```

## Default Credentials

**Super Admin:**
- Email: admin@platform.com
- Password: admin123

**Change immediately after first login!**

## Project Structure

```
saas-platform/
├── app/
│   ├── Controllers/       # HTTP Controllers
│   ├── Core/              # Core framework classes
│   ├── Models/            # Eloquent-like models
│   └── Support/           # Helper functions
├── config/                # Configuration files
├── database/
│   └── migrations/        # SQL migrations
├── public/                # Public entry point
├── resources/
│   ├── js/                # Vue 3 frontend
│   └── views/             # Blade templates
├── routes/                # API routes
├── storage/               # Logs, cache, uploads
└── tests/                 # PHPUnit tests
```

## API Documentation

### Authentication

**Login:**
```
POST /api/auth/login
{
    "email": "user@example.com",
    "password": "password"
}
```

**Register:**
```
POST /api/auth/register
{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password",
    "password_confirmation": "password"
}
```

**Get Current User:**
```
GET /api/auth/me
```

### Categories

**List Categories:**
```
GET /api/categories
```

**Create Category:**
```
POST /api/categories
{
    "name": "Hot Coffee",
    "description": "Our hot coffee selection"
}
```

### Products

**List Products:**
```
GET /api/products
```

**Create Product:**
```
POST /api/products
{
    "name": "Espresso",
    "description": "Strong coffee shot",
    "price": 50000,
    "category_id": 1
}
```

## License

Proprietary - All rights reserved.

## Support

For support, email support@yourdomain.com
