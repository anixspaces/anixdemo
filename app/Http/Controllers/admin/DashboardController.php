<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Contact, Gallery, Product};

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'products'        => Product::count(),
            'categories'      => Category::count(),
            'galleries'       => Gallery::count(),
            'contacts'        => Contact::count(),
            'unread_contacts' => Contact::unread()->count(),
            'active_products' => Product::active()->count(),
            'featured'        => Product::featured()->count(),
        ];
        $recentContacts = Contact::latest()->take(5)->get();
        $recentProducts = Product::with('category')->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats','recentContacts','recentProducts'));
    }
}