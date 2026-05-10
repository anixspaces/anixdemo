<div class="max-w-xl">
    <div class="bg-white rounded-xl shadow-soft p-6 space-y-5">

        <div>
            <label class="block text-sm font-medium text-ink mb-1.5">Title *</label>
            <input type="text" name="title" value="{{ old('title', $gallery->title ?? '') }}"
                   class="w-full border @error('title') border-red-400 @else border-gray-200 @enderror rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-brand-400">
            @error('title')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-ink mb-1.5">Room Type *</label>
            <select name="room_type"
                    class="w-full border @error('room_type') border-red-400 @else border-gray-200 @enderror rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-brand-400">
                @foreach($roomTypes as $key => $label)
                    <option value="{{ $key }}" {{ old('room_type', $gallery->room_type ?? '') === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('room_type')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-ink mb-1.5">Description</label>
            <textarea name="description" rows="3"
                      class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-brand-400 resize-none"
                      placeholder="Describe the colour scheme used…">{{ old('description', $gallery->description ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-ink mb-1.5">Colour Palette</label>
            <input type="text" name="color_palette" value="{{ old('color_palette', $gallery->color_palette ?? '') }}"
                   placeholder="e.g. Warm Ivory, Terracotta, Sage"
                   class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-brand-400">
        </div>

        {{-- Image --}}
        <div>
            <label class="block text-sm font-medium text-ink mb-2">Image {{ !isset($gallery) ? '*' : '' }}</label>
            @if(isset($gallery) && $gallery->image)
                <img src="{{ $gallery->image_url }}" class="w-full h-40 object-cover rounded-lg mb-3">
            @endif
            <label class="block border-2 border-dashed border-gray-200 rounded-lg p-6 text-center cursor-pointer hover:border-brand-300 transition-colors">
                <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-sm text-ink-muted"><span class="text-brand-600 font-medium">Click to upload</span></p>
                <p class="text-xs text-ink-muted mt-1">JPG, PNG max 4MB</p>
                <input type="file" name="image" accept="image/*" class="hidden" onchange="previewGalleryImage(this)">
            </label>
            <img id="gallery-preview" class="hidden w-full h-40 object-cover rounded-lg mt-3">
            @error('image')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Toggles --}}
        <div class="flex items-center gap-8">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="w-4 h-4 accent-brand-600"
                       {{ old('is_active', $gallery->is_active ?? true) ? 'checked' : '' }}>
                <span class="text-sm text-ink">Active</span>
            </label>
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 accent-brand-600"
                       {{ old('is_featured', $gallery->is_featured ?? false) ? 'checked' : '' }}>
                <span class="text-sm text-ink">Featured</span>
            </label>
            <div class="flex items-center gap-2 ml-auto">
                <label class="text-sm text-ink">Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $gallery->sort_order ?? 0) }}" min="0"
                       class="w-16 border border-gray-200 rounded-lg px-2 py-1.5 text-sm text-center focus:outline-none focus:border-brand-400">
            </div>
        </div>

        <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-medium py-3 rounded-xl transition-colors">
            {{ isset($gallery) ? 'Update Image' : 'Add Image' }}
        </button>
    </div>
</div>

@push('scripts')
<script>
function previewGalleryImage(input) {
    const preview = document.getElementById('gallery-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.src = e.target.result; preview.classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush