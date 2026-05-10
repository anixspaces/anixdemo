<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller {
    public function index()   { $galleries = Gallery::orderBy('sort_order')->paginate(15); return view('admin.gallery.index', compact('galleries')); }
    public function create()  { $roomTypes = Gallery::ROOM_TYPES; return view('admin.gallery.create', compact('roomTypes')); }
    public function store(Request $request) {
        $v = $this->doValidate($request);
        if ($request->hasFile('image')) $v['image'] = $request->file('image')->store('gallery','public');
        Gallery::create($v);
        return redirect()->route('admin.gallery.index')->with('success','Gallery image added.');
    }
    public function edit(Gallery $gallery)  { $roomTypes = Gallery::ROOM_TYPES; return view('admin.gallery.edit', compact('gallery','roomTypes')); }
    public function update(Request $request, Gallery $gallery) {
        $v = $this->doValidate($request, $gallery->id);
        if ($request->hasFile('image')) {
            if ($gallery->image) Storage::disk('public')->delete($gallery->image);
            $v['image'] = $request->file('image')->store('gallery','public');
        }
        $gallery->update($v);
        return redirect()->route('admin.gallery.index')->with('success','Gallery image updated.');
    }
    public function destroy(Gallery $gallery) {
        if ($gallery->image) Storage::disk('public')->delete($gallery->image);
        $gallery->delete();
        return back()->with('success','Image deleted.');
    }
    private function doValidate(Request $request, ?int $id = null): array {
        return $request->validate([
            'title'         => 'required|string|max:200',
            'slug'          => 'nullable|string|max:200|unique:galleries,slug,'.$id,
            'description'   => 'nullable|string|max:500',
            'image'         => ($id ? 'nullable' : 'required').'|image|mimes:jpeg,jpg,png,webp|max:4096',
            'room_type'     => 'required|in:'.implode(',', array_keys(Gallery::ROOM_TYPES)),
            'color_palette' => 'nullable|string|max:200',
            'is_featured'   => 'boolean',
            'is_active'     => 'boolean',
            'sort_order'    => 'integer|min:0',
        ]);
    }
}