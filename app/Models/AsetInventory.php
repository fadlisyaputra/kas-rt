<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetInventory extends Model
{
    use HasFactory;
    protected $fillable = ['asset_code', 'name', 'category', 'total_qty', 'available_qty', 'condition', 'notes'];

    public function loans()
    {
        return $this->hasMany(AsetLoan::class);
    }
}
