<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Services\ClaimStatusWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    private const ACTIVE_CLAIM_STATUSES = [
        ClaimStatusWorkflow::PENDING,
        ClaimStatusWorkflow::UNDER_REVIEW,
    ];

    private const LOCATIONS = [
        'Central Library',
        'Engineering Block A',
        'Student Union Cafeteria',
        'CS & IT Lab Wing',
        'Main Auditorium',
        'Sports Complex',
        'North Hostel Gate',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', Rule::in(['lost', 'found'])],
            'category' => ['nullable', 'exists:categories,slug'],
            'location' => ['nullable', Rule::in(self::LOCATIONS)],
            'status' => ['nullable', Rule::in(['open', 'claimed', 'returned'])],
            'sort' => ['nullable', Rule::in(['newest', 'oldest'])],
        ]);

        $query = Item::with('category')
            ->withCount([
                'claims as claims_count' => fn ($query) => $query->whereIn('status', self::ACTIVE_CLAIM_STATUSES),
            ]);

        if (! empty($filters['q'])) {
            $search = $filters['q'];

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('reference', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['category'])) {
            $query->whereHas('category', function ($q) use ($filters) {
                $q->where('slug', $filters['category']);
            });
        }

        if (! empty($filters['location'])) {
            $query->where('location', $filters['location']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sort = $filters['sort'] ?? 'newest';

        $query->orderBy(
            'reported_date',
            $sort === 'oldest' ? 'asc' : 'desc'
        );

        $paginator = $query->paginate(6)->withQueryString();

        $items = $paginator->getCollection()
            ->map(fn (Item $item) => $this->formatItem($item))
            ->all();

        return view('items.index', [
            'items' => $items,
            'categories' => $this->categories(),
            'locations' => self::LOCATIONS,
            'filters' => $filters,
            'pagination' => [
                'current' => $paginator->currentPage(),
                'total_pages' => $paginator->lastPage(),
                'total_items' => $paginator->total(),
            ],
        ]);
    }

    public function create(Request $request)
    {
        return view('items.create', [
            'categories' => $this->categories(),
            'locations' => self::LOCATIONS,
            'defaultType' => $request->query('type', 'lost'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['lost', 'found'])],
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,slug'],
            'reported_date' => ['required', 'date'],
            'location' => ['required', Rule::in(self::LOCATIONS)],
            'specific_spot' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'verification_question' => ['nullable', 'string', 'max:1000'],
            'verification_answer' => ['nullable', 'string', 'max:1000'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('items', 'public')
            : null;

        try {
            $item = DB::transaction(function () use ($request, $validated, $imagePath) {
                $categoryId = Category::where(
                    'slug',
                    $validated['category_id']
                )->value('id');

                $item = Item::create([
                    'user_id' => $request->user()->id,
                    'category_id' => $categoryId,
                    'reference' => 'TEMP-'.Str::uuid(),
                    'type' => $validated['type'],
                    'status' => 'open',
                    'title' => $validated['title'],
                    'reported_date' => $validated['reported_date'],
                    'location' => $validated['location'],
                    'specific_spot' => $validated['specific_spot'] ?? null,
                    'description' => $validated['description'],
                    'image_path' => $imagePath,
                    'verification_question' => $validated['verification_question'] ?? null,
                    'verification_answer' => $validated['verification_answer'] ?? null,
                ]);

                $item->update([
                    'reference' => 'ITM-'.now()->year.'-'
                        .str_pad($item->id, 4, '0', STR_PAD_LEFT),
                ]);

                return $item;
            });
        } catch (\Throwable $exception) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            throw $exception;
        }

        $successMessage = $item->type === 'found'
            ? 'Found item report submitted successfully. Please submit the physical item to the University Lost and Found Office as soon as possible. University staff will keep it safe until its rightful owner claims it.'
            : 'Item reported successfully.';

        return redirect()
            ->route('items.show', $item->id)
            ->with('success', $successMessage);
    }

    public function show(Item $item)
    {
        $item->load('category')
            ->loadCount([
                'claims as claims_count' => fn ($query) => $query->whereIn('status', self::ACTIVE_CLAIM_STATUSES),
            ]);

        $relatedItems = Item::with('category')
            ->withCount([
                'claims as claims_count' => fn ($query) => $query->whereIn('status', self::ACTIVE_CLAIM_STATUSES),
            ])
            ->where('id', '!=', $item->id)
            ->where('category_id', $item->category_id)
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn (Item $related) => $this->formatItem($related))
            ->all();

        return view('items.show', [
            'item' => $this->formatItem($item),
            'relatedItems' => $relatedItems,
        ]);
    }

    public function edit(Item $item)
    {
        abort_unless(auth()->id() === $item->user_id, 403);

        $item->load('category')
            ->loadCount([
                'claims as claims_count' => fn ($query) => $query->whereIn('status', self::ACTIVE_CLAIM_STATUSES),
            ]);

        return view('items.edit', [
            'item' => $this->formatItem($item),
            'categories' => $this->categories(),
            'locations' => self::LOCATIONS,
        ]);
    }

    public function update(Request $request, Item $item)
    {
        abort_unless(auth()->id() === $item->user_id, 403);

        $validated = $request->validate([
            'type' => ['required', Rule::in(['lost', 'found'])],
            'status' => ['required', Rule::in(['open', 'claimed', 'returned'])],
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,slug'],
            'location' => ['required', Rule::in(self::LOCATIONS)],
            'description' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $data = [
            'type' => $validated['type'],
            'status' => $validated['status'],
            'title' => $validated['title'],
            'category_id' => Category::where(
                'slug',
                $validated['category_id']
            )->value('id'),
            'location' => $validated['location'],
            'description' => $validated['description'],
        ];

        $oldImagePath = $item->image_path;
        $newImagePath = null;

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('items', 'public');

            if (! $newImagePath) {
                throw new \RuntimeException('Unable to store the uploaded image.');
            }

            $data['image_path'] = $newImagePath;
        }

        try {
            DB::transaction(function () use ($item, $data): void {
                $lockedItem = Item::query()
                    ->lockForUpdate()
                    ->findOrFail($item->getKey());

                abort_unless(auth()->id() === $lockedItem->user_id, 403);

                if ($data['status'] === 'returned'
                    && $lockedItem->type === 'found'
                    && $lockedItem->claims()
                        ->where('status', ClaimStatusWorkflow::APPROVED)
                        ->exists()) {
                    abort(403, 'Approved claim items must be returned through the staff handover process.');
                }

                $lockedItem->update($data);
            });
        } catch (\Throwable $exception) {
            if ($newImagePath) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        if ($newImagePath && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('items.show', $item->id)
            ->with('success', 'Item updated successfully.');
    }

    public function destroy(Item $item)
    {
        $imagePath = DB::transaction(function () use ($item): ?string {
            $lockedItem = Item::query()
                ->lockForUpdate()
                ->findOrFail($item->getKey());

            abort_unless(auth()->id() === $lockedItem->user_id, 403);
            abort_if(
                $lockedItem->claims()->exists(),
                409,
                'An item with submitted claims cannot be deleted.'
            );

            $imagePath = $lockedItem->image_path;
            $lockedItem->delete();

            return $imagePath;
        });

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('items.index')
            ->with('success', 'Item deleted successfully.');
    }

    private function categories(): array
    {
        return Category::orderBy('name')
            ->get(['name', 'slug'])
            ->toArray();
    }

    private function formatItem(Item $item): array
    {
        return [
            'id' => $item->id,
            'reference' => $item->reference,
            'type' => $item->type,
            'status' => $item->status,
            'title' => $item->title,
            'category' => $item->category?->name ?? 'Uncategorized',
            'category_slug' => $item->category?->slug,
            'location' => $item->location,
            'specific_spot' => $item->specific_spot,
            'date' => $item->reported_date?->format('M d, Y'),
            'description' => $item->description,
            'image' => $item->image_path
                ? Storage::disk('public')->url($item->image_path)
                : null,
            'verification_required' => filled($item->verification_question),
            'claims_count' => $item->getAttribute('claims_count')
                ?? $item->claims()->whereIn('status', self::ACTIVE_CLAIM_STATUSES)->count(),
            'desk_location' => 'Student Union, Room 104',
        ];
    }
}
