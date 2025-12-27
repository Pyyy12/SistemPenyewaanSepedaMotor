<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $table = 'vehicles';

    protected $fillable = [
        'serial_number',
        'brand',
        'model',
        'vehicletype_id',
    ];

    /**
     * Relasi:
     * Banyak kendaraan dimiliki oleh satu jenis kendaraan
     */
    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, 'vehicletype_id');
    }

    /**
     * Relasi:
     * Satu kendaraan dapat memiliki banyak transaksi sewa
     */
    public function rents()
    {
        return $this->hasMany(Rent::class, 'vehicle_id');
    }
}
