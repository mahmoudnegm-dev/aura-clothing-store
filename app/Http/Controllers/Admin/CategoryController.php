<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ImageService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('sort_order')->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new Category(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Category::makeSlug($data['name_en'] ?: $data['name_ar']);

        if ($request->hasFile('image')) {
            $data['image'] = ImageService::store($request->file('image'), 'categories', 1200);
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('status', __('admin.saved'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validated($request);
        if ($data['name_en'] !== $category->name_en || $data['name_ar'] !== $category->name_ar) {
            $data['slug'] = Category::makeSlug($data['name_en'] ?: $data['name_ar'], $category->id);
        }

        if ($request->hasFile('image')) {
            ImageService::delete($category->image);
            $data['image'] = ImageService::store($request->file('image'), 'categories', 1200);
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('status', __('admin.saved'));
    }

    public function destroy(Category $category)
    {
        ImageService::delete($category->image);
        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', __('admin.deleted'));
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:80'],
            'name_en' => ['required', 'string', 'max:80'],
            'description_ar' => ['nullable', 'string', 'max:600'],
            'description_en' => ['nullable', 'string', 'max:600'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        unset($data['image']);

        return $data;
    }
}
