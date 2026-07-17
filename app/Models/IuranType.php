<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IuranType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'amount',
        'period_type',
        'description',
        'is_active',
        'iuran_category_id',
    ];

    public function payments()
    {
        return $this->hasMany(IuranPayment::class);
    }

    public function category()
    {
        return $this->belongsTo(IuranCategory::class, 'iuran_category_id');
    }
}
