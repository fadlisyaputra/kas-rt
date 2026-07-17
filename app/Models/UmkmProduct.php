<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UmkmProduct extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'store_name', 'product_name', 'category', 'price', 'description', 'whatsapp_number', 'location', 'image', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
