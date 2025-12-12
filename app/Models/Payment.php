<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = ['order_id','address_id','price','resnumber','status'];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function address()
    {
        return $this->belongsTo(Address::class);
    }
}
