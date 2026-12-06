<footer class="mt-16 border-t border-slate-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div class="space-y-3">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <img src="{{ asset('images/smiu/smiu.logo.png') }}" alt="SMIU University" class="h-12 w-12 shrink-0 object-contain">
                    <span class="text-base font-bold text-slate-900">CampusTrace</span>
                </a>
                <p class="text-xs leading-relaxed text-slate-600">
                    SMIU campus Lost & Found and Claim Verification Portal. Report missing belongings, log found items, and verify ownership securely.
                </p>
            </div>

            <div>
                <h3 class="text-xs font-semibold tracking-wider text-slate-900 uppercase">Explore</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li><a href="{{ route('items.index') }}" class="hover:text-smiu-maroon-700">All Lost & Found Items</a></li>
                    <li><a href="{{ route('items.index', ['type' => 'lost']) }}" class="hover:text-smiu-maroon-700">Lost Reports</a></li>
                    <li><a href="{{ route('items.index', ['type' => 'found']) }}" class="hover:text-smiu-maroon-700">Found Items</a></li>
                    <li><a href="{{ route('items.create') }}" class="hover:text-smiu-maroon-700">Report an Item</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold tracking-wider text-slate-900 uppercase">Portals</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li><a href="{{ route('student.dashboard') }}" class="hover:text-smiu-maroon-700">Student Dashboard</a></li>
                    <li><a href="{{ route('student.my-items') }}" class="hover:text-smiu-maroon-700">My Reported Items</a></li>
                    <li><a href="{{ route('student.my-claims') }}" class="hover:text-smiu-maroon-700">Track My Claims</a></li>
                    <li><a href="{{ route('admin.claims.index') }}" class="hover:text-smiu-maroon-700">Admin Verification Queue</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold tracking-wider text-slate-900 uppercase">Central Pickup Desk</h3>
                <ul class="mt-3 space-y-2 text-xs leading-relaxed text-slate-600">
                    <li><strong class="font-semibold text-slate-800">Location:</strong> Student Union Building, Ground Floor Room 104</li>
                    <li><strong class="font-semibold text-slate-800">Hours:</strong> Mon–Sat, 8:00 AM – 6:00 PM</li>
                    <li><strong class="font-semibold text-slate-800">Requirement:</strong> Valid Campus ID + Approved Claim Code</li>
                </ul>
            </div>
        </div>

        <div class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-slate-100 pt-6 text-xs text-slate-500 sm:flex-row">
            <p>&copy; {{ date('Y') }} CampusTrace — Campus Lost & Found & Claim Verification Portal.</p>
            <p>Sensitive verification details remain masked until reviewed by Campus Desk Staff.</p>
        </div>
    </div>
</footer>
