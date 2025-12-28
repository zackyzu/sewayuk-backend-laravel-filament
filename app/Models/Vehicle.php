<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    
    protected $guarded = [];

    // Casting agar tipe data lebih akurat saat diambil
    protected $casts = [
        'is_available' => 'boolean',
        'price_per_day' => 'integer',
    ];

    /**
     * Relasi: Kendaraan milik satu Brand
     * 
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Relasi: Kendaraan bisa memiliki banyak Transaksi (Riwayat Sewa)
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}