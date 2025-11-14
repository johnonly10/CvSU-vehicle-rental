@extends('layouts.myapp')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100 py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md mx-auto">
        <!-- Header Section -->
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-gray-900">Account Security</h2>
            <p class="mt-3 text-sm text-gray-600">
                Update your password to keep your account secure
            </p>
        </div>

        <div class="bg-white py-10 px-8 shadow-lg rounded-xl border border-gray-100">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 rounded-lg bg-green-50 p-4 border border-green-100">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 p-4 border border-red-100">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">
                                Please address the following:
                            </h3>
                            <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-900">
                        Current Password
                    </label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="password" name="current_password" id="current_password" required
                            class="block w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-black focus:border-black sm:text-sm transition duration-150 ease-in-out"
                            placeholder="Enter your current password">
                    </div>
                </div>

                <div>
                    <label for="new_password" class="block text-sm font-medium text-gray-900">
                        New Password
                    </label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="password" name="new_password" id="new_password" required
                            class="block w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-black focus:border-black sm:text-sm transition duration-150 ease-in-out"
                            placeholder="Enter your new password">
                    </div>
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-900">
                        Confirm New Password
                    </label>
                    <div class="mt-1 relative rounded-md shadow-sm">
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" required
                            class="block w-full px-4 py-3 border border-gray-200 rounded-lg focus:ring-black focus:border-black sm:text-sm transition duration-150 ease-in-out"
                            placeholder="Confirm your new password">
                    </div>
                </div>

                <div class="pt-4">
                    <div class="flex flex-col space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4 sm:justify-end">
                        <button type="button" onclick="window.history.back()" 
                            class="inline-flex justify-center px-6 py-3 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-150 ease-in-out">
                            Cancel
                        </button>
                        <button type="submit"
                            class="inline-flex justify-center px-6 py-3 border border-transparent rounded-lg text-sm font-medium text-white bg-black hover:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-colors duration-150 ease-in-out shadow-sm">
                            Update Password
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Additional Security Tips -->
        {{-- <div class="mt-8 text-center">
            <p class="text-xs text-gray-500">
                For maximum security, use a combination of letters, numbers, and special characters
            </p>
        </div> --}}
    </div>
</div>
@endsection