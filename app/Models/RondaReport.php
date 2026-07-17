<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RondaReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'ronda_schedule_id', 'user_id', 'kondisi',
        'kondisi_lingkungan', 'kejadian', 'catatan',
    ];

    public static $kondisiLabels = [
        'aman'    => 'Aman',
        'waspada' => 'Waspada',
        'darurat' => 'Darurat',
    ];

    public function schedule()
    {
        return $this->belongsTo(RondaSchedule::class, 'ronda_schedule_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kondisiColor()
    {
        return match($this->kondisi) {
            'aman'    => 'success',
            'waspada' => 'warning',
            'darurat' => 'danger',
            default   => 'secondary',
        };
    }

    public function kondisiIcon()
    {
        return match($this->kondisi) {
            'aman'    => 'fa-shield-check',
            'waspada' => 'fa-triangle-exclamation',
            'darurat' => 'fa-circle-exclamation',
            default   => 'fa-circle-info',
        };
    }
}
