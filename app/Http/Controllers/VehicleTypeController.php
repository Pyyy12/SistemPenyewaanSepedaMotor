<?php

namespace App\Http\Controllers;

use App\Models\VehicleType;
use Illuminate\Http\Request;

class VehicleTypeController extends Controller
{
    public function index()
    {
        $types = VehicleType::all();
        return view('vehicle_types.index', compact('types'));
    }

    public function create()
    {
        return view('vehicle_types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_name' => 'required|string|max:100',
        ]);

        VehicleType::create($validated);
        return redirect()->route('vehicle-types.index')
                         ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(VehicleType $vehicleType)
    {
        return view('vehicle_types.edit', compact('vehicleType'));
    }

    public function update(Request $request, VehicleType $vehicleType)
    {
        $validated = $request->validate([
            'type_name' => 'required|string|max:100',
        ]);

        $vehicleType->update($validated);
        return redirect()->route('vehicle-types.index')
                         ->with('success', 'Data berhasil diperbarui');
    }

    /** Konfirmasi delete */
    public function show(VehicleType $vehicleType)
    {
        return view('vehicle_types.delete', compact('vehicleType'));
    }

    public function destroy(VehicleType $vehicleType)
    {
        $vehicleType->delete();
        return redirect()->route('vehicle-types.index')
                         ->with('success', 'Data berhasil dihapus');
    }
}
