<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Relasi: Satu Brand memiliki banyak Kendaraan (Vehicle)
     * Honda punya Brio, HRV, Vario dll
     */
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }
}