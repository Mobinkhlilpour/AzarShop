<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'مردانه',
                'slug' => 'men',
                'image' => 'men.jpg',
                'subs' => [
                    ['name' => 'پیراهن', 'subs' => ['پیراهن روزمره', 'پیراهن رسمی', 'پیراهن ورزشی', 'پیراهن مجلسی']],
                    ['name' => 'شلوار', 'subs' => ['شلوار جین', 'شلوار رسمی', 'شلوار ورزشی', 'شلوار کوتاه']],
                    ['name' => 'کفش', 'subs' => ['کفش اسپرت', 'کفش رسمی', 'کفش راحتی', 'کفش زمستانی']],
                    ['name' => 'اکسسوری', 'subs' => ['کلاه', 'کمربند', 'ساعت', 'عینک آفتابی', 'کیف دستی']],
                ],
            ],
            [
                'name' => 'زنانه',
                'slug' => 'women',
                'image' => 'women.jpg',
                'subs' => [
                    ['name' => 'پیراهن', 'subs' => ['پیراهن روزمره', 'پیراهن مجلسی', 'پیراهن مهمانی', 'پیراهن تابستانی']],
                    ['name' => 'دامن', 'subs' => ['دامن کوتاه', 'دامن بلند', 'دامن میدی', 'دامن ماکسی']],
                    ['name' => 'شلوار', 'subs' => ['شلوار جین', 'شلوار رسمی', 'شلوار راحتی', 'شلوارک']],
                    ['name' => 'کفش', 'subs' => ['کفش اسپرت', 'کفش پاشنه‌دار', 'صندل', 'چکمه']],
                    ['name' => 'اکسسوری', 'subs' => ['کیف', 'کمربند', 'کلاه', 'گردنبند', 'دستبند']],
                ],
            ],
            [
                'name' => 'بچه‌گانه',
                'slug' => 'kids',
                'image' => 'kids.jpg',
                'subs' => [
                    ['name' => 'پسرانه', 'subs' => ['تی‌شرت', 'شلوار', 'کفش', 'ژاکت']],
                    ['name' => 'دخترانه', 'subs' => ['پیراهن', 'دامن', 'کفش', 'بلوز']],
                    ['name' => 'نوزاد', 'subs' => ['ست لباس نوزاد', 'شلوار و بلوز', 'کلاه و جوراب', 'پتو']],
                ],
            ],
            [
                'name' => 'ورزشی',
                'slug' => 'sports',
                'image' => 'sports.jpg',
                'subs' => [
                    ['name' => 'لباس ورزشی مردانه', 'subs' => ['تی‌شرت', 'شلوارک', 'کفش ورزشی', 'سویشرت']],
                    ['name' => 'لباس ورزشی زنانه', 'subs' => ['تاپ', 'شلوارک', 'کفش ورزشی', 'سویشرت']],
                    ['name' => 'لوازم جانبی', 'subs' => ['کفش فوتبال', 'دستکش', 'کلاه', 'بطری آب']],
                ],
            ],
            [
                'name' => 'اکسسوری و کیف',
                'slug' => 'accessories',
                'image' => 'accessories.jpg',
                'subs' => [
                    ['name' => 'کیف', 'subs' => ['کیف دستی', 'کیف دوشی', 'کیف لپ‌تاپ', 'کیف مدرسه']],
                    ['name' => 'کمربند', 'subs' => ['چرم', 'پارچه‌ای', 'ورزشی']],
                    ['name' => 'کلاه', 'subs' => ['کلاه آفتابی', 'کلاه زمستانی', 'کلاه اسپرت']],
                    ['name' => 'ساعت', 'subs' => ['ساعت مچی مردانه', 'ساعت مچی زنانه']],
                ],
            ],
        ];

        foreach ($categories as $parent) {
            $parentId = DB::table('categories')->insertGetId([
                'name' => $parent['name'],
                'slug' => $parent['slug'],
                'parent_id' => null,
                'image' => $parent['image'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($parent['subs'] as $sub) {
                $subId = DB::table('categories')->insertGetId([
                    'name' => $sub['name'],
                    'slug' => Str::slug($sub['name'] . '-' . $parentId), // یکتا با parentId
                    'parent_id' => $parentId,
                    'image' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                foreach ($sub['subs'] as $child) {
                    DB::table('categories')->insert([
                        'name' => $child,
                        'slug' => Str::slug($child . '-' . $subId . '-' . uniqid()), // یکتا با subId + uniqid
                        'parent_id' => $subId,
                        'image' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }
}
