# Elite SACCO - Quick Reference Guide

## 🚀 Quick Start (5 Minutes)

```bash
cd /home/code-div/Projects/elite-sacco

# Install & Setup
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate

# Configure .env database section:
# DB_DATABASE=elite_sacco
# DB_USERNAME=root
# DB_PASSWORD=your_password

# Create & migrate
php artisan migrate
php artisan storage:link

# Start
php artisan serve
```

**URL**: `http://localhost:8000`

---

## 📊 System Architecture at a Glance

```
┌─────────────────────────────────────────────────────────┐
│                    ELITE SACCO                          │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  ┌──────────────┐              ┌──────────────┐       │
│  │   MEMBERS    │              │    ADMINS    │       │
│  ├──────────────┤              ├──────────────┤       │
│  │ • Register   │              │ • Dashboard  │       │
│  │ • Save       │              │ • Approve    │       │
│  │ • Borrow     │              │ • Track      │       │
│  │ • Repay      │              │ • Analyze    │       │
│  │ • Profile    │              │              │       │
│  └──────────────┘              └──────────────┘       │
│        │                               │               │
│        └───────────┬───────────────────┘               │
│                    │                                   │
│            ┌───────▼────────┐                         │
│            │  LARAVEL 11    │                         │
│            │  + MySQL       │                         │
│            │  + Tailwind    │                         │
│            └────────────────┘                         │
│                                                       │
└─────────────────────────────────────────────────────────┘
```

---

## 📁 File Structure Overview

```
elite-sacco/
├── app/
│   ├── Http/Controllers/        ← Business logic
│   ├── Models/                  ← Data models
│   ├── Middleware/              ← Access control
│   └── Console/Commands/        ← Scheduled tasks
├── database/
│   └── migrations/              ← Database schema
├── resources/views/             ← UI templates
│   ├── member/                  ← Member portal
│   ├── admin/                   ← Admin dashboard
│   └── profile/                 ← User settings
├── routes/
│   └── web.php                  ← All routes
└── public/
    └── storage/                 ← File uploads
```

---

## 🔑 Key Routes

### Member Routes
```
GET    /member/membership          Registration
GET    /member/savings             Savings list
POST   /member/savings             Add saving
GET    /member/loans               Loans list
POST   /member/loans               Apply for loan
POST   /member/loans/{id}/repay    Repay loan
GET    /profile                    View profile
```

### Admin Routes
```
GET    /admin/dashboard            Dashboard
GET    /admin/memberships          Approve registrations
GET    /admin/savings              Approve savings
GET    /admin/loans/pending        Approve loans
GET    /admin/loans/repayments/pending  Approve repayments
GET    /admin/analytics/savings    Savings report
GET    /admin/analytics/loans      Loans report
```

---

## 💾 Database Tables

| Table | Purpose | Key Fields |
|-------|---------|-----------|
| `users` | Users (admin/member) | role, status |
| `memberships` | Annual registration | registration_status, approved_at |
| `savings` | Weekly savings | amount, status, week_number |
| `loans` | Loan applications | principal_amount, status, balance |
| `loan_repayments` | Repayments | amount, status |
| `loan_interest_logs` | Interest tracking | daily_interest, cumulative |
| `settings` | Configuration | key, value |

---

## 🎯 Common Tasks

### Create Admin User
```bash
php artisan tinker

\App\Models\User::create([
    'name' => 'Admin Name',
    'email' => 'admin@test.test',
    'phone' => '0700000000',
    'password' => Hash::make('password'),
    'role' => 'admin',
    'status' => 'active'
]);
```

### Create Member User
```bash
\App\Models\User::create([
    'name' => 'Member Name',
    'email' => 'member@test.test',
    'phone' => '0701234567',
    'password' => Hash::make('password'),
    'role' => 'member',
    'status' => 'inactive'
]);
```

### Generate Daily Interest
```bash
php artisan loans:generate-interest
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Reset Database
```bash
php artisan migrate:refresh
```

---

## 💰 Interest Rates

| Loan Type | Rate | Duration |
|-----------|------|----------|
| 2-Week | 10% | 14 days |
| Monthly | 15% | 30 days |

**Example**: KES 10,000 loan → KES 11,000 (2-week) or KES 11,500 (monthly)

---

## ✅ Approval Status Values

```
Memberships:     pending → approved/rejected
Savings:         pending → approved/rejected
Loans:           pending → approved/rejected → active → completed
Repayments:      pending → approved/rejected
```

---

## 📊 Key Models & Methods

### User
```php
$user->isAdmin()           // Check if admin
$user->isMember()          // Check if member
$user->memberships()       // Get memberships
$user->savings()           // Get savings
$user->loans()             // Get loans
```

### Loan
```php
$loan->isActive()          // Check if active
$loan->isApproved()        // Check if approved
$loan->calculateDailyInterest()  // Calculate rate
$loan->repayments()        // Get repayments
$loan->interestLogs()      // Get interest logs
```

### Saving
```php
$saving->isApproved()      // Check if approved
$saving->user()            // Get user
$saving->membership()      // Get membership
```

---

## 🔐 Security Checklist

- ✅ CSRF protection on all forms
- ✅ Password hashing (bcrypt)
- ✅ Role-based access control
- ✅ Authorization policies
- ✅ File upload validation
- ✅ Soft deletes
- ✅ SQL injection prevention

---

## 🐛 Troubleshooting

| Issue | Solution |
|-------|----------|
| "Unauthorized Access" | Check user role and login status |
| "File upload fails" | Check file format and size (max 5MB) |
| "Interest not calculating" | Run: `php artisan loans:generate-interest` |
| "Database errors" | Run: `php artisan migrate` |
| "Storage link error" | Run: `php artisan storage:link` |
| "Login issues" | Clear cookies, check database |

---

## 📈 Usage Statistics

- **Controllers**: 5
- **Models**: 7
- **Views**: 15+
- **Routes**: 70+
- **Migrations**: 7
- **Database Tables**: 7

---

## 📚 Documentation Files

| File | Purpose |
|------|---------|
| `README.md` | Project overview |
| `SETUP_GUIDE.md` | Installation guide |
| `USER_GUIDE.md` | Usage instructions |
| `API_DOCUMENTATION.md` | API reference |
| `PROJECT_SUMMARY.md` | Implementation details |

---

## 🔄 Workflow Examples

### Member Registration Workflow
```
1. Member registers account
2. Member pays annual fee (KES 500)
3. Member uploads payment proof
4. Admin reviews and approves
5. Member gains portal access
6. Member can save and borrow
```

### Savings Workflow
```
1. Member records weekly saving
2. Member uploads payment proof
3. Admin verifies proof
4. Admin approves saving
5. Saving added to total
6. Member sees in history
```

### Loan Workflow
```
1. Member applies for loan
2. Member gets interest preview
3. Admin reviews application
4. Admin approves or rejects
5. Member activates loan (if approved)
6. Interest accrues daily
7. Member repays with proof
8. Admin approves repayment
9. Balance updates automatically
10. Loan marked complete when paid
```

---

## 🎓 Testing Scenarios

### Scenario 1: Simple Membership (15 min)
1. Register member account
2. Submit registration fee
3. Admin approves
4. Verify status changes

### Scenario 2: Savings Tracking (30 min)
1. Member submits 3 savings
2. Admin approves each
3. Check total savings
4. View history

### Scenario 3: Loan Management (45 min)
1. Apply for loan
2. Admin approves
3. Member activates
4. Check interest logs
5. Submit repayment
6. Admin approves
7. Check balance update

---

## 🚀 Performance Tips

1. **Use indexes** on status, user_id fields
2. **Paginate** large lists (default: 15 items)
3. **Eager load** relationships: `with('user', 'membership')`
4. **Cache** frequently accessed data
5. **Archive** old records (soft deletes)

---

## 📞 Support Resources

- Check `USER_GUIDE.md` for detailed usage
- See `API_DOCUMENTATION.md` for integration
- Review logs in `storage/logs/`
- Run `php artisan tinker` for debugging

---

## 🎯 Next Steps

1. ✅ Installation complete
2. ✅ Database migrated
3. ✅ Users created
4. → Login and explore
5. → Run approval workflows
6. → Check analytics
7. → Deploy to production

---

**Elite SACCO v1.0** | Ready for Use | Last Updated: Dec 27, 2025
