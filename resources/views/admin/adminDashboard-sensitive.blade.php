@extends('layouts.myapp')

@section('content')
<div class="flex flex-wrap justify-between items-center mx-auto max-w-screen-xl">
    <div class="flex flex-col flex-1 w-full">
        <main class="h-full overflow-y-auto">
            <div class="container px-6 mx-auto grid mb-32">
                <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
                    Sensitive Data for {{ $user->name }} ({{ $user->email }})
                </h2>

                <!-- Sensitive Data Table -->
                <div class="w-full overflow-hidden rounded-lg shadow-xs">
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto whitespace-no-wrap">
                            <thead>
                                <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                                    @foreach(['Vehicle', 'Vehicle Type', 'License Number', 'Start Date','End Date', 'ID Type', 'ID Number','Actions'] as $header)
                                        <th class="px-4 py-3">{{ $header }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y">
                                @forelse ($reservations as $reservation)
                                    <tr class="text-gray-700">
                                        <td class="px-4 py-3 text-sm">{{ $reservation->car->brand }} {{ $reservation->car->model }}</td>
                                        <td class="px-4 py-3 text-sm">{{ ucfirst($reservation->car->vehicle_type) }}</td>
                                        <!-- License Number -->
                                        <td class="px-4 py-3 text-sm">{{ $reservation->car->decrypted_license_number }}</td>

                                        <td class="px-4 py-3 text-sm">{{ ($reservation->start_date) }}</td>
                                        <td class="px-4 py-3 text-sm">{{ ($reservation->end_date) }}</td>

                                        <!-- ID Type -->
                                        <td class="px-4 py-3 text-sm">{{ $reservation->user->id_type }}</td>
                                        <!-- Decrypted ID Number -->
                                        <td class="px-4 py-3 text-sm">
                                            @php
                                                try {
                                                    $decryptedIdNumber = app('App\\Http\\Controllers\\Encryption_DecryptionController')->customDecrypt($reservation->user->id_number);
                                                } catch (\Exception $e) {
                                                    $decryptedIdNumber = 'N/A';
                                                }
                                            @endphp
                                            {{ $decryptedIdNumber }}
                                        </td>

                                        <td class="px-4 py-3 w-36 text-sm flex space-x-2 justify-center">
                                            <a href="{{ route('editStatus', $reservation->id) }}" class="p-2 text-white bg-pr-500 hover:bg-pr-400 rounded-md transition" aria-label="Edit Status" title="Edit Status">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('editPayment', $reservation->id) }}" class="p-2 text-white bg-indigo-500 hover:bg-indigo-600 rounded-md transition" aria-label="Edit Payment" title="Edit Payment">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 15h14M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                            </a>
                                           
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">No sensitive data found for this user.</td>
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
