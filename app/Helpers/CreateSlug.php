<?php

namespace App\Helpers;

class CreateSlug
{
    /**
     * تولید slug فارسی یا ترکیبی
     *
     * @param string $string
     * @return string
     */
    public static function persian(string $string): string
    {
        // حذف کاراکترهای غیر مجاز
        $string = preg_replace('/[^\p{L}\p{N}\s-]+/u', '', $string);
        // جایگزینی فاصله با -
        $string = preg_replace('/[\s]+/u', '-', $string);
        // تبدیل به حروف کوچک
        return mb_strtolower($string);
    }
}
