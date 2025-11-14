<!-- resources/views/contact.blade.php -->

@extends('layouts.myapp')

@section('content')
    <div class="mt-16">
        <h2 class="mb-4 text-4xl font-extrabold tracking-tight text-center text-gray-900 font-car">Contact Us</h2>
        <p class="mb-8 font-light text-center text-gray-500 font-car lg:mb-16 dark:text-gray-400 sm:text-xl">
            Got a technical issue? Want to send feedback about a beta feature? Need details about our Business plan? Let us know.
        </p>
    </div>
  
    <!-- Center the form container -->
    <div class="flex justify-center">
        <div class="md:w-1/2 order-last md:order-first mb-12 mx-auto">
            <form action="{{ route('home.contact.store') }}" method="POST" class="space-y-8" id="contact-form">
                @csrf <!-- CSRF Token -->

                <div class="flex justify-between">
                    <div class="w-full mr-5">
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Name</label>
                        <input type="text" id="name" name="name"
                            value="{{ Auth::check() ? Auth::user()->name : old('name') }}"
                            class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light"
                            placeholder="Name" {{ Auth::check() ? 'readonly' : 'required' }}>
                        @error('name') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-between">
                    <div class="w-full mr-5">
                        <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Email</label>
                        <input type="email" id="email" name="email"
                            value="{{ Auth::check() ? Auth::user()->email : old('email') }}"
                            class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light"
                            placeholder="Email Address" {{ Auth::check() ? 'readonly' : 'required' }}>
                        @error('email') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="w-full">
                        <label for="phone" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Phone Number</label>
                        <input type="text" id="phone" name="phone"
                            value="{{ Auth::check() ? Auth::user()->phone : old('phone') }}"
                            class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light"
                            placeholder="Phone Number" {{ Auth::check() ? 'readonly' : 'required' }}>
                        @error('phone') <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>

                {{-- <div>
                    <label for="subject" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Subject</label>
                    <select name="subject" id="subject"
                        class="shadow-sm bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 dark:shadow-sm-light" required>
                        <option value="" disabled selected>Select subject</option>
                        <option value="reservation" {{ old('subject') == 'reservation' ? 'selected' : '' }}>Reservation</option>
                        <option value="payment" {{ old('subject') == 'payment' ? 'selected' : '' }}>Payment</option>
                        <option value="car_problem" {{ old('subject') == 'car_problem' ? 'selected' : '' }}>Car Problem</option>
                        <option value="cancellation" {{ old('subject') == 'cancellation' ? 'selected' : '' }}>Cancellation</option>
                        <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('subject') <span class="text-red-600">{{ $message }}</span> @enderror
                </div> --}}

                <div class="sm:col-span-2">
                    <label for="message" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-400">Your Message</label>
                    <textarea id="message" name="message" rows="6"
                        class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg shadow-sm border border-gray-300 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                        placeholder="Leave a comment..." required>{{ old('message') }}</textarea>
                    @error('message') <span class="text-red-600">{{ $message }}</span> @enderror
                </div>

                <button type="submit"
                    class="p-3 mb-16 font-bold border rounded-md border-pr-400 text-pr-400 hover:text-white hover:bg-pr-400">
                    Send Message
                </button>
            </form>
        </div>
    </div>
@endsection

@push("scripts")

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+xOHOz22k2fZBpEbLntXGZrSOWPRgnRJ+jb/8Z0=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



<script>
    $(document).ready(function() {
        // Function to show SweetAlert2 Popups
        function showAlert(icon, title, text) {
            Swal.fire({
                icon: icon,
                title: title,
                text: text,
                timer: 3000,
                showConfirmButton: false
            });
        }

        // Check if there's a success message (for non-AJAX submissions)
        @if(Session::has('success'))
            showAlert('success', 'Success', "{{ Session::get('success') }}");
        @endif

        // Handle form submission via AJAX
        $('#contact-form').submit(function(e) {
            e.preventDefault(); // Prevent the default form submission

            var form = $(this);
            var submitButton = form.find('button[type="submit"]');

            // Disable the submit button to prevent multiple clicks
            submitButton.prop('disabled', true).text('Sending...');

            // Serialize form data
            var formData = form.serialize();

            $.ajax({
                url: "{{ route('home.contact.store') }}",
                method: 'POST',
                data: formData,
                success: function(response) {
                    // Show success alert
                    showAlert('success', 'Thank You!', 'Your message has been received. Our team will contact you shortly.');
        
                    // Reset the form (only if fields are not readonly)
                    @if(!Auth::check())
                        form[0].reset();
                    @endif

                    // Re-enable the submit button
                    submitButton.prop('disabled', false).text('Send Message');
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        // Validation errors
                        var errors = xhr.responseJSON.errors;
                        var errorMessages = '';
                        $.each(errors, function(key, messages) {
                            errorMessages += messages.join('<br>') + '<br>';
                        });
                        showAlert('error', 'Validation Error', errorMessages);
                    } else {
                        // Other errors
                        showAlert('error', 'Error', 'There was an issue submitting your message. Please try again later.');
                    }

                    // Re-enable the submit button
                    submitButton.prop('disabled', false).text('Send Message');
                }
            });
        });
    });
</script>
@endpush


