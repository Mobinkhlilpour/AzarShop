<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $categories = DB::table('categories')->pluck('id')->toArray();

        $brands = ['Nike', 'Adidas', 'Puma', 'Zara', 'H&M', 'Apple', 'Samsung', 'Sony', 'Asus', 'Lenovo'];

        $titles = [
            'تی‌شرت مردانه', 'پیراهن زنانه', 'کفش اسپرت', 'کفش رسمی', 'شلوار جین',
            'لباس بچگانه', 'کت تک مردانه', 'هودی اسپرت', 'مانتو زنانه', 'ساعت مچی',
            'کلاه زمستانی', 'شلوارک ورزشی', 'کفش مدرسه', 'کیف دستی زنانه', 'کیف دوشی',
            'لباس نوزاد', 'پالتو زنانه', 'کفش کتانی', 'شلوار اسلش', 'کاپشن زمستانه'
        ];

        for ($i = 0; $i < 40; $i++) {

            $title = $titles[array_rand($titles)];
            $categoryId = $categories[array_rand($categories)];
            $basePrice = rand(200000, 5000000);

            // 50 درصد محصولات تخفیف داشته باشند
            $discount = rand(0, 1) ? rand(50000, $basePrice - 100000) : null;

            DB::table('products')->insert([
                'category_id' => $categoryId,
                'title' => $title,
                'slug' => Str::slug($title . '-' . uniqid()),
                'description' => $title . ' - توضیحات تست برای محصول.',
                'brand' => $brands[array_rand($brands)],
                'gender' => ['مردانه', 'زنانه', 'مردانه و زنانه', 'بچگانه'][rand(0, 3)],
                'price' => $basePrice,
                'discount_price' => $discount,
                'status' => true,
                'position' => rand(1, 100),
                'main_image' => 'product-placeholder.jpg',

                'attributes' => json_encode([
                    'material' => ['پنبه', 'کتان', 'پلی‌استر', 'چرم'][rand(0,3)],
                ]),

                'stock' => rand(0, 80),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
