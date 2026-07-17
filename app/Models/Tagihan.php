<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'iuran_type_id',
        'period_month',
        'period_year',
        'amount',
        'status',
        'iuran_payment_id',
    ];

    /**
     * Get Indonesian month name.
     */
    public function getMonthNameAttribute()
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $months[$this->period_month] ?? '';
    }

    /**
     * Relasi ke User (Warga)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Jenis Iuran (IuranType)
     */
    public function iuranType()
    {
        return $this->belongsTo(IuranType::class);
    }

    /**
     * Relasi ke Bukti Pembayaran (IuranPayment)
     */
    public function iuranPayment()
    {
        return $this->belongsTo(IuranPayment::class);
    }
}
