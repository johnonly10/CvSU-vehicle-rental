@extends('layouts.myapp')
@section('content')
    <div class="grid place-items-center " >
        <div class="border p-5 md:w-1/2 mx-4 bg-sec-100 my-12">


            
    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-200 rounded-lg shadow-sm">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-green-700">
                    {{ session('success') }}
                </p>
            </div>
        </div>
    </div>
@endif

<!-- Validation Errors -->
@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-200 rounded-lg shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-700 mb-2">Please fix the following issues:</h3>
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li class="text-sm text-red-700">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

            <form method="POST" action="{{ route('addNewAdmin') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-6">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name : </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class=" border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5 ">
                    @error('name')
                        <span>
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email Address
                        : </label>
                    <input type="email" id="email" name="email" value="{{ old('name') }}"
                        class=" border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5 ">
                    @error('email')
                        <span>
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="phone" class="block mb-2 text-sm font-medium text-gray-900">Phone Number:</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                        class="border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5"
                        pattern="\d{11}" maxlength="11" title="Phone number must be 11 digits">
                    @error('phone')
                        <span><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
    
                <div class="mb-6">
                    <label for="id_type" class="block mb-2 text-sm font-medium text-gray-900">ID Type:</label>
                    <select id="id_type" name="id_type" 
                        class="border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5">
                        <option value="" disabled selected>Select an ID Type</option>
                        <option value="PHILSYS" {{ old('id_type') == 'PHILSYS' ? 'selected' : '' }}>PHILSYS</option>
                        <option value="POSTAL" {{ old('id_type') == 'POSTAL' ? 'selected' : '' }}>POSTAL</option>
                        <option value="NATIONAL" {{ old('id_type') == 'NATIONAL' ? 'selected' : '' }}>NATIONAL</option>
                        <option value="PHILHEALTH" {{ old('id_type') == 'PHILHEALTH' ? 'selected' : '' }}>PHILHEALTH</option>
                        <option value="DRIVERS" {{ old('id_type') == 'DRIVERS' ? 'selected' : '' }}>DRIVERS</option>
                    </select>
                    @error('id_type')
                        <span><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
    
                <div class="mb-6">
                    <label for="id_number" class="block mb-2 text-sm font-medium text-gray-900">ID Number:</label>
                    <input type="text" id="id_number" name="id_number" value="{{ old('id_number') }}" 
                        class="border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5"
                        pattern="\d{12}" maxlength="12" title="ID number must be 12 digits">
                    @error('id_number')
                        <span><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
                

                <div class="flex md:flex-row flex-col  justify-evenly px-6 py-4 items-center text-center">

                    <div class="grid grid-cols-3 ">
                        <div class="m-3">
                            <input type="radio" name="avatar_option" value="/images/avatars/avatar_1.jpg" id="avatar_1" class="hidden" >
                            <label class="" for="avatar_1">
                                <img loading="lazy" class=" avatar w-12 " src="/images/avatars/avatar_1.jpg" alt="">
                            </label>
                        </div>
                        <div class="m-3">
                            <input type="radio" name="avatar_option" value="/images/avatars/avatar_2.jpg" id="avatar_2" class="hidden">
                            <label class="" for="avatar_2">
                                <img loading="lazy" class=" avatar w-12" src="/images/avatars/avatar_2.jpg" alt="">
                            </label>
                        </div>
                        <div class="m-3">
                            <input type="radio" name="avatar_option" value="/images/avatars/avatar_3.jpg" id="avatar_3" class="hidden">
                            <label class="" for="avatar_3">
                                <img loading="lazy" class=" avatar w-12" src="/images/avatars/avatar_3.jpg" alt="">
                            </label>
                        </div>
                        <div class="m-3">
                            <input type="radio" name="avatar_option" value="/images/avatars/avatar_4.jpg" id="avatar_4" class="hidden">
                            <label class="" for="avatar_4">
                                <img loading="lazy" class=" avatar w-12" src="/images/avatars/avatar_4.jpg" alt="">
                            </label>
                        </div>
                        <div class="m-3">
                            <input type="radio" name="avatar_option" value="/images/avatars/avatar_5.jpg" id="avatar_5" class="hidden">
                            <label class="" for="avatar_5">
                                <img loading="lazy" class=" avatar w-12" src="/images/avatars/avatar_5.jpg" alt="">
                            </label>
                        </div>
                        <div class="m-3">
                            <input type="radio" name="avatar_option" value="/images/avatars/avatar_6.jpg"  id="avatar_6" class="hidden">
                            <label class="" for="avatar_6">
                                <img loading="lazy" class=" avatar w-12" src="/images/avatars/avatar_6.jpg" alt="">
                            </label>
                        </div>
                    </div>

                    <div class="md:w-1/3 mb-2">
                        <p>OR</p>
                    </div>

                    <div>
                        <input
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none "
                            id="file_input" type="file" name="avatar_choose">
                    </div>

                </div>

                <div class="mb-6">
                    <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Password :</label>
                    <input type="password" id="password"
                        class=" border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5 "
                        name="password">
                    @error('password')
                        <span>
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="password-confirm" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Confirm password :</label>
                    <input type="password" id="password-confirm"
                        class=" border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-pr-500 focus:border-pr-500 block w-full p-2.5 "
                        name="password_confirmation">

                </div>



                <button type="submit"
                class="text-white bg-green-500 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center">Add New Admin</button>
    

            </form>
        </div>

    </div>
    <script>
        var radios = document.querySelectorAll('input[type="radio"]');
        var images = document.querySelectorAll('.avatar');

        radios.forEach(function(radio, index) {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    images.forEach(function(image, imageIndex) {
                        if (imageIndex === index) {
                            image.classList.add('border', 'border-red-600', 'rounded-full', 'p-1');
                        } else {
                            image.classList.remove('border', 'border-red-600', 'rounded-full',
                                'p-1');
                        }
                    });
                }
            });
        });
    </script>
@endsection
