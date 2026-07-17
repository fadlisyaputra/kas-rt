<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankSampahEntry extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'waste_type', 'weight_kg', 'price_per_kg', 'total_amount', 'entry_date', 'notes', 'recorded_by'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
