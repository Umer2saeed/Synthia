<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\CategoryImageService;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct(private CategoryImageService $images) {}

    public function index()
    {
        $categories = Category::withCount('posts')->latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->authorizeManage();

        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $validated = $request->validated();
        unset($validated['image']);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $this->images->store($request->file('image'));
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        return redirect()->route('admin.categories.index');
    }

    public function edit(Category $category)
    {
        $this->authorizeManage();

        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $validated = $request->validated();
        unset($validated['image'], $validated['remove_image']);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        if ($request->hasFile('image')) {
            // New upload replaces the old file. The old one is deleted only after the new one is saved.
            $newPath = $this->images->store($request->file('image'));
            $this->images->delete($category->image);
            $validated['image'] = $newPath;
        } elseif ($request->boolean('remove_image')) {
            $this->images->delete($category->image);
            $validated['image'] = null;
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        $this->authorizeManage();

        $this->images->delete($category->image);
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    // Admin and editor have 'manage categories'. Author does not.
    private function authorizeManage(): void
    {
        if (! auth()->user()->can('manage categories')) {
            abort(403, 'You do not have permission to manage categories.');
        }
    }
}
