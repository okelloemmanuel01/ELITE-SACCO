# Elite SACCO - User Guide & Testing Scenarios

This guide provides step-by-step instructions for using the Elite SACCO system and testing all features.

## Table of Contents
1. [Getting Started](#getting-started)
2. [Member Portal Usage](#member-portal-usage)
3. [Admin Dashboard Usage](#admin-dashboard-usage)
4. [Testing Scenarios](#testing-scenarios)
5. [Troubleshooting](#troubleshooting)

---

## Getting Started

### Accessing the System
1. Open browser and go to `http://localhost:8000`
2. Click "Login" button
3. Enter your credentials

### User Roles

**Admin Users**: Full access to dashboard, approvals, and analytics
**Member Users**: Access to personal savings, loans, and profile

---

## Member Portal Usage

### 1. Member Registration (Annual)

**Objective**: Pay annual registration fee to become an active member

**Steps**:
1. Go to **Membership** → **Register**
2. Review registration fee (KES 500.00 by default)
3. Enter payment details (e.g., M-Pesa reference number)
4. Upload payment proof (PDF/JPG, max 5MB)
5. Click **Submit Registration Fee**
6. Wait for admin approval
7. Once approved, you'll see status as "Approved"

**Expected Result**: Membership status changes to "Approved" after admin review

---

### 2. Recording Savings

**Objective**: Track weekly savings with payment proof

**Steps**:
1. Go to **Savings** → **My Savings**
2. Click **+ New Saving**
3. Fill in the form:
   - **Week Number**: Enter week (1-52)
   - **Amount**: Enter saving amount in KES
   - **Payment Method**: Select mobile_money, debit_card, or bank_transfer
   - **Payment Proof**: Upload receipt/confirmation
4. Click **Submit Saving**
5. Your saving appears as "Pending" until admin approves
6. Once approved, it's added to your total savings

**Expected Result**: Saving appears in list with "Pending" status, then "Approved" after admin review

---

### 3. Viewing Savings History

**Steps**:
1. Go to **Savings** → **History**
2. View all historical savings across years
3. See status (Approved/Pending/Rejected)
4. View rejection reasons if applicable

**Expected Result**: Complete savings history with all details

---

### 4. Applying for a Loan

**Objective**: Request a loan with transparent interest calculation

**Loan Types**:
- **2-Week Loan**: 10% interest over 14 days
- **Monthly Loan**: 15% interest over 30 days

**Steps**:
1. Go to **Loans** → **+ New Loan**
2. Select loan type:
   - 2-Week Loan (10% interest)
   - Monthly Loan (15% interest)
3. Enter principal amount (e.g., 10,000)
4. Review loan breakdown (Principal + Interest = Total)
5. Click **Apply for Loan**
6. Wait for admin approval

**Expected Result**: 
- Loan appears as "Pending"
- Status changes to "Approved" after admin review
- You can then activate the loan to see interest logs

---

### 5. Activating a Loan

**Steps**:
1. Go to **Loans** → Your Active Loans
2. Click **View Details** on an approved loan
3. Click **Activate Loan** button
4. Daily interest begins calculating

**Expected Result**: Loan status changes to "Active", interest logs appear

---

### 6. Repaying a Loan

**Objective**: Submit loan repayment with proof

**Steps**:
1. Go to **Loans** → **View Details** on active loan
2. Scroll to **Repayments** section
3. Click **+ Submit Repayment**
4. Enter repayment details:
   - **Amount**: KES amount to repay
   - **Payment Method**: Select payment method
   - **Payment Proof**: Upload receipt
5. Click **Submit**
6. Repayment appears as "Pending" until admin approves

**Expected Result**: 
- Repayment appears with "Pending" status
- Once admin approves, loan balance decreases
- Payment progress bar updates

---

### 7. Viewing Loan Growth

**Steps**:
1. Go to **Loans** → **View Details**
2. See interest logs showing daily interest calculation
3. View cumulative interest and balance growth
4. Monitor repayment progress with visual bar

**Expected Result**: Complete interest breakdown and repayment progress

---

### 8. Profile Management

**Update Profile**:
1. Click **Profile** → **Edit Profile**
2. Update information (name, email, phone, address, DOB)
3. Click **Save Changes**

**Change Password**:
1. Click **Profile** → **Change Password**
2. Enter current password
3. Enter new password (min 8 characters)
4. Confirm new password
5. Click **Change Password**

**Expected Result**: Profile updated, password changed securely

---

## Admin Dashboard Usage

### 1. Admin Dashboard Overview

**Access**: Go to **Admin** → **Dashboard**

**Metrics Displayed**:
- Active Members count
- Pending Memberships count
- Total Approved Savings (KES)
- Active Loans count
- Total Loan Amount (KES)
- Loans with pending repayments

**Quick Actions**: One-click access to common approval tasks

---

### 2. Approving Member Registrations

**Objective**: Review and approve annual membership fee payments

**Steps**:
1. Go to **Admin** → **Memberships**
2. Review pending registrations:
   - Member name and email
   - Payment details provided
   - Payment proof file
3. For each pending registration:
   - **To Approve**: Click **Approve** button
   - **To Reject**: Click **Reject**, enter reason
4. Member's status updates automatically

**Expected Result**:
- Approved: Member gets "Approved" status, can access portal
- Rejected: Member gets "Rejected" status, must resubmit

---

### 3. Approving Savings

**Objective**: Verify and approve member savings submissions

**Steps**:
1. Go to **Admin** → **Savings**
2. Review pending savings:
   - Member name
   - Amount and week
   - Payment method
   - Payment proof (view link)
3. For each pending saving:
   - **To Approve**: Click **Approve** button
   - **To Reject**: Click **Reject**, enter reason
4. Saving is credited to member once approved

**Expected Result**: Approved savings added to member's total savings

---

### 4. Approving Loans

**Objective**: Review and approve loan applications

**Steps**:
1. Go to **Admin** → **Loans** → **Pending**
2. Review applications:
   - Member name
   - Loan type (2-week/monthly)
   - Principal, interest rate, total amount
   - Application date
3. For each application:
   - **To Approve**: Click **Approve** button
   - **To Reject**: Click **Reject**, enter reason

**Expected Result**: 
- Approved: Member sees "Approved" status, can activate
- Rejected: Member sees "Rejected" with reason

---

### 5. Approving Loan Repayments

**Objective**: Verify and approve loan repayment submissions

**Steps**:
1. Go to **Admin** → **Loans** → **Pending Repayments**
2. Review each repayment:
   - Member name
   - Repayment amount
   - Payment method
   - Payment proof (view link)
3. For each repayment:
   - **To Approve**: Click **Approve** button
   - **To Reject**: Click **Reject**, enter reason
4. Approved repayments are credited to loan account

**Expected Result**: 
- Loan balance decreases
- Amount paid increases
- Progress bar updates

---

### 6. Viewing Savings Analytics

**Objective**: Analyze savings performance and identify top savers

**Steps**:
1. Go to **Admin** → **Analytics** → **Savings**
2. View top savers for current year
3. See ranking with gold/silver/bronze medals
4. View total savings and deposit count per member

**Expected Result**: Sorted list of members by savings amount

---

### 7. Viewing Loan Analytics

**Objective**: Analyze loan performance and borrower status

**Steps**:
1. Go to **Admin** → **Analytics** → **Loans**
2. View statistics:
   - Total, approved, active, completed loans
   - Breakdown by loan type
   - Amount distributed and interest earned
3. View top borrowers:
   - Total borrowed amount
   - Amount repaid
   - Outstanding balance

**Expected Result**: Complete loan portfolio overview

---

### 8. Member Analytics

**Objective**: View detailed financial profile of individual member

**Steps**:
1. Go to **Admin** → **Analytics** → **Members** → Select Member
2. View member information
3. See savings by year
4. View all loans with detailed breakdown:
   - Principal, interest, total amount
   - Repayment progress
   - Current status

**Expected Result**: Complete member financial history

---

## Testing Scenarios

### Scenario 1: Complete Member Journey

**Timeline**: Day 1-30

1. **Day 1**: New member registers (submits membership fee)
2. **Day 2**: Admin approves membership
3. **Day 7**: Member records week 1 saving
4. **Day 8**: Admin approves saving
5. **Day 15**: Member applies for 2-week loan (KES 5,000)
6. **Day 16**: Admin approves loan
7. **Day 17**: Member activates loan (interest begins accruing)
8. **Day 25**: Member submits loan repayment (KES 3,000)
9. **Day 26**: Admin approves repayment
10. **Day 30**: Member repays remaining balance (KES 2,750 with interest)

**Expected Outcome**: 
- Member successfully completes savings and loan cycle
- Interest calculated daily and shown in logs
- All transactions tracked in history

---

### Scenario 2: Loan Interest Calculation

**Test 2-Week Loan**:
1. Apply for KES 10,000 loan (2-week)
2. Expected total: KES 11,000 (10,000 + 1,000 interest)
3. Admin approves
4. Member activates
5. Check interest logs for daily calculations
6. Verify cumulative interest = KES 1,000 at end

**Test Monthly Loan**:
1. Apply for KES 10,000 loan (monthly)
2. Expected total: KES 11,500 (10,000 + 1,500 interest)
3. Admin approves
4. Member activates
5. Check interest logs
6. Verify cumulative interest = KES 1,500 at end

---

### Scenario 3: Rejection Workflows

**Test Membership Rejection**:
1. Submit membership fee with invalid proof
2. Admin rejects with reason: "Invalid receipt format"
3. Member resubmits
4. Admin approves

**Test Saving Rejection**:
1. Submit saving with poor quality proof
2. Admin rejects with reason: "Cannot verify amount from proof"
3. Member resubmits with clear proof
4. Admin approves

**Test Loan Rejection**:
1. Apply for excessive loan amount
2. Admin rejects with reason: "Amount exceeds savings limit"
3. Member applies with lower amount
4. Admin approves

---

### Scenario 4: Multiple Concurrent Loans

**Test**:
1. Member has 1st loan (2-week) - Active
2. Member applies for 2nd loan (monthly) - Pending
3. Admin approves 2nd loan
4. Member activates 2nd loan
5. Both loans accrue interest simultaneously
6. Member repays both loans

**Expected**: Both loans tracked independently with separate interest calculations

---

## Troubleshooting

### Issue: "Unauthorized Access"
**Solution**: 
- Verify your user role (Admin/Member)
- Use correct credentials
- Check browser cookies (clear if needed)

### Issue: File Upload Fails
**Solution**:
- Check file format (PDF, JPG, JPEG, PNG only)
- Verify file size is under 5MB
- Ensure storage directory has write permissions

### Issue: Interest Not Calculating
**Solution**:
- Run daily interest command: `php artisan loans:generate-interest`
- Check loan status is "active" (not just "approved")
- Verify MySQL timestamps are correct

### Issue: Admin Approvals Not Working
**Solution**:
- Clear browser cache
- Log out and log back in
- Check database connection
- Verify CSRF token in forms

### Issue: Database Sync Problems
**Solution**:
```bash
# Refresh migrations
php artisan migrate:refresh

# Clear cache
php artisan cache:clear

# Clear views
php artisan view:clear
```

---

## Contact & Support

For additional help, contact the development team or refer to SETUP_GUIDE.md for installation issues.
