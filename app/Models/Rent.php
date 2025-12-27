<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rent extends Model
{
    use HasFactory;

    protected $table = 'rents';

    protected $fillable = [
        'vehicle_id',
        'order_date',
        'duration',
        'price',
    ];

    /**
     * Relasi:
     * Banyak transaksi sewa dimiliki oleh satu kendaraan
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }
}
