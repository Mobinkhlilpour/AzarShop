<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class ActiveCode extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'code', 'expired_at'];

    public $timestamps = false;

    public static function generateCode($user)
    {
        self::where('user_id', $user->id)->delete();

        $code = random_int(100000, 999999);
        $expiredAt = now()->addMinutes(5); // کد ۵ دقیقه معتبر است

        self::create([
            'user_id' => $user->id,
            'code' => $code,
            'expired_at' => $expiredAt,
        ]);

        return $code;
    }

    public static function verifyCode($user, $code)
    {
        $record = self::where('user_id', $user->id)
            ->where('code', $code)
            ->first();

        if (! $record) return false;

        if (Carbon::now()->greaterThan($record->expired_at)) {
            $record->delete();
            return false;
        }

        $record->delete(); // کد یکبار مصرف
        return true;
    }
}
