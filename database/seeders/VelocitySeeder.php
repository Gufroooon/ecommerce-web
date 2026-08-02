<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Color;
use App\Models\Size;
use App\Models\ProductVariant;
use App\Models\Voucher;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Support\Str;

class VelocitySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@velocity.com'],
            [
                'name' => 'Velocity Admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'phone' => '+6281234567890',
                'address' => 'HQ Kinetic Tower, Level 42',
                'city' => 'Jakarta Selatan',
                'postal_code' => '12190',
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff@velocity.com'],
            [
                'name' => 'Velocity Staff',
                'password' => bcrypt('password'),
                'role' => 'staff',
                'phone' => '+6281234567891',
                'address' => 'Warehouse & Ops Center, Kinetic Tower',
                'city' => 'Jakarta Selatan',
                'postal_code' => '12190',
            ]
        );

        // 2. Categories
        $categories = [
            [
                'name' => 'Running & Speed',
                'slug' => 'running-speed',
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1000',
                'description' => 'Ultra-lightweight responsive footwear for maximum velocity and speed endurance.',
                'is_featured' => true,
            ],
            [
                'name' => 'Basketball & Kinetic Power',
                'slug' => 'basketball-kinetic',
                'image' => 'https://images.unsplash.com/photo-1579338559194-a162d19bf842?q=80&w=1000',
                'description' => 'High-top stability, explosive jump cushioning, and precision ankle lockdown.',
                'is_featured' => true,
            ],
            [
                'name' => 'Urban Kinetic Lifestyle',
                'slug' => 'urban-lifestyle',
                'image' => 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?q=80&w=1000',
                'description' => 'Luxury street-style silhouettes engineered with premium breathable leather and suede.',
                'is_featured' => true,
            ],
            [
                'name' => 'Limited Edition Apex',
                'slug' => 'limited-edition-apex',
                'image' => 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?q=80&w=1000',
                'description' => 'Exclusive low-drop carbon fiber plate sneakers crafted for collectors.',
                'is_featured' => true,
            ],
        ];

        foreach ($categories as $catData) {
            Category::create($catData);
        }

        // 3. Brands
        $brands = [
            ['name' => 'Nike', 'slug' => 'nike', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/a/a6/Logo_NIKE.svg', 'description' => 'Just Do It. Innovating for world-class athletes.'],
            ['name' => 'Adidas', 'slug' => 'adidas', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/2/20/Adidas_Logo.svg', 'description' => 'Impossible is Nothing. Three Stripes of kinetic power.'],
            ['name' => 'Jordan Brand', 'slug' => 'jordan', 'logo' => 'https://upload.wikimedia.org/wikipedia/en/3/37/Jumpman_logo.svg', 'description' => 'Flight mode unlocked. Heritage basketball legacy.'],
            ['name' => 'Puma Nitro', 'slug' => 'puma', 'logo' => 'https://upload.wikimedia.org/wikipedia/commons/8/88/Puma-Logo.svg', 'description' => 'Forever Faster. Nitro foam cushioning technology.'],
        ];

        foreach ($brands as $brandData) {
            Brand::create($brandData);
        }

        // 4. Colors & Sizes
        $colorsList = [
            ['name' => 'Kinetic Orange', 'hex_code' => '#FF6A00'],
            ['name' => 'Obsidian Black', 'hex_code' => '#0A0A0A'],
            ['name' => 'Titanium White', 'hex_code' => '#F5F5F7'],
            ['name' => 'Cyber Neon Cyan', 'hex_code' => '#00F0FF'],
            ['name' => 'Crimson Red', 'hex_code' => '#E60023'],
        ];
        $colors = [];
        foreach ($colorsList as $c) {
            $colors[] = Color::create($c);
        }

        $sizesList = ['39', '40', '41', '42', '43', '44', '45'];
        $sizes = [];
        foreach ($sizesList as $s) {
            $sizes[] = Size::create(['name' => $s]);
        }

        // 5. Products
        $productsData = [
            [
                'category_id' => 1,
                'brand_id' => 1,
                'name' => 'Nike Air Max Kinetic Vapor X',
                'price' => 2850000,
                'sale_price' => 2450000,
                'description' => 'Designed for relentless speed, the Nike Air Max Kinetic Vapor X features a dual-density Zoom Air pod system combined with a full-length carbon fiber shank plate. Experience effortless propulsion and breathability through the kinetic Flyknit upper.',
                'specs' => [
                    'Upper Material' => 'Flyknit Breathable Mesh',
                    'Midsole' => 'ZoomX Foam + Full Carbon Fiber Plate',
                    'Outsole' => 'High-traction Waffle Rubber',
                    'Weight' => '210 grams (Size 42)',
                    'Drop' => '8 mm'
                ],
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'is_featured' => true,
                'is_flash_sale' => true,
                'flash_sale_end' => now()->addDays(3),
                'rating' => 4.95,
                'rating_count' => 128,
                'images' => [
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1000',
                    'https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?q=80&w=1000',
                    'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?q=80&w=1000',
                ]
            ],
            [
                'category_id' => 1,
                'brand_id' => 2,
                'name' => 'Adidas Apex Carbon Pulse 4D',
                'price' => 3400000,
                'sale_price' => 2990000,
                'description' => 'Engineered with digital light synthesis 3D-printed lattice midsole and Primeknit+ upper. The Apex Carbon Pulse 4D redirects impact energy forward with every step.',
                'specs' => [
                    'Upper Material' => 'Primeknit+ 100% Recycled Ocean Plastic',
                    'Midsole' => '3D Lattice Lightstrike 4D Matrix',
                    'Outsole' => 'Continental™ Rubber Grip',
                    'Weight' => '245 grams',
                    'Drop' => '10 mm'
                ],
                'video_url' => null,
                'is_featured' => true,
                'is_flash_sale' => true,
                'flash_sale_end' => now()->addDays(2),
                'rating' => 4.88,
                'rating_count' => 94,
                'images' => [
                    'https://images.unsplash.com/photo-1608231387042-66d1773070a5?q=80&w=1000',
                    'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?q=80&w=1000',
                ]
            ],
            [
                'category_id' => 2,
                'brand_id' => 3,
                'name' => 'Air Jordan High Velocity Flight 38',
                'price' => 3750000,
                'sale_price' => null,
                'description' => 'Flight mode activated. Featuring Formula23 responsive foam encased in a TPU stability cage and X-Plate torsional support designed for high-flying court power.',
                'specs' => [
                    'Upper Material' => 'Leno-weave Jacquard + Nubuck Leather',
                    'Midsole' => 'Formula23 + Zoom Air Strobel',
                    'Outsole' => 'Herringbone Multi-directional Tread',
                    'Weight' => '360 grams',
                    'Drop' => '6 mm'
                ],
                'video_url' => null,
                'is_featured' => true,
                'is_flash_sale' => false,
                'rating' => 4.98,
                'rating_count' => 210,
                'images' => [
                    'https://images.unsplash.com/photo-1579338559194-a162d19bf842?q=80&w=1000',
                    'https://images.unsplash.com/photo-1512374382149-233c42b6a83b?q=80&w=1000',
                ]
            ],
            [
                'category_id' => 3,
                'brand_id' => 4,
                'name' => 'Puma Fast-R Nitro Elite Kinetic',
                'price' => 2900000,
                'sale_price' => 2650000,
                'description' => 'A ground-breaking split-decoupled midsole silhouette equipped with NITROFOAM Elite nitrogen-infused foam for maximum bounce and lightweight energy return.',
                'specs' => [
                    'Upper Material' => 'Mono-mesh PWRTAPE Support',
                    'Midsole' => 'NITROFOAM™ Elite + PWRPLATE Carbon',
                    'Outsole' => 'PUMAGRIP LT Weight Rubber',
                    'Weight' => '195 grams',
                    'Drop' => '8 mm'
                ],
                'video_url' => null,
                'is_featured' => true,
                'is_flash_sale' => true,
                'flash_sale_end' => now()->addDays(5),
                'rating' => 4.82,
                'rating_count' => 65,
                'images' => [
                    'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?q=80&w=1000',
                    'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1000',
                ]
            ],
            [
                'category_id' => 3,
                'brand_id' => 1,
                'name' => 'Nike VaporMax Kinetic Obsidian',
                'price' => 2600000,
                'sale_price' => null,
                'description' => 'Walk on pure air. Floating Air pods directly underneath your feet give bouncy propulsion and an unmatched futuristic aesthetic.',
                'specs' => [
                    'Upper Material' => 'Flyknit Stretch Fabric',
                    'Midsole' => 'Full Air VaporMax Unit',
                    'Outsole' => 'Integrated Rubber Pods',
                    'Weight' => '250 grams',
                    'Drop' => '10 mm'
                ],
                'video_url' => null,
                'is_featured' => false,
                'is_flash_sale' => false,
                'rating' => 4.75,
                'rating_count' => 42,
                'images' => [
                    'https://images.unsplash.com/photo-1551107696-a4b0c5a0d9a2?q=80&w=1000',
                ]
            ],
            [
                'category_id' => 4,
                'brand_id' => 3,
                'name' => 'Jordan Apex 1 Retro High Kinetic Orange',
                'price' => 4500000,
                'sale_price' => 4200000,
                'description' => 'The grail of kinetic footwear. Limited production of 500 pairs worldwide featuring signature Kinetic Orange premium full-grain tumble leather and custom metallic lace-tips.',
                'specs' => [
                    'Upper Material' => 'Full Grain Tumbled Leather',
                    'Midsole' => 'Encapsulated Air-Sole Unit',
                    'Outsole' => 'Translucent Kinetic Amber Rubber',
                    'Weight' => '410 grams',
                    'Drop' => '0 mm'
                ],
                'video_url' => null,
                'is_featured' => true,
                'is_flash_sale' => false,
                'rating' => 5.00,
                'rating_count' => 310,
                'images' => [
                    'https://images.unsplash.com/photo-1512374382149-233c42b6a83b?q=80&w=1000',
                    'https://images.unsplash.com/photo-1579338559194-a162d19bf842?q=80&w=1000',
                ]
            ]
        ];

        foreach ($productsData as $prod) {
            $images = $prod['images'];
            unset($prod['images']);
            $prod['slug'] = Str::slug($prod['name']);

            $product = Product::create($prod);

            // Images
            foreach ($images as $index => $imgPath) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imgPath,
                    'is_primary' => $index === 0,
                ]);
            }

            // Create Variants for each product
            foreach ($colors as $color) {
                foreach ($sizes as $size) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'color_id' => $color->id,
                        'size_id' => $size->id,
                        'sku' => strtoupper(Str::slug($product->name)) . '-' . $color->id . '-' . $size->name,
                        'stock' => rand(5, 30),
                        'additional_price' => 0.00,
                    ]);
                }
            }

            Review::create([
                'product_id' => $product->id,
                'user_id' => $admin->id,
                'user_name' => 'Velocity Admin',
                'rating' => 5,
                'comment' => 'Sepatu paling responsif dan nyaman yang pernah saya pakai! Desain kinetic orange di bagian sol sangat standout.',
                'verified_purchase' => true,
            ]);
        }

        // 6. Vouchers
        Voucher::create([
            'code' => 'VELOCITY10',
            'discount_type' => 'percentage',
            'discount_amount' => 10,
            'min_spend' => 1000000,
            'max_discount' => 300000,
            'usage_limit' => 500,
            'used_count' => 42,
            'expires_at' => now()->addMonths(3),
            'is_active' => true,
        ]);

        Voucher::create([
            'code' => 'KINETIC500K',
            'discount_type' => 'fixed',
            'discount_amount' => 500000,
            'min_spend' => 3000000,
            'max_discount' => 500000,
            'usage_limit' => 100,
            'used_count' => 15,
            'expires_at' => now()->addMonths(1),
            'is_active' => true,
        ]);

        // 7. Sample Orders
        $sampleProd = Product::first();
        $sampleVariant = $sampleProd->variants()->first();

        $order = Order::create([
            'order_number' => 'VEL-20260802-001',
            'user_id' => $admin->id,
            'customer_name' => $admin->name,
            'customer_email' => $admin->email,
            'customer_phone' => $admin->phone,
            'shipping_address' => $admin->address,
            'city' => $admin->city,
            'postal_code' => $admin->postal_code,
            'courier' => 'JNE Express (YES 1-Day)',
            'shipping_cost' => 45000,
            'subtotal' => $sampleProd->effective_price,
            'discount_amount' => 0,
            'grand_total' => $sampleProd->effective_price + 45000,
            'payment_status' => 'paid',
            'shipping_status' => 'shipped',
            'tracking_number' => 'JNE88492019482',
            'snap_token' => 'MOCK-SNAP-TOKEN-001',
            'notes' => 'Tolong kirim dengan bubble wrap tebal.',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $sampleProd->id,
            'product_variant_id' => $sampleVariant->id,
            'product_name' => $sampleProd->name,
            'color_name' => $sampleVariant->color->name,
            'size_name' => $sampleVariant->size->name,
            'unit_price' => $sampleProd->effective_price,
            'quantity' => 1,
            'subtotal' => $sampleProd->effective_price,
        ]);
    }
}
