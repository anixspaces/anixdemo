<?php
namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller {
    public function index(Request $request) {
        $roomType  = $request->get('room');
        $roomTypes = Gallery::ROOM_TYPES;
        $galleries = Gallery::active()
            ->when($roomType, fn($q) => $q->byRoom($roomType))
            ->orderBy('sort_order')->paginate(12)->withQueryString();
        return view('pages.gallery', compact('galleries','roomTypes','roomType'));
    }
}