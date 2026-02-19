<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\NutritionLabel;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Rice Bowl Products
        $riceBowlCategory = Category::where('slug', 'rice-bowl')->first();
        
        $product1 = Product::create([
            'category_id' => $riceBowlCategory->id,
            'name' => 'Chicken Teriyaki Bowl',
            'slug' => 'chicken-teriyaki-bowl',
            'description' => 'Nasi putih dengan ayam teriyaki panggang, sayuran segar, dan saus teriyaki spesial.',
            'ingredients' => 'Nasi putih, ayam fillet, saus teriyaki, wortel, brokoli, jagung, wijen',
            'price' => 25000,
            'discount_price' => null,
            'minimum_order' => 1,
            'serving_size' => '350 gram',
            'is_healthy' => false,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => true,
            'preparation_time' => 20,
            'stock' => 50,
            'sold_count' => 127,
            'rating' => 4.8,
            'review_count' => 45,
        ]);

        $product2 = Product::create([
            'category_id' => $riceBowlCategory->id,
            'name' => 'Beef Bulgogi Bowl',
            'slug' => 'beef-bulgogi-bowl',
            'description' => 'Nasi hangat dengan irisan daging sapi bulgogi, telur setengah matang, dan sayuran kimchi.',
            'ingredients' => 'Nasi putih, daging sapi slice, saus bulgogi, telur, kimchi, daun bawang',
            'price' => 32000,
            'discount_price' => null,
            'minimum_order' => 1,
            'serving_size' => '400 gram',
            'is_healthy' => false,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => true,
            'preparation_time' => 25,
            'stock' => 40,
            'sold_count' => 89,
            'rating' => 4.9,
            'review_count' => 32,
        ]);

        $product3 = Product::create([
            'category_id' => $riceBowlCategory->id,
            'name' => 'Salmon Bowl',
            'slug' => 'salmon-bowl',
            'description' => 'Nasi dengan salmon panggang, avocado, edamame, dan saus mayo Jepang.',
            'ingredients' => 'Nasi, salmon fillet, avocado, edamame, rumput laut, saus mayo, wijen hitam',
            'price' => 45000,
            'discount_price' => 40000,
            'minimum_order' => 1,
            'serving_size' => '380 gram',
            'is_healthy' => true,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => true,
            'preparation_time' => 30,
            'stock' => 25,
            'sold_count' => 64,
            'rating' => 4.7,
            'review_count' => 28,
        ]);

        // Healthy Food Products
        $healthyCategory = Category::where('slug', 'healthy-food')->first();

        $product4 = Product::create([
            'category_id' => $healthyCategory->id,
            'name' => 'Quinoa Power Bowl',
            'slug' => 'quinoa-power-bowl',
            'description' => 'Quinoa dengan grilled chicken, berbagai sayuran segar, dan dressing lemon olive oil. Tinggi protein dan serat.',
            'ingredients' => 'Quinoa, ayam panggang, brokoli, paprika, cherry tomato, kale, almond, olive oil, lemon',
            'price' => 38000,
            'discount_price' => null,
            'minimum_order' => 1,
            'serving_size' => '350 gram',
            'is_healthy' => true,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => true,
            'preparation_time' => 25,
            'stock' => 30,
            'sold_count' => 156,
            'rating' => 4.9,
            'review_count' => 67,
        ]);

        NutritionLabel::create([
            'product_id' => $product4->id,
            'calories' => 420,
            'protein' => 32.5,
            'carbohydrates' => 45.2,
            'fat' => 12.8,
            'fiber' => 8.5,
            'sugar' => 3.2,
            'sodium' => 380,
            'cholesterol' => 65,
            'vitamins' => 'Vitamin A, C, K, B6',
            'minerals' => 'Zat besi, Kalsium, Magnesium',
            'allergens' => 'Kacang-kacangan',
            'dietary_info' => 'High protein, High fiber, Gluten-free',
        ]);

        $product5 = Product::create([
            'category_id' => $healthyCategory->id,
            'name' => 'Detox Green Salad',
            'slug' => 'detox-green-salad',
            'description' => 'Salad segar dengan mix greens, cucumber, avocado, dan tahini dressing. Rendah kalori, tinggi nutrisi.',
            'ingredients' => 'Mixed greens (romaine, arugula, spinach), cucumber, avocado, cherry tomato, quinoa, chickpeas, tahini, lemon',
            'price' => 32000,
            'discount_price' => null,
            'minimum_order' => 1,
            'serving_size' => '300 gram',
            'is_healthy' => true,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => false,
            'preparation_time' => 15,
            'stock' => 35,
            'sold_count' => 98,
            'rating' => 4.6,
            'review_count' => 41,
        ]);

        NutritionLabel::create([
            'product_id' => $product5->id,
            'calories' => 280,
            'protein' => 12.3,
            'carbohydrates' => 28.5,
            'fat' => 14.2,
            'fiber' => 10.5,
            'sugar' => 4.1,
            'sodium' => 220,
            'cholesterol' => 0,
            'vitamins' => 'Vitamin A, C, E, K, Folat',
            'minerals' => 'Zat besi, Kalsium, Kalium',
            'allergens' => 'Wijen (tahini)',
            'dietary_info' => 'Vegan, Gluten-free, Low calorie, High fiber',
        ]);

        $product6 = Product::create([
            'category_id' => $healthyCategory->id,
            'name' => 'Grilled Chicken Breast',
            'slug' => 'grilled-chicken-breast',
            'description' => 'Dada ayam panggang bumbu herbs dengan kentang panggang dan steamed broccoli. Ideal untuk diet tinggi protein.',
            'ingredients' => 'Dada ayam, kentang, brokoli, rosemary, thyme, garlic, olive oil',
            'price' => 35000,
            'discount_price' => null,
            'minimum_order' => 1,
            'serving_size' => '320 gram',
            'is_healthy' => true,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => true,
            'preparation_time' => 30,
            'stock' => 40,
            'sold_count' => 203,
            'rating' => 4.8,
            'review_count' => 89,
        ]);

        NutritionLabel::create([
            'product_id' => $product6->id,
            'calories' => 380,
            'protein' => 42.0,
            'carbohydrates' => 32.0,
            'fat' => 8.5,
            'fiber' => 5.8,
            'sugar' => 2.5,
            'sodium' => 420,
            'cholesterol' => 95,
            'vitamins' => 'Vitamin B6, B12, C, K',
            'minerals' => 'Selenium, Fosfor, Kalium',
            'allergens' => 'Tidak ada',
            'dietary_info' => 'High protein, Low fat, Low carb',
        ]);

        // Snack Box Products
        $snackBoxCategory = Category::where('slug', 'snack-box')->first();

        $product7 = Product::create([
            'category_id' => $snackBoxCategory->id,
            'name' => 'Snack Box Premium',
            'slug' => 'snack-box-premium',
            'description' => 'Paket snack lengkap: roti sandwich, risoles, lemper, kue basah, buah potong, dan air mineral.',
            'ingredients' => 'Roti sandwich (tuna/ayam), risoles ragout, lemper ayam, kue lapis, buah potong, air mineral 330ml',
            'price' => 28000,
            'discount_price' => 25000,
            'minimum_order' => 10,
            'serving_size' => '1 box',
            'is_healthy' => false,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => true,
            'preparation_time' => 120,
            'stock' => 100,
            'sold_count' => 342,
            'rating' => 4.7,
            'review_count' => 112,
        ]);

        $product8 = Product::create([
            'category_id' => $snackBoxCategory->id,
            'name' => 'Snack Box Ekonomis',
            'slug' => 'snack-box-ekonomis',
            'description' => 'Paket snack hemat: nasi box mini, pastel, kue kering, dan air mineral. Cocok untuk acara besar.',
            'ingredients' => 'Nasi box (ayam goreng + sambal goreng), pastel isi sayur, kue kering mix, air mineral 220ml',
            'price' => 18000,
            'discount_price' => null,
            'minimum_order' => 20,
            'serving_size' => '1 box',
            'is_healthy' => false,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => false,
            'preparation_time' => 150,
            'stock' => 200,
            'sold_count' => 567,
            'rating' => 4.5,
            'review_count' => 178,
        ]);

        // Tumpeng Products
        $tumpengCategory = Category::where('slug', 'tumpeng')->first();

        $product9 = Product::create([
            'category_id' => $tumpengCategory->id,
            'name' => 'Tumpeng Kuning Komplit',
            'slug' => 'tumpeng-kuning-komplit',
            'description' => 'Tumpeng nasi kuning ukuran besar dengan lauk lengkap: ayam goreng, telur, perkedel, urap, tempe orek, kerupuk.',
            'ingredients' => 'Nasi kuning (3kg), ayam goreng 8 potong, telur rebus 8, perkedel 8, urap, tempe orek, serundeng, kerupuk, sambal',
            'price' => 350000,
            'discount_price' => null,
            'minimum_order' => 1,
            'serving_size' => 'Untuk 15-20 orang',
            'is_healthy' => false,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => true,
            'preparation_time' => 240,
            'stock' => 10,
            'sold_count' => 45,
            'rating' => 4.9,
            'review_count' => 23,
        ]);

        $product10 = Product::create([
            'category_id' => $tumpengCategory->id,
            'name' => 'Tumpeng Mini',
            'slug' => 'tumpeng-mini',
            'description' => 'Tumpeng mini untuk acara kecil atau personal celebration. Lauk: ayam goreng, telur, perkedel, urap.',
            'ingredients' => 'Nasi kuning (1kg), ayam goreng 3 potong, telur rebus 3, perkedel 4, urap, kerupuk, sambal',
            'price' => 150000,
            'discount_price' => null,
            'minimum_order' => 1,
            'serving_size' => 'Untuk 5-7 orang',
            'is_healthy' => false,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => false,
            'preparation_time' => 180,
            'stock' => 15,
            'sold_count' => 78,
            'rating' => 4.8,
            'review_count' => 34,
        ]);

        // Paket Event Products
        $eventCategory = Category::where('slug', 'paket-event')->first();

        $product11 = Product::create([
            'category_id' => $eventCategory->id,
            'name' => 'Paket Meeting Corporate',
            'slug' => 'paket-meeting-corporate',
            'description' => 'Paket lengkap untuk meeting kantor: nasi box, snack, coffee break. Minimum 20 porsi.',
            'ingredients' => 'Nasi box premium (ayam/ikan), snack box, coffee, tea, juice, mineral water',
            'price' => 55000,
            'discount_price' => 50000,
            'minimum_order' => 20,
            'serving_size' => 'Per orang',
            'is_healthy' => false,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => true,
            'preparation_time' => 180,
            'stock' => 50,
            'sold_count' => 123,
            'rating' => 4.7,
            'review_count' => 67,
        ]);

        $product12 = Product::create([
            'category_id' => $eventCategory->id,
            'name' => 'Paket Gathering Komunitas',
            'slug' => 'paket-gathering-komunitas',
            'description' => 'Paket hemat untuk gathering komunitas: nasi box, snack, minuman. Minimum 30 porsi.',
            'ingredients' => 'Nasi box (ayam goreng + sayur), snack ringan, air mineral, buah potong',
            'price' => 35000,
            'discount_price' => null,
            'minimum_order' => 30,
            'serving_size' => 'Per orang',
            'is_healthy' => false,
            'is_halal' => true,
            'is_available' => true,
            'is_featured' => false,
            'preparation_time' => 240,
            'stock' => 100,
            'sold_count' => 234,
            'rating' => 4.6,
            'review_count' => 98,
        ]);
    }
}
