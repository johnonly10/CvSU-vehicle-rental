<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class clientCarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::where('vehicle_type', 'cars')
                   ->where('status', 'available')
                   ->paginate(9);
        $motors = Car::where('vehicle_type', 'motor')
                     ->where('status', 'available')
                     ->paginate(9);
        $vans = Car::where('vehicle_type', 'van')
                   ->where('status', 'available')
                   ->paginate(9);

        return view('cars.cars', compact('cars', 'motors', 'vans'));
    }


    public function allVehicles($type = null)
    {
        if ($type) {
            if (!in_array($type, ['cars', 'motor', 'van'])) {
                abort(404, 'Invalid Vehicle Type');
            }

            $vehicles = Car::where('vehicle_type', $type)
                        ->where('status', 'available')
                        ->paginate(100);

            $vehicleTitles = [
                'cars' => 'Cars',
                'motor' => 'Motors',
                'van' => 'Vans',
            ];

            $title = $vehicleTitles[$type] ?? 'Vehicles';

            return view('cars.all', compact('vehicles', 'title', 'type'));
        } else {
            $vehicles = Car::where('status', 'available')->paginate(100);

            $title = 'All Vehicles';

            return view('cars.all', compact('vehicles', 'title', 'type'));
        }
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
