<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RondaAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'ronda_schedule_id', 'user_id', 'status',
        'attendance_time', 'notes',
        'substitute_user_id', 'substitute_reason',
    ];

    protected $casts = [
        'attendance_time' => 'datetime',
    ];

    // Status label mapping
    public static $statusLabels = [
        'hadir'       => 'Hadir',
        'izin'        => 'Izin',
        'sakit'       => 'Sakit',
        'tidak_hadir' => 'Tidak Hadir',
    ];

    public function schedule()
    {
        return $this->belongsTo(RondaSchedule::class, 'ronda_schedule_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function substituteUser()
    {
        return $this->belongsTo(User::class, 'substitute_user_id');
    }

    // Badge color helper
    public function statusColor()
    {
        return match($this->status) {
            'hadir'       => 'success',
            'izin'        => 'warning',
            'sakit'       => 'info',
            'tidak_hadir' => 'danger',
            default       => 'secondary',
        };
    }
}
