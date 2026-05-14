#!/bin/bash
# Installation script for CakeERP

echo "🎂 CakeERP Installation Script"
echo "================================"

# Check PHP version
echo -n "Checking PHP... "
php -v > /dev/null 2>&1
if [ $? -eq 0 ]; then
    echo "✅ PHP found"
else
    echo "❌ PHP not found. Please install PHP 8.x"
    exit 1
fi

# Check if MySQL is available
echo -n "Checking MySQL... "
mysql --version > /dev/null 2>&1
if [ $? -eq 0 ]; then
    echo "✅ MySQL found"
else
    echo "❌ MySQL not found. Please install MySQL 8.x"
    exit 1
fi

# Prompt for database credentials
echo ""
echo "Database Configuration:"
read -p "Database Host (default: localhost): " db_host
db_host=${db_host:-localhost}

read -p "Database Name (default: cake_erp): " db_name
db_name=${db_name:-cake_erp}

read -p "Database User (default: root): " db_user
db_user=${db_user:-root}

read -s -p "Database Password: " db_pass
echo ""

# Update config/database.php
echo "Updating config/database.php..."
sed -i "s/define('DB_HOST', '.*');/define('DB_HOST', '$db_host');/" config/database.php
sed -i "s/define('DB_NAME', '.*');/define('DB_NAME', '$db_name');/" config/database.php
sed -i "s/define('DB_USER', '.*');/define('DB_USER', '$db_user');/" config/database.php
sed -i "s/define('DB_PASS', '.*');/define('DB_PASS', '$db_pass');/" config/database.php

# Create database
echo "Creating database..."
mysql -h $db_host -u $db_user -p$db_pass -e "CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null

if [ $? -eq 0 ]; then
    echo "✅ Database created"
else
    echo "⚠️  Could not create database. Maybe it already exists."
fi

# Import schema
echo "Importing database schema..."
mysql -h $db_host -u $db_user -p$db_pass $db_name < database/schema.sql

if [ $? -eq 0 ]; then
    echo "✅ Schema imported"
else
    echo "❌ Failed to import schema"
    exit 1
fi

# Set permissions
echo "Setting permissions..."
mkdir -p uploads/
chmod 755 uploads/
mkdir -p uploads/products 2>/dev/null
chmod 755 uploads/products/

echo ""
echo "✅ Installation complete!"
echo ""
echo "Credentials:"
echo "  Username: admin"
echo "  Password: admin123"
echo ""
echo "Access your application at: http://localhost/"
echo ""
echo "Don't forget to:"
echo "  1. Change the default password"
echo "  2. Configure your web server (Apache/Nginx)"
echo "  3. Set proper file permissions"
echo ""
