<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories.
     */
    public function index(Request $request)
    {
        $query = Category::with(['parent', 'products']);

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            if ($request->status == 'active') {
                $query->where('is_active', true);
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Filter by parent category
        if ($request->has('parent') && $request->parent != 'all') {
            if ($request->parent == 'main') {
                $query->whereNull('parent_id');
            } elseif ($request->parent == 'sub') {
                $query->whereNotNull('parent_id');
            }
        }

        $categories = $query->orderBy('parent_id')
            ->orderBy('name')
            ->paginate(5);

        // Get parent categories for filter dropdown
        $parentCategories = Category::whereNull('parent_id')->get();

        return view('admin.categories.index', compact('categories', 'parentCategories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')->active()->get();
        return view('admin.categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'is_active' => 'boolean',
        ]);

        // Generate slug
        $validated['slug'] = $this->generateUniqueSlug($request->name);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . Str::slug($request->name) . '.' . $request->image->extension();
            $imagePath = $request->file('image')->storeAs('categories', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category berhasil dibuat!');
    }

    /**
     * Display the specified category.
     */
    public function show(Category $category)
    {
        $category->load(['parent', 'children', 'products' => function($query) {
            $query->with('category')->latest()->take(10);
        }]);

        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->active()
            ->get();

        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'is_active' => 'boolean',
        ]);

        // Generate new slug if name changed
        if ($category->name !== $request->name) {
            $validated['slug'] = $this->generateUniqueSlug($request->name, $category->id);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }

            $imageName = time() . '_' . Str::slug($request->name) . '.' . $request->image->extension();
            $imagePath = $request->file('image')->storeAs('categories', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        // Handle image removal
        if ($request->has('remove_image') && $request->remove_image == 1) {
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            $validated['image'] = null;
        }

        // Prevent parent category from being its own child
        if ($validated['parent_id'] == $category->id) {
            return redirect()->back()
                ->with('error', 'Kategori tidak dapat menjadi parent dari dirinya sendiri.');
        }

        // Prevent circular reference
        if ($this->hasCircularReference($category, $validated['parent_id'])) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menetapkan kategori ini sebagai parent karena akan menciptakan referensi melingkar.');
        }

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category berhasil diperbarui!');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
    {
        // Check if category has products
        if ($category->products()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus kategori yang memiliki produk. Silakan pindahkan atau hapus produk terlebih dahulu.');
        }

        // Check if category has children
        if ($category->children()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus kategori yang memiliki sub-kategori. Silakan hapus sub-kategori terlebih dahulu.');
        }

        // Delete image if exists
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category berhasil dihapus!');
    }

    /**
     * Generate unique slug for category.
     */
    private function generateUniqueSlug($name, $excludeId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (Category::where('slug', $slug)
            ->when($excludeId, function ($query) use ($excludeId) {
                return $query->where('id', '!=', $excludeId);
            })
            ->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Check for circular reference in category hierarchy.
     */
    private function hasCircularReference($category, $parentId)
    {
        if (!$parentId) {
            return false;
        }

        // Get all children of the category
        $childrenIds = $category->children()->pluck('id')->toArray();

        // Check if the new parent is one of the children
        return in_array($parentId, $childrenIds);
    }

    /**
     * Bulk update categories status.
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
            'action' => 'required|in:activate,deactivate,delete',
        ]);

        $categories = Category::whereIn('id', $request->category_ids)->get();

        switch ($request->action) {
            case 'activate':
                $categories->each(function ($category) {
                    $category->update(['is_active' => true]);
                });
                $message = 'Kategori yang dipilih berhasil diaktifkan!';
                break;

            case 'deactivate':
                $categories->each(function ($category) {
                    $category->update(['is_active' => false]);
                });
                $message = 'Kategori yang dipilih berhasil dinonaktifkan!';
                break;

            case 'delete':
                $deletedCount = 0;
                foreach ($categories as $category) {
                    // Check if category can be deleted
                    if ($category->products()->count() > 0 || $category->children()->count() > 0) {
                        continue; // Skip categories with products or children
                    }

                    // Delete image if exists
                    if ($category->image && Storage::disk('public')->exists($category->image)) {
                        Storage::disk('public')->delete($category->image);
                    }

                    $category->delete();
                    $deletedCount++;
                }

                if ($deletedCount > 0) {
                    $message = $deletedCount . ' kategori berhasil dihapus!';
                } else {
                    $message = 'Tidak ada kategori yang dapat dihapus (mungkin memiliki produk atau sub-kategori).';
                }
                break;

            default:
                $message = 'Aksi tidak valid!';
        }

        return redirect()->route('admin.categories.index')
            ->with('success', $message);
    }

    /**
     * Change category status (toggle).
     */
    public function toggleStatus(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);

        $status = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->back()
            ->with('success', "Kategori berhasil {$status}!");
    }
}
