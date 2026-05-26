# Elite SACCO - Savings and Credit Cooperative Management System

A comprehensive Laravel-based application for managing savings and credit cooperative societies. This system enables members to make savings, apply for loans, and track their financial progress, while administrators manage approvals and analytics.

## Features

### Member Features
- **Member Registration**: Pay registration fee at the start of each year to access the member portal
- **Savings Management**: 
  - Record weekly savings with payment proof (Mobile Money, Debit Card, Bank Transfer)
  - Track all savings with approval status
  - View savings history and missed savings weeks
  - Analytics on savings performance
- **Loan Management**:
  - Apply for 2-week loans (10% interest) or monthly loans (15% interest)
  - Track loan status from application to completion
  - View daily interest calculations
  - Submit loan repayments with proof
  - Monitor loan growth and repayment progress
- **Profile Management**: Update personal information and change password

### Admin Features
- **Dashboard**: Overview of system status and quick metrics
- **Member Management**: Approve/reject registration fee payments
- **Savings Approval**: Review and approve member savings
- **Loan Management**:
  - Approve/reject loan applications
  - Approve/reject loan repayments
  - Track loan growth and repayment status
- **Analytics**:
  - Savings analytics by member and year
  - Loan analytics with borrower rankings
  - Member-specific financial reports

## Technology Stack

- **Framework**: Laravel 11
- **Database**: MySQL
- **Frontend**: Tailwind CSS, HTML5
- **PHP**: 8.2+

## Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- MySQL 8.0+
- Composer
- Node.js (for assets)

### Step 1: Install Dependencies
```bash
cd /home/code-div/Projects/elite-sacco
composer install
npm install
npm run build
```

### Step 2: Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and configure your database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=elite_sacco
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Step 3: Run Migrations
```bash
php artisan migrate
```

### Step 4: Create Storage Link
```bash
php artisan storage:link
```

### Step 5: Create Admin User (Optional)
```bash
php artisan tinker
```

Then run:
```php
$admin = \App\Models\User::create([
    'name' => 'Administrator',
    'email' => 'admin@elite-sacco.test',
    'phone' => '0700000000',
    'password' => \Illuminate\Support\Facades\Hash::make('password'),
    'role' => 'admin',
    'status' => 'active'
]);
```

### Step 6: Start the Application
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Database Schema

### Core Tables

#### Users
- id, name, email, phone, password, role (admin/member), id_number, address, date_of_birth, status (inactive/active/suspended), timestamps, soft_deletes

#### Memberships
- id, user_id, membership_year, registration_fee, registration_status, payment_details, payment_proof, approved_at, approved_by, timestamps, soft_deletes

#### Savings
- id, user_id, membership_id, savings_year, week_number, amount, payment_method, payment_proof, status, rejection_reason, approved_at, approved_by, timestamps, soft_deletes

#### Loans
- id, user_id, membership_id, principal_amount, loan_type (two_week/monthly), interest_rate, interest_amount, total_amount, start_date, due_date, status, amount_paid, balance, rejection_reason, approved_at, approved_by, timestamps, soft_deletes

#### Loan Repayments
- id, loan_id, user_id, amount, payment_method, payment_proof, status, rejection_reason, approved_at, approved_by, timestamps, soft_deletes

#### Loan Interest Logs
- id, loan_id, user_id, date, daily_interest, cumulative_interest, balance, timestamps

## API Routes

### Member Routes
- `GET /member/membership` - View membership status
- `POST /member/membership` - Submit registration fee
- `GET /member/savings` - View savings dashboard
- `POST /member/savings` - Submit new saving
- `GET /member/savings/history` - View savings history
- `GET /member/loans` - View loans
- `POST /member/loans` - Apply for loan
- `GET /member/loans/{id}` - View loan details
- `POST /member/loans/{id}/repay` - Submit repayment
- `GET /profile` - View profile
- `PUT /profile` - Update profile
- `PUT /profile/change-password` - Change password

### Admin Routes
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/memberships` - Pending member approvals
- `PUT /admin/memberships/{id}/approve` - Approve membership
- `PUT /admin/memberships/{id}/reject` - Reject membership
- `GET /admin/savings` - Pending savings approvals
- `PUT /admin/savings/{id}/approve` - Approve saving
- `PUT /admin/savings/{id}/reject` - Reject saving
- `GET /admin/loans/pending` - Pending loan approvals
- `PUT /admin/loans/{id}/approve` - Approve loan
- `PUT /admin/loans/{id}/reject` - Reject loan
- `GET /admin/loans/repayments/pending` - Pending repayment approvals
- `PUT /admin/loans/repayments/{id}/approve` - Approve repayment
- `PUT /admin/loans/repayments/{id}/reject` - Reject repayment
- `GET /admin/analytics/savings` - Savings analytics
- `GET /admin/analytics/loans` - Loan analytics
- `GET /admin/analytics/members/{id}` - Member analytics

## Key Features Implementation

### Interest Calculation
- **2-Week Loans**: 10% interest divided equally over 14 days
- **Monthly Loans**: 15% interest divided equally over 30 days
- Daily interest is calculated and logged for transparency

### Approval Workflow
1. Member submits payment/application with proof
2. Admin reviews the proof
3. Admin approves or rejects with reason
4. Member is notified of the decision

### Security
- Role-based access control (Member/Admin)
- Authorization policies for loan operations
- Password hashing using Laravel's Hash
- CSRF protection on all forms
- File uploads are validated and stored securely

## File Uploads

Payment proofs are stored in:
- `/storage/app/public/payments/membership/` - Registration fees
- `/storage/app/public/payments/savings/` - Savings proofs
- `/storage/app/public/payments/repayments/` - Repayment proofs

Supported formats: PDF, JPG, JPEG, PNG (Max 5MB)

## Customization

### Changing Registration Fee
Edit `MembershipController@store()` to modify the default fee:
```php
'registration_fee' => 500  // Change this value
```

### Changing Loan Interest Rates
Edit the loan application logic or create settings table entries:
- 2-Week Loans: Modify to change from 10%
- Monthly Loans: Modify to change from 15%

### Email Notifications
To add email notifications when approvals happen, create:
- `App\Notifications\MembershipApprovedNotification`
- `App\Notifications\SavingsApprovedNotification`
- `App\Notifications\LoanApprovedNotification`

## Future Enhancements

- Email notifications for approvals
- SMS notifications via Africastalking/Twilio
- Member dashboard charts and graphs
- Dividend distribution tracking
- Group management
- Mobile application
- Advanced reporting and exports
- Scheduled interest calculation command
- Delinquency tracking and penalties

## Troubleshooting

### Migration Issues
If migrations fail, clear and run fresh:
```bash
php artisan migrate:refresh
```

### Storage Link Issues
```bash
rm public/storage
php artisan storage:link
```

### Permission Issues
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

## Support & Contribution

For issues or contributions, please reach out to the development team.

## License

All rights reserved © 2025 Elite SACCO
