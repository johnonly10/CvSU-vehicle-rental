@extends('layouts.myapp')
@section('content')
    <div class="my-20 flex flex-col justify-center items-center mx-auto max-w-screen-xl ">
        <form class="w-full" action="{{ route('cars.update', ['car' => $car->id]) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="md:w-2/3 w-5/6 md:px-24 px-4 pb-8 mx-auto mt-2 space-y-12 bg-white border-2 border-gray-600 rounded-md">
                <div class="border-b border-gray-900/10 pb-12">
                    <h2 class="mt-2 text-center font-bold text-lg leading-7 text-gray-900">Updating the car: <span
                            class=""> {{ $car->brand }} {{ $car->model }} {{ $car->engine }}</span></h2>

                    <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                        <!-- Brand Field -->
                        <div class="sm:col-span-3">
                            <label for="brand" class="block text-sm font-medium leading-6 text-gray-900">Brand</label>
                            <div class="mt-2">
                                <input type="text" name="brand" id="brand" value="{{ old('brand', $car->brand) }}"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 
                                    ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset 
                                    focus:ring-pr-400 sm:text-sm sm:leading-6">
                            </div>
                            @error('brand')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Model Field -->
                        <div class="sm:col-span-3">
                            <label for="model" class="block text-sm font-medium leading-6 text-gray-900">Model</label>
                            <div class="mt-2">
                                <input type="text" name="model" id="model" value="{{ old('model', $car->model) }}"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 
                                    ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset 
                                    focus:ring-pr-400 sm:text-sm sm:leading-6">
                            </div>
                            @error('model')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Engine Field -->
                        <div class="sm:col-span-2 sm:col-start-1">
                            <label for="engine" class="block text-sm font-medium leading-6 text-gray-900">Engine</label>
                            <div class="mt-2">
                                <input type="text" name="engine" id="engine" value="{{ old('engine', $car->engine) }}"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 
                                    ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset 
                                    focus:ring-pr-400 sm:text-sm sm:leading-6">
                            </div>
                            @error('engine')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- License Number Field -->
                        <div class="sm:col-span-2">
                            <label for="license_number" class="block text-sm font-medium leading-6 text-gray-900">License Number</label>
                            <div class="mt-2">
                                <input type="text" name="license_number" id="license_number" 
                                    value="{{ old('license_number', $car->decrypted_license_number) }}"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 
                                    ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset 
                                    focus:ring-pr-400 sm:text-sm sm:leading-6">
                            </div>
                            @error('license_number')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>


                        <!-- Price Per Day Field -->
                        <div class="sm:col-span-2">
                            <label for="price_per_day" class="block text-sm font-medium leading-6 text-gray-900">Price per
                                day</label>
                            <div class="mt-2">
                                <input type="text" name="price_per_day" id="price_per_day"
                                    value="{{ old('price_per_day', $car->price_per_day) }}"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 
                                    ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset 
                                    focus:ring-pr-400 sm:text-sm sm:leading-6">
                            </div>
                            @error('price_per_day')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Vehicle Type Field -->
                        <div class="sm:col-span-3">
                            <label for="vehicle_type" class="block text-sm font-medium leading-6 text-gray-900">
                                Vehicle Type
                            </label>
                            <div class="mt-2">
                                <select
                                    id="vehicle_type"
                                    name="vehicle_type"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 
                                    ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-pr-400 sm:text-sm 
                                    sm:leading-6"
                                    required
                                >
                                    <option value="">-- Select Vehicle Type --</option>
                                    <option value="cars" {{ old('vehicle_type', $car->vehicle_type) == 'cars' ? 'selected' : '' }}>Cars</option>
                                    <option value="motor" {{ old('vehicle_type', $car->vehicle_type) == 'motor' ? 'selected' : '' }}>Motor</option>
                                    <option value="van" {{ old('vehicle_type', $car->vehicle_type) == 'van' ? 'selected' : '' }}>Van</option>
                                </select>
                            </div>
                            @error('vehicle_type')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Vehicle Stars Field -->
                        <div class="sm:col-span-3">
                            <label for="stars" class="block text-sm font-medium leading-6 text-gray-900">Vehicle Stars</label>
                            <div class="mt-2">
                                <select 
                                    id="stars" 
                                    name="stars"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 
                                    ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-pr-400 sm:max-w-xs 
                                    sm:text-sm sm:leading-6"
                                >
                                    <option disabled {{ old('stars', $car->stars) ? '' : 'selected' }}>Select Stars</option>
                                    <option value="1" {{ old('stars', $car->stars) == '1' ? 'selected' : '' }}>1/5</option>
                                    <option value="2" {{ old('stars', $car->stars) == '2' ? 'selected' : '' }}>2/5</option>
                                    <option value="3" {{ old('stars', $car->stars) == '3' ? 'selected' : '' }}>3/5</option>
                                    <option value="4" {{ old('stars', $car->stars) == '4' ? 'selected' : '' }}>4/5</option>
                                    <option value="5" {{ old('stars', $car->stars) == '5' ? 'selected' : '' }}>5/5</option>
                                </select>
                            </div>
                            @error('stars')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Seater Field -->
                        <div class="sm:col-span-2">
                            <label for="seater" class="block text-sm font-medium leading-6 text-gray-900">Seater</label>
                            <div class="mt-2">
                                <input type="number" name="seater" id="seater"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 
                                    ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset 
                                    focus:ring-pr-400 sm:text-sm sm:leading-6"
                                    value="{{ old('seater', $car->seater) }}">
                            </div>
                            @error('seater')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Status Field -->
                        <div class="sm:col-span-2">
                            <label for="status" class="block text-sm font-medium leading-6 text-gray-900">Status</label>
                            <div class="mt-2">
                                <select id="status" name="status"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 
                                    ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-pr-400 sm:max-w-xs 
                                    sm:text-sm sm:leading-6">
                                    <option value="available" {{ old('status', $car->status) == 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="unavailable" {{ old('status', $car->status) == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                                </select>
                            </div>
                            @error('status')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                     
                     
                        <!-- Cover Photo Field -->
                        <div class="col-span-full">
                            <label for="cover-photo" class="block text-sm font-medium leading-6 text-gray-900">Cover photo</label>
                            <div class="flex justify-center px-6 py-10 mt-2 border border-dashed rounded-lg border-gray-900/25">
                                <div class="text-center">
                                    <div class="relative">
                                        <img id="preview" class="{{ $car->image ? '' : 'hidden' }} max-w-xs mx-auto mb-4 rounded-lg" 
                                             src="{{ $car->image ? asset($car->image) : '' }}" alt="Vehicle preview">
                                        <button type="button" onclick="removeImage()" id="removeButton" 
                                                class="absolute p-1 text-white bg-red-500 rounded-full -top-2 -right-2 hover:bg-red-600 {{ $car->image ? '' : 'hidden' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" 
                                                 viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    <svg id="uploadIcon" class="{{ $car->image ? 'hidden' : '' }} w-12 h-12 mx-auto text-gray-300" 
                                         viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 
                                        6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 
                                        .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 
                                        1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 
                                        1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 
                                        0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" />
                                    </svg>
                                    <div id="uploadText" class="{{ $car->image ? 'hidden' : '' }} mt-4">
                                        <div class="flex text-sm leading-6 text-gray-600">
                                            <label for="file-upload" 
                                                   class="relative font-semibold bg-white rounded-md cursor-pointer text-pr-400 
                                                   focus-within:outline-none focus-within:ring-2 focus-within:ring-pr-400 
                                                   focus-within:ring-offset-2 hover:text-pr-400">
                                                <span>Upload a file</span>
                                                <input id="file-upload" name="image" type="file" class="sr-only" 
                                                       accept="image/*" onchange="previewImage(this)">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs leading-5 text-gray-600">PNG, JPG, GIF up to 10MB</p>
                                    </div>
                                </div>
                            </div>
                            @error('image')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Uncomment and adjust the Insurance Status field if needed --}}
                        {{-- 
                        <div class="sm:col-span-3">
                            <label for="insurance_status" class="block text-sm font-medium leading-6 text-gray-900">Insurance</label>
                            <div class="mt-2">
                                <select id="insurance_status" name="insurance_status"
                                    class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 
                                    ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-pr-400 sm:max-w-xs 
                                    sm:text-sm sm:leading-6">
                                    <option value="active" {{ old('insurance_status', $car->insurance_status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="pending" {{ old('insurance_status', $car->insurance_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="expired" {{ old('insurance_status', $car->insurance_status) == 'expired' ? 'selected' : '' }}>Expired</option>
                                </select>
                            </div>
                            @error('insurance_status')
                                <span class="text-red-500">{{ $message }}</span>
                            @enderror
                        </div> 
                        --}}

                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="flex items-center justify-center mb-6 gap-x-6">
                    <a href="{{ route('cars.index') }}"
                        class="w-20 p-1 text-sm font-semibold leading-6 text-center text-gray-900 border-2 
                        border-success rounded-md bg-light hover-light-green">Cancel</a>
                    <button type="submit"
                        class="w-1/3 px-3 py-2 text-sm font-semibold text-white rounded-md shadow-sm 
                        bg-success hover-light-green focus:outline-none focus:ring-2 
                        focus:ring-success focus:ring-offset-2">Save</button>
                </div>

            </div>
        </form>
    </div>
@endsection

@push("scripts")

<script>
    function previewImage(input) {
        const preview = document.getElementById('preview');
        const uploadIcon = document.getElementById('uploadIcon');
        const removeButton = document.getElementById('removeButton');
        const uploadText = document.getElementById('uploadText');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                removeButton.classList.remove('hidden');
                uploadIcon.classList.add('hidden');
                uploadText.classList.add('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    function removeImage() {
        const preview = document.getElementById('preview');
        const uploadIcon = document.getElementById('uploadIcon');
        const removeButton = document.getElementById('removeButton');
        const fileInput = document.getElementById('file-upload');
        const uploadText = document.getElementById('uploadText');
        
        preview.src = '';
        preview.classList.add('hidden');
        removeButton.classList.add('hidden');
        uploadIcon.classList.remove('hidden');
        uploadText.classList.remove('hidden');
        fileInput.value = '';
    }
</script>
@endpush
