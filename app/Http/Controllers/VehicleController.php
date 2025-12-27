<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('vehicleType')->get();
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $types = VehicleType::all();
        return view('vehicles.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'serial_number'  => 'required|unique:vehicles,serial_number',
            'brand'          => 'required|string|max:100',
            'model'          => 'required|string|max:100',
            'vehicletype_id' => 'required|exists:vehicle_types,id',
        ]);

        Vehicle::create($validated);
        return redirect()->route('vehicles.index')
                         ->with('success', 'Data kendaraan berhasil ditambahkan');
    }

    public function edit(Vehicle $vehicle)
    {
        $types = VehicleType::all();
        return view('vehicles.edit', compact('vehicle', 'types'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            // Abaikan ID saat ini agar tidak dianggap duplikat saat edit
            'serial_number'  => 'required|unique:vehicles,serial_number,' . $vehicle->id,
            'brand'          => 'required|string|max:100',
            'model'          => 'required|string|max:100',
            'vehicletype_id' => 'required|exists:vehicle_types,id',
        ]);

        // EKSEKUSI UPDATE (Sebelumnya bagian ini terlewat)
        $vehicle->update($validated);

        return redirect()->route('vehicles.index')
                         ->with('success', 'Data kendaraan berhasil diperbarui');
    }

    public function show(Vehicle $vehicle)
    {
        // Perbaikan: variabel yang dipassing harus singular sesuai compact
        return view('vehicles.delete', compact('vehicle'));
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')
                         ->with('success', 'Data kendaraan berhasil dihapus');
    }
}