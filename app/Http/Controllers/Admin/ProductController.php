<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\NutritionLabel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'minimum_order' => 'required|integer|min:1',
            'serving_size' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_healthy' => 'boolean',
            'is_halal' => 'boolean',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'preparation_time' => 'required|integer|min:0',
            'stock' => 'nullable|integer|min:0',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->extension();
            $image->move(public_path('images/products'), $imageName);
            $data['image'] = 'images/products/' . $imageName;
        }

        // Handle boolean fields
        $data['is_healthy'] = $request->has('is_healthy');
        $data['is_halal'] = $request->has('is_halal');
        $data['is_available'] = $request->has('is_available');
        $data['is_featured'] = $request->has('is_featured');

        $product = Product::create($data);

        // Create nutrition label if product is healthy
        if ($request->has('is_healthy') && $request->is_healthy) {
            NutritionLabel::create([
                'product_id' => $product->id,
                'calories' => $request->calories,
                'protein' => $request->protein,
                'carbohydrates' => $request->carbohydrates,
                'fat' => $request->fat,
                'fiber' => $request->fiber,
                'sugar' => $request->sugar,
                'sodium' => $request->sodium,
                'cholesterol' => $request->cholesterol,
                'vitamins' => $request->vitamins,
                'minerals' => $request->minerals,
                'allergens' => $request->allergens,
                'dietary_info' => $request->dietary_info,
            ]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'nutritionLabel']);
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $product->load('nutritionLabel');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'minimum_order' => 'required|integer|min:1',
            'serving_size' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_healthy' => 'boolean',
            'is_halal' => 'boolean',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'preparation_time' => 'required|integer|min:0',
            'stock' => 'nullable|integer|min:0',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->extension();
            $image->move(public_path('images/products'), $imageName);
            $data['image'] = 'images/products/' . $imageName;
        }

        // Handle boolean fields
        $data['is_healthy'] = $request->has('is_healthy');
        $data['is_halal'] = $request->has('is_halal');
        $data['is_available'] = $request->has('is_available');
        $data['is_featured'] = $request->has('is_featured');

        $product->update($data);

        // Update or create nutrition label
        if ($request->has('is_healthy') && $request->is_healthy) {
            $nutritionData = [
                'calories' => $request->calories,
                'protein' => $request->protein,
                'carbohydrates' => $request->carbohydrates,
                'fat' => $request->fat,
                'fiber' => $request->fiber,
                'sugar' => $request->sugar,
                'sodium' => $request->sodium,
                'cholesterol' => $request->cholesterol,
                'vitamins' => $request->vitamins,
                'minerals' => $request->minerals,
                'allergens' => $request->allergens,
                'dietary_info' => $request->dietary_info,
            ];

            if ($product->nutritionLabel) {
                $product->nutritionLabel->update($nutritionData);
            } else {
                NutritionLabel::create(array_merge($nutritionData, ['product_id' => $product->id]));
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        // Delete image
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }

    public function toggleAvailability(Product $product)
    {
        $product->update([
            'is_available' => !$product->is_available
        ]);

        $status = $product->is_available ? 'tersedia' : 'tidak tersedia';
        return redirect()->back()->with('success', 'Produk berhasil diubah menjadi ' . $status);
    }
}
