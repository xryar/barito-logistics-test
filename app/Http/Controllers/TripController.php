<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Trip;
use App\Models\Truck;
use Illuminate\Http\Request;

class TripController extends Controller
{

    public function index()
    {
        $trips = Trip::with(['truck', 'driver'])->get();
        return view('trips.index', compact('trips'));
    }

    public function create()
    {
        $trucks = Truck::all();
        $drivers = Driver::all();

        return view('trips.create', compact('trucks', 'drivers'));
    }
    
    public function store(Request $request)
    {
        $validate = $request->validate([
            'truck_id' => 'required|exist:trucks,id',
            'driver_id' => 'required|exist:drivers,id',
            'start_location' => 'required|string',
            'end_location' => 'required|string',
            'distance' => 'required|numeric',
            'trip_date' => 'required|date',
        ]);

        Trip::create($validate);

        return redirect()->route('trips.index')
        ->with('success', 'Trip berhasil ditambahkan');
    }

    public function tripsByDriver($driverId)
    {
        $trips = Trip::with(['truck', 'driver'])
        ->where('driver_id', $driverId)
        ->get();

        return view('trips.index', compact('trips'));
    }

    public function edit($id)
    {
        $trip = Trip::findOrFail($id);
        $trucks = Truck::all();
        $drivers = Driver::all();

        return view('trips.edit', compact('trip', 'trucks', 'drivers'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'truck_id' => 'required|exists:trucks,id',
            'driver_id' => 'required|exists:drivers,id',
            'start_location' => 'required|string',
            'end_location' => 'required|string',
            'distance' => 'required|numeric',
            'trip_date' => 'required|date',
        ]);

        Trip::findOrFail($id)->update($validated);
        return redirect()->route('trips.index');
    }

    public function destroy($id)
    {
        Trip::findOrFail($id)->delete($id);
        return redirect()->route('trips.index');
    }
}
