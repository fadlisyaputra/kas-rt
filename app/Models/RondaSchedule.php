<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RondaSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_date', 'day_name', 'start_time', 'end_time', 'shift_group', 'notes'
    ];

    protected $casts = [
        'schedule_date' => 'date',
    ];

    // Relasi ke warga yang ditugaskan (melalui ronda_members)
    public function members()
    {
        return $this->belongsToMany(User::class, 'ronda_members', 'ronda_schedule_id', 'user_id')
                    ->withTimestamps();
    }

    // Relasi ke data absensi
    public function attendances()
    {
        return $this->hasMany(RondaAttendance::class, 'ronda_schedule_id');
    }

    // Relasi ke laporan kegiatan
    public function reports()
    {
        return $this->hasMany(RondaReport::class, 'ronda_schedule_id');
    }

    // Helper: absensi dari user tertentu untuk jadwal ini
    public function attendanceFor($userId)
    {
        return $this->attendances()->where('user_id', $userId)->first();
    }

    // Helper: apakah jadwal sudah lewat?
    public function isPast()
    {
        return $this->schedule_date->isPast();
    }

    // Helper: apakah jadwal hari ini?
    public function isToday()
    {
        return $this->schedule_date->isToday();
    }

    // Helper: apakah jadwal mendatang?
    public function isUpcoming()
    {
        return $this->schedule_date->isFuture();
    }
}
