<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','price','shipping_price','discount_price','status','ready_to_ship','tracking_serial'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('quantity', 'color_id', 'size_id');
    }


    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function address()
    {
        return $this->hasOneThrough(Address::class, Payment::class, 'order_id', 'id', 'id', 'address_id');
    }

    public function finalPrice()
    {
        return $this->discount_price ?? $this->price;
    }

}
