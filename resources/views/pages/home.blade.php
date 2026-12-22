@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <section class="border-b border-smiu-maroon-900 bg-smiu-maroon-800 text-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="space-y-6 lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-medium text-smiu-maroon-100">
                        <span class="h-1.5 w-1.5 rounded-full bg-heritage-green-400"></span>
                        SMIU campus recovery & claim verification
                    </span>

                    <h1 class="text-3xl font-bold tracking-tight text-white sm:text-5xl sm:leading-[1.12]">
                        Lost something on campus? Recover it with verified proof.
                    </h1>

                    <p class="max-w-2xl text-base leading-relaxed text-smiu-maroon-100/85">
                        Search recently reported lost and found belongings across lecture halls, libraries, cafeterias, and hostels—or submit an ownership claim verified by Campus Security.
                    </p>

                    <!-- Quick Search Form -->
                    <form action="{{ route('items.index') }}" method="GET" class="rounded-xl border border-white/15 bg-white p-2 shadow-lg shadow-smiu-maroon-950/15">
                        <div class="grid gap-2 sm:grid-cols-12">
                            <div class="sm:col-span-6">
                                <label for="hero-search" class="sr-only">Search items</label>
                                <input id="hero-search"
                                       type="text"
                                       name="q"
                                       placeholder="Search e.g. MacBook, Student ID, Water Bottle..."
                                       class="w-full rounded-lg border-0 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-smiu-maroon-400 focus:outline-none">
                            </div>
                            <div class="sm:col-span-3">
                                <label for="hero-type" class="sr-only">Report type</label>
                                <select id="hero-type" name="type" class="w-full rounded-lg border-0 bg-white px-3.5 py-3 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-smiu-maroon-400 focus:outline-none">
                                    <option value="">All Reports</option>
                                    <option value="found">Found Items</option>
                                    <option value="lost">Lost Reports</option>
                                </select>
                            </div>
                            <div class="sm:col-span-3">
                                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-smiu-maroon-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-smiu-maroon-800">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                    </svg>
                                    Search
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('items.create', ['type' => 'lost']) }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-3 text-sm font-semibold text-smiu-maroon-800 transition hover:bg-smiu-maroon-50">
                            Report Lost Item
                        </a>
                        <a href="{{ route('items.create', ['type' => 'found']) }}" class="inline-flex items-center gap-2 rounded-lg bg-heritage-green-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-heritage-green-700">
                            Report Found Item
                        </a>
                        <a href="{{ route('student.my-claims') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-white/25 bg-white/5 px-4 py-3 text-sm font-semibold text-white transition hover:bg-white/15">
                            Track Claim Status &rarr;
                        </a>
                    </div>
                </div>

                <!-- Summary Metrics Card -->
                <div class="space-y-5 lg:col-span-5">
                    <img src="{{ asset('images/smiu/smiu.building.jfif') }}"
                         alt="SMIU university building"
                         class="h-40 w-full rounded-xl border border-white/15 object-cover shadow-lg shadow-smiu-maroon-950/15 sm:h-44 lg:h-48">

                    <div class="rounded-xl border border-white/15 bg-white/10 p-6">
                        <div class="flex items-center justify-between border-b border-white/15 pb-4">
                            <div>
                                <p class="text-xs font-medium text-smiu-maroon-200">Live Campus Snapshot</p>
                                <p class="text-lg font-bold text-white">Recovery & Desk Metrics</p>
                            </div>
                            <span class="rounded-full bg-heritage-green-400/20 px-2.5 py-1 text-xs font-semibold text-heritage-green-200">
                                Live Data
                            </span>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-4">
                            <div class="rounded-lg bg-white/10 p-4">
                                <p class="text-xs text-smiu-maroon-200">Found Reports</p>
                                <p class="mt-1 text-2xl font-bold tabular-nums">{{ $stats['found_count'] ?? 0 }}</p>
                                <p class="mt-1 text-[11px] text-heritage-green-300">Reports marked found</p>
                            </div>
                            <div class="rounded-lg bg-white/10 p-4">
                                <p class="text-xs text-smiu-maroon-200">Lost Reports</p>
                                <p class="mt-1 text-2xl font-bold tabular-nums">{{ $stats['lost_count'] ?? 0 }}</p>
                                <p class="mt-1 text-[11px] text-rose-200">Reports marked lost</p>
                            </div>
                            <div class="rounded-lg bg-white/10 p-4">
                                <p class="text-xs text-smiu-maroon-200">Returned Reports</p>
                                <p class="mt-1 text-2xl font-bold tabular-nums">{{ $stats['returned_count'] ?? 0 }}</p>
                                <p class="mt-1 text-[11px] text-smiu-maroon-200">Verified handovers</p>
                            </div>
                            <div class="rounded-lg bg-white/10 p-4">
                                <p class="text-xs text-smiu-maroon-200">Categories</p>
                                <p class="mt-1 text-2xl font-bold tabular-nums">{{ $stats['category_count'] }}</p>
                                <p class="mt-1 text-[11px] text-smiu-maroon-200">Available to browse</p>
                            </div>
                        </div>

                        <div class="mt-5 rounded-xl border border-white/10 bg-smiu-maroon-950/40 px-4 py-3 text-xs text-smiu-maroon-100/85">
                            <strong class="text-white">Security Policy:</strong> Hidden item details are masked publicly. Claimants answer verification prompts reviewed by staff.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Shortcuts -->
    <section class="mx-auto max-w-7xl px-4 pt-12 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Browse by Category</h2>
                <p class="mt-1 text-sm text-slate-600">Jump straight to the category that matches your lost or found item.</p>
            </div>
            <a href="{{ route('items.index') }}" class="text-sm font-semibold text-smiu-maroon-700 hover:text-smiu-maroon-800">
                View all items &rarr;
            </a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            @forelse ($categories as $category)
                <a href="{{ route('items.index', ['category' => $category['slug']]) }}"
                   class="card group flex flex-col justify-between p-4 transition hover:-translate-y-0.5 hover:border-smiu-maroon-300 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-smiu-maroon-50 text-smiu-maroon-700 transition group-hover:bg-smiu-maroon-700 group-hover:text-white" aria-hidden="true">
                            @switch($category['slug'])
                                @case('electronics')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 5.25h15v10.5h-15zM8.25 19.5h7.5m-3.75-3.75v3.75" /></svg>
                                    @break
                                @case('id-cards')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5v10.5H3.75zM7.5 10.5h3m-3 3h2.25m4.5-2.25h2.25m-2.25 2.25h2.25" /></svg>
                                    @break
                                @case('bags')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 8.25h10.5l1.5 12h-13.5l1.5-12zm3 0V6a2.25 2.25 0 014.5 0v2.25m-4.5 3.75v2.25m4.5-2.25v2.25" /></svg>
                                    @break
                                @case('keys')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 8.25a4.5 4.5 0 11-8.8 1.43 4.5 4.5 0 018.8-1.43zM14.4 11.6l5.1 5.15m-2.1-2.15l-1.8 1.8m-1.2-.6l1.8 1.8" /></svg>
                                    @break
                                @case('books')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 4.5h10.5a2.25 2.25 0 012.25 2.25v13.5H7.5a2.25 2.25 0 01-2.25-2.25V4.5zm0 13.5A2.25 2.25 0 017.5 15.75H18M9 8.25h5.25" /></svg>
                                    @break
                                @default
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3.75h6m-5.25 0v4.5l-3.75 8.25a2.25 2.25 0 002.05 3.2h7.9a2.25 2.25 0 002.05-3.2L14.25 8.25v-4.5M8.25 15h7.5" /></svg>
                            @endswitch
                        </span>
                        <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600 tabular-nums">
                            {{ $category['count'] }}
                        </span>
                    </div>
                    <p class="mt-4 text-sm font-semibold text-slate-900 group-hover:text-smiu-maroon-700">{{ $category['name'] }}</p>
                </a>
            @empty
                <p class="col-span-full rounded-xl border border-slate-200 bg-white px-4 py-6 text-center text-sm text-slate-500">
                    No categories are available right now.
                </p>
            @endforelse
        </div>
    </section>

    <!-- Recent Items Grid -->
    <section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">Recently Reported Items</h2>
                <p class="mt-1 text-sm text-slate-600">Latest lost & found reports logged by students, faculty, and campus security.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('items.index', ['type' => 'found']) }}" class="btn-secondary py-2 text-xs">Found Only</a>
                <a href="{{ route('items.index', ['type' => 'lost']) }}" class="btn-secondary py-2 text-xs">Lost Only</a>
            </div>
        </div>

        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($recentItems as $item)
                <x-item-card :item="$item" />
            @empty
                <p class="col-span-full rounded-xl border border-slate-200 bg-white px-4 py-8 text-center text-sm text-slate-500">
                    No lost or found reports have been submitted yet.
                </p>
            @endforelse
        </div>
    </section>

    <!-- How Claim Verification Works -->
    <section class="mx-auto max-w-7xl px-4 pt-16 sm:px-6 lg:px-8">
        <div class="rounded-xl border border-campus-border bg-white p-6 sm:p-10">
            <div class="max-w-2xl">
                <span class="text-xs font-bold tracking-wider text-smiu-maroon-700 uppercase">Trust & Ownership Protection</span>
                <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">How Claim Verification Works</h2>
                <p class="mt-2 text-sm text-slate-600">Every found-item claim passes through a structured verification flow before pickup is authorized.</p>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                <div class="rounded-lg border border-campus-border bg-slate-50 p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-smiu-maroon-700 text-sm font-bold text-white">01</span>
                    <h3 class="mt-4 text-base font-semibold text-slate-900">Locate Your Item</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                        Filter listings by category, building, or date. Sensitive identifiers remain hidden on public cards.
                    </p>
                </div>

                <div class="rounded-lg border border-campus-border bg-slate-50 p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-smiu-maroon-700 text-sm font-bold text-white">02</span>
                    <h3 class="mt-4 text-base font-semibold text-slate-900">Submit Ownership Proof</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                        Answer the verification prompt, describe unique marks or contents, and optionally attach a receipt or photo.
                    </p>
                </div>

                <div class="rounded-lg border border-campus-border bg-slate-50 p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-heritage-green-600 text-sm font-bold text-white">03</span>
                    <h3 class="mt-4 text-base font-semibold text-slate-900">Admin Review & Pickup Pass</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600">
                        Once approved, collect your item at Student Union Room 104 using your Campus ID and pickup code.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
