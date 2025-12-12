<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            // ۱. مدیر اصلی سایت
            ['نام مدیر',      '09111111111', true],

            // ۲. ۲۹ کاربر عادی با اسم و شماره واقعی ایرانی
            ['علی رضایی',      '09121234567', false],
            ['زهرا محمدی',     '09129876543', false],
            ['محمد حسینی',     '09351234567', false],
            ['فاطمه احمدی',    '09901234567', false],
            ['حسین کاظمی',     '09171234568', false],
            ['مریم نوری',      '09381234568', false],
            ['رضا شریفی',      '09191234569', false],
            ['سارا کریمی',     '09031234567', false],
            ['امیرحسین مرادی', '09151234570', false],
            ['نازنین بیاتی',  '09391234569', false],
            ['مهدی یوسفی',     '09181234571', false],
            ['الناز شاکری',    '09911234567', false],
            ['پوریا موسوی',    '09131234572', false],
            ['مهسا رحمانی',    '09371234568', false],
            ['کیانوش اکبری',   '09161234573', false],
            ['شیدا قاسمی',     '09021234567', false],
            ['بهنام جعفری',    '09361234570', false],
            ['لیلا صادقی',     '09141234574', false],
            ['آرش تیموری',     '09921234568', false],
            ['نسترن پوراحمد', '09191234575', false],
            ['سامان خلیلی',    '09381234571', false],
            ['بیتا رمضانی',     '09011234567', false],
            ['فرهاد زارعی',    '09171234576', false],
            ['رها فلاح',       '09931234569', false],
            ['امیرعلی نصیری',  '09151234577', false],
            ['غزل حیدری',      '09391234572', false],
            ['میلاد کرمی',     '09181234578', false],
            ['یاسمین رضوی',    '09041234567', false],
            ['دانیال طاهری',   '09351234573', false],
            ['سحر قنبری',      '09121234579', false],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['phone_number' => $user[1]],
                [
                    'name'        => $user[0],
                    'phone_number'=> $user[1],
                    'is_manager'  => $user[2],
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]
            );
        }


        // \App\Models\User::factory(29)->create();
    }
}
