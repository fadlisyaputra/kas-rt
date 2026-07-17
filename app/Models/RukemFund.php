<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RukemFund extends Model
{
    use HasFactory;
    protected $fillable = ['type', 'user_id', 'deceased_name', 'amount', 'transaction_date', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
