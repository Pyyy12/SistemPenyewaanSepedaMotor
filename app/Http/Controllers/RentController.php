<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RentController extends Controller
{
    public function index()
    {
        $rents = Rent::with('vehicle.vehicleType')->latest()->get();
        return view('rents.index', compact('rents'));
    }

    public function create()
    {
        $vehicles = Vehicle::with('rents','vehicleType')->get();
        return view('rents.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
        ]);

        $vehicle = Vehicle::with('rents','vehicleType')
                          ->findOrFail($request->vehicle_id);

        $lastRent = $vehicle->rents()->latest('order_date')->first();

        if ($lastRent) {
            $endTime = Carbon::parse($lastRent->order_date)->addHour();
            if (now()->lessThan($endTime)) {
                return back()->withErrors([
                    'vehicle_id' => 'Kendaraan masih disewa'
                ]);
            }
        }

        $price = match (strtolower($vehicle->vehicleType->type_name)) {
            'sepeda listrik' => 50000,
            'skuter listrik' => 40000,
            default => 0,
        };

        Rent::create([
            'vehicle_id' => $vehicle->id,
            'order_date' => now(),
            'duration'   => 1,
            'price'      => $price,
        ]);

        return redirect()->route('rents.index')
                         ->with('success', 'Transaksi sewa berhasil');
    }
}
