<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KoperasiSaving extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'type', 'amount', 'transaction_date', 'notes'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
