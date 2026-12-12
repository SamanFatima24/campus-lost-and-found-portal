<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend-Only Preview Routes & Sample Data
|--------------------------------------------------------------------------
| Temporary preview routes for demonstrating all Blade views without
| modifying controllers, models, migrations, or the database.
| To integrate real backend controllers later, remove the require line in
| routes/web.php and delete this file.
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

Route::get('/', function () use ($sampleCategories, $sampleItems) {
    return view('pages.home', [
        'categories' => $sampleCategories,
        'recentItems' => $sampleItems,
        'stats' => [
            'found_count' => 34,
            'lost_count' => 21,
            'returned_count' => 148,
        ],
    ]);
})->name('home');

Route::get('/items', function (Request $request) use ($sampleCategories, $sampleLocations, $sampleItems) {
    $filters = $request->only(['q', 'type', 'category', 'location', 'status', 'sort']);

    $filtered = collect($sampleItems)->filter(function ($item) use ($filters) {
        if (! empty($filters['q'])) {
            $q = strtolower($filters['q']);
            $haystack = strtolower($item['title'].' '.$item['description'].' '.$item['reference'].' '.$item['location']);
            if (! str_contains($haystack, $q)) {
                return false;
            }
        }
        if (! empty($filters['type']) && $item['type'] !== $filters['type']) {
            return false;
        }
        if (! empty($filters['category']) && $item['category_slug'] !== $filters['category']) {
            return false;
        }
        if (! empty($filters['location']) && $item['location'] !== $filters['location']) {
            return false;
        }
        if (! empty($filters['status']) && $item['status'] !== $filters['status']) {
            return false;
        }
        return true;
    })->values();

    if (($filters['sort'] ?? 'newest') === 'oldest') {
        $filtered = $filtered->reverse()->values();
    }

    $perPage = 6;
    $totalItems = $filtered->count();
    $totalPages = max(1, (int) ceil($totalItems / $perPage));
    $currentPage = min($totalPages, max(1, (int) $request->query('page', 1)));
    $paged = $filtered->forPage($currentPage, $perPage)->values()->all();

    return view('items.index', [
        'items' => $paged,
        'categories' => $sampleCategories,
        'locations' => $sampleLocations,
        'filters' => $filters,
        'pagination' => [
            'current' => $currentPage,
            'total_pages' => $totalPages,
            'total_items' => $totalItems,
        ],
    ]);
})->name('items.index');

Route::get('/items/create', function (Request $request) use ($sampleCategories, $sampleLocations) {
    return view('items.create', [
        'categories' => $sampleCategories,
        'locations' => $sampleLocations,
        'defaultType' => in_array($request->query('type'), ['lost', 'found'], true) ? $request->query('type') : 'lost',
    ]);
})->name('items.create');

Route::get('/items/{id}', function ($id) use ($sampleItems) {
    $item = collect($sampleItems)->firstWhere('id', (int) $id) ?? $sampleItems[0];
    $related = collect($sampleItems)->where('id', '!=', $item['id'])->take(3)->values()->all();

    return view('items.show', [
        'item' => $item,
        'relatedItems' => $related,
    ]);
})->name('items.show');

Route::get('/items/{id}/edit', function ($id) use ($sampleItems, $sampleCategories, $sampleLocations) {
    $item = collect($sampleItems)->firstWhere('id', (int) $id) ?? $sampleItems[0];

    return view('items.edit', [
        'item' => $item,
        'categories' => $sampleCategories,
        'locations' => $sampleLocations,
    ]);
})->name('items.edit');

Route::get('/items/{id}/claim', function ($id) use ($sampleItems) {
    $item = collect($sampleItems)->firstWhere('id', (int) $id) ?? $sampleItems[0];

    return view('claims.create', [
        'item' => $item,
    ]);
})->name('claims.create');

// Authentication Views
Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
Route::get('/reset-password/{token}', fn ($token) => view('auth.reset-password', ['token' => $token]))->name('password.reset');

// Student Portal Views
Route::get('/dashboard', function () use ($sampleItems, $sampleClaims) {
    $student = auth()->user()->only(['name', 'campus_id', 'department', 'email', 'phone']);

    return view('student.dashboard', [
        'student' => $student,
        'stats' => [
            'my_lost' => 2,
            'my_found' => 1,
            'active_claims' => 2,
            'returned' => 1,
        ],
        'approvedPickup' => [
            'item_title' => $sampleClaims[0]['item_title'],
            'claim_ref' => $sampleClaims[0]['claim_ref'],
            'pickup_code' => $sampleClaims[0]['pickup_code'],
            'desk' => 'Student Union Room 104',
        ],
        'myItems' => array_slice($sampleItems, 0, 3),
        'myClaims' => array_slice($sampleClaims, 0, 2),
    ]);
})->middleware('auth')->name('student.dashboard');

Route::get('/my-items', function () use ($sampleItems) {
    return view('student.my-items', [
        'myItems' => array_slice($sampleItems, 0, 4),
    ]);
})->middleware('auth')->name('student.my-items');

Route::get('/my-claims', function () use ($sampleClaims) {
    return view('student.my-claims', [
        'myClaims' => $sampleClaims,
    ]);
})->middleware('auth')->name('student.my-claims');

Route::get('/profile', function () {
    return view('student.profile', [
        'student' => auth()->user()->only(['name', 'campus_id', 'department', 'email', 'phone']),
    ]);
})->middleware('auth')->name('student.profile');

// Admin & Verification Portal Views
Route::get('/admin', function () use ($sampleClaims, $sampleCategories) {
    return view('admin.dashboard', [
        'stats' => [
            'pending_claims' => 6,
            'open_found' => 34,
            'open_lost' => 21,
            'returned_month' => 42,
        ],
        'recentClaims' => $sampleClaims,
        'categoryBreakdown' => array_map(fn ($cat) => [
            'name' => $cat['name'],
            'count' => $cat['count'],
            'percent' => min(100, $cat['count'] * 6),
        ], $sampleCategories),
    ]);
})->name('admin.dashboard');

Route::get('/admin/claims', function (Request $request) use ($sampleClaims) {
    $statusFilter = $request->only(['q', 'status']);

    $claims = collect($sampleClaims)->filter(function ($claim) use ($statusFilter) {
        if (! empty($statusFilter['status']) && $claim['status'] !== $statusFilter['status']) {
            return false;
        }
        if (! empty($statusFilter['q'])) {
            $q = strtolower($statusFilter['q']);
            $haystack = strtolower($claim['claim_ref'].' '.$claim['item_title'].' '.$claim['claimant_name'].' '.$claim['claimant_id']);
            if (! str_contains($haystack, $q)) {
                return false;
            }
        }
        return true;
    })->values()->all();

    return view('admin.claims.index', [
        'claims' => $claims,
        'statusFilter' => $statusFilter,
    ]);
})->name('admin.claims.index');

Route::get('/admin/claims/{id}', function ($id) use ($sampleClaims) {
    $claim = collect($sampleClaims)->firstWhere('id', (int) $id) ?? $sampleClaims[1];

    return view('admin.claims.show', [
        'claim' => $claim,
    ]);
})->name('admin.claims.show');

Route::get('/admin/items', function (Request $request) use ($sampleItems, $sampleCategories) {
    $items = collect($sampleItems)->filter(function ($item) use ($request) {
        if ($request->filled('type') && $item['type'] !== $request->query('type')) {
            return false;
        }
        if ($request->filled('category') && $item['category_slug'] !== $request->query('category')) {
            return false;
        }
        if ($request->filled('status') && $item['status'] !== $request->query('status')) {
            return false;
        }
        if ($request->filled('q')) {
            $q = strtolower($request->query('q'));
            if (! str_contains(strtolower($item['title'].' '.$item['reference']), $q)) {
                return false;
            }
        }
        return true;
    })->values()->all();

    return view('admin.items.index', [
        'items' => $items,
        'categories' => $sampleCategories,
    ]);
})->name('admin.items.index');

Route::get('/admin/categories', function () use ($sampleCategories) {
    return view('admin.categories.index', [
        'categories' => $sampleCategories,
    ]);
})->name('admin.categories.index');

Route::get('/admin/users', function (Request $request) {
    $allUsers = [
        ['name' => 'Saman Fatima', 'email' => 'saman.fatima@campus.edu', 'campus_id' => 'CS-2026-0419', 'role' => 'Student', 'reports' => 3, 'claims' => 2],
        ['name' => 'Areeba Tariq', 'email' => 'areeba.tariq@campus.edu', 'campus_id' => 'CS-2025-0211', 'role' => 'Student', 'reports' => 1, 'claims' => 1],
        ['name' => 'Bilal Ahmed', 'email' => 'bilal.lab@campus.edu', 'campus_id' => 'STF-2021-0044', 'role' => 'Staff', 'reports' => 9, 'claims' => 0],
        ['name' => 'Campus Security Desk', 'email' => 'lostfound@campus.edu', 'campus_id' => 'ADM-0001', 'role' => 'Admin', 'reports' => 18, 'claims' => 0],
    ];

    $users = collect($allUsers)->filter(function ($user) use ($request) {
        if ($request->filled('role') && strtolower($user['role']) !== strtolower($request->query('role'))) {
            return false;
        }
        if ($request->filled('q')) {
            $q = strtolower($request->query('q'));
            if (! str_contains(strtolower($user['name'].' '.$user['email'].' '.$user['campus_id']), $q)) {
                return false;
            }
        }
        return true;
    })->values()->all();

    return view('admin.users.index', [
        'users' => $users,
    ]);
})->name('admin.users.index');
