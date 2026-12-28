<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Services\ClaimStatusWorkflow;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ItemModerationController extends Controller
{
    private const STATUSES = ['open', 'claimed', 'returned'];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', Rule::in(['lost', 'found'])],
            'category' => ['nullable', 'exists:categories,slug'],
            'status' => ['nullable', Rule::in(self::STATUSES)],
        ]);

        $query = Item::query()
            ->select([
                'id',
                'user_id',
                'category_id',
                'reference',
                'type',
                'status',
                'title',
                'description',
                'location',
                'reported_date',
                'image_path',
            ])
            ->with([
                'category:id,name,slug',
                'user:id,name',
            ]);

        if (! empty($filters['q'])) {
            $search = $filters['q'];
            $query->where(function (Builder $query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('reference', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $userQuery) => $userQuery->where('name', 'like', "%{$search}%"));
            });
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['category'])) {
            $query->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('slug', $filters['category']));
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $items = $query
            ->orderByDesc('reported_date')
            ->orderByDesc('id')
            ->get()
            ->map(static function (Item $item): array {
                $imageUrl = $item->image_path && Storage::disk('public')->exists($item->image_path)
                    ? Storage::disk('public')->url($item->image_path)
                    : null;

                return [
                    'id' => $item->id,
                    'reference' => $item->reference,
                    'type' => $item->type,
                    'status' => $item->status,
                    'title' => $item->title,
                    'description' => Str::limit($item->description, 110),
                    'category' => $item->category?->name ?? 'Uncategorized',
                    'location' => $item->location,
                    'date' => $item->reported_date?->format('M d, Y') ?? '—',
                    'reporter' => $item->user?->name ?? 'Unknown account',
                    'image' => $imageUrl,
                ];
            });

        $categories = Category::query()
            ->orderBy('name')
            ->get(['name', 'slug']);

        return view('admin.items.index', [
            'items' => $items,
            'categories' => $categories,
        ]);
    }

    public function updateStatus(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        DB::transaction(function () use ($item, $validated): void {
            $lockedItem = Item::query()
                ->lockForUpdate()
                ->findOrFail($item->getKey());

            if ($validated['status'] === 'returned'
                && $lockedItem->type === 'found'
                && $lockedItem->claims()
                    ->where('status', ClaimStatusWorkflow::APPROVED)
                    ->exists()) {
                throw ValidationException::withMessages([
                    'status' => 'Complete the approved claim using the physical handover action.',
                ]);
            }

            $lockedItem->update(['status' => $validated['status']]);
        });

        return back()->with('success', 'Item status updated successfully.');
    }
}
