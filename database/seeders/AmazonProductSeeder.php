<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class AmazonProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // CLEAR OLD DATA to avoid duplicates
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        Category::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Define Categories and their Products with RELIABLE images
        $catalog = [
            'Electronics' => [
                [
                    'name' => 'Sony WH-1000XM5 Wireless Headphones',
                    'price' => 348.00,
                    'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Industry-leading noise canceling with two processors control 8 microphones for unprecedented noise cancellation.'
                ],
                [
                    'name' => 'Apple MacBook Air M2',
                    'price' => 1099.00,
                    'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca4?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Supercharged by M2 chip. 13.6-inch Liquid Retina display. 8GB unified memory, 256GB SSD storage.'
                ],
                [
                    'name' => 'Logitech MX Master 3S Mouse',
                    'price' => 99.99,
                    'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Performance wireless mouse, fast scrolling, 8K DPI any-surface tracking, ergonomic design.'
                ],
                [
                    'name' => 'Samsung 49" Odyssey G9 Gaming Monitor',
                    'price' => 1299.99,
                    'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=500&q=80',
                    'description' => '1000R curved screen technology matches the curvature of the human eye for maximum immersion.'
                ],
                [
                    'name' => 'Camera Lens Kit',
                    'price' => 899.00,
                    'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=500&q=80',
                    'description' => 'High image quality professional lens kit for DSLR cameras.'
                ],
                [
                    'name' => 'Anker Portable Charger 20K',
                    'price' => 49.99,
                    'image' => 'https://images.unsplash.com/photo-1609592425078-4f27525381aa?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Ultra-high cell capacity power bank 20000mAh. Charge your phone 4-5 times.'
                ],
                [
                    'name' => 'Mechanical Gaming Keyboard',
                    'price' => 159.00,
                    'image' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?auto=format&fit=crop&w=500&q=80',
                    'description' => 'RGB backlit mechanical keyboard with blue switches for tactile feedback.'
                ],
                [
                    'name' => 'Smart Watch Series 7',
                    'price' => 399.00,
                    'image' => 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Advanced health monitoring, fitness tracking, and cellular connectivity.'
                ],
                [
                    'name' => 'Drone with 4K Camera',
                    'price' => 799.00,
                    'image' => 'https://images.unsplash.com/photo-1507582020474-9a35b7d455d9?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Foldable drone with 3-axis gimbal and 30 minutes of flight time.'
                ],
                [
                    'name' => 'Wireless Earbuds',
                    'price' => 129.00,
                    'image' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?auto=format&fit=crop&w=500&q=80',
                    'description' => 'True wireless earbuds with active noise cancellation and wireless charging case.'
                ],
                [
                    'name' => 'VR Headset',
                    'price' => 299.00,
                    'image' => 'https://images.unsplash.com/photo-1622979135225-d2ba269fb1bd?auto=format&fit=crop&w=500&q=80',
                    'description' => 'All-in-one virtual reality headset with 6DOF tracking and high-resolution display.'
                ],
                [
                    'name' => 'Tablet Pro 12.9"',
                    'price' => 1099.00,
                    'image' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Powerful tablet for creative professionals with liquid retina XDR display.'
                ],
                [
                    'name' => 'Bluetooth Speaker',
                    'price' => 79.00,
                    'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Portable waterproof bluetooth speaker with 12-hour battery life.'
                ],
                [
                    'name' => 'Mirrorless Camera Body',
                    'price' => 1499.00,
                    'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Full-frame mirrorless camera for photography enthusiasts.'
                ],
                 [
                    'name' => 'Curved 34" Monitor',
                    'price' => 499.00,
                    'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Ultrawide monitor for multitasking and immersive gaming.'
                ],
            ],
            'Fashion' => [
                [
                    'name' => 'Classic Denim Jacket',
                    'price' => 89.50,
                    'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Timeless denim jacket with a comfortable fit and durable construction.'
                ],
                [
                    'name' => 'Ray-Ban Classic Aviator Sunglasses',
                    'price' => 163.00,
                    'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Currently one of the most iconic sunglass models in the world.'
                ],
                [
                    'name' => 'Running Sneakers',
                    'price' => 120.00,
                    'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Lightweight and breathable running shoes with superior cushioning.'
                ],
                [
                    'name' => 'Leather Wristwatch',
                    'price' => 130.00,
                    'image' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Elegant leather wristwatch with a minimalist dial design.'
                ],
                [
                    'name' => 'Urban Backpack',
                    'price' => 55.00,
                    'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Stylish and functional backpack for daily commute and travel.'
                ],
                [
                    'name' => 'Summer Floral Dress',
                    'price' => 45.00,
                    'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Lightweight floral dress perfect for summer outings.'
                ],
                [
                    'name' => 'Men\'s Oxford Shoes',
                    'price' => 110.00,
                    'image' => 'https://images.unsplash.com/photo-1449505278894-297fdb3edbc1?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Classic leather oxford shoes for formal occasions.'
                ],
                [
                    'name' => 'Wool Fedora Hat',
                    'price' => 35.00,
                    'image' => 'https://images.unsplash.com/photo-1514327605112-b887c0e61c0a?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Stylish wool textured fedora hat to complete your look.'
                ],
                [
                    'name' => 'Casual White Sneakers',
                    'price' => 65.00,
                    'image' => 'https://images.unsplash.com/photo-1560769629-975e13f0c470?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Versatile white sneakers that go with any outfit.'
                ],
                [
                    'name' => 'Leather Crossbody Bag',
                    'price' => 85.00,
                    'image' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Compact leather crossbody bag for everyday essentials.'
                ],
                [
                    'name' => 'Winter Scarf',
                    'price' => 25.00,
                    'image' => 'https://images.unsplash.com/photo-1520903920248-269e3553258f?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Warm and cozy knitted scarf for cold weather.'
                ],
                [
                    'name' => 'Cotton Polo Shirt',
                    'price' => 30.00,
                    'image' => 'https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Comfortable cotton polo shirt available in multiple colors.'
                ],
                [
                    'name' => 'Designer Sunglasses',
                    'price' => 150.00,
                    'image' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=500&q=80',
                    'description' => 'High-fashion sunglasses with UV protection.'
                ],
                 [
                    'name' => 'Leather Belt',
                    'price' => 45.00,
                    'image' => 'https://images.unsplash.com/photo-1624222247344-550fb60583dc?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Genuine leather belt with classic buckle.'
                ],
            ],
            'Home & Kitchen' => [
                [
                    'name' => 'Modern Coffee Maker',
                    'price' => 149.00,
                    'image' => 'https://images.unsplash.com/photo-1517668808822-9ebb02f2a0e6?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Programmable coffee maker with thermal carafe for hot coffee all day.'
                ],
                [
                    'name' => 'Potted Succulent Plant',
                    'price' => 24.99,
                    'image' => 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Beautiful potted succulent to add a touch of green to your home decor.'
                ],
                [
                    'name' => 'Scented Soy Candle',
                    'price' => 29.49,
                    'image' => 'https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Hand-poured soy candle with calming lavender and vanilla scent.'
                ],
                [
                    'name' => 'Ceramic Tableware Set',
                    'price' => 89.99,
                    'image' => 'https://images.unsplash.com/photo-1610701596007-11502861dcfa?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Elegant ceramic plates and bowls set for distinct dining experience.'
                ],
                [
                    'name' => 'Stand Mixer',
                    'price' => 299.00,
                    'image' => 'https://images.unsplash.com/photo-1594385263551-454378f85f31?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Powerful stand mixer for baking enthusiasts.'
                ],
                [
                    'name' => 'Non-Stick Frying Pan',
                    'price' => 39.99,
                    'image' => 'https://images.unsplash.com/photo-1584947926889-8d82126a117a?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Durable non-stick frying pan for easy cooking and cleaning.'
                ],
                [
                    'name' => 'Memory Foam Pillow',
                    'price' => 45.00,
                    'image' => 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e6?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Ergonomic memory foam pillow for better sleep support.'
                ],
                [
                    'name' => 'Robot Vacuum Cleaner',
                    'price' => 199.00,
                    'image' => 'https://images.unsplash.com/photo-1563725807-6c0716c02930?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Smart robot vacuum for automated home cleaning.'
                ],
                [
                    'name' => 'Glass Vase',
                    'price' => 20.00,
                    'image' => 'https://images.unsplash.com/photo-1581539250439-c96689b516dd?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Minimalist glass vase for fresh flower arrangements.'
                ],
                [
                    'name' => 'Throw Blanket',
                    'price' => 35.00,
                    'image' => 'https://images.unsplash.com/photo-1580327429116-2f07297e2898?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Soft organic cotton throw blanket.'
                ],
                 [
                    'name' => 'Wooden Cutting Board',
                    'price' => 29.00,
                    'image' => 'https://images.unsplash.com/photo-1626509653295-80252b47494a?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Handcrafted wooden cutting board.'
                ],
            ],
            'Books' => [
                [
                    'name' => 'Atomic Habits',
                    'price' => 14.11,
                    'image' => 'https://images.unsplash.com/photo-1592496431122-2349e0fbc666?auto=format&fit=crop&w=500&q=80',
                    'description' => 'An Easy & Proven Way to Build Good Habits & Break Bad Ones.'
                ],
                [
                    'name' => 'Concept Art Book',
                    'price' => 45.00,
                    'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=500&q=80',
                    'description' => 'A visually stunning collection of concept art and illustrations.'
                ],
                [
                    'name' => 'Sci-Fi Novel',
                    'price' => 18.00,
                    'image' => 'https://images.unsplash.com/photo-1614544048536-0d28caf77f41?auto=format&fit=crop&w=500&q=80',
                    'description' => 'A gripping science fiction novel set in a distant future.'
                ],
                [
                    'name' => 'Cookbook',
                    'price' => 25.00,
                    'image' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Delicious recipes for every home cook.'
                ],
                [
                    'name' => 'History of Art',
                    'price' => 50.00,
                    'image' => 'https://images.unsplash.com/photo-1513475303680-ce9078a93e8d?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Comprehensive guide to art history across civilizations.'
                ],
                [
                    'name' => 'Travel Guide: Japan',
                    'price' => 22.00,
                    'image' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Explore the culture and beauty of Japan.'
                ],
                [
                    'name' => 'Self-Help Classic',
                    'price' => 15.00,
                    'image' => 'https://images.unsplash.com/photo-1555239955-h6346e9df159?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Timeless advice for personal growth.'
                ],
                 [
                    'name' => 'Modern Architecture',
                    'price' => 60.00,
                    'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Visual tour of modern architectural marvels.'
                ],
            ],
            'Sports & Outdoors' => [
                [
                    'name' => 'Basketball',
                    'price' => 24.99,
                    'image' => 'https://images.unsplash.com/photo-1519861531473-920026393112?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Performance outdoor basketball with superior grip and durability.'
                ],
                [
                    'name' => 'Yoga Mat',
                    'price' => 35.00,
                    'image' => 'https://images.unsplash.com/photo-1592432678010-e29171f540c7?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Non-slip yoga mat for all types of yoga and pilates exercises.'
                ],
                [
                    'name' => 'Dumbbell Set',
                    'price' => 89.99,
                    'image' => 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Adjustable dumbbell set for home gym strength training.'
                ],
                [
                    'name' => 'Tennis Racket',
                    'price' => 120.00,
                    'image' => 'https://images.unsplash.com/photo-1622279456969-183d8fa6b649?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Professional grade tennis racket for competitive play.'
                ],
                [
                    'name' => 'Hiking Backpack',
                    'price' => 80.00,
                    'image' => 'https://images.unsplash.com/photo-1502920393959-1e2474f88062?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Durable hiking backpack with plenty of storage.'
                ],
                [
                    'name' => 'Running Water Bottle',
                    'price' => 15.00,
                    'image' => 'https://images.unsplash.com/photo-1602143407151-5dcba6629e41?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Ergonomic water bottle for runners.'
                ],
                [
                    'name' => 'Camping Tent',
                    'price' => 150.00,
                    'image' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Spacious camping tent for 4 people.'
                ],
                [
                    'name' => 'Skateboard',
                    'price' => 65.00,
                    'image' => 'https://images.unsplash.com/photo-1520045864981-8d49233101bf?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Complete skateboard with custom graphic deck.'
                ],
                 [
                    'name' => 'Surfboard',
                    'price' => 350.00,
                    'image' => 'https://images.unsplash.com/photo-1531722569936-825d3fa9e925?auto=format&fit=crop&w=500&q=80',
                    'description' => 'High performance surfboard.'
                ],
            ],
            'Beauty & Personal Care' => [
                [
                    'name' => 'Luxury Face Cream',
                    'price' => 55.00,
                    'image' => 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Hydrating face cream for radiant skin.'
                ],
                [
                    'name' => 'Organic Shampoo',
                    'price' => 22.00,
                    'image' => 'https://images.unsplash.com/photo-1608248597279-f99d160bfbc8?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Sulfate-free organic shampoo for healthy hair.'
                ],
                [
                    'name' => 'Lipstick Set',
                    'price' => 30.00,
                    'image' => 'https://images.unsplash.com/photo-1586495777744-4413f21062dc?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Set of vibrant matte lipsticks.'
                ],
                [
                    'name' => 'Perfume Bottle',
                    'price' => 85.00,
                    'image' => 'https://images.unsplash.com/photo-1594035910387-fea477942698?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Elegant floral fragrance for women.'
                ],
                [
                    'name' => 'Makeup Brush Kit',
                    'price' => 40.00,
                    'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdd403348?auto=format&fit=crop&w=500&q=80',
                    'description' => 'Professional makeup brush set.'
                ],
            ]
        ];

        foreach ($catalog as $categoryName => $products) {
            // Create or Find Category
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName)
            ]);

            // Create Products
            foreach ($products as $productData) {
                Product::create([
                    'name' => $productData['name'],
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'image' => $productData['image'],
                    'stock' => rand(10, 100), // Random stock
                    'category_id' => $category->id,
                    'is_active' => true
                ]);
            }
        }
    }
}
