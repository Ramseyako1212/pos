# POS System - Setup Instructions

## Installation Steps

### 1. Database Setup
1. Start XAMPP Control Panel
2. Start Apache and MySQL services
3. Open phpMyAdmin (http://localhost/phpmyadmin)
4. Click on "Import" tab
5. Choose the `database.sql` file
6. Click "Go" to import the database

**OR** you can create the database manually:
1. Open phpMyAdmin
2. Click "New" to create a new database
3. Name it `pos_system`
4. Click on the database
5. Click "SQL" tab
6. Copy and paste the contents of `database.sql`
7. Click "Go"

### 2. Configuration
The default database configuration in `config.php`:
- Host: localhost
- Username: root
- Password: (empty)
- Database: pos_system

If your XAMPP has different settings, edit `config.php` accordingly.

### 3. Access the System
Open your browser and navigate to:
- Main POS (Cashier): http://localhost/xampp/partial/index.php
- Products Management: http://localhost/xampp/partial/products.php
- Sales History: http://localhost/xampp/partial/sales.php

## Features

### Cashier Interface (index.php)
- Browse and search products
- Add products to cart
- Adjust quantities
- Select payment method (Cash/Card)
- Add customer name (optional)
- Complete sales transactions
- Real-time stock updates

### Products Management (products.php)
- View all products in a table
- Add new products
- Edit existing products
- Delete products
- Search products by name, barcode, or category
- Stock level indicators

### Sales History (sales.php)
- View all completed sales
- Sales summary statistics
- View detailed sale information
- Track payment methods
- Customer information

## Sample Data
The database includes:
- 10 sample products with stock
- 2 sample users (admin/cashier)

## Default Credentials (Optional)
- Username: admin
- Password: admin123

- Username: cashier
- Password: admin123

## System Requirements
- XAMPP (Apache + MySQL + PHP)
- Modern web browser
- PHP 7.0 or higher

## File Structure
```
partial/
├── database.sql           # Database schema and sample data
├── config.php            # Database configuration
├── api.php               # API endpoints for CRUD operations
├── index.php             # Main cashier interface
├── products.php          # Products management page
├── sales.php             # Sales history page
├── get_sale_details.php  # Fetch individual sale details
└── README.md             # This file
```

## Troubleshooting

### Analytics not showing data
- Make sure you have completed at least one sale
- Go to index.php and make a test purchase
- The charts need sales data to display

### Can't connect to database
- Make sure MySQL is running in XAMPP
- Check database credentials in `config.php`
- Verify the database `pos_system` exists

### Products not showing
- Check if database import was successful
- Open browser console for JavaScript errors
- Verify `api.php` is accessible

### Can't add products
- Check browser console (F12) for errors
- Barcode must be unique (or leave empty for auto-generation)
- Make sure all required fields are filled

### Sales not saving
- Check browser console for errors
- Verify stock levels are sufficient
- Check database connection

## Testing Tools

### Test Database Connection
```
http://localhost/xampp/partial/test_db.php
```

### Test API
```
http://localhost/xampp/partial/test_api.html
```

### Test Analytics
```
http://localhost/xampp/partial/test_analytics.php
```

### Simple Product Add (No JavaScript)
```
http://localhost/xampp/partial/simple_add.php
```

## Support
For issues or questions, check:
1. Browser console for JavaScript errors
2. Apache error logs in XAMPP
3. PHP error logs

Enjoy your POS system!
