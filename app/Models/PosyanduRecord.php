<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosyanduRecord extends Model
{
    use HasFactory;
    protected $fillable = ['category', 'patient_name', 'parent_or_family_name', 'age_months_or_years', 'weight_kg', 'height_cm', 'blood_pressure', 'health_notes', 'checkup_date', 'recorded_by'];

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
