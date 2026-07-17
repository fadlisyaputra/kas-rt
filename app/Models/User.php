<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'rt_rw',
        'status_warga',
        'umur',
        'status_kk',
        'jenis_kelamin',
        'agama',
        'avatar',
        'foto_ktp',
        'is_approved',
        'no_kk',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isBendahara(): bool
    {
        return $this->role === 'bendahara';
    }

    public function isRt(): bool
    {
        return $this->role === 'rt';
    }

    public function isWarga(): bool
    {
        return $this->role === 'warga';
    }

    public function iuranPayments()
    {
        return $this->hasMany(IuranPayment::class);
    }

    public function cashTransactions()
    {
        return $this->hasMany(CashTransaction::class, 'created_by');
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class, 'author_id');
    }
}
