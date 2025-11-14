@extends('layouts.myapp')
@section('content')
    <div class="mx-auto max-w-screen-xl">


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
    
        <div class=" bg-white rounded-md p-6 flex md:flex-row flex-col md:my-12">
            <div class="md:w-1/4 md:border-r border-gray-900 flex flex-col gap-8">
                <div class="flex justify-center">
                    <img 
                        loading="lazy" 
                        class="w-[150px]" 
                        src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : asset('images/avatars/default.png') }}" 
                        alt="{{ Auth::user()->name }}">
                </div>
                
                <div class="text-center md:text-start">
                    <h2 class="text-lg font-medium text-gray-900"><span
                            class="text-lg font-car font-normal text-gray-500">Name:
                        </span>{{ Auth::user()->name }}</h2>
                    <h2 class="text-lg font-medium text-gray-900"><span
                            class="text-lg font-car font-normal text-gray-500">Email:
                        </span>{{ Auth::user()->email }}</h2>

                        <h2 class="text-lg font-medium text-gray-900"><span
                            class="text-lg font-car font-normal text-gray-500">Phone:
                        </span>{{ Auth::user()->phone ?? 'N/A' }}</h2>
                        

                        <div class="mt-6">
                            <a href="{{ route('profile.edit') }}" class="inline-block px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                EDIT PROFILE
                            </a>
                        </div>

                        <div class="mt-6">
                            <a href="{{ route('profile.password') }}" class="inline-block px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                                Change Password
                            </a>
                        </div>
                        
                    </div>
                </div>

            <div class="md:w-3/4 mt-8 md:mt-0">
                @forelse ($reservations as $reservation)
                    <div class="flex justify-center  md:m-6 mb-4 rounded-lg bg-gray-200">
                        <div class="w-[350px] h-[250px]  overflow-hidden p-1 hidden md:block  m-3 rounded-md">
                            <img loading="lazy" class="w-full h-full object-cover overflow-hidden rounded-md"
                                src="{{ $reservation->car->image }}" alt="">
                        </div>
                        <div class="m-3 p-1 md:w-[500px]">
                            <h2 class="mt-2 font-car text-gray-800 text-2xl font-medium">{{ $reservation->car->brand }}
                                {{ $reservation->car->model }} {{ $reservation->car->engine }}</h2>
                            <div class="mt-4 flex justify-start md:gap-10 gap-5">
                                <div class="flex gap-2 items-center">
                                    <p class="text-lg font-medium">From: </p>
                                    <p class="text-pr-600 font-semibold text-lg">
                                        {{ Carbon\Carbon::parse($reservation->start_date)->format('y-m-d') }}</p>
                                </div>
                                <div class="flex gap-2 items-center">
                                    <p class="text-lg font-medium">To: </p>
                                    <p class="text-pr-600 font-semibold text-lg">
                                        {{ Carbon\Carbon::parse($reservation->end_date)->format('y-m-d') }}</p>
                                </div>
                                <div class="flex gap-2 items-center">
                                    <p class="text-lg font-medium">Price: </p>
                                    <p class="text-pr-600 font-semibold text-lg">₱{{ $reservation->payment->total ?? '0.00' }} <span

                                            class="text-black"></span> </p>
                                </div>



                            </div>
                            <div class="mt-8 flex justify-start md:gap-16 gap-6">

                                <div class="flex md:gap-2 items-center">
                                    <p class="text-lg font-medium">Payment: </p>
                                    <div class="px-4 py-3 text-sm">
                                        @if ($reservation->payment)
                                            @switch($reservation->payment->status)
                                                @case('Pending')
                                                    <span class="p-2 text-white rounded-md bg-yellow-300">{{ $reservation->payment->status }}</span>
                                                    @break
                                
                                                @case('Paid')
                                                    <span class="p-2 text-white rounded-md bg-green-500 px-5">{{ $reservation->payment->status }}</span>
                                                    @break
                                
                                                @case('Canceled')
                                                    <span class="p-2 text-white rounded-md bg-red-500">{{ $reservation->payment->status }}</span>
                                                    @break
                                
                                                @default
                                                    <span class="p-2 text-gray-700 rounded-md bg-gray-200">{{ $reservation->payment->status }}</span>
                                            @endswitch
                                        @else
                                            <span class="p-2 text-gray-700 rounded-md bg-gray-200">No Payment</span>
                                        @endif
                                    </div>
                                </div>
                                
                                
                                <div class="flex gap-2 items-center">
                                    <p class="text-lg font-medium">Reservation: </p>
                                    <div class="px-4 py-3 text-sm ">
                                        @switch($reservation->status)
                                            @case('Available')
                                                <span class="p-2 text-black rounded-md bg-White-400">{{ $reservation->status }}</span>
                                                @break
                                
                                            @case('Active')
                                                <span class="p-2 text-white rounded-md bg-green-500">{{ $reservation->status }}</span>
                                                @break
                                
                                            @case('Completed')
                                                <span class="p-2 text-white rounded-md bg-blue-500">{{ $reservation->status }}</span>
                                                @break
                                
                                            @case('Ended')
                                                <span class="p-2 text-white rounded-md bg-black">{{ $reservation->status }}</span>
                                                @break
                                
                                            @case('Canceled')
                                                <span class="p-2 text-white rounded-md bg-red-500">{{ $reservation->status }}</span>
                                                @break
                                
                                            @default
                                                <span class="p-2 text-gray-700 rounded-md bg-gray-200">{{ $reservation->status }}</span>
                                        @endswitch
                                    </div>
                                </div>
                                

                            </div>

                            <div class="w-[350px] h-[250px]  overflow-hidden p-1  md:hidden  mx-auto mt-3 rounded-md">
                            <img loading="lazy" class="w-full h-full object-cover overflow-hidden rounded-md"
                                src="{{ $reservation->car->image }}" alt="">
                            </div>

                            <div class="mt-8 text-center w-full px-2">
                                <a href="{{ route('invoice', ['reservation' => $reservation->id]) }}">
                                    <button class="bg-pr-400 p-3 text-white font-bold hover:bg-black w-full rounded-md ">
                                        Get Reservation Invoice</button>
                                </a>
                            </div>

                        </div>

                    </div>
                @empty
                    <div class="h-full w-full flex justify-center items-center">
                        <h2 class="font-medium text-2xl ">There no reservations yet</h2>
                    </div>
                @endforelse

            </div>

        </div>
    </div>
@endsection
