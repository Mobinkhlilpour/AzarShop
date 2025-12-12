<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;
    protected $table = 'Settings';
    protected $fillable =
        [
            'site_name',

            'phone' ,

            'email'  ,

            'address'  ,

            'logo'  ,

            'instagram' ,

            'telegram'  ,

            'whatsapp'  ,

            'shipping_price' ,

        ];
}
