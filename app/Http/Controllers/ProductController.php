<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index(Request $request) {
        $filters    = $request->only(['search','category','finish','min_price','max_price','sort']);
        $products   = Product::with('category')->active()->filter($filters)->paginate(12)->withQueryString();
        $categories = Category::active()->orderBy('name')->get();
        $finishes   = Product::active()->distinct()->pluck('finish')->filter()->sort()->values();
        return view('pages.products', compact('products','categories','finishes','filters'));
    }
    public function show(Product $product) {
        abort_if(!$product->is_active, 404);
        $relatedProducts = Product::with('category')->active()
            ->where('category_id', $product->category_id)->where('id','!=',$product->id)->take(4)->get();
        return view('pages.product-detail', compact('product','relatedProducts'));
    }
}