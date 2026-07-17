<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanEvent extends Model
{
    use HasFactory;
    protected $fillable = ['event_name', 'category', 'event_datetime', 'location', 'budget', 'description', 'status', 'created_by'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
