@extends('layouts.myapp')

@section('content')
    <div class="grid place-items-center">
        <div class="border p-5 md:w-1/2 w-4/5 bg-sec-100 my-12">
            <form id="registerForm" method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf

                <!-- Name Field -->
                <div class="mb-6">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name:</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}" 
                        class=" border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5" 
                        required
                    >
                    @error('name')
                        <span class="text-red-600 text-sm">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Email Field -->
                <div class="mb-6">
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email Address:</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        class=" border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5" 
                        required
                    >
                    @error('email')
                        <span class="text-red-600 text-sm">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    <span id="email-error" class="text-red-600 text-sm mt-1 hidden">Email must end with @gmail.com or @cvsu.edu.ph</span>
                </div>

                <!-- Phone Number Field -->
                <div class="mb-6">
                    <label for="phone" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Phone Number:</label>
                    <input 
                        type="number" 
                        id="phone" 
                        name="phone" 
                        value="{{ old('phone') }}"  
                        pattern="\d{11}" 
                        maxlength="11" 
                        minlength="11" 
                        required
                        class=" border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5"
                    >
                    @error('phone')
                        <span class="text-red-600 text-sm">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- ID Type Field -->
                <div class="mb-6">
                    <label for="id_type" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ID Type:</label>
                    <select 
                        id="id_type" 
                        name="id_type" 
                        class=" border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5"
                        required>
                        <option value="" disabled selected>Select ID Type</option>
                        <option value="PHILSYS">PHILSYS</option>
                        <option value="POSTAL">POSTAL</option>
                        <option value="NATIONAL">NATIONAL ID</option>
                        <option value="PHILHEALTH">PHILHEALTH</option>
                        <option value="DRIVERS">DRIVERS ID</option>
                    </select>
                    @error('id_type')
                        <span class="text-red-600 text-sm">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

            <!-- ID Number Field -->
            <div class="mb-6">
                <label for="id_number" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">ID Number:</label>
                <input 
                    type="text" 
                    id="id_number" 
                    name="id_number" 
                    value="{{ old('id_number') }}" 
                    pattern="\d{12}" 
                    maxlength="12" 
                    class="border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5" 
                    required
                    title="ID number must be exactly 12 digits"
                >
                @error('id_number')
                    <span class="text-red-600 text-sm">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>






                <!-- Password Fields -->
                <div class="mb-6">
                    <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password:</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class=" border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5" 
                        required
                    >
                    @error('password')
                        <span class="text-red-600 text-sm">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password-confirm" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Confirm Password:</label>
                    <input 
                        type="password" 
                        id="password-confirm" 
                        name="password_confirmation" 
                        class=" border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5" 
                        required
                    >
                </div>

                <!-- Avatar Selection -->
                <div class="flex md:flex-row flex-col justify-evenly px-6 py-4 items-center text-center">
                    <div class="grid grid-cols-3">
                        @for ($i = 1; $i <= 6; $i++)
                            <div class="m-3">
                                <input 
                                    type="radio" 
                                    name="avatar_option" 
                                    value="/images/avatars/avatar_{{ $i }}.jpg" 
                                    id="avatar_{{ $i }}" 
                                    class="hidden"
                                >
                                <label for="avatar_{{ $i }}">
                                    <img 
                                        loading="lazy" 
                                        class="avatar w-12" 
                                        src="/images/avatars/avatar_{{ $i }}.jpg" 
                                        alt="Avatar {{ $i }}"
                                    >
                                </label>
                            </div>
                        @endfor
                    </div>

                    <div class="w-1/3 mb-2">
                        <p>OR</p>
                    </div>

                    <div class="flex flex-col items-center gap-4">
                        <div class="relative">
                            <img id="preview" class="hidden w-20 h-20 rounded-full object-cover" alt="Avatar preview">
                            <button 
                                type="button" 
                                onclick="removeUploadedAvatar()" 
                                id="removeButton" 
                                class="absolute hidden p-1 text-white bg-red-500 rounded-full -top-2 -right-2 hover:bg-red-600"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <input
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none"
                            id="file_input" 
                            type="file" 
                            name="avatar_choose"
                            accept="image/*"
                            onchange="previewAvatar(this)"
                        >
                    </div>
                </div>

                <!-- Remember Me Checkbox -->
                {{-- <div class="flex items-start mb-6">
                    <div class="flex items-center h-5">
                        <input 
                            id="remember" 
                            type="checkbox" 
                            class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-pr-300" 
                            name="remember" 
                            {{ old('remember') ? 'checked' : '' }}
                        >
                    </div>
                    <label for="remember" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">Remember me</label>
                </div> --}}

                <!-- Submit Button -->
                <button 
                    type="submit"
                    class="text-white bg-green-500 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center">
                    Register
                </button>

                <div class="mt-4 text-left">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-green-500 hover:text-green-600 font-medium">
                        Login here
                    </a>
                </div>
                
                
            </form>
        </div>
    </div>
@endsection

@push("scripts")
<script>
    // Avatar Selection Handling
    var radios = document.querySelectorAll('input[type="radio"]');
    var images = document.querySelectorAll('.avatar');

    radios.forEach(function(radio, index) {
        radio.addEventListener('change', function() {
            if (this.checked) {
                images.forEach(function(image, imageIndex) {
                    if (imageIndex === index) {
                        image.classList.add('border', 'border-red-600', 'rounded-full', 'p-1');
                    } else {
                        image.classList.remove('border', 'border-red-600', 'rounded-full', 'p-1');
                    }
                });
            }
        });
    });

    document.getElementById('phone').addEventListener('input', function (e) {
        const value = e.target.value.replace(/\D/g, ''); // Remove non-numeric characters
        e.target.value = value.slice(0, 11); // Limit input to 11 digits
    });
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        var emailInput = document.getElementById('email');
        var emailError = document.getElementById('email-error');
        var emailValue = emailInput.value.trim().toLowerCase();
        var allowedDomains = ['@gmail.com', '@cvsu.edu.ph'];
        var isValid = allowedDomains.some(function(domain) {
            return emailValue.endsWith(domain);
        });

        if (!isValid) {
            e.preventDefault(); 
            emailError.classList.remove('hidden'); 
            emailInput.classList.add('border-red-600'); 
        } else {
            emailError.classList.add('hidden'); 
            emailInput.classList.remove('border-red-600'); 
        }
    });

    // Remove Error Message on Valid Input
    document.getElementById('email').addEventListener('input', function() {
        var emailInput = this;
        var emailError = document.getElementById('email-error');
        var emailValue = emailInput.value.trim().toLowerCase();
        var allowedDomains = ['@gmail.com', '@cvsu.edu.ph'];
        var isValid = allowedDomains.some(function(domain) {
            return emailValue.endsWith(domain);
        });

        if (isValid) {
            emailError.classList.add('hidden');
            emailInput.classList.remove('border-red-600');
        }
    });

    function previewAvatar(input) {
        const preview = document.getElementById('preview');
        const removeButton = document.getElementById('removeButton');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                removeButton.classList.remove('hidden');
                
                // Uncheck all avatar radio buttons
                document.querySelectorAll('input[name="avatar_option"]').forEach(radio => {
                    radio.checked = false;
                    radio.parentElement.querySelector('img').classList.remove('border', 'border-red-600', 'rounded-full', 'p-1');
                });
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeUploadedAvatar() {
        const preview = document.getElementById('preview');
        const removeButton = document.getElementById('removeButton');
        const fileInput = document.getElementById('file_input');
        
        preview.src = '';
        preview.classList.add('hidden');
        removeButton.classList.add('hidden');
        fileInput.value = '';
    }


    document.getElementById('id_number').addEventListener('input', function (e) {
    const value = e.target.value.replace(/\D/g, ''); 
    e.target.value = value.slice(0, 12); 
});


</script>
@endpush
