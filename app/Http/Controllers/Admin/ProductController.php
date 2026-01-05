<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of products.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category_id', $request->category);
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status == 'active') {
                $query->where('is_active', true);
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status == 'featured') {
                $query->where('is_featured', true);
            } elseif ($request->status == 'low_stock') {
                $query->where('stock', '<', 10);
            } elseif ($request->status == 'out_of_stock') {
                $query->where('stock', 0);
            }
        }

        // Filter by skin type
        if ($request->has('skin_type') && $request->skin_type != 'all') {
            $query->where('skin_type', $request->skin_type);
        }

        $products = $query->latest()->paginate(15);
        $categories = Category::active()->get();
        $skinTypes = ['All Skin Types', 'Oily', 'Dry', 'Combination', 'Sensitive', 'Normal'];

        return view('admin.products.index', compact('products', 'categories', 'skinTypes'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = Category::active()->get();
        $skinTypes = ['All Skin Types', 'Oily', 'Dry', 'Combination', 'Sensitive', 'Normal'];
        $brands = Product::distinct('brand')->pluck('brand');

        return view('admin.products.create', compact('categories', 'skinTypes', 'brands'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products,sku',
            'barcode' => 'nullable|string|unique:products,barcode',
            'brand' => 'required|string|max:100',
            'skin_type' => 'required|string',
            'ingredients' => 'nullable|string',
            'benefits' => 'nullable|string',
            'how_to_use' => 'nullable|string',
            'warnings' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'gallery.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string',
        ]);

        // Generate slug
        $validated['slug'] = $this->generateUniqueSlug($request->name);

        // Handle main image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '_main_' . Str::slug($request->name) . '.' . $request->image->extension();
            $imagePath = $request->file('image')->storeAs('products', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        // Handle gallery images upload
        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $index => $image) {
                $galleryName = time() . '_gallery_' . $index . '_' . Str::slug($request->name) . '.' . $image->extension();
                $galleryPath = $image->storeAs('products/gallery', $galleryName, 'public');
                $galleryPaths[] = $galleryPath;
            }
            $validated['gallery'] = json_encode($galleryPaths);
        }

        // Calculate profit margin if cost price provided
        if ($request->filled('cost_price')) {
            $sellingPrice = $request->discount_price ?: $request->price;
            $validated['profit_margin'] = (($sellingPrice - $request->cost_price) / $sellingPrice) * 100;
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        $product->load('category');
        $gallery = $product->gallery ? json_decode($product->gallery, true) : [];

        return view('admin.products.show', compact('product', 'gallery'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $categories = Category::active()->get();
        $skinTypes = ['All Skin Types', 'Oily', 'Dry', 'Combination', 'Sensitive', 'Normal'];
        $brands = Product::distinct('brand')->pluck('brand');
        $gallery = $product->gallery ? json_decode($product->gallery, true) : [];

        return view('admin.products.edit', compact('product', 'categories', 'skinTypes', 'brands', 'gallery'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'barcode' => 'nullable|string|unique:products,barcode,' . $product->id,
            'brand' => 'required|string|max:100',
            'skin_type' => 'required|string',
            'ingredients' => 'nullable|string',
            'benefits' => 'nullable|string',
            'how_to_use' => 'nullable|string',
            'warnings' => 'nullable|string',
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'gallery.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'meta_keywords' => 'nullable|string',
        ]);

        // Generate new slug if name changed
        if ($product->name !== $request->name) {
            $validated['slug'] = $this->generateUniqueSlug($request->name, $product->id);
        }

        // Handle main image update
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $imageName = time() . '_main_' . Str::slug($request->name) . '.' . $request->image->extension();
            $imagePath = $request->file('image')->storeAs('products', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        // Handle gallery images update
        if ($request->hasFile('gallery')) {
            // Delete old gallery images if exists
            if ($product->gallery) {
                $oldGallery = json_decode($product->gallery, true);
                foreach ($oldGallery as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            $galleryPaths = [];
            foreach ($request->file('gallery') as $index => $image) {
                $galleryName = time() . '_gallery_' . $index . '_' . Str::slug($request->name) . '.' . $image->extension();
                $galleryPath = $image->storeAs('products/gallery', $galleryName, 'public');
                $galleryPaths[] = $galleryPath;
            }
            $validated['gallery'] = json_encode($galleryPaths);
        }

        // Calculate profit margin if cost price provided
        if ($request->filled('cost_price')) {
            $sellingPrice = $request->discount_price ?: $request->price;
            $validated['profit_margin'] = (($sellingPrice - $request->cost_price) / $sellingPrice) * 100;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        // Delete main image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Delete gallery images
        if ($product->gallery) {
            $gallery = json_decode($product->gallery, true);
            foreach ($gallery as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    /**
     * Bulk update products.
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
            'action' => 'required|in:activate,deactivate,featured,unfeatured,delete',
            'stock_value' => 'nullable|integer|min:0',
        ]);

        $products = Product::whereIn('id', $request->product_ids)->get();

        switch ($request->action) {
            case 'activate':
                $products->each(function ($product) {
                    $product->update(['is_active' => true]);
                });
                $message = 'Selected products activated successfully!';
                break;

            case 'deactivate':
                $products->each(function ($product) {
                    $product->update(['is_active' => false]);
                });
                $message = 'Selected products deactivated successfully!';
                break;

            case 'featured':
                $products->each(function ($product) {
                    $product->update(['is_featured' => true]);
                });
                $message = 'Selected products marked as featured!';
                break;

            case 'unfeatured':
                $products->each(function ($product) {
                    $product->update(['is_featured' => false]);
                });
                $message = 'Selected products unmarked as featured!';
                break;

            case 'delete':
                foreach ($products as $product) {
                    // Delete images
                    if ($product->image) {
                        Storage::disk('public')->delete($product->image);
                    }
                    if ($product->gallery) {
                        $gallery = json_decode($product->gallery, true);
                        foreach ($gallery as $image) {
                            Storage::disk('public')->delete($image);
                        }
                    }
                    $product->delete();
                }
                $message = 'Selected products deleted successfully!';
                break;
        }

        return redirect()->route('admin.products.index')
            ->with('success', $message);
    }

    /**
     * Generate unique slug for product.
     */
    private function generateUniqueSlug($name, $excludeId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (Product::where('slug', $slug)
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
     * Export products to CSV.
     */
    public function export()
    {
        $products = Product::with('category')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=products_' . date('Y-m-d') . '.csv',
        ];

        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');

            // CSV Header
            fputcsv($file, [
                'ID', 'SKU', 'Name', 'Category', 'Brand', 'Price',
                'Discount Price', 'Stock', 'Skin Type', 'Status', 'Featured'
            ]);

            // CSV Data
            foreach ($products as $product) {
                fputcsv($file, [
                    $product->id,
                    $product->sku,
                    $product->name,
                    $product->category->name ?? 'N/A',
                    $product->brand,
                    $product->price,
                    $product->discount_price,
                    $product->stock,
                    $product->skin_type,
                    $product->is_active ? 'Active' : 'Inactive',
                    $product->is_featured ? 'Yes' : 'No'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
