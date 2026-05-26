# Elite SACCO - API & Integration Documentation

Complete reference for all routes, endpoints, and integration points in the Elite SACCO system.

## Authentication Routes

All routes except login, register, and home require authentication via Laravel's built-in auth system.

```
POST   /login                 - User login
POST   /register              - User registration
POST   /logout                - User logout
GET    /forgot-password       - Password reset request
POST   /forgot-password       - Send password reset link
GET    /reset-password/{token} - Reset password form
POST   /reset-password        - Reset password
```

---

## Profile Routes

**Prefix**: `/profile`  
**Middleware**: `auth`

### Get Profile
```
GET    /profile              - View current user's profile
```
**Response**: Profile view with user details

### Update Profile
```
GET    /profile/edit         - Show edit profile form
PUT    /profile              - Update profile information
```
**Request Parameters**:
- `name` (string, required): Full name
- `email` (email, required): Email address
- `phone` (string, required): Phone number
- `address` (string, nullable): Physical address
- `date_of_birth` (date, nullable): Date of birth

**Response**: Redirect to profile with success message

### Change Password
```
GET    /profile/change-password      - Show change password form
PUT    /profile/change-password      - Update password
```
**Request Parameters**:
- `current_password` (string, required): Current password
- `password` (string, required): New password (min 8 characters)
- `password_confirmation` (string, required): Confirm new password

**Response**: Redirect to profile with success message

---

## Member Routes

**Prefix**: `/member`  
**Middleware**: `auth`, `role:member`

### Membership Management

#### Register for Membership
```
GET    /member/membership              - Show membership registration form
POST   /member/membership              - Submit registration fee payment
```
**Request Parameters**:
- `payment_details` (string, required): Payment details/reference
- `payment_proof` (file, required): Payment proof (PDF/JPG, max 5MB)

**Response**: Redirect with status message

**Response Fields**:
- Membership year
- Registration fee (KES 500)
- Status (pending/approved/rejected)
- Payment details
- Approval date and approver

---

### Savings Management

#### View Savings Dashboard
```
GET    /member/savings                 - View member's savings
```
**Response**: List of savings for current year with statistics:
- Total approved savings (KES)
- Pending savings (KES)
- Savings count
- Detailed savings table

#### Create New Saving
```
GET    /member/savings/create          - Show new saving form
POST   /member/savings                 - Submit new saving
```
**Request Parameters**:
- `amount` (decimal, required): Amount in KES (min 0.01)
- `week_number` (integer, required): Week number (1-52)
- `payment_method` (string, required): One of:
  - `mobile_money`
  - `debit_card`
  - `bank_transfer`
- `payment_proof` (file, required): Payment proof (PDF/JPG, max 5MB)

**Response**: Redirect to savings list with message

**Database Entry Created**:
- Status: `pending` (awaiting admin approval)
- All payment details stored
- Proof file uploaded to `storage/app/public/payments/savings/`

#### View Savings History
```
GET    /member/savings/history         - View all historical savings
```
**Response**: Paginated list of all historical savings:
- Year and week number
- Amount and status
- Payment method and date
- Rejection reason if applicable

**Pagination**: 20 items per page

---

### Loan Management

#### View Loans Dashboard
```
GET    /member/loans                   - View member's loans
```
**Response**: 
- Active loans with visual progress cards
- All loans table with paginated list
- Add new loan button

**Active Loan Card Shows**:
- Loan type and interest rate
- Principal and total amount
- Amount paid and balance
- Payment progress bar
- Due date
- View details link

#### Apply for Loan
```
GET    /member/loans/create            - Show loan application form
POST   /member/loans                   - Submit loan application
```
**Request Parameters**:
- `loan_type` (string, required): One of:
  - `two_week` (10% interest, 14 days)
  - `monthly` (15% interest, 30 days)
- `principal_amount` (decimal, required): Amount in KES (min 100, max 1,000,000)

**Interest Calculation**:
- 2-Week: Principal × 10% = Interest
- Monthly: Principal × 15% = Interest
- Total = Principal + Interest

**Response**: Redirect to loans list

**Database Entry Created**:
- Status: `pending` (awaiting admin approval)
- Calculated interest and total amounts
- Start date and due date set
- Balance initialized to total amount

#### View Loan Details
```
GET    /member/loans/{loan}            - View loan details and interest logs
```
**Authorization**: Only loan owner or admin can view

**Response**: Complete loan details including:
- Loan type and amount breakdown
- Payment progress and balance
- Interest logs (last 30 days)
- Repayment history
- Repayment submission form

**Loan Details Shown**:
- Principal, interest rate, interest amount, total
- Amount paid and balance
- Start and due dates
- Daily interest calculations
- Cumulative interest
- Repayment status

#### Activate Loan
```
PUT    /member/loans/{loan}/activate   - Activate approved loan
```
**Preconditions**: 
- Loan status must be `approved`
- User must be loan owner

**Response**: Redirect with success/error message

**Side Effects**:
- Loan status changed to `active`
- First interest log created
- Interest begins accruing daily

#### Submit Loan Repayment
```
POST   /member/loans/{loan}/repay      - Submit repayment
```
**Request Parameters**:
- `amount` (decimal, required): Repayment amount in KES (min 0.01)
- `payment_method` (string, required): One of:
  - `mobile_money`
  - `debit_card`
  - `bank_transfer`
  - `cash`
- `payment_proof` (file, required): Payment proof (PDF/JPG, max 5MB)

**Response**: Redirect to loan details

**Database Entry Created**:
- Status: `pending` (awaiting admin approval)
- Proof file uploaded to `storage/app/public/payments/repayments/`
- Linked to loan and user

---

## Admin Routes

**Prefix**: `/admin`  
**Middleware**: `auth`, `role:admin`

### Dashboard
```
GET    /admin/dashboard                - Admin dashboard overview
```
**Response**: Dashboard with statistics:
- Active members count
- Pending memberships count
- Total approved savings
- Active loans count
- Total loan amount
- Pending repayments count
- Quick action buttons

---

### Membership Approvals

#### View Pending Memberships
```
GET    /admin/memberships              - List pending memberships
```
**Response**: Paginated table (15 per page) with:
- Member name and email
- Membership year and fee
- Status and date submitted
- Payment details preview
- Approve/reject buttons

#### Approve Membership
```
PUT    /admin/memberships/{membership}/approve  - Approve membership
```
**Response**: Redirect with success message

**Side Effects**:
- Membership status changed to `approved`
- User status changed to `active`
- Approval timestamp and admin ID recorded

#### Reject Membership
```
PUT    /admin/memberships/{membership}/reject   - Reject membership
```
**Request Parameters**:
- `reason` (string, required): Reason for rejection

**Response**: Redirect with success message

**Side Effects**:
- Membership status changed to `rejected`
- Rejection reason stored

---

### Savings Approvals

#### View Pending Savings
```
GET    /admin/savings                  - List pending savings
```
**Response**: Paginated table (15 per page) with:
- Member name
- Amount and week number
- Payment method
- Payment proof link (view/download)
- Date submitted
- Approve/reject buttons

#### Approve Saving
```
PUT    /admin/savings/{saving}/approve - Approve saving
```
**Response**: Redirect with success message

**Side Effects**:
- Saving status changed to `approved`
- Saving amount credited to member
- Approval timestamp and admin ID recorded

#### Reject Saving
```
PUT    /admin/savings/{saving}/reject  - Reject saving
```
**Request Parameters**:
- `reason` (string, required): Reason for rejection

**Response**: Redirect with success message

**Side Effects**:
- Saving status changed to `rejected`
- Rejection reason stored
- Member notified via platform

---

### Loan Approvals

#### View Pending Loans
```
GET    /admin/loans/pending            - List pending loan applications
```
**Response**: Paginated table (15 per page) with:
- Member name
- Loan type and amounts
- Interest rate and breakdown
- Application date
- Approve/reject buttons

#### Approve Loan
```
PUT    /admin/loans/{loan}/approve     - Approve loan application
```
**Response**: Redirect with success message

**Side Effects**:
- Loan status changed to `approved`
- Member can now activate loan
- Approval timestamp and admin ID recorded

#### Reject Loan
```
PUT    /admin/loans/{loan}/reject      - Reject loan application
```
**Request Parameters**:
- `reason` (string, required): Reason for rejection

**Response**: Redirect with success message

**Side Effects**:
- Loan status changed to `rejected`
- Rejection reason stored

---

### Loan Repayment Approvals

#### View Pending Repayments
```
GET    /admin/loans/repayments/pending - List pending repayments
```
**Response**: Paginated table (15 per page) with:
- Member name
- Repayment amount
- Payment method
- Payment proof link
- Approve/reject buttons

#### Approve Repayment
```
PUT    /admin/loans/repayments/{repayment}/approve - Approve repayment
```
**Response**: Redirect with success message

**Side Effects**:
- Repayment status changed to `approved`
- Loan amount_paid increased
- Loan balance decreased
- If balance ≤ 0, loan status changed to `completed`
- Approval timestamp and admin ID recorded

#### Reject Repayment
```
PUT    /admin/loans/repayments/{repayment}/reject  - Reject repayment
```
**Request Parameters**:
- `reason` (string, required): Reason for rejection

**Response**: Redirect with success message

**Side Effects**:
- Repayment status changed to `rejected`
- Rejection reason stored

---

### Analytics

#### Savings Analytics
```
GET    /admin/analytics/savings        - Savings analytics dashboard
```
**Response**: 
- Top savers for current year (paginated)
- Rankings with medals (gold/silver/bronze)
- Total savings amount per member
- Deposit count per member

#### Loan Analytics
```
GET    /admin/analytics/loans          - Loan analytics dashboard
```
**Response**:
- Statistics: total, approved, active, completed loans
- Breakdown by loan type
- Top borrowers (paginated):
  - Total borrowed amount
  - Total repaid amount
  - Outstanding balance

#### Member Analytics
```
GET    /admin/analytics/members/{user} - Individual member analytics
```
**Response**:
- Member basic information
- Savings statistics by year
- Complete loan history with status
- Total borrowed and repaid amounts

---

## Database Models & Relationships

### User Model
```php
// Relations
$user->memberships()        // HasMany
$user->savings()            // HasMany
$user->loans()              // HasMany
$user->loanRepayments()     // HasMany

// Methods
$user->isAdmin()            // Check if admin
$user->isMember()           // Check if member
```

### Membership Model
```php
// Relations
$membership->user()         // BelongsTo
$membership->approvedByUser() // BelongsTo (admin)
$membership->savings()      // HasMany
$membership->loans()        // HasMany

// Methods
$membership->isApproved()   // Check if approved
```

### Saving Model
```php
// Relations
$saving->user()             // BelongsTo
$saving->membership()       // BelongsTo
$saving->approvedByUser()   // BelongsTo (admin)

// Methods
$saving->isApproved()       // Check if approved
```

### Loan Model
```php
// Relations
$loan->user()               // BelongsTo
$loan->membership()         // BelongsTo
$loan->approvedByUser()     // BelongsTo (admin)
$loan->repayments()         // HasMany
$loan->interestLogs()       // HasMany

// Methods
$loan->isApproved()         // Check if approved
$loan->isActive()           // Check if active
$loan->calculateDailyInterest() // Calculate daily interest rate
```

### LoanRepayment Model
```php
// Relations
$repayment->loan()          // BelongsTo
$repayment->user()          // BelongsTo
$repayment->approvedByUser() // BelongsTo (admin)

// Methods
$repayment->isApproved()    // Check if approved
```

### LoanInterestLog Model
```php
// Relations
$log->loan()                // BelongsTo
$log->user()                // BelongsTo
```

---

## File Upload Locations

```
storage/app/public/payments/
├── membership/              # Registration fee proofs
│   └── [filename]
├── savings/                 # Savings payment proofs
│   └── [filename]
└── repayments/              # Loan repayment proofs
    └── [filename]
```

**Access URL**: `/storage/[path]/[filename]`

---

## Error Handling

### Common HTTP Status Codes

- `200 OK` - Request successful
- `302 Found` - Redirect (after form submission)
- `400 Bad Request` - Validation error
- `403 Forbidden` - Authorization error
- `404 Not Found` - Resource not found
- `422 Unprocessable Entity` - Validation failed
- `500 Server Error` - Internal error

### Validation Errors

All validation errors are displayed as flash messages and inline on forms:
- Missing required fields
- Invalid data format
- File upload errors
- Unique constraint violations

---

## Artisan Commands

### Generate Daily Loan Interest
```bash
php artisan loans:generate-interest
```
**Description**: Calculate and log daily interest for all active loans
**Frequency**: Run daily via cron job

### Schedule Interest Generation
Add to `app/Console/Kernel.php`:
```php
$schedule->command('loans:generate-interest')->daily();
```

---

## Security Considerations

### Authentication
- All protected routes require authentication
- Sessions expire based on config
- Password reset tokens expire after 60 minutes

### Authorization
- Role-based middleware controls access
- Policies ensure users can only access own resources
- Admin operations are logged

### Data Protection
- Soft deletes preserve historical data
- Passwords hashed with bcrypt
- CSRF tokens on all POST/PUT/DELETE forms
- File uploads validated and stored securely

### Timestamps
- All records include `created_at` and `updated_at`
- `approved_at` tracks when approvals happened
- Interest logs timestamped for accuracy

---

## Testing Credentials

### Admin User
- Email: `admin@elite-sacco.test`
- Password: `password123`
- Role: `admin`

### Member User
- Email: `member@elite-sacco.test`
- Password: `password123`
- Role: `member`

---

## Integration Examples

### Integrating Mobile Money (Mpesa)
```php
// In LoanRepayment creation
if ($request->payment_method === 'mobile_money') {
    // Call Mpesa API to verify payment
    $mpesaService = new MpesaService();
    $verified = $mpesaService->verifyPayment(
        $request->payment_reference,
        $request->amount
    );
    
    if ($verified) {
        // Process repayment
    }
}
```

### Integrating Email Notifications
```php
// Send approval notification
Mail::send(new \App\Mail\MembershipApprovedMail($membership));

// Send rejection notification
Mail::send(new \App\Mail\MembershipRejectedMail($membership));
```

### Integrating SMS Alerts
```php
// Send SMS on loan approval
Notification::send($user, new \App\Notifications\LoanApprovedSMS($loan));

// Send SMS on savings approval
Notification::send($user, new \App\Notifications\SavingsApprovedSMS($saving));
```

---

This documentation provides a comprehensive reference for all API endpoints, routes, and integration points in the Elite SACCO system.
