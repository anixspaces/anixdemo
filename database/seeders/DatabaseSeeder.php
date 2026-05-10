<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin user ────────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@paintpro.in'],
            [
                'name'     => 'PaintPro Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // ── Categories ────────────────────────────────────────
        $categories = [
            ['name' => 'Interior Emulsion',  'description' => 'Premium interior wall paints with superior coverage.'],
            ['name' => 'Exterior Emulsion',  'description' => 'Weather-resistant paints for outdoor surfaces.'],
            ['name' => 'Luxury Finishes',    'description' => 'Special effect and decorative finishes.'],
            ['name' => 'Primers & Sealers',  'description' => 'Foundation products for perfect paint adhesion.'],
            ['name' => 'Wood & Metal',       'description' => 'Specialist coatings for wood and metal surfaces.'],
            ['name' => 'Eco Range',          'description' => 'Low-VOC, environment-friendly formulations.'],
        ];

        foreach ($categories as $i => $cat) {
            Category::create([
                'name'        => $cat['name'],
                'description' => $cat['description'],
                'is_active'   => true,
                'sort_order'  => $i,
            ]);
        }

        // ── Products ─────────────────────────────────────────
        $products = [
            // Interior Emulsion
            ['category' => 'Interior Emulsion', 'name' => 'Warm Ivory',      'hex' => '#F5E6D3', 'color_name' => 'Warm Ivory',      'finish' => 'matte',       'price' => 349.00, 'featured' => true],
            ['category' => 'Interior Emulsion', 'name' => 'Sage Whisper',    'hex' => '#B5C4B1', 'color_name' => 'Sage Whisper',    'finish' => 'eggshell',    'price' => 399.00, 'featured' => true],
            ['category' => 'Interior Emulsion', 'name' => 'Midnight Dusk',   'hex' => '#555577', 'color_name' => 'Midnight Dusk',   'finish' => 'satin',       'price' => 449.00, 'featured' => true],
            ['category' => 'Interior Emulsion', 'name' => 'Rose Petal',      'hex' => '#D4B8C4', 'color_name' => 'Rose Petal',      'finish' => 'matte',       'price' => 379.00, 'sale_price' => 299.00, 'featured' => true],
            ['category' => 'Interior Emulsion', 'name' => 'Ocean Mist',      'hex' => '#C4C4D4', 'color_name' => 'Ocean Mist',      'finish' => 'flat',        'price' => 329.00],
            ['category' => 'Interior Emulsion', 'name' => 'Terracotta Dream','hex' => '#D4663C', 'color_name' => 'Terracotta Dream', 'finish' => 'satin',      'price' => 429.00, 'featured' => true],

            // Exterior
            ['category' => 'Exterior Emulsion', 'name' => 'Sunstone Beige',  'hex' => '#E8C89A', 'color_name' => 'Sunstone Beige',  'finish' => 'satin',   'price' => 599.00, 'featured' => true],
            ['category' => 'Exterior Emulsion', 'name' => 'Slate Grey',      'hex' => '#8888A4', 'color_name' => 'Slate Grey',      'finish' => 'gloss',   'price' => 649.00],
            ['category' => 'Exterior Emulsion', 'name' => 'Monsoon White',   'hex' => '#F5F5F0', 'color_name' => 'Monsoon White',   'finish' => 'flat',    'price' => 549.00, 'sale_price' => 449.00, 'featured' => true],

            // Luxury
            ['category' => 'Luxury Finishes',   'name' => 'Gold Shimmer',    'hex' => '#D4A872', 'color_name' => 'Gold Shimmer',    'finish' => 'gloss',   'price' => 1299.00, 'featured' => true],
            ['category' => 'Luxury Finishes',   'name' => 'Pearl Essence',   'hex' => '#F0EDEA', 'color_name' => 'Pearl Essence',   'finish' => 'satin',   'price' => 1099.00],
            ['category' => 'Luxury Finishes',   'name' => 'Velvet Noir',     'hex' => '#2C2A28', 'color_name' => 'Velvet Noir',     'finish' => 'matte',   'price' => 1499.00, 'featured' => true],

            // Eco
            ['category' => 'Eco Range',         'name' => 'Meadow Fresh',    'hex' => '#7A9E7E', 'color_name' => 'Meadow Fresh',    'finish' => 'matte',   'price' => 479.00, 'featured' => true],
            ['category' => 'Eco Range',         'name' => 'Sky Pure',        'hex' => '#C4D4E8', 'color_name' => 'Sky Pure',        'finish' => 'eggshell','price' => 499.00],
        ];

        foreach ($products as $i => $p) {
            $category = Category::where('name', $p['category'])->first();
            Product::create([
                'category_id'       => $category->id,
                'name'              => $p['name'],
                'hex_color'         => $p['hex'],
                'color_name'        => $p['color_name'],
                'finish'            => $p['finish'],
                'price'             => $p['price'],
                'sale_price'        => $p['sale_price'] ?? null,
                'is_featured'       => $p['featured'] ?? false,
                'is_active'         => true,
                'sort_order'        => $i,
                'short_description' => "Premium {$p['color_name']} in a beautiful {$p['finish']} finish. Perfect for modern interiors.",
                'volume'            => '4L',
                'coverage'          => '80–100 sq.ft per litre',
            ]);
        }

        // ── Gallery images ────────────────────────────────────
        $galleries = [
            ['title' => 'Cozy Living Room in Warm Ivory',  'room_type' => 'living-room', 'color_palette' => 'Warm Ivory, Sage Whisper', 'featured' => true],
            ['title' => 'Serene Bedroom in Ocean Mist',    'room_type' => 'bedroom',     'color_palette' => 'Ocean Mist, Pearl Essence', 'featured' => true],
            ['title' => 'Modern Kitchen in Monsoon White', 'room_type' => 'kitchen',     'color_palette' => 'Monsoon White, Slate Grey', 'featured' => true],
            ['title' => 'Spa Bathroom in Sage Whisper',    'room_type' => 'bathroom',    'color_palette' => 'Sage Whisper, Pearl Essence'],
            ['title' => 'Bold Exterior in Terracotta',     'room_type' => 'exterior',    'color_palette' => 'Terracotta Dream, Sunstone Beige', 'featured' => true],
            ['title' => "Kid's Room in Meadow Fresh",      'room_type' => 'kids-room',   'color_palette' => 'Meadow Fresh, Sky Pure', 'featured' => true],
            ['title' => 'Elegant Office in Midnight Dusk', 'room_type' => 'office',      'color_palette' => 'Midnight Dusk, Velvet Noir'],
            ['title' => 'Romantic Bedroom in Rose Petal',  'room_type' => 'bedroom',     'color_palette' => 'Rose Petal, Warm Ivory'],
        ];

        foreach ($galleries as $i => $g) {
            Gallery::create([
                'title'         => $g['title'],
                'room_type'     => $g['room_type'],
                'color_palette' => $g['color_palette'],
                'description'   => "A beautifully designed {$g['room_type']} featuring the {$g['color_palette']} colour palette.",
                'is_featured'   => $g['featured'] ?? false,
                'is_active'     => true,
                'sort_order'    => $i,
                // image is left null — add real images via admin panel
                'image'         => 'placeholder.jpg',
            ]);
        }

        $this->command->info('✅ Demo data seeded! Admin: admin@paintpro.in / password');
    }
}