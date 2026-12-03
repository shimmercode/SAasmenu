#!/bin/bash
# Deployment script for cPanel

echo "╔══════════════════════════════════════════╗"
echo "║  Digital Menu SaaS - Deployment          ║"
echo "╚══════════════════════════════════════════╝"
echo ""

# Check if .env exists
if [ ! -f .env ]; then
    echo "❌ .env file not found!"
    echo "Copy .env.example to .env and configure it first:"
    echo "  cp .env.example .env"
    echo "  nano .env"
    exit 1
fi

# Install PHP dependencies
echo "Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader

# Install Node dependencies
echo "Installing Node dependencies..."
npm install

# Build frontend
echo "Building frontend..."
npm run build

# Run migrations
echo "Running database migrations..."
php scripts/migrate.php

# Set permissions
echo "Setting permissions..."
chmod -R 775 storage
chmod -R 775 public/uploads

echo ""
echo "✅ Deployment completed!"
echo ""
echo "Next steps:"
echo "1. Configure your web server (Apache)"
echo "2. Setup wildcard DNS for subdomains"
echo "3. Configure SSL certificates"
echo "4. Test the application"
