# 🏦 Elite SACCO - Savings & Credit Cooperative Management System

A modern, comprehensive web application for managing savings and credit cooperative societies (SACCOs). Elite SACCO enables members to participate in collective savings, access affordable credit, and track their financial growth while providing administrators with powerful tools for managing the cooperative.

## ✨ Key Features

### 👥 Member Features

#### 💳 Registration & Membership
- Annual registration fee payment before accessing the member portal
- Admin approval workflow for new members
- Member status tracking (inactive, active, suspended)

#### 💰 Savings Management
- **Weekly Savings**: Record savings with payment proof (M-Pesa, Debit Card, Bank Transfer)
- **Payment Tracking**: Admin approval of payment proofs before crediting savings
- **Savings History**: View all historical savings with approval status
- **Missed Weeks**: Identify and track weeks with no savings
- **Savings Analytics**: Personal savings performance metrics

#### 💸 Loan Management
- **Flexible Loan Types**:
  - 2-Week Loan @ 10% Interest
  - Monthly Loan @ 15% Interest
- **Loan Application**: Apply with transparent interest calculations
- **Admin Approval**: Admin review and approval of loan requests
- **Real-time Interest**: Daily interest calculations and growth tracking
- **Loan Repayment**: Submit repayments with proof for admin approval
- **Repayment Tracking**: Monitor payment progress with visual indicators
- **Interest Logs**: Detailed daily interest breakdown for transparency

#### 👤 Profile Management
- Update personal information (name, email, phone, address, DOB)
- Secure password management
- Account status visibility

### 🔐 Admin Features

#### 📊 Dashboard
- System overview with key metrics
- Quick action buttons for common tasks
- Real-time statistics on members, savings, and loans

#### 👨‍💼 Member Management
- Review pending membership registrations
- Approve/reject registration fee payments with validation
- View member status and history

#### ✅ Approvals Workflow
- **Savings Approvals**: Review and approve member savings
- **Loan Approvals**: Evaluate and approve loan applications
- **Repayment Approvals**: Verify and approve loan repayments
- **Rejection Reasons**: Document why submissions are rejected

#### 📈 Analytics & Reporting
- **Savings Analytics**: Top savers, yearly comparisons, trends
- **Loan Analytics**: Loan performance, borrower rankings, repayment status
- **Member Analytics**: Individual member financial overview
- **CSV Reports**: Export data for external analysis

## 🏗️ Architecture

### Technology Stack
- **Framework**: Laravel 11
- **Database**: MySQL 8.0+
- **Frontend**: Tailwind CSS, HTML5, Vanilla JavaScript
- **PHP**: 8.2+
- **Server**: Apache/Nginx

### Core Components

#### Models & Relationships
- `User` - System users (Admin/Member)
- `Membership` - Annual membership records
- `Saving` - Member savings entries
- `Loan` - Loan applications and tracking
- `LoanRepayment` - Repayment records
- `LoanInterestLog` - Daily interest tracking

#### Controllers
- `MembershipController` - Registration and approval
- `SavingController` - Savings management and approvals
- `LoanController` - Loan and repayment management
- `AdminDashboardController` - Admin features and analytics
- `ProfileController` - User profile management

#### Middleware & Policies
- `RoleMiddleware` - Role-based access control
- `LoanPolicy` - Loan authorization

## 🚀 Quick Start

### Prerequisites
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js 18+

### Installation

```bash
# 1. Clone the repository
cd /home/code-div/Projects/elite-sacco

# 2. Install dependencies
composer install
npm install && npm run build

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Database setup
# Edit .env with your database credentials
# DB_DATABASE=elite_sacco
# DB_USERNAME=root
# DB_PASSWORD=your_password

# 5. Run migrations
php artisan migrate

# 6. Create storage link
php artisan storage:link

# 7. Start the application
php artisan serve
```

Visit `http://localhost:8000`

### Default Credentials

Create an admin user:
```bash
php artisan tinker

# Create admin
\App\Models\User::create([
    'name' => 'Administrator',
    'email' => 'admin@elite-sacco.test',
    'phone' => '0700000000',
    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
    'role' => 'admin',
    'status' => 'active'
]);

# Create member
\App\Models\User::create([
    'name' => 'John Member',
    'email' => 'member@elite-sacco.test',
    'phone' => '0701234567',
    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
    'role' => 'member',
    'status' => 'inactive'
]);
```

## 📊 Database Schema

### Users Table
```
id, name, email, phone, password, role (admin/member), 
id_number, address, date_of_birth, status (inactive/active/suspended),
remember_token, timestamps, soft_deletes
```

### Memberships Table
```
id, user_id, membership_year, registration_fee, 
registration_status (pending/approved/rejected),
payment_details, payment_proof, approved_at, approved_by,
timestamps, soft_deletes
```

### Savings Table
```
id, user_id, membership_id, savings_year, week_number, amount,
payment_method (mobile_money/debit_card/bank_transfer),
payment_proof, status (pending/approved/rejected),
rejection_reason, approved_at, approved_by,
timestamps, soft_deletes
```

### Loans Table
```
id, user_id, membership_id, principal_amount,
loan_type (two_week/monthly), interest_rate, interest_amount,
total_amount, start_date, due_date,
status (pending/approved/rejected/active/completed/defaulted),
amount_paid, balance, rejection_reason, approved_at, approved_by,
timestamps, soft_deletes
```

### Loan Repayments Table
```
id, loan_id, user_id, amount,
payment_method (mobile_money/debit_card/bank_transfer/cash),
payment_proof, status (pending/approved/rejected),
rejection_reason, approved_at, approved_by,
timestamps, soft_deletes
```

### Loan Interest Logs Table
```
id, loan_id, user_id, date,
daily_interest, cumulative_interest, balance,
timestamps
```

## 🔄 Business Logic

### Interest Calculation

**2-Week Loans (10% Interest)**
- Total Interest = Principal × 10%
- Daily Interest = (Principal + Daily Accrued) × (10% / 14 days)
- Duration: 14 days from approval date

**Monthly Loans (15% Interest)**
- Total Interest = Principal × 15%
- Daily Interest = (Principal + Daily Accrued) × (15% / 30 days)
- Duration: 30 days from approval date

Interest is calculated daily and automatically logged for complete transparency.

### Approval Workflow

1. **Member Submits**: Member submits registration fee, saving, loan application, or repayment
2. **Admin Reviews**: Admin examines proof and submission details
3. **Admin Decision**: Admin approves or rejects with optional reason
4. **Status Update**: Member notified of decision via platform
5. **Processing**: Approved items are processed and credited

### Status Transitions

**Membership**: pending → approved/rejected

**Saving**: pending → approved/rejected

**Loan**: pending → approved/rejected → active → completed/defaulted

**Repayment**: pending → approved/rejected

## 📁 Project Structure

```
elite-sacco/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── MembershipController.php
│   │   │   ├── SavingController.php
│   │   │   ├── LoanController.php
│   │   │   ├── AdminDashboardController.php
│   │   │   └── ProfileController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Membership.php
│   │   ├── Saving.php
│   │   ├── Loan.php
│   │   ├── LoanRepayment.php
│   │   ├── LoanInterestLog.php
│   │   └── Setting.php
│   ├── Policies/
│   │   └── LoanPolicy.php
│   └── Console/
│       └── Commands/
│           └── GenerateLoanInterest.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_02_000000_update_users_table.php
│   │   ├── 0001_01_02_000001_create_memberships_table.php
│   │   ├── 0001_01_02_000002_create_savings_table.php
│   │   ├── 0001_01_02_000003_create_loans_table.php
│   │   ├── 0001_01_02_000004_create_loan_repayments_table.php
│   │   ├── 0001_01_02_000005_create_loan_interest_logs_table.php
│   │   └── 0001_01_02_000006_create_settings_table.php
│   ├── factories/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── member/
│   │   │   ├── membership/
│   │   │   ├── savings/
│   │   │   └── loans/
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php
│   │   │   ├── memberships/
│   │   │   ├── savings/
│   │   │   ├── loans/
│   │   │   ├── analytics/
│   │   │   └── members/
│   │   └── profile/
│   ├── css/
│   └── js/
├── routes/
│   └── web.php
├── public/
│   ├── index.php
│   └── storage/
├── config/
└── SETUP_GUIDE.md
```

## 🔐 Security

- **Role-Based Access Control**: Members and Admins have separate interfaces
- **Password Hashing**: All passwords are hashed using Laravel's Hash
- **CSRF Protection**: All forms are protected with CSRF tokens
- **Authorization Policies**: Fine-grained permissions for sensitive operations
- **File Upload Validation**: Only approved file types and sizes
- **Soft Deletes**: Data is preserved in database with soft deletes

## 🛠️ Maintenance

### Generate Daily Interest
```bash
php artisan loans:generate-interest
```

Schedule this in your cron job:
```
* * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1
```

### Database Backup
```bash
mysqldump -u username -p elite_sacco > backup.sql
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📞 Support & Issues

For issues, feature requests, or improvements, please contact the development team.

## 📄 License

All rights reserved © 2025 Elite SACCO Management System

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
