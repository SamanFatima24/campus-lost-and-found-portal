<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemModerationController;
use App\Http\Controllers\Admin\LocalEmailLinksController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Models\Category;
use App\Models\Claim;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/*
|--------------------------------------------------------------------------
| Portal Routes
|--------------------------------------------------------------------------
| Public, authenticated, and administrative portal pages and actions.
*/

$sampleCategories = [
    ['slug' => 'electronics', 'name' => 'Electronics', 'short' => 'EL', 'count' => 14],
    ['slug' => 'id-cards', 'name' => 'Student IDs & Cards', 'short' => 'ID', 'count' => 11],
    ['slug' => 'bags', 'name' => 'Bags & Backpacks', 'short' => 'BG', 'count' => 9],
    ['slug' => 'keys', 'name' => 'Keys & Access Fobs', 'short' => 'KY', 'count' => 8],
    ['slug' => 'books', 'name' => 'Books & Notes', 'short' => 'BK', 'count' => 7],
    ['slug' => 'accessories', 'name' => 'Bottles & Accessories', 'short' => 'AC', 'count' => 6],
];

$sampleLocations = [
    'Central Library',
    'Engineering Block A',
    'Student Union Cafeteria',
    'CS & IT Lab Wing',
    'Main Auditorium',
    'Sports Complex',
    'North Hostel Gate',
];

$sampleItems = [
    [
        'id' => 1,
        'reference' => 'ITM-2026-0104',
        'type' => 'found',
        'status' => 'open',
        'title' => 'Silver Dell XPS 13 Laptop Sleeve & Charger',
        'category' => 'Electronics',
        'category_slug' => 'electronics',
        'location' => 'Central Library',
        'specific_spot' => '2nd Floor Quiet Study Zone, Desk 18',
        'date' => 'Dec 03, 2026',
        'reporter' => 'Library Front Desk',
        'description' => 'Found left beside an outlet near the north windows of the 2nd floor reading hall. Turned in to Campus Security Desk.',
        'image' => '/images/demo/laptop-sleeve.svg',
        'verification_required' => true,
        'verification_question' => 'What color USB-C adapter tag and sticker are inside the front zipper pocket?',
        'claims_count' => 2,
        'desk_location' => 'Student Union, Room 104',
    ],
    [
        'id' => 2,
        'reference' => 'ITM-2026-0103',
        'type' => 'lost',
        'status' => 'open',
        'title' => 'Black Leather Bi-Fold Wallet with University ID',
        'category' => 'Student IDs & Cards',
        'category_slug' => 'id-cards',
        'location' => 'Student Union Cafeteria',
        'specific_spot' => 'Outdoor Courtyard Tables',
        'date' => 'Dec 03, 2026',
        'reporter' => 'Areeba Tariq (CS-2025)',
        'description' => 'Lost around lunchtime near the coffee kiosk. Contains student library card and transit pass (card number kept private).',
        'image' => '/images/demo/wallet-id.svg',
        'verification_required' => true,
        'verification_question' => 'What department and batch year appear on the student ID inside?',
        'claims_count' => 0,
        'desk_location' => 'Student Union, Room 104',
    ],
    [
        'id' => 3,
        'reference' => 'ITM-2026-0102',
        'type' => 'found',
        'status' => 'claimed',
        'title' => 'Apple AirPods Pro (2nd Gen) in Matte Navy Case',
        'category' => 'Electronics',
        'category_slug' => 'electronics',
        'location' => 'CS & IT Lab Wing',
        'specific_spot' => 'Lab 3, Row C',
        'date' => 'Dec 02, 2026',
        'reporter' => 'Lab Attendant Bilal',
        'description' => 'Found after the 2:00 PM Algorithms lab session. Case has a small metallic carabiner clip.',
        'image' => '/images/demo/airpods-case.svg',
        'verification_required' => true,
        'verification_question' => 'What Bluetooth device name appears when paired, and what engraving or mark is inside the lid?',
        'claims_count' => 3,
        'desk_location' => 'Student Union, Room 104',
    ],
    [
        'id' => 4,
        'reference' => 'ITM-2026-0101',
        'type' => 'found',
        'status' => 'open',
        'title' => 'Bunch of 3 Brass Keys with Red Hostel Tag',
        'category' => 'Keys & Access Fobs',
        'category_slug' => 'keys',
        'location' => 'Sports Complex',
        'specific_spot' => 'Badminton Court Bench',
        'date' => 'Dec 01, 2026',
        'reporter' => 'Sports Office',
        'description' => 'Three metal keys attached to a red woven lanyard and a circular RFID access fob.',
        'image' => '/images/demo/keys-tag.svg',
        'verification_required' => true,
        'verification_question' => 'What room number or text is printed on the reverse side of the red tag?',
        'claims_count' => 1,
        'desk_location' => 'Student Union, Room 104',
    ],
    [
        'id' => 5,
        'reference' => 'ITM-2026-0099',
        'type' => 'lost',
        'status' => 'open',
        'title' => 'Navy Canvas Backpack with Calculus Textbook',
        'category' => 'Bags & Backpacks',
        'category_slug' => 'bags',
        'location' => 'Engineering Block A',
        'specific_spot' => 'Lecture Hall A-204',
        'date' => 'Nov 30, 2026',
        'reporter' => 'Hamza Raza (EE-2026)',
        'description' => 'Medium navy backpack containing a spiral notebook, scientific calculator, and blue pencil pouch.',
        'image' => null,
        'verification_required' => false,
        'verification_question' => null,
        'claims_count' => 0,
        'desk_location' => 'Student Union, Room 104',
    ],
    [
        'id' => 6,
        'reference' => 'ITM-2026-0097',
        'type' => 'found',
        'status' => 'returned',
        'title' => 'Insulated Stainless Steel Water Bottle (Teal)',
        'category' => 'Bottles & Accessories',
        'category_slug' => 'accessories',
        'location' => 'Main Auditorium',
        'specific_spot' => 'Front Row Left',
        'date' => 'Nov 29, 2026',
        'reporter' => 'Auditorium Staff',
        'description' => '750ml insulated bottle with campus robotics club sticker. Verified and returned to owner.',
        'image' => null,
        'verification_required' => true,
        'verification_question' => 'Which club sticker is placed near the bottom rim?',
        'claims_count' => 1,
        'desk_location' => 'Student Union, Room 104',
    ],
];

$sampleStudent = [
    'name' => 'Saman Fatima',
    'email' => 'saman.fatima@campus.edu',
    'campus_id' => 'CS-2026-0419',
    'department' => 'Computer Science',
    'phone' => '+92 300 1234567',
];

$sampleClaims = [
    [
        'id' => 1,
        'claim_ref' => 'CLM-2026-0142',
        'item_id' => 3,
        'item_ref' => 'ITM-2026-0102',
        'item_title' => 'Apple AirPods Pro (2nd Gen) in Matte Navy Case',
        'category' => 'Electronics',
        'location' => 'CS & IT Lab Wing',
        'item_date' => 'Dec 02, 2026',
        'claimant_name' => 'Saman Fatima',
        'claimant_id' => 'CS-2026-0419',
        'claimant_email' => 'saman.fatima@campus.edu',
        'lost_timeframe' => 'Dec 02, 2:15 PM',
        'verification_question' => 'What Bluetooth device name appears when paired, and what engraving or mark is inside the lid?',
        'expected_answer' => 'Bluetooth name: "Saman AirPods" • Initials "SF" inside case lid',
        'submitted_answer' => 'Bluetooth name is "Saman AirPods" and there are tiny "SF" initials engraved inside the charging lid.',
        'proof_description' => 'Purchased in Oct 2025; attached Apple Store receipt screenshot matching serial suffix K9Q4.',
        'proof_summary' => 'Matched Bluetooth name + lid engraving + receipt screenshot.',
        'evidence_label' => 'apple_receipt_k9q4.png (Uploaded)',
        'reviewer_note' => 'Verified Bluetooth name & serial suffix. Ready for collection at Student Union Room 104.',
        'submitted_at' => 'Dec 03, 2026 • 10:15 AM',
        'status' => 'approved',
        'pickup_code' => 'PKP-7492',
    ],
    [
        'id' => 2,
        'claim_ref' => 'CLM-2026-0145',
        'item_id' => 1,
        'item_ref' => 'ITM-2026-0104',
        'item_title' => 'Silver Dell XPS 13 Laptop Sleeve & Charger',
        'category' => 'Electronics',
        'location' => 'Central Library',
        'item_date' => 'Dec 03, 2026',
        'claimant_name' => 'Zainab Noor',
        'claimant_id' => 'SE-2025-0188',
        'claimant_email' => 'zainab.noor@campus.edu',
        'lost_timeframe' => 'Dec 03, 11:40 AM',
        'verification_question' => 'What color USB-C adapter tag and sticker are inside the front zipper pocket?',
        'expected_answer' => 'Yellow cable tie with "ZN-65W" label and hexagonal Linux penguin sticker',
        'submitted_answer' => 'Yellow velcro cable tie labeled ZN-65W and a small Linux penguin sticker inside the pocket.',
        'proof_description' => 'I left it near the north window outlet before rushing to my 12 PM Software Architecture lecture.',
        'proof_summary' => 'Provided adapter cable label & sticker description.',
        'evidence_label' => 'No file attached',
        'reviewer_note' => 'Awaiting Campus Desk officer verification check.',
        'submitted_at' => 'Dec 04, 2026 • 09:10 AM',
        'status' => 'pending',
        'pickup_code' => null,
    ],
    [
        'id' => 3,
        'claim_ref' => 'CLM-2026-0139',
        'item_id' => 4,
        'item_ref' => 'ITM-2026-0101',
        'item_title' => 'Bunch of 3 Brass Keys with Red Hostel Tag',
        'category' => 'Keys & Access Fobs',
        'location' => 'Sports Complex',
        'item_date' => 'Dec 01, 2026',
        'claimant_name' => 'Usman Khalid',
        'claimant_id' => 'ME-2024-0302',
        'claimant_email' => 'usman.khalid@campus.edu',
        'lost_timeframe' => 'Dec 01, 5:30 PM',
        'verification_question' => 'What room number or text is printed on the reverse side of the red tag?',
        'expected_answer' => 'Hostel Block C - Room 214',
        'submitted_answer' => 'Block B - Room 108',
        'proof_description' => 'Think I dropped my dorm keys near the badminton courts.',
        'proof_summary' => 'Submitted Block B Room 108.',
        'evidence_label' => 'No file attached',
        'reviewer_note' => 'Room number on tag did not match claimant response.',
        'submitted_at' => 'Dec 02, 2026 • 01:20 PM',
        'status' => 'rejected',
        'pickup_code' => null,
    ],
];

// Public Home Route
Route::get('/', function () {
    $categories = Category::query()
        ->withCount('items')
        ->orderBy('name')
        ->get()
        ->map(fn (Category $category) => [
            'slug' => $category->slug,
            'name' => $category->name,
            'count' => $category->items_count,
        ]);

    $recentItems = Item::query()
        ->with('category')
        ->latest('reported_date')
        ->latest('id')
        ->take(6)
        ->get()
        ->map(fn (Item $item) => [
            'id' => $item->id,
            'reference' => $item->reference,
            'type' => $item->type,
            'status' => $item->status,
            'title' => $item->title,
            'category' => $item->category?->name ?? 'Uncategorized',
            'location' => $item->location,
            'date' => $item->reported_date?->format('M d, Y'),
            'description' => $item->description,
            'image' => $item->image_path
                ? Storage::disk('public')->url($item->image_path)
                : null,
            'verification_required' => filled($item->verification_question),
        ]);

    return view('pages.home', [
        'categories' => $categories,
        'recentItems' => $recentItems,
        'stats' => [
            'found_count' => Item::query()->where('type', 'found')->count(),
            'lost_count' => Item::query()->where('type', 'lost')->count(),
            'returned_count' => Item::query()->where('status', 'returned')->count(),
            'category_count' => $categories->count(),
        ],
    ]);
})->name('home');

// Items & Search Backend Routes
Route::get('/items', [ItemController::class, 'index'])
    ->name('items.index');

Route::get('/items/create', [ItemController::class, 'create'])
    ->middleware(['auth', 'email.verified.when.required'])
    ->name('items.create');

Route::post('/items', [ItemController::class, 'store'])
    ->middleware(['auth', 'email.verified.when.required', 'throttle:item-reports'])
    ->name('items.store');

Route::get('/items/{item}/edit', [ItemController::class, 'edit'])
    ->middleware(['auth', 'email.verified.when.required'])
    ->name('items.edit');

Route::put('/items/{item}', [ItemController::class, 'update'])
    ->middleware(['auth', 'email.verified.when.required'])
    ->name('items.update');

Route::delete('/items/{item}', [ItemController::class, 'destroy'])
    ->middleware(['auth', 'email.verified.when.required'])
    ->name('items.destroy');

Route::get('/items/{item}', [ItemController::class, 'show'])
    ->name('items.show');

// Claims Submission Route
Route::get('/items/{item}/claim', [ClaimController::class, 'create'])
    ->middleware('auth')
    ->middleware('can:createClaim')
    ->middleware('email.verified.when.required')
    ->name('claims.create');

// Authentication Views
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware(['guest', 'throttle:6,1'])
    ->name('login.store');
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware(['guest', 'throttle:6,1'])
    ->name('register.store');

Route::get('/email/verify', function (Request $request) {
    return view('auth.verify-email', [
        'status' => $request->session()->get('status'),
    ]);
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    if (! $request->hasValidSignature()) {
        return redirect()
            ->route('verification.notice')
            ->with('error', 'This verification link is invalid or expired. Request a new link to continue.');
    }

    $request->fulfill();

    return redirect()
        ->intended(route('student.dashboard'))
        ->with('success', 'Your email address has been verified.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $user = $request->user();

    if ($user->hasVerifiedEmail()) {
        return redirect()
            ->intended(route('student.dashboard'))
            ->with('status', 'email-already-verified');
    }

    $user->sendEmailVerificationNotification();

    return back()->with('status', 'verification-link-sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
    ->middleware('throttle:6,1')
    ->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
    ->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
    ->middleware('throttle:6,1')
    ->name('password.update');

// Student Portal Views
Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    if ($user) {
        $itemsQuery = Item::query()->where('user_id', $user->id);
        $claimsQuery = Claim::query()->where('user_id', $user->id);

        $stats = [
            'total_reports' => (clone $itemsQuery)->count(),
            'active_claims' => (clone $claimsQuery)->whereIn('status', ['pending', 'under_review'])->count(),
            'items_found' => (clone $itemsQuery)->where('type', 'found')->count(),
            'returned' => (clone $itemsQuery)->where('status', 'returned')->count(),
        ];

        $myItems = $itemsQuery
            ->latest('reported_date')
            ->latest('id')
            ->take(3)
            ->get();
        $myClaims = $claimsQuery
            ->with('item')
            ->latest()
            ->latest('id')
            ->take(2)
            ->get();
        $approvedPickup = (clone $claimsQuery)
            ->with('item')
            ->where('status', 'approved')
            ->latest()
            ->first();
    } else {
        $stats = [
            'total_reports' => 0,
            'active_claims' => 0,
            'items_found' => 0,
            'returned' => 0,
        ];
        $myItems = collect();
        $myClaims = collect();
        $approvedPickup = null;
    }

    return view('student.dashboard', [
        'stats' => $stats,
        'approvedPickup' => $approvedPickup,
        'myItems' => $myItems,
        'myClaims' => $myClaims,
    ]);
})->middleware(['auth', 'email.verified.when.required'])->name('student.dashboard');

Route::get('/my-items', function (Request $request) {
    $myItems = Item::query()
        ->with('category')
        ->withCount('claims')
        ->where('user_id', $request->user()->id)
        ->latest('reported_date')
        ->latest('id')
        ->get();

    return view('student.my-items', [
        'myItems' => $myItems,
    ]);
})->middleware(['auth', 'email.verified.when.required'])->name('student.my-items');

Route::get('/my-claims', [ClaimController::class, 'myClaims'])
    ->middleware(['auth', 'email.verified.when.required'])
    ->name('student.my-claims');

Route::get('/profile', [ProfileController::class, 'show'])
    ->middleware(['auth', 'email.verified.when.required'])
    ->name('student.profile');
Route::put('/profile', [ProfileController::class, 'update'])
    ->middleware(['auth', 'email.verified.when.required'])
    ->name('student.profile.update');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
    ->middleware(['auth', 'email.verified.when.required'])
    ->name('student.password.update');

// Admin & Verification Portal Views
Route::get('/admin', function () {
    $totalItems = Item::query()->count();

    $recentItems = Item::query()
        ->with('category:id,name')
        ->select(['id', 'category_id', 'reference', 'type', 'status', 'title', 'reported_date', 'location'])
        ->latest('reported_date')
        ->latest('id')
        ->take(5)
        ->get()
        ->map(fn (Item $item) => [
            'id' => $item->id,
            'reference' => $item->reference,
            'title' => $item->title,
            'category' => $item->category?->name ?? 'Uncategorized',
            'type' => $item->type,
            'status' => $item->status,
            'location' => $item->location,
            'reported_date' => $item->reported_date?->format('M d, Y'),
        ]);

    $recentClaims = Claim::query()
        ->with('item:id,reference,title')
        ->whereIn('status', ['pending', 'under_review'])
        ->latest()
        ->latest('id')
        ->take(5)
        ->get()
        ->map(fn (Claim $claim) => [
            'id' => $claim->id,
            'claim_ref' => $claim->claim_ref,
            'item_title' => $claim->item?->title ?? 'Item unavailable',
            'item_ref' => $claim->item?->reference ?? '—',
            'status' => $claim->status,
            'submitted_at' => $claim->created_at?->format('M d, Y'),
        ]);

    $categoryBreakdown = Category::query()
        ->withCount('items')
        ->orderBy('name')
        ->get()
        ->map(fn (Category $category) => [
            'name' => $category->name,
            'count' => $category->items_count,
            'percent' => $totalItems > 0
                ? (int) round($category->items_count / $totalItems * 100)
                : 0,
        ]);

    return view('admin.dashboard', [
        'stats' => [
            'pending_claims' => Claim::query()->where('status', 'pending')->count(),
            'found_reports' => Item::query()->where('type', 'found')->count(),
            'lost_reports' => Item::query()->where('type', 'lost')->count(),
            'registered_users' => User::query()->count(),
        ],
        'recentItems' => $recentItems,
        'recentClaims' => $recentClaims,
        'categoryBreakdown' => $categoryBreakdown,
    ]);
})->middleware(['auth', 'can:accessAdmin', 'email.verified.when.required'])->name('admin.dashboard');

Route::get('/admin/claims', [ClaimController::class, 'index'])
    ->middleware(['auth', 'can:viewClaims', 'can:reviewClaims', 'email.verified.when.required'])
    ->name('admin.claims.index');

Route::get('/admin/claims/{claim}', [ClaimController::class, 'show'])
    ->middleware(['auth', 'can:viewClaim', 'can:reviewClaims', 'email.verified.when.required'])
    ->name('admin.claims.show');

Route::get('/admin/items', [ItemModerationController::class, 'index'])
    ->middleware(['auth', 'can:accessAdmin', 'email.verified.when.required'])
    ->name('admin.items.index');

Route::patch('/admin/items/{item}/status', [ItemModerationController::class, 'updateStatus'])
    ->middleware(['auth', 'can:accessAdmin', 'email.verified.when.required'])
    ->name('admin.items.status.update');

Route::post('/admin/items/{item}/receipt', [ItemModerationController::class, 'confirmReceipt'])
    ->middleware(['auth', 'can:accessAdmin', 'email.verified.when.required'])
    ->name('admin.items.receipt.confirm');

Route::middleware(['auth', 'can:accessAdmin', 'email.verified.when.required'])
    ->prefix('admin/categories')
    ->name('admin.categories.')
    ->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

Route::get('/admin/users', function (Request $request) {
    $filters = $request->validate([
        'q' => ['nullable', 'string', 'max:255'],
        'role' => [
            'nullable',
            'string',
            Rule::in([
                'Student',
                'Staff',
                'Admin',
                User::ROLE_STUDENT,
                User::ROLE_STAFF,
                User::ROLE_ADMIN,
            ]),
        ],
    ]);

    $usersQuery = User::query()
        ->select([
            'id',
            'name',
            'email',
            'campus_id',
            'department',
            'phone',
            'role',
            'email_verified_at',
        ])
        ->withCount('claims')
        ->selectSub(
            Item::query()
                ->selectRaw('COUNT(*)')
                ->whereColumn('items.user_id', 'users.id'),
            'reports_count'
        );

    if (! empty($filters['role'])) {
        $usersQuery->where('role', strtolower($filters['role']));
    }

    if (! empty($filters['q'])) {
        $search = strtolower($filters['q']);
        $usersQuery->where(function ($query) use ($search) {
            $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"])
                ->orWhereRaw('LOWER(campus_id) LIKE ?', ["%{$search}%"]);
        });
    }

    $users = $usersQuery->orderBy('name')->get();

    return view('admin.users.index', [
        'users' => $users,
    ]);
})->middleware(['auth', 'can:accessUserManagement', 'email.verified.when.required'])->name('admin.users.index');

if (app()->environment('local')) {
    Route::get('/admin/local-email-links', LocalEmailLinksController::class)
        ->middleware(['auth', 'can:accessUserManagement'])
        ->name('admin.local-email-links');
}
