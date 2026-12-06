@extends('layouts.app')

@section('title', $item['title'])

@section('content')
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <x-breadcrumbs :links="[
            ['label' => 'Browse Items', 'url' => route('items.index')],
            ['label' => $item['reference']],
        ]" />

        <div class="grid gap-8 lg:grid-cols-12">
            <!-- Left: Photo & Description -->
            <div class="space-y-6 lg:col-span-7">
                <div class="card overflow-hidden">
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                        <x-item-photo :item="$item" />

                        <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                            <x-status-badge :status="$item['type']" />
                            <x-status-badge :status="$item['status']" />
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                {{ $item['category'] }}
                            </span>
                            <button type="button"
                                    data-copy-text="{{ $item['reference'] }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 font-mono text-xs text-slate-600 transition hover:bg-slate-100">
                                <span>{{ $item['reference'] }}</span>
                                <span data-copy-label class="font-sans text-[11px] font-semibold text-smiu-maroon-700">Copy</span>
                            </button>
                        </div>

                        <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $item['title'] }}</h1>

                        <p class="mt-4 text-sm leading-relaxed text-slate-700 sm:text-base">
                            {{ $item['description'] }}
                        </p>

                        <!-- Metadata Grid -->
                        <dl class="mt-6 grid grid-cols-1 gap-4 rounded-xl border border-slate-100 bg-slate-50 p-5 sm:grid-cols-2">
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Campus Location</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $item['location'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Specific Spot</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $item['specific_spot'] ?? 'Main Desk / Corridor' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">{{ $item['type'] === 'found' ? 'Date Found' : 'Date Lost' }}</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $item['date'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium text-slate-500">Reported By</dt>
                                <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $item['reporter'] ?? 'Verified Campus Member' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Verification Security Notice -->
                <div class="rounded-xl border border-smiu-maroon-200 bg-smiu-maroon-50/70 p-5">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-smiu-maroon-700 text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="text-sm font-semibold text-smiu-maroon-950">Protected by Claim Verification</h2>
                            <p class="mt-1 text-xs leading-relaxed text-smiu-maroon-900/80">
                                Distinguishing traits (such as serial numbers, exact wallet contents, or lock-screen details) are intentionally masked from public view. Only the true owner who answers the verification check will be approved for pickup.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Action & Status Panel -->
            <div class="space-y-6 lg:col-span-5">
                <div class="card p-6">
                    <h2 class="text-base font-bold text-slate-900">
                        {{ $item['type'] === 'found' ? 'Is this your lost item?' : 'Have you found this item?' }}
                    </h2>
                    <p class="mt-1.5 text-sm text-slate-600">
                        @if ($item['type'] === 'found')
                            Submit an ownership verification claim. Campus Desk staff will compare your proof with the recorded item details.
                        @else
                            If you located this item on campus, log it as found or turn it in at Student Union Room 104 so the owner can verify and collect it.
                        @endif
                    </p>

                    <div class="mt-5 space-y-3">
                        @if ($item['status'] === 'returned')
                            <div class="rounded-xl border border-smiu-maroon-200 bg-smiu-maroon-50 p-4 text-sm text-smiu-maroon-900">
                                This item has already been verified and returned to its owner.
                            </div>
                        @elseif ($item['type'] === 'found')
                            <a href="{{ route('claims.create', $item['id']) }}" class="btn-primary w-full py-3">
                                Submit Ownership Claim
                            </a>
                            <button type="button"
                                    data-modal-open="quick-claim-guidelines-modal"
                                    class="btn-secondary w-full py-2.5 text-xs">
                                What proof do I need?
                            </button>
                        @else
                            <a href="{{ route('items.create', ['type' => 'found']) }}" class="btn-success w-full py-3">
                                Report This Item as Found
                            </a>
                            <button type="button"
                                    data-modal-open="found-handover-modal"
                                    class="btn-secondary w-full py-2.5 text-xs">
                                View Campus Drop-off Instructions
                            </button>
                        @endif
                    </div>

                    <div class="mt-6 border-t border-slate-100 pt-5">
                        <h3 class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Custody & Pickup Desk</h3>
                        <div class="mt-3 space-y-2 text-xs text-slate-600">
                            <p><strong class="text-slate-800">Desk Location:</strong> {{ $item['desk_location'] ?? 'Student Union, Room 104' }}</p>
                            <p><strong class="text-slate-800">Desk Hours:</strong> Mon–Sat, 8:00 AM – 6:00 PM</p>
                            <p><strong class="text-slate-800">Open Claims on Item:</strong> {{ $item['claims_count'] ?? 1 }}</p>
                        </div>
                    </div>
                </div>

                <!-- Status Timeline -->
                <div class="card p-6">
                    <h3 class="text-sm font-bold text-slate-900">Item Activity Timeline</h3>
                    <ol class="mt-4 space-y-4 border-l-2 border-slate-200 pl-4 text-xs">
                        <li class="relative">
                            <span class="absolute -left-[21px] top-0.5 h-2.5 w-2.5 rounded-full bg-smiu-maroon-600 ring-4 ring-white"></span>
                            <p class="font-semibold text-slate-900">Report Logged ({{ $item['reference'] }})</p>
                            <p class="mt-0.5 text-slate-500">{{ $item['date'] }} • {{ $item['location'] }}</p>
                        </li>
                        <li class="relative">
                            <span class="absolute -left-[21px] top-0.5 h-2.5 w-2.5 rounded-full bg-heritage-green-500 ring-4 ring-white"></span>
                            <p class="font-semibold text-slate-900">Listed on Campus Portal</p>
                            <p class="mt-0.5 text-slate-500">Verification gate enabled for claimant screening</p>
                        </li>
                        <li class="relative">
                            <span class="absolute -left-[21px] top-0.5 h-2.5 w-2.5 rounded-full bg-slate-300 ring-4 ring-white"></span>
                            <p class="font-semibold text-slate-700">Awaiting Verified Handover</p>
                            <p class="mt-0.5 text-slate-500">Requires Campus ID + approved claim pass</p>
                        </li>
                    </ol>
                </div>

                <!-- Related Items -->
                @if (!empty($relatedItems))
                    <div class="card p-6">
                        <h3 class="text-sm font-bold text-slate-900">Similar Recent Listings</h3>
                        <div class="mt-4 space-y-3">
                            @foreach ($relatedItems as $related)
                                <a href="{{ route('items.show', $related['id']) }}" class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 p-3 transition hover:border-smiu-maroon-200 hover:bg-smiu-maroon-50/40">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $related['title'] }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $related['location'] }} • {{ $related['date'] }}</p>
                                    </div>
                                    <x-status-badge :status="$related['type']" />
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <x-modal id="quick-claim-guidelines-modal" title="Ownership Verification Checklist" subtitle="What Campus Desk staff look for when reviewing claims">
        <ul class="space-y-3 text-sm text-slate-600">
            <li class="flex items-start gap-2.5">
                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-smiu-maroon-600"></span>
                <span><strong class="text-slate-900">Specific hidden details:</strong> Unique stickers, case color, engraving, keychain, or exact contents inside a bag.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-smiu-maroon-600"></span>
                <span><strong class="text-slate-900">Proof of purchase or photo:</strong> Invoice screenshot, serial number (partial/full), or a prior photo showing the item.</span>
            </li>
            <li class="flex items-start gap-2.5">
                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-smiu-maroon-600"></span>
                <span><strong class="text-slate-900">Valid Campus ID at pickup:</strong> You must present your physical university ID card at Student Union Room 104.</span>
            </li>
        </ul>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" data-modal-close class="btn-secondary text-xs">Close</button>
            <a href="{{ route('claims.create', $item['id']) }}" class="btn-primary text-xs">Proceed to Claim Form</a>
        </div>
    </x-modal>

    <x-modal id="found-handover-modal" title="Campus Drop-off Instructions" subtitle="Help keep found property safe until the owner is verified">
        <div class="space-y-3 text-sm text-slate-600">
            <p>Please bring found valuables (laptops, phones, wallets, ID cards, keys) directly to:</p>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs">
                <p class="font-semibold text-slate-900">Campus Lost & Found Central Desk</p>
                <p class="mt-1">Student Union Building, Ground Floor, Room 104</p>
                <p class="mt-1">Mon–Sat • 8:00 AM – 6:00 PM (After hours: Campus Security Gatehouse)</p>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <button type="button" data-modal-close class="btn-primary text-xs">Got It</button>
        </div>
    </x-modal>
@endpush
