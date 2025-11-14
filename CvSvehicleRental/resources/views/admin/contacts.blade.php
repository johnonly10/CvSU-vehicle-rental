@extends('layouts.myapp')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
  


        <!-- Success Alert -->
        @if(Session::has('status'))
        <div class="mb-6 rounded-lg bg-green-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ Session::get('status') }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Search Bar -->
        <div class="mb-6">
            <form action="{{ route('admin.contacts') }}" method="GET" class="flex items-center">
              
                <label for="search" class="sr-only">Search Contacts</label>
                <div class="relative w-full">
                    <input type="text" name="search" id="search" value="{{ old('search', $search ?? '') }}"
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        placeholder="Search by name, email, or phone">
                </div>
                
                <!-- Search Button -->
                <button type="submit"
    class="ml-3 px-4 py-2 border border-transparent text-sm font-medium rounded-md text-black bg-blue-600 hover:bg-transparent hover:border-green-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 text-shadow transition-colors duration-200">
    Search
</button>


                
                @if(request('search'))
                    <a href="{{ route('admin.contacts') }}" class="ml-3 text-sm text-gray-600 hover:text-gray-800">
                        Clear
                    </a>
                @endif
            </form>
        </div>



        <!-- Messages Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($contacts as $contact)
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
                <div class="p-6">
                    <!-- Header -->
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                                <span class="text-white font-semibold text-lg">
                                    {{ strtoupper(substr($contact->name, 0, 1)) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow">
                            <h3 class="text-lg font-semibold text-gray-900 truncate">{{ $contact->name }}</h3>
                            <p class="text-sm text-gray-500 truncate">{{ $contact->email }}</p>
                        </div>
                        {{-- <div class="flex-shrink-0">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $contact->created_at->isToday() ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $contact->created_at->isToday() ? 'New' : $contact->created_at->diffForHumans() }}
                            </span>
                        </div> --}}
                    </div>

                    <!-- Content -->
                    <div class="space-y-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <svg class="h-5 w-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            {{ $contact->phone }}
                        </div>

                        <div class="text-sm text-gray-600">
                            <p class="font-medium text-gray-900 mb-2">Message:</p>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="line-clamp-3">{{ $contact->message }}</p>
                                @if(strlen($contact->message) > 100)
                                    <button class="text-blue-600 hover:text-blue-800 text-sm mt-2 font-medium" data-bs-toggle="modal" data-bs-target="#messageModal{{ $contact->id }}">
                                        Read more →
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-6 flex items-center justify-between pt-4 border-t border-gray-100">
                        <button class="inline-flex items-center px-4 py-2 border border-blue-600 text-sm font-medium rounded-lg text-blue-600 bg-white hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200" data-bs-toggle="modal" data-bs-target="#messageModal{{ $contact->id }}">
                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            View Details
                        </button>
                        <form action="{{ route('admin.contact.delete', ['id' => $contact->id]) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="inline-flex items-center px-4 py-2 border border-red-200 text-sm font-medium rounded-lg text-red-600 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200 delete">
                                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Enhanced Modal -->
            <div class="modal fade" id="messageModal{{ $contact->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-xl rounded-xl">
                        <div class="modal-header border-b bg-gray-50 p-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                                    <span class="text-white font-semibold">{{ strtoupper(substr($contact->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <h5 class="modal-title text-lg font-semibold text-gray-900">{{ $contact->name }}</h5>
                                    <p class="text-sm text-gray-500">Message Details</p>
                                </div>
                            </div>
                            <button type="button" class="text-gray-400 hover:text-gray-500 transition-colors" data-bs-dismiss="modal">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="modal-body p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="text-sm font-medium text-gray-500">Email</p>
                                        <a href="mailto:{{ $contact->email }}" class="mt-1 text-sm text-blue-600 hover:underline">
                                            {{ $contact->email }}
                                        </a>
                                    </div>
                                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ urlencode($contact->email) }}" 
                                       target="_blank"
                                       class="text-blue-600 hover:text-blue-800">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </a>
                                </div>
                                
                                <div class="p-3 bg-gray-50 rounded-lg">
                                    <p class="text-sm font-medium text-gray-500">Phone</p>
                                    <p class="mt-1 text-sm text-gray-900">{{ $contact->phone }}</p>
                                </div>
                                
                                <div class="p-3 bg-gray-50 rounded-lg">
                                    <p class="text-sm font-medium text-gray-500">Sent on</p>
                                    <p class="mt-1 text-sm text-gray-900">{{ $contact->created_at->format('M d, Y \a\t H:i') }}</p>
                                </div>
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <p class="text-sm font-medium text-gray-500">Message</p>
                                    <div class="mt-2 text-sm text-gray-900 whitespace-pre-wrap">{{ $contact->message }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-gray-50 px-6 py-4 rounded-b-xl">
                            <div class="flex justify-end space-x-3">
                                <button type="button" 
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200" 
                                    data-bs-dismiss="modal">
                                    Close
                                </button>
                                <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ urlencode($contact->email) }}" 
                                    target="_blank"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200"
                                    style="color: black;">
                                     <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                     </svg>
                                     Reply via Email
                                 </a>
                                 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>




        <!-- Pagination -->
        <div class="mt-8">
            {{ $contacts->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@push('scripts')


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Select all delete buttons
        const deleteButtons = document.querySelectorAll('.delete');

        deleteButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it',
                    cancelButtonText: 'Cancel',
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endpush
