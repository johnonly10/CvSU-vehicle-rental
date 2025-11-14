@extends('layouts.myapp')

@section('content')
<div class="container mx-auto py-8 px-4">
    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 flex items-center bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg shadow-sm" role="alert">
            <svg class="h-6 w-6 flex-shrink-0 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span class="ml-3 text-sm font-medium">
                {{ session('success') }}
            </span>
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="mb-6 flex items-start bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg shadow-sm" role="alert">
            <svg class="h-6 w-6 flex-shrink-0 text-red-600 mt-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
            <div class="ml-3">
                <h3 class="text-sm font-semibold">Please fix the following issues:</h3>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif


    <!-- Main Content Card -->
    <div class="bg-white rounded-xl shadow border border-gray-200">
        <div class="p-6">

            <!-- Header -->
            <h1 class="text-2xl font-bold text-gray-900 mb-8">Vehicle Management</h1>
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                <a href="{{ route('cars.create') }}" class="btn btn-success d-flex align-items-center justify-content-center px-4 py-2 border-0 text-white rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-success focus:ring-offset-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Add New Vehicle
                </a>

                <form method="GET" action="{{ route('cars.index') }}" class="d-flex flex-column flex-sm-row gap-4 w-full md:w-auto">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Search Vehicle Information" 
                        class="form-control px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-success focus:border-transparent w-full sm:w-64"
                        aria-label="Search cars"
                    />
                    <select 
                        name="vehicle_type" 
                        class="form-select px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-success focus:border-transparent w-full sm:w-48 bg-white"
                        aria-label="Filter by vehicle type"
                    >
                        <option value="all">All Vehicle Types</option>
                        <option value="cars" {{ request('vehicle_type') == 'cars' ? 'selected' : '' }}>Cars</option>
                        <option value="motor" {{ request('vehicle_type') == 'motor' ? 'selected' : '' }}>Motor</option>
                        <option value="van" {{ request('vehicle_type') == 'van' ? 'selected' : '' }}>Van</option>
                    </select>
                    <button type="submit" class="btn btn-success d-flex align-items-center justify-content-center px-4 py-2 border border-success text-black rounded-lg hover-light-green transition duration-200 focus:outline-none focus:ring-2 focus:ring-success focus:ring-offset-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 me-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        Search
                    </button>
                    
                </form>
            </div>

            <!-- Cars Table -->
            <div class="overflow-x-auto">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center">Image</th>
                            <th>Brand</th>
                            <th>Model</th>
                            <th>Engine</th>
                            <th>Price Per Day</th>
                            <th>License Number</th>
                            <th>Vehicle Type</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($cars as $car)
                            <tr>
                                <td class="text-center">
                                    <div class="h-24 w-32 rounded-lg border border-gray-200 overflow-hidden mx-auto">
                                        <img src="{{ asset($car->image) }}" alt="Image of {{ $car->brand }}" class="w-full h-full object-cover" loading="lazy">
                                    </div>
                                </td>
                                <td>{{ $car->brand }}</td>
                                <td>{{ $car->model }}</td>
                                <td>{{ $car->engine }}</td>
                                <td>₱{{ number_format($car->price_per_day, 2) }}</td>
                                <td>{{ $car->decrypted_license_number }}</td>
                                <td class="text-capitalize">{{ $car->vehicle_type }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <!-- Edit Button -->
                                        <a href="{{ route('cars.edit', ['car' => $car->id]) }}" 
                                           class="btn btn-primary btn-sm" 
                                           aria-label="Edit Vehicle">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M16.5 6.5L19 9m0 0l-2.5 2.5M19 9H15" />
                                            </svg>
                                        </a>


                                        <form action="{{ route('cars.destroy', ['car' => $car->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Are you sure you want to remove this car?')"
                                                class="flex items-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" 
                                                    fill="none" stroke="currentColor" class="text-danger" stroke-width="2" 
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 6h18"/>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                    <line x1="10" y1="11" x2="10" y2="17"/>
                                                    <line x1="14" y1="11" x2="14" y2="17"/>
                                                </svg>
                                            </button>
                                        </form>
                                    
                                    
                                    
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-gray-500">No vehicles found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6 d-flex justify-content-center">
                {{ $cars->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <style>
       
        .hover-light-green:hover {
            background-color: #c0d27e !important;
            color: black !important; 
        }
        .w-33 {
            width: 33%;
        }

       
        .btn-success:hover {
            background-color: #218838;
        }


    </style>
@endpush

@push("scripts")

<script src="https://unpkg.com/heroicons@2.0.13/dist/heroicons.min.js"></script>

<script>
    function scrollToReservations() {
        window.scrollTo({
            top: 300,
            behavior: 'smooth'
        });
    }
</script>
@endpush
