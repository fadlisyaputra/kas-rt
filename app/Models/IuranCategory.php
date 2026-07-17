<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IuranCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'target_warga',
    ];

    public function iuranTypes()
    {
        return $this->hasMany(IuranType::class, 'iuran_category_id');
    }
}
