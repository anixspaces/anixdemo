<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller {
    public function index(Request $request) {
        $products = Product::with('category')
            ->when($request->search, fn($q) => $q->where('name','like','%'.$request->search.'%'))
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->latest()->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('admin.products.index', compact('products','categories'));
    }
    public function create() {
        $categories = Category::active()->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }
    public function store(Request $request) {
        $validated = $this->validateProduct($request);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products','public');
        }
        if ($request->hasFile('gallery_images')) {
            $validated['gallery_images'] = collect($request->file('gallery_images'))
                ->map(fn($f) => $f->store('products/gallery','public'))->toArray();
        }
        Product::create($validated);
        return redirect()->route('admin.products.index')->with('success','Product created successfully.');
    }
    public function edit(Product $product) {
        $categories = Category::active()->orderBy('name')->get();
        return view('admin.products.edit', compact('product','categories'));
    }
    public function update(Request $request, Product $product) {
        $validated = $this->validateProduct($request, $product->id);
        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $validated['image'] = $request->file('image')->store('products','public');
        }
        if ($request->hasFile('gallery_images')) {
            foreach ($product->gallery_images ?? [] as $old) Storage::disk('public')->delete($old);
            $validated['gallery_images'] = collect($request->file('gallery_images'))
                ->map(fn($f) => $f->store('products/gallery','public'))->toArray();
        }
        $product->update($validated);
        return redirect()->route('admin.products.index')->with('success','Product updated.');
    }
    public function destroy(Product $product) {
        if ($product->image) Storage::disk('public')->delete($product->image);
        foreach ($product->gallery_images ?? [] as $img) Storage::disk('public')->delete($img);
        $product->delete();
        return back()->with('success','Product deleted.');
    }
    private function validateProduct(Request $request, ?int $id = null): array {
        return $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'name'              => 'required|string|max:200',
            'slug'              => 'nullable|string|max:200|unique:products,slug,'.$id,
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0',
            'sku'               => 'nullable|string|max:50|unique:products,sku,'.$id,
            'hex_color'         => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'color_name'        => 'nullable|string|max:100',
            'finish'            => 'nullable|string|max:50',
            'coverage'          => 'nullable|string|max:100',
            'volume'            => 'nullable|string|max:50',
            'image'             => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'gallery_images.*'  => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'is_featured'       => 'boolean',
            'is_active'         => 'boolean',
            'sort_order'        => 'integer|min:0',
            'meta_title'        => 'nullable|string|max:200',
            'meta_description'  => 'nullable|string|max:500',
        ]);
    }
}