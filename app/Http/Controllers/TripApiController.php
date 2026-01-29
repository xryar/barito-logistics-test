<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;

class TripApiController extends Controller
{
    public function index()
    {
        $trips = Trip::with(['truck', 'driver'])->get();

        $response = $trips->map(function ($trip) {
            return [
                'trip_id' => $trip->id,
                'truck' => [
                    'license_plate' => $trip->truck->license_plate ?? null,
                    'model' => $trip->truck->model ?? null,
                ],
                'driver' => [
                    'name' => $trip->driver->name ?? null,
                ],
                'start_location' => $trip->start_location,
                'end_location' => $trip->end_location,
                'distance' => $trip->distance,
                'trip_date' => $trip->trip_date,
            ];
        });

        return response()->json($response, 200, [], JSON_PRETTY_PRINT);
    }
}
