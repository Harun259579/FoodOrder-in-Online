# OnlineFood-PHP Installation Guide

## Prerequisites

1. XAMPP (or similar LAMP stack) with:
   - PHP >= 8.1
   - MySQL/MariaDB >= 10.4
   - Apache Server

## Installation Steps

### 1. Setup Project Files

1. Clone or download the repository
2. Place the entire project folder in XAMPP's `htdocs` directory:
   ```
   C:\xampp\htdocs\OnlineFood-PHP
   ```

### 2. Database Setup

1. Start XAMPP Control Panel and start Apache and MySQL services
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Create a new database named `onlinefoodphp`
4. Import the database schema:
   - Find `DATABASE FILE/onlinefoodphp.sql`
   - In phpMyAdmin, select the `onlinefoodphp` database
   - Go to "Import" tab
   - Choose the `onlinefoodphp.sql` file
   - Click "Go" to import

### 3. Configure Database Connection

1. Open `connection/connect.php`
2. Verify database connection settings:
   ```php
   $db = mysqli_connect("localhost", "root", "", "onlinefoodphp");
   ```
   Update if your MySQL credentials are different.

### 4. Install Dependencies (for Invoice Generation)

Follow instructions in `TCPDF_INSTALL.md` to set up PDF generation capability.

## Access the Application

1. Start XAMPP's Apache and MySQL services
2. Open your web browser and navigate to:
   - User Interface: http://localhost/OnlineFood-PHP/
   - Admin Panel: http://localhost/OnlineFood-PHP/admin/

## Default Login Credentials

### Admin Panel

- URL: http://localhost/OnlineFood-PHP/admin/
- Username: admin
- Password: codeastro.com

### Sample User Account

- URL: http://localhost/OnlineFood-PHP/login.php
- Username: christine
- Password: password
- Email: christine@mail.com

## Available Features

### User Features

- User Registration/Login
- Browse Restaurants and Dishes
- Place Orders
- Track Order Status
- View Order History

### Admin Features

- Restaurant Management
- Menu/Dish Management
- Order Management
- User Management
- Delivery Boy Management
- Invoice Generation
- Sales Reports

### New Modules

1. **Delivery Management**

   - Manage delivery personnel
   - Assign orders to delivery boys
   - Track delivery status

2. **Invoice System**

   - Generate professional invoices
   - Download PDF invoices
   - Track payment status

3. **Sales Reports**
   - Daily/Monthly/Custom reports
   - Visual data representation
   - Export reports to CSV

## Troubleshooting

### Common Issues

1. **Database Connection Failed**

   - Verify MySQL service is running
   - Check database credentials in `connection/connect.php`
   - Ensure database `onlinefoodphp` exists

2. **Page Not Found (404)**

   - Verify XAMPP Apache service is running
   - Check project folder is in correct location
   - Confirm file permissions are set correctly

3. **Image Upload Issues**

   - Verify folder permissions for `admin/Res_img/` and `admin/images/`
   - Check PHP file upload settings in php.ini

4. **PDF Generation Errors**
   - Ensure TCPDF is properly installed
   - Check write permissions for temp directory

For additional help or bug reporting, please create an issue in the repository.

## Security Notes

1. Change default admin credentials after first login
2. Keep MySQL credentials secure
3. Regularly update PHP and MySQL to latest versions
4. Enable error reporting only in development
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
