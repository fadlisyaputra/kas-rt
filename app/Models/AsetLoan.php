<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsetLoan extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'aset_inventory_id', 'qty', 'borrow_date', 'return_date_expected', 'return_date_actual', 'status', 'purpose', 'approved_by'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asset()
    {
        return $this->belongsTo(AsetInventory::class, 'aset_inventory_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
