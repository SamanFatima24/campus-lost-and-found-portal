<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->withCount([
                'items as active_listings_count' => fn (Builder $query) => $query->where('status', 'open'),
            ])
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->categoryRules());
        $name = trim($validated['name']);

        Category::create([
            'name' => $name,
            'slug' => $this->uniqueSlug($name),
            'short' => Str::upper(trim($validated['short'])),
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate($this->categoryRules($category));
        $name = trim($validated['name']);

        $category->fill([
            'name' => $name,
            'slug' => $this->uniqueSlug($name, $category),
            'short' => Str::upper(trim($validated['short'])),
        ])->save();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($category): bool {
            $category = Category::query()
                ->lockForUpdate()
                ->findOrFail($category->getKey());

            if ($category->items()->exists()) {
                return false;
            }

            return (bool) $category->delete();
        });

        if (! $deleted) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'This category is used by existing reports and cannot be deleted.');
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    private function categoryRules(?Category $category = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail) use ($category): void {
                    if (! is_string($value)) {
                        return;
                    }

                    $query = Category::query()
                        ->whereRaw('LOWER(name) = ?', [Str::lower(trim($value))]);

                    if ($category !== null) {
                        $query->whereKeyNot($category->getKey());
                    }

                    if ($query->exists()) {
                        $fail('A category with this name already exists.');
                    }
                },
            ],
            'short' => ['required', 'string', 'max:3'],
        ];
    }

    private function uniqueSlug(string $name, ?Category $category = null): string
    {
        $base = Str::slug($name) ?: 'category';
        $slug = $base;
        $suffix = 2;

        while (true) {
            $query = Category::query()->where('slug', $slug);

            if ($category !== null) {
                $query->whereKeyNot($category->getKey());
            }

            if (! $query->exists()) {
                return $slug;
            }

            $slug = $base.'-'.$suffix++;
        }
    }
}
