# Referral System - Code Examples & Usage

## ReferralService Usage Examples

### 1. Generate Referral Code for New Member
```php
use App\Services\ReferralService;

$service = app(ReferralService::class);
$code = $service->generateReferralCode($user);
// Returns: "ABC12345"
```

### 2. Process Referral During Registration
```php
$referral = $service->processReferral($newUser, 'ABC12345');
// Creates Referral record with status 'pending'
// Returns: Referral instance or null if invalid code
```

### 3. Award Bonus on Membership Approval
```php
// In MembershipController::approve()
$service->awardBonusOnApproval($member);
// Automatically:
// - Checks if user was referred
// - Creates ReferralBonus record
// - Adds savings to referrer's account
// - Updates referral status to 'approved'
// - Marks bonus as 'awarded'
```

### 4. Get Member's Referral Statistics
```php
$stats = $service->getReferralStats($member);

// Returns array:
[
    'total_referrals' => 5,
    'approved_referrals' => 4,
    'pending_referrals' => 1,
    'rejected_referrals' => 0,
    'total_bonuses' => 20000,      // UGX
    'awarded_bonuses' => 20000,    // UGX
    'pending_bonuses' => 0,        // UGX
    'referral_code' => 'ABC12345',
    'referral_link' => 'http://example.com/register?ref=ABC12345',
]
```

### 5. Validate Referral Code
```php
$isValid = $service->validateReferralCode('ABC12345');
// Returns: true or false
```

### 6. Get Referrer by Code
```php
$referrer = $service->getReferrerByCode('ABC12345');
// Returns: User instance or null
```

---

## Model Usage Examples

### Referral Model

```php
use App\Models\Referral;

// Get all referrals for a member
$referrals = $member->referrals()->get();

// Check if referral is approved
if ($referral->isApproved()) {
    echo "Referral approved!";
}

// Approve a referral
$referral->approve();

// Reject a referral
$referral->reject();

// Access relationships
$referrer = $referral->referrer; // User who made the referral
$referee = $referral->referee;   // User who was referred
$bonus = $referral->bonus;       // ReferralBonus record
```

### ReferralBonus Model

```php
use App\Models\ReferralBonus;

// Check if bonus is awarded
if ($bonus->isAwarded()) {
    echo "Bonus paid: UGX " . $bonus->amount;
}

// Award the bonus
$bonus->award(); // Sets status to 'awarded', sets awarded_at timestamp

// Cancel the bonus
$bonus->cancel('Invalid membership');

// Access relationships
$member = $bonus->member;         // Member earning the bonus
$referral = $bonus->referral;     // Associated referral
```

---

## Controller Examples

### Admin ReferralController

```php
use App\Http\Controllers\Admin\ReferralController;

// List referrals (auto-loaded in controller)
$controller = new ReferralController();

// By status
$pending = Referral::where('status', 'pending')->get();
$approved = Referral::where('status', 'approved')->get();
$rejected = Referral::where('status', 'rejected')->get();

// By bonus status
$unawarded = ReferralBonus::where('status', 'pending')->get();
$awarded = ReferralBonus::where('status', 'awarded')->get();
```

### MembershipController Enhancement

```php
// In approve() method:
public function approve(Membership $membership)
{
    $membership->registration_status = 'approved';
    $membership->approved_by = Auth::id();
    $membership->approved_at = now();
    $membership->save();

    $membership->user->update(['status' => 'active']);

    // Award referral bonus if applicable
    $this->referralService->awardBonusOnApproval($membership->user);

    return redirect()->back()->with('success', 'Membership approved successfully.');
}
```

---

## Blade Template Examples

### Member Referral Dashboard

```blade
<!-- Show referral code -->
<div class="referral-code">
    <p>Your Code: {{ Auth::user()->referral_code }}</p>
</div>

<!-- Copy button -->
<button onclick="copyToClipboard('{{ Auth::user()->referral_code }}')">
    <i class="fas fa-copy"></i> Copy
</button>

<!-- Display stats -->
<p>Total Referrals: {{ $stats['total_referrals'] }}</p>
<p>Approved: {{ $stats['approved_referrals'] }}</p>
<p>Bonuses Earned: UGX {{ number_format($stats['total_bonuses']) }}</p>

<!-- List referrals -->
@foreach($referrals as $referral)
    <div class="referral-card">
        <p>Name: {{ $referral->referee->name }}</p>
        <p>Email: {{ $referral->referee->email }}</p>
        <p>Status: {{ $referral->status }}</p>
        @if($referral->bonus && $referral->bonus->isAwarded())
            <p>Bonus: +UGX 5,000</p>
        @endif
    </div>
@endforeach
```

### Admin Referral Management

```blade
<!-- Approve button -->
@if($referral->status === 'pending')
    <form action="{{ route('admin.referrals.approve', $referral) }}" method="POST">
        @csrf
        @method('PUT')
        <button type="submit">Approve</button>
    </form>
@endif

<!-- Award bonus -->
@if($referral->bonus && $referral->bonus->status === 'pending')
    <form action="{{ route('admin.referrals.award-bonus', $referral->bonus) }}" method="POST">
        @csrf
        @method('PUT')
        <button type="submit">Award Bonus</button>
    </form>
@endif

<!-- Display stats -->
<p>Total Referrals: {{ $stats['total_referrals'] }}</p>
<p>Bonuses Awarded: UGX {{ number_format($stats['total_bonus_amount']) }}</p>
<p>Conversion Rate: {{ round(($stats['approved'] / $stats['total']) * 100) }}%</p>
```

---

## Query Examples

### Find All Referrals by Status
```php
// Pending referrals
$pending = Referral::where('status', 'pending')->get();

// Approved referrals
$approved = Referral::where('status', 'approved')->get();

// With relationships
$referrals = Referral::with(['referrer', 'referee', 'bonus'])->get();
```

### Find Top Referrers
```php
use App\Models\User;

$topReferrers = User::withCount(['referrals' => function ($query) {
    $query->where('status', 'approved');
}])
    ->orderBy('referrals_count', 'desc')
    ->limit(10)
    ->get();
```

### Calculate Total Bonuses
```php
// Total bonuses awarded
$total = ReferralBonus::where('status', 'awarded')->sum('amount');

// Total pending bonuses
$pending = ReferralBonus::where('status', 'pending')->sum('amount');

// Average bonus
$average = ReferralBonus::where('status', 'awarded')->avg('amount');
```

### Find Referrals by Referrer
```php
$memberReferrals = Referral::where('referrer_id', $memberId)
    ->with('referee', 'bonus')
    ->latest()
    ->get();
```

---

## Registration Flow with Referral Code

### In RegisteredUserController

```php
public function create(Request $request): View
{
    $referralCode = $request->query('ref');
    $referrerName = null;

    // Validate referral code if provided
    if ($referralCode && $this->referralService->validateReferralCode($referralCode)) {
        $referrer = $this->referralService->getReferrerByCode($referralCode);
        $referrerName = $referrer?->name;
    }

    return view('auth.register', [
        'referralCode' => $referralCode,
        'referrerName' => $referrerName,
    ]);
}

public function store(Request $request): RedirectResponse
{
    // ... validation ...

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'password' => Hash::make($request->password),
        'role' => 'member',
        'status' => 'inactive',
    ]);

    // Generate unique referral code for new member
    $this->referralService->generateReferralCode($user);

    // Process referral if code provided
    if ($request->referral_code) {
        $this->referralService->processReferral($user, $request->referral_code);
    }

    // ... rest of registration ...
}
```

---

## Bonus Award Flow

### In MembershipController

```php
public function approve(Membership $membership)
{
    $membership->registration_status = 'approved';
    $membership->approved_by = Auth::id();
    $membership->approved_at = now();
    $membership->save();

    // Update user status
    $membership->user->update(['status' => 'active']);

    // Award referral bonus if applicable
    $this->referralService->awardBonusOnApproval($membership->user);

    return redirect()->back()->with('success', 'Membership approved successfully.');
}
```

### In ReferralService

```php
public function awardBonusOnApproval(User $user): bool
{
    // Find if this user was referred
    $referral = Referral::where('referee_id', $user->id)->first();

    if (!$referral) {
        return false; // User wasn't referred
    }

    // Check if bonus already exists
    if (ReferralBonus::where('referral_id', $referral->id)->exists()) {
        return false;
    }

    // Create bonus record
    $bonus = ReferralBonus::create([
        'member_id' => $referral->referrer_id,
        'referral_id' => $referral->id,
        'amount' => 5000,
        'status' => 'pending',
    ]);

    // Approve referral
    $referral->approve();

    // Award the bonus (add to savings)
    $this->awardBonus($bonus);

    return true;
}

private function awardBonus(ReferralBonus $bonus): void
{
    // Create savings record for the bonus
    $bonus->member()->first()->savings()->create([
        'amount' => $bonus->amount,
        'description' => 'Referral Bonus - ' . $bonus->referral->referee->name,
        'status' => 'approved',
        'transaction_type' => 'bonus',
        'approved_at' => now(),
    ]);

    // Mark bonus as awarded
    $bonus->award();
}
```

---

## Testing Examples

### Test Referral Code Generation
```php
use App\Services\ReferralService;
use App\Models\User;

$user = User::factory()->create();
$service = app(ReferralService::class);
$code = $service->generateReferralCode($user);

$this->assertNotNull($code);
$this->assertEquals(8, strlen($code));
$this->assertTrue(User::where('referral_code', $code)->exists());
```

### Test Referral Processing
```php
$referrer = User::factory()->create();
$referee = User::factory()->create();
$code = $referrer->referral_code;

$referral = $service->processReferral($referee, $code);

$this->assertNotNull($referral);
$this->assertEquals($referrer->id, $referral->referrer_id);
$this->assertEquals($referee->id, $referral->referee_id);
$this->assertEquals('pending', $referral->status);
```

### Test Bonus Award
```php
// Create referral
$referral = Referral::create([
    'referrer_id' => $referrer->id,
    'referee_id' => $referee->id,
    'code' => $referrer->referral_code,
    'status' => 'pending',
]);

// Award bonus
$result = $service->awardBonusOnApproval($referee);

$this->assertTrue($result);
$this->assertTrue($referral->fresh()->isApproved());
$this->assertTrue($referral->bonus->isAwarded());
$this->assertEquals(5000, $referral->bonus->amount);
```

---

## API-like Response Examples

### Get Member Stats (JSON)
```json
{
    "total_referrals": 5,
    "approved_referrals": 4,
    "pending_referrals": 1,
    "rejected_referrals": 0,
    "total_bonuses": 20000,
    "awarded_bonuses": 20000,
    "pending_bonuses": 0,
    "referral_code": "ABC12345",
    "referral_link": "http://app.local/register?ref=ABC12345"
}
```

### Referral Object (JSON)
```json
{
    "id": 1,
    "referrer_id": 123,
    "referee_id": 456,
    "code": "ABC12345",
    "status": "approved",
    "created_at": "2024-12-27T10:30:00Z",
    "referrer": {
        "id": 123,
        "name": "John Doe",
        "email": "john@example.com"
    },
    "referee": {
        "id": 456,
        "name": "Jane Smith",
        "email": "jane@example.com"
    },
    "bonus": {
        "id": 1,
        "amount": 5000,
        "status": "awarded",
        "awarded_at": "2024-12-27T11:00:00Z"
    }
}
```

---

## Conclusion

This comprehensive referral system provides:
- **For Members**: Easy way to earn money by sharing
- **For Admin**: Complete visibility and control over referrals
- **For Business**: Growth driver through member advocacy

All code is production-ready and follows Laravel best practices!
