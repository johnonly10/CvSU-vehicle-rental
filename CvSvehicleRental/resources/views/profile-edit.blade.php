@extends('layouts.myapp')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="px-8 py-6 border-b border-gray-200">
                <h2 class="text-3xl font-bold text-gray-900">Edit Profile</h2>
            </div>

            <div class="px-8 py-6">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex">
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex">
                            <div class="ml-3">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li class="text-sm text-red-800">{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="flex items-center space-x-6">
                        <div class="shrink-0">
                            <div class="relative h-32 w-32">
                                <img id="preview-image" src="{{ $user->avatar ? asset($user->avatar) : asset('images/avatars/default.png') }}" 
                                     alt="Profile Photo" 
                                     class="h-32 w-32 object-cover rounded-full ring-4 ring-gray-100">
                            </div>
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700">Profile Photo</label>
                            <input type="file" name="avatar" id="avatar" accept="image/*"
                                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                                   onchange="previewImage(this)">
                        </div>
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                               class="mt-1 block w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                               class="mt-1 block w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 cursor-not-allowed" 
                               readonly required>
                    </div>
                    

                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                               class="mt-1 block w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label for="id_type" class="block text-sm font-medium text-gray-700">ID Type</label>
                        <select name="id_type" id="id_type" 
                                class="mt-1 block w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="">Select ID Type</option>
                            @foreach(['PHILSYS', 'POSTAL', 'NATIONAL', 'PHILHEALTH', 'DRIVERS'] as $type)
                                <option value="{{ $type }}" {{ old('id_type', $user->id_type) == $type ? 'selected' : '' }}>
                                    {{ ucfirst(strtolower($type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="id_number" class="block text-sm font-medium text-gray-700">ID Number</label>
                        <input type="text" name="id_number" id="id_number" value="{{ old('id_number', $user->id_number) }}"
                               maxlength="12" minlength="12" 
                               pattern="\d{12}" 
                               class="mt-1 block w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" 
                               required>
                        @if ($errors->has('id_number'))
                            <span class="text-sm text-red-600">{{ $errors->first('id_number') }}</span>
                        @endif
                    </div>
                    
                    

                    <div class="flex items-center justify-between pt-6">
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-3 bg-blue-500 text-black border border-transparent rounded-lg hover:bg-transparent hover:border-blue-500 hover:text-blue-500 transition-all duration-200">
                            Save Changes
                        </button>
                        <a href="{{ route('clientReservation') }}" 
                           class="text-gray-600 hover:text-gray-900 font-medium">
                            Back to Reservations
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection