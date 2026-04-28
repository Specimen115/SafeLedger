# SafeLedger

"Secure. Fast. Anywhere Banking."

SafeLedger is a modern, full-stack net banking web application designed as a college-level project. It demonstrates a complete digital banking experience with a visually stunning, premium UI, and a robust PHP/MySQL backend.

## Features
- **User Authentication**: Secure registration and login using PHP sessions and bcrypt password hashing.
- **Interactive Dashboard**: View real-time balance, recent transactions, quick stats with count-up animations, and a spending chart.
- **Fund Transfers**: Transfer money instantly to any SafeLedger account with real-time account verification and PIN confirmation.
- **Bill Payments & Recharges**: Simulate paying utility bills and mobile/DTH recharges safely.
- **Transaction History**: View all transactions, apply filters, search, and paginate through records.
- **PDF Report Generation**: Download transaction statements generated instantly via a standalone Python script using `reportlab`.
- **High-End UI/UX**: Dark mode aesthetic, glassmorphism design, CSS animations (fade-ins, scroll reveals), custom fonts, and Lucide icons.

## Requirements
- XAMPP / WAMP / LAMP stack (PHP 8.x, MySQL)
- Python 3.x
- **Python Packages**:
  ```bash
  pip install mysql-connector-python reportlab
  ```

## Setup Instructions

1. **Clone/Move to Server**: Place the `safeledger` folder inside your `htdocs` (XAMPP) or `www` (WAMP) directory.
2. **Database Setup**:
   - Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
   - Create a database called `safeledger` (or just import the file directly as it has CREATE DATABASE).
   - Import the `database.sql` file provided in the root directory. This will create all necessary tables and insert sample dummy users/transactions.
3. **Database Configuration**:
   - If your local MySQL setup has a different username/password, update `includes/db.php`.
   - By default, it expects `host=127.0.0.1`, `user=root`, and an empty password.
4. **Python Configuration**:
   - The PDF report generation relies on the Python script in `python/report_generator.py`.
   - Ensure the `php` server process has permissions to execute `python` or `python3` via the `exec()` function.

## Demo Users
Two sample users have been pre-created in the database:
- **Email**: john@example.com / **Password**: password
- **Email**: jane@example.com / **Password**: password

*Note: The transaction PIN for any money movement (transfer, bill, recharge) is hardcoded to `1234` for demo purposes.*

## Built With
- **Frontend**: HTML5, CSS3, Vanilla JS, GSAP, AOS.js, Chart.js
- **Backend**: PHP (Vanilla core, no frameworks)
- **Database**: MySQL (using PDO)
- **Reporting**: Python (mysql-connector-python, reportlab)
