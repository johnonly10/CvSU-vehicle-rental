@extends('layouts.myapp')
@section('content')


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

    
    <div class="flex flex-wrap justify-between items-center mx-auto max-w-screen-xl ">
        <div class="flex flex-col flex-1 w-full">
            <main class="h-full overflow-y-auto">
                <div class="container px-6 mx-auto grid mb-32 ">
                    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
                        Dashboard
                    </h2>

                    <!-- Cards -->
                    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
                        <!-- Card: Total Clients -->
                        <a href="{{ route('users') }}">
                            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs hover:bg-green-200">
                                <div class="p-3 mr-4 bg-green-400 rounded-full">
                                    <svg style="fill: #fff" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-green-400">
                                        Total Clients
                                    </p>
                                    <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                                        {{ $clients + $admins }} (Admins: {{ $admins }})
                                    </p>
                                </div>
                            </div>
                        </a>

                        <!-- Card: Available Vehicles -->
                        <a href="{{ route('cars.index') }}">
                            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs hover:bg-green-200">
                                <div class="p-3 mr-4 bg-green-400 rounded-full">
                                    <svg style="fill: #fff" xmlns="http://www.w3.org/2000/svg" height="1em"
                                        viewBox="0 0 512 512">
                                        <path
                                            d="M135.2 117.4L109.1 192H402.9l-26.1-74.6C372.3 104.6 360.2 96 346.6 96H165.4c-13.6 0-25.7 8.6-30.2 21.4zM39.6 196.8L74.8 96.3C88.3 57.8 124.6 32 165.4 32H346.6c40.8 0 77.1 25.8 90.6 64.3l35.2 100.5c23.2 9.6 39.6 32.5 39.6 59.2V400v48c0 17.7-14.3 32-32 32H448c-17.7 0-32-14.3-32-32V400 256c0-26.7 16.4-49.6 39.6-59.2zM128 288a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm288 32a32 32 0 1 0 0-64 32 32 0 1 0 0 64z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-green-400">
                                        Available Vehicles
                                    </p>
                                    <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                                        {{ $cars->where('status', 'Available')->count() }}
                                    </p>
                                </div>
                            </div>
                        </a>

                        <!-- Card: Active Reservations -->
                        <a href="javascript:void(0);" onclick="scrollToReservations();">
                            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs hover:bg-green-200">
                                <div class="p-3 mr-4 bg-green-400 rounded-full">
                                    <svg style="fill: #fff" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512">
                                        <path d="M184 24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H96c-35.3 0-64 28.7-64 64v16 48V448c0 35.3 28.7 64 64 64H416c35.3 0 64-28.7 64-64V192 144 128c0-35.3-28.7-64-64-64H376V24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H184V24zM80 192H432V448c0 8.8-7.2 16-16 16H96c-8.8 0-16-7.2-16-16V192zm176 40c-13.3 0-24 10.7-24 24v48H184c-13.3 0-24 10.7-24 24s10.7 24 24 24h48v48c0 13.3 10.7 24 24 24s24-10.7 24-24V352h48c13.3 0 24-10.7 24-24s-10.7-24-24-24H280V256c0-13.3-10.7-24-24-24z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-green-400">
                                        Active Reservations
                                    </p>
                                    <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                                        {{ $reservations->where('status', 'Active')->count() }}
                                        {{-- If you passed the count directly from the controller, use:
                                        {{ $activeReservationsCount }}
                                        --}}
                                    </p>
                                </div>
                            </div>
                        </a>
                        
                        <!-- Card: Contact Messages -->
                        <a href="{{ route('admin.contacts') }}">
                            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs hover:bg-green-200">
                                <div class="p-3 mr-4 bg-green-400 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M18 10c0 3.866-3.582 7-8 7a8.96 8.96 0 01-4-.909L2 17l1.09-4A8.96 8.96 0 012 10c0-3.866 3.582-7 8-7s8 3.134 8 7z"/>
                                      </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-green-400">
                                        Contact Messages
                                    </p>
                                    {{-- Optionally, display the count of contact messages --}}
                                    {{-- <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                                        {{ $contactMessagesCount }}
                                    </p> --}}
                                </div>
                            </div>
                        </a>

                        <!-- Card: User Reports -->
                        <a href="{{ route('report-user') }}">
                            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs hover:bg-green-200">
                                <div class="p-3 mr-4 bg-green-400 rounded-full">
                                    <!-- User Icon -->
                                    <svg style="fill: #fff" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 640 512">
                                        <path d="M96 256a96 96 0 1 1 96 96H96a96 96 0 0 1-96-96zm240 0a176 176 0 1 1-352 0 176 176 0 0 1 352 0zm64 192H160c-35.3 0-64 28.7-64 64H368c0-35.3-28.7-64-64-64z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-green-400">
                                        User Reports
                                    </p>
                                </div>
                            </div>
                        </a>

                        <!-- Card: Payment Reports -->
                        <a href="{{ route('report-payment') }}">
                            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs hover:bg-green-200">
                                <div class="p-3 mr-4 bg-green-400 rounded-full">
                                    <!-- Payment Icon -->
                                    <svg style="fill: #fff" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512">
                                        <path d="M0 128a64 64 0 0 1 64-64h384a64 64 0 0 1 64 64v64H0V128zm512 192H0v96a64 64 0 0 0 64 64h384a64 64 0 0 0 64-64v-96zM0 224h512v-64H0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-green-400">
                                        Payment Reports
                                    </p>
                                </div>
                            </div>
                        </a>

                        <!-- Card: Billing Report -->
                        <a href="{{ route('report-billing') }}">
                            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs hover:bg-green-200">
                                <div class="p-3 mr-4 bg-green-400 rounded-full">
                                    <!-- Billing Icon -->
                                    <svg style="fill: #fff" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 640 512">
                                        <path d="M176 256a80 80 0 1 1-80-80 80 80 0 0 1 80 80zm0 0a112 112 0 1 1-112-112 112 112 0 0 1 112 112zm352 0a80 80 0 1 1-80-80 80 80 0 0 1 80 80zm-176 0a80 80 0 1 1-80-80 80 80 0 0 1 80 80z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-green-400">
                                        Billing Report
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- RESERVATIONS Header -->
                    <div class="mt-12">
                        <div class="flex items-center justify-center">
                            <hr class="mt-8 h-0.5 w-1/2 bg-green-500">
                            <p class="my-2 mx-8 p-2 font-car font-bold text-gray-600 text-lg">RESERVATIONS</p>
                            <hr class="mt-8 h-0.5 w-1/2 bg-green-500">
                        </div>
                    </div>

                    <!-- Filter Section Wrapped Inside the Form -->
                    <form id="filterForm" method="GET" action="{{ route('adminDashboard') }}" class="flex flex-wrap md:flex-nowrap items-center justify-between mt-6 mb-4 px-3 gap-4">
                        <!-- Search Box -->
                        <div class="flex-1 min-w-[250px]">
                            <input
                                type="text"
                                name="search"
                                placeholder="Search by Client, Brand, or Model"
                                value="{{ request('search') }}"
                                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500"
                            />
                        </div>

                        <!-- Dropdowns -->
                        <div class="flex space-x-4 flex-1 min-w-[250px]">
                            <!-- Payment Status Dropdown -->
                            <select name="payment_status" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">All Payment Statuses</option>
                                <option value="Pending" {{ request('payment_status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Paid" {{ request('payment_status') == 'Paid' ? 'selected' : '' }}>Paid</option>
                                <option value="Canceled" {{ request('payment_status') == 'Canceled' ? 'selected' : '' }}>Canceled</option>
                            </select>

                            <!-- Reservation Status Dropdown -->
                            <select name="status" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">All Reservation Statuses</option>
                                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                                <option value="Ended" {{ request('status') == 'Ended' ? 'selected' : '' }}>Ended</option>
                                <option value="Canceled" {{ request('status') == 'Canceled' ? 'selected' : '' }}>Canceled</option>
                            </select>
                        </div>

                        <!-- Filter Button -->
                        <div class="flex-shrink-0">
                            <button
                                type="submit"
                                class="w-full md:w-auto px-3 py-2 bg-green-500 text-white rounded-md hover:bg-green-400 focus:outline-none focus:ring-2 focus:ring-green-500 flex items-center justify-center"
                            >
                                Filter
                            </button>
                        </div>
                    </form>

                    <!-- Reservations Table -->
                    <div class="w-full overflow-hidden rounded-lg shadow-xs">
                        <div class="overflow-x-auto">
                            <table class="w-full table-auto whitespace-no-wrap">
                                <thead>
                                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                                        @foreach(['Client', 'Vehicle', 'Vehicle Type', 'Start Date','End Date','Duration', 'Price', 'Payment Status', 'Status', 'Actions'] as $header)
                                            <th class="px-3 py-3">{{ $header }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y">
                                    @forelse ($reservations as $reservation)
                                        <tr class="text-gray-700">
                                            <!-- Client -->
                                            <td class="px-3 py-3">
                                                <div class="flex items-center text-sm">
                                                    @if($reservation->user->avatar)
                                                        <img loading="lazy" src="{{ $reservation->user->avatar }}" alt="{{ $reservation->user->name }}" class="hidden w-8 h-8 mr-3 rounded-full md:block object-cover">
                                                    @endif
                                                    <div>
                                                        <p class="font-semibold">{{ $reservation->user->name }}</p>
                                                        <p class="text-xs text-gray-600">{{ $reservation->user->email }}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <!-- Vehicle Details -->
                                            <td class="px-3 py-3 text-sm">{{ $reservation->car->brand }} {{ $reservation->car->model }}</td>
                                            <td class="px-3 py-3 text-sm">{{ ucfirst($reservation->car->vehicle_type) }}</td>

                                            <td class="px-3 py-3 text-sm">{{ ($reservation->start_date) }}</td>
                                            <td class="px-3 py-3 text-sm">{{ ($reservation->end_date) }}</td>
                                            <!-- Duration -->
                                            <td class="px-3 py-3 text-sm">
                                                {{ \Carbon\Carbon::parse($reservation->start_date)->diffInDays($reservation->end_date) }} days
                                            </td>
                                            <!-- Price -->
                                            <td class="px-3 py-3 text-sm">
                                                ₱{{ number_format($reservation->car->price_per_day * \Carbon\Carbon::parse($reservation->start_date)->diffInDays($reservation->end_date), 2) }}
                                            </td>
                                            <!-- Payment Status -->
                                            <td class="px-3 py-3 text-sm">
                                                @php
                                                    $status = $reservation->payment->status ?? 'No Payment';
                                                    $colors = [
                                                        'Pending' => 'bg-yellow-300 text-gray-800',
                                                        'Canceled' => 'bg-red-500 text-white',
                                                        'Paid' => 'bg-green-500 text-white',
                                                        'No Payment' => 'bg-gray-200 text-gray-500',
                                                    ];
                                                    $statusClasses = $colors[$status] ?? 'bg-gray-200 text-gray-800';
                                                @endphp
                                                <span class="p-2 rounded-md {{ $statusClasses }}">{{ $status }}</span>
                                            </td>
                                            <!-- Reservation Status -->
                                            <td class="px-3 py-3 text-sm">
                                                @php
                                                    $statusColors = [
                                                        'Active' => 'bg-green-500 text-white',
                                                        'Completed' => 'bg-blue-500 text-white',
                                                        'Ended' => 'bg-black text-white',
                                                        'Canceled' => 'bg-red-500 text-white',
                                                    ];
                                                    $statusClass = $statusColors[$reservation->status] ?? 'bg-gray-200 text-gray-700';
                                                @endphp
                                                <span class="p-2 rounded-md {{ $statusClass }}">{{ $reservation->status }}</span>
                                            </td>
                                            <!-- Actions -->
                                            <td class="px-3 py-3 w-36 text-sm flex space-x-2 justify-center">
                                               
                                                <a href="{{ route('editPayment', $reservation->id) }}" class="p-2 text-white bg-indigo-500 hover:bg-indigo-600 rounded-md transition" aria-label="Edit Payment" title="Edit Payment">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 15h14M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                </a>
                                                <a href="{{ route('editStatus', $reservation->id) }}" class="p-2 text-white bg-green-500 hover:bg-green-400 rounded-md transition" aria-label="Edit Status" title="Edit Status">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                    </svg>
                                                </a>
                                                <!-- Sensitive Data Logo -->
                                                <a href="{{ route('admin.sensitiveData', $reservation->user->id) }}"  class="p-2 bg-red-500 hover:bg-red-600 rounded-md transition" aria-label="View Sensitive Data" title="View Sensitive Data">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825a1 1 0 01-1.708 0L3.152 7.636A2 2 0 015.182 5h13.636a2 2 0 012.03 2.636l-9.117 11.189z" />
                                                    </svg>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="px-3 py-3 text-center text-gray-500">No reservations found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <!-- Pagination -->
                        <div class="flex justify-center my-12">
                            {{ $reservations->links('pagination::tailwind') }}
                        </div>
                    </div>
                    
                    
                   
                    
                    
                    
                </div>
            </main>
        </div>
    </div>
  
@endsection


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
