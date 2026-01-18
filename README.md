# Budget Tracker - Laravel Application

A comprehensive budget tracking and expense management system built with Laravel. Track your monthly budget, record expenses by category, receive real-time alerts when approaching limits, and visualize spending patterns with interactive charts.

## Features

- **User Authentication** - Secure registration and login system
- **Monthly Budget Management** - Create and manage monthly budgets
- **Expense Tracking** - Record expenses under different categories
- **Category Management** - Create custom expense categories with colors
- **Budget Limits** - Set spending limits per category
- **Smart Alerts** - Get notified when reaching threshold or exceeding limits
- **Visual Insights** - Interactive charts showing spending by category
- **Real-time Budget Monitoring** - See remaining budget and spending percentage
- **Expense History** - View all expenses with filtering options

## Tech Stack

- Laravel 11
- PHP 8.2+
- MySQL Database
- Tailwind CSS (via CDN)
- Chart.js for visualizations
- Font Awesome icons

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL (XAMPP recommended for Windows)
- Node.js & NPM (optional, for asset compilation)

### Setup Steps

1. **Install Composer Dependencies**
   ```bash
   composer install
   ```

2. **Configure Environment**
   - The `.env` file has been created for you
   - Update these values in `.env`:
   ```
   DB_DATABASE=budget_tracker
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

4. **Create Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `budget_tracker`
   - Or use command line:
   ```bash
   mysql -u root -e "CREATE DATABASE budget_tracker"
   ```

5. **Run Migrations**
   ```bash
   php artisan migrate
   ```

6. **Start Development Server**
   ```bash
   php artisan serve
   ```

7. **Access the Application**
   - Open your browser and visit: http://localhost:8000

## Usage Guide

### Getting Started

1. **Register an Account**
   - Click "Register" and create your account

2. **Create Categories**
   - Navigate to "Categories"
   - Create categories like "Groceries", "Rent", "Entertainment", etc.
   - Assign colors to visually distinguish categories

3. **Set Up Monthly Budget**
   - Go to "Budgets"
   - Click "Create Budget"
   - Set your monthly spending limit
   - Choose the month and add a description

4. **Set Category Limits (Optional)**
   - Open your budget
   - Click "Set Limits"
   - Define spending limits for each category
   - Set alert thresholds (default 80%)

5. **Record Expenses**
   - From dashboard, click "Add Expense"
   - Select category, enter amount and description
   - Expenses are tracked in real-time

6. **Monitor Budget**
   - Dashboard shows:
     - Total budget vs. spent
     - Remaining budget
     - Visual charts by category
     - Category-wise budget status
     - Recent expenses

7. **Manage Alerts**
   - Receive alerts when:
     - Reaching 80% (or custom threshold) of category limit
     - Exceeding category limit
   - View all alerts in the "Alerts" section
   - Mark as read or clear old alerts

## Database Structure

- **users** - User authentication
- **categories** - Expense categories
- **budgets** - Monthly budgets
- **budget_limits** - Category-specific limits within budgets
- **expenses** - Individual expense records
- **alerts** - Budget alerts and notifications

## Project Structure

```
project/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   │   ├── Auth/             # Authentication controllers
│   │   ├── AlertController.php
│   │   ├── BudgetController.php
│   │   ├── CategoryController.php
│   │   ├── DashboardController.php
│   │   └── ExpenseController.php
│   ├── Models/               # Eloquent models
│   ├── Policies/             # Authorization policies
│   └── Services/             # Business logic services
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── resources/
│   └── views/                # Blade templates
│       ├── layouts/
│       ├── auth/
│       ├── budgets/
│       ├── categories/
│       ├── expenses/
│       └── alerts/
├── routes/
│   └── web.php               # Web routes
└── public/                   # Public assets
```

## Key Features Explained

### Alert System

The system automatically monitors your spending and creates alerts:

- **Threshold Alert**: When category spending reaches alert threshold (default 80%)
- **Limit Exceeded Alert**: When category spending exceeds the set limit
- Alerts are triggered in real-time when expenses are recorded
- Duplicates are prevented for active alerts

### Visual Insights

- **Pie Chart**: Shows expense distribution across categories
- **Progress Bars**: Visual representation of budget usage per category
- **Status Indicators**: Color-coded status (on-track, warning, exceeded)

### Budget Management

- Create multiple budgets for different months
- Set overall monthly limit
- Define per-category limits within each budget
- Track spending in real-time
- View historical budgets

## Troubleshooting

### Common Issues

1. **"Key not found" error**
   - Run: `php artisan key:generate`

2. **Database connection errors**
   - Ensure MySQL is running in XAMPP
   - Verify database credentials in `.env`
   - Create the `budget_tracker` database

3. **"Class not found" errors**
   - Run: `composer dump-autoload`

4. **Migration errors**
   - Drop all tables and re-run: `php artisan migrate:fresh`

## Security

- Passwords are hashed using Laravel's built-in bcrypt
- CSRF protection on all forms
- Policy-based authorization for resources
- Input validation on all user inputs

## Future Enhancements

- Export reports to PDF/Excel
- Recurring expenses
- Budget templates
- Multi-currency support
- Mobile app
- Email notifications for alerts
- Spending trends analysis

## License

MIT License

## Support

For issues or questions, please check the code comments or Laravel documentation at https://laravel.com/docs

---

**Made with Laravel** | Budget tracking made simple and effective
