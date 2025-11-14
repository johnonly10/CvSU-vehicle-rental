<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Retrieve search inputs
        $search = $request->input('search');
        $vehicleType = $request->input('vehicle_type');

        // Start building the query
        $query = Car::query();

        // If there's a search term, filter by brand, model, engine, or price_per_day
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('brand', 'LIKE', "%{$search}%")
                  ->orWhere('model', 'LIKE', "%{$search}%")
                  ->orWhere('engine', 'LIKE', "%{$search}%")
                  ->orWhere('price_per_day', 'LIKE', "%{$search}%");
            });
        }

        // If a vehicle type is selected, filter by it
        if ($vehicleType && $vehicleType != 'all') {
            $query->where('vehicle_type', $vehicleType);
        }

        // Paginate the results
        $cars = $query->paginate(10)->withQueryString();

        return view('admin.cars', compact('cars', 'search', 'vehicleType'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.createCar');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'engine' => 'required|string|max:255',
            'license_number' => 'required|string|max:255|unique:cars,license_number',
            'price_per_day' => 'required|numeric|min:0',
            'seater' => 'required|integer|min:1|max:20',
            'status' => 'required|in:available,unavailable',
            'stars' => 'required|integer|min:1|max:5',
            'vehicle_type' => 'required|in:cars,motor,van',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10240'
        ]);
    
        if ($request->hasFile('image')) {
            $imageName = Str::slug($validatedData['brand'] . '-' . $validatedData['model'] . '-' . $validatedData['engine']) 
                         . '-' . Str::random(10) . '.' . $request->file('image')->extension();
            $request->file('image')->move(public_path('uploads'), $imageName);
            $validatedData['image'] = '/uploads/' . $imageName;
        }
    
        $encryptionController = new Encryption_DecryptionController();
        $validatedData['license_number'] = $encryptionController->customEncrypt($validatedData['license_number']);
    
        Car::create($validatedData);
    
        return redirect()->route('cars.index')->with('success', 'Car added successfully.');
    }
    
    

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
  
    public function edit(Car $car)
    {
        $car = Car::findOrFail($car->id);
        $encryptionController = new Encryption_DecryptionController();
        $car->decrypted_license_number = $encryptionController->customDecrypt($car->license_number);

        return view('admin.updateCar', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'engine' => 'required|string|max:255',
            'license_number' => 'required|string|max:255|unique:cars,license_number,' . $car->id,
            'price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:available,unavailable',
            'stars' => 'required|integer|min:1|max:5',
            'vehicle_type' => 'required|in:cars,motor,van',
            'seater' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
        ]);
    
        try {
            // Create encryption controller instance
            $encryptionController = new Encryption_DecryptionController();
            
            // Decrypt current license_number
            $currentDecryptedLicense = $encryptionController->customDecrypt($car->license_number);
            
            // Only encrypt and update license_number if it has changed
            if ($validatedData['license_number'] !== $currentDecryptedLicense) {
                $car->license_number = $encryptionController->customEncrypt($validatedData['license_number']);
            }
    
            // Update other car fields
            $car->brand = $validatedData['brand'];
            $car->model = $validatedData['model'];
            $car->engine = $validatedData['engine'];
            $car->price_per_day = $validatedData['price_per_day'];
            $car->status = $validatedData['status'];
            $car->stars = $validatedData['stars'];
            $car->vehicle_type = $validatedData['vehicle_type'];
            $car->seater = $validatedData['seater'];
    
            // Handle image upload if a new image is provided
            if ($request->hasFile('image')) {
                // Delete old image if it exists
                if ($car->image) {
                    $oldImagePath = public_path($car->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
    
                $imageName = Str::slug($validatedData['brand'] . '-' . $validatedData['model'] . '-' . $validatedData['engine'])
                             . '-' . Str::random(10) . '.' . $request->file('image')->extension();
                $request->file('image')->move(public_path('uploads'), $imageName);
    
               
                $car->image = '/uploads/' . $imageName;
            }
    
            // Save the updated car record
            $car->save();
    
            return redirect()->route('cars.index')->with('success', 'Car updated successfully.');
        } catch (\Exception $e) {
            \Log::error('Car update failed', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Failed to update car. Please try again.');
        }
    }
    
    



    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car = Car::findOrFail($car->id);
        if ($car->image) {
            // Get the filename from the image path
            $filename = basename($car->image);

            // Delete the image file from the storage
            Storage::disk('local')->delete('images/cars/' . $filename);
            $car->delete();
        }



        return redirect()->route('cars.index');
    }
}
