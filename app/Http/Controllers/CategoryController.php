<?php

namespace App\Http\Controllers;

use App\Enums\CategoryType;
use App\Http\Requests\Categories\StoreCategoryRequest;
use App\Http\Requests\Categories\UpdateCategoryRequest;
use App\Models\Category;
use App\Support\RapCashCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display system default and user custom categories.
     */
    public function index(): View
    {
        $user = request()->user();

        Gate::authorize('viewAny', Category::class);

        $categories = Category::availableFor($user)
            ->withCount('transactions')
            ->orderBy('is_default')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        return view('categories.index', [
            'user' => $user,
            'categories' => $categories,
            'customCategories' => $categories->where('is_default', false)->values(),
            'defaultCategories' => $categories->where('is_default', true)->values(),
            'categoryTypes' => CategoryType::cases(),
            'categoryIcons' => RapCashCatalog::CATEGORY_ICONS,
            'colorPalette' => RapCashCatalog::COLOR_PALETTE,
        ]);
    }

    /**
     * Store a newly created custom category.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Gate::authorize('create', Category::class);

        $request->user()->categories()->create([
            ...$request->validated(),
            'is_default' => false,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    /**
     * Update the specified custom category.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);

        $category->update($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified custom category.
     */
    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
