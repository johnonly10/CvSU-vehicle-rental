@extends('layouts.myapp')

@section('content')
    <main>
        <div class="mx-auto max-w-screen-xl px-6 py-12">
            
            {{-- Page Title --}}
            <div class="text-center mb-12">
                <h1 class="text-4xl font-extrabold text-gray-900">Our Location</h1>
                <p class="mt-2 text-lg text-gray-600">Find CvSU Vehicle Rental at Cavite State University - Don Severino Delas Alas Campus, Indang, Cavite</p>
            </div>
            
            {{-- Location Description Sections --}}
            <div class="space-y-12">
                
                {{-- First Description Section --}}
                <div class="flex flex-col md:flex-row items-center">
                    <div class="md:w-1/2 p-6">
                        <img loading="lazy" src="/images/location.jpg" alt="CvSU Vehicle Rental Location" class="rounded-lg shadow-md hover:shadow-xl transition duration-300">
                    </div>
                    <div class="md:w-1/2 p-6">
                        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Conveniently Located at CvSU Don Severino Delas Alas Campus</h2>
                        <p class="text-gray-700 mb-4">
                            Welcome to CvSU Vehicle Rental, your trusted partner for reliable and affordable vehicle rentals located right at the heart of Cavite State University - Don Severino Delas Alas Campus in Indang, Cavite. Our strategic location ensures that both students and visitors can easily access our services without any hassle.
                        </p>
                        <p class="text-gray-700">
                            Whether you're commuting to classes, attending university events, or exploring the vibrant surroundings of Indang, our convenient location makes it effortless to rent a vehicle tailored to your needs. Our dedicated team is always ready to assist you, ensuring a seamless rental experience from start to finish.
                        </p>
                    </div>
                </div>
                
                {{-- Second Description Section --}}
                <div class="flex flex-col md:flex-row-reverse items-center">
                    <div class="md:w-1/2 p-6">
                        <img loading="lazy" src="/images/location_2.jpg" alt="CvSU Vehicle Rental Amenities" class="rounded-lg shadow-md hover:shadow-xl transition duration-300">
                    </div>
                    <div class="md:w-1/2 p-6">
                        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Surrounded by Essential Amenities</h2>
                        <p class="text-gray-700 mb-4">
                            Our location in Indang, Cavite, places us amidst a bustling neighborhood filled with a variety of amenities and attractions. Enjoy easy access to top-rated restaurants, cozy cafes, and expansive shopping centers, all just a short distance away from our rental shop.
                        </p>
                        <p class="text-gray-700">
                            With ample parking space available, you can conveniently park your own vehicle and switch to one of our rental cars without any stress. We prioritize your convenience, ensuring that your rental process is smooth and efficient, allowing you to focus on your journey ahead.
                        </p>
                    </div>
                </div>

                {{-- Additional Image Sections --}}
                <div class="flex flex-col md:flex-row items-center">
                    <div class="md:w-1/2 p-6">
                        <img loading="lazy" src="/images/location_3.jpg" alt="Additional Location Image 1" class="rounded-lg shadow-md hover:shadow-xl transition duration-300">
                    </div>
                    <div class="md:w-1/2 p-6">
                        <h2 class="text-2xl font-semibold text-gray-800 mb-4">More Reasons to Visit Us</h2>
                        <p class="text-gray-700">
                            Experience our top-notch services and explore our wide range of rental vehicles. We are committed to providing the best value for your journey.
                        </p>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row-reverse items-center">
                    <div class="md:w-1/2 p-6">
                        <img loading="lazy" src="/images/location_4.jpg" alt="Additional Location Image 2" class="rounded-lg shadow-md hover:shadow-xl transition duration-300">
                    </div>
                    <div class="md:w-1/2 p-6">
                        <h2 class="text-2xl font-semibold text-gray-800 mb-4">Explore More</h2>
                        <p class="text-gray-700">
                            Discover the seamless blend of convenience and quality services offered at CvSU Vehicle Rental. We look forward to serving you!
                        </p>
                    </div>
                </div>
            </div>
            
            {{-- Google Maps Section --}}
            <div class="mt-12 p-3 rounded-lg shadow-lg">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4 text-center">Find Us on the Map</h2>
                <div class="w-full h-96 rounded-lg overflow-hidden">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6200.25675816068!2d120.8683485!3d14.1932255!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33bd821014e92dfd%3A0x6845fb3c06ec30c8!2sCavite%20State%20University%20-%20Don%20Severino%20Delas%20Alas%20Campus!5e0!3m2!1sen!2sph!4v1686498234799!5m2!1sen!2sph"
                        class="w-full h-full"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
            
            {{-- Contact Information --}}
            <div class="mt-12 bg-gray-100 p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4 text-center">Contact Us</h2>
                <div class="flex flex-col md:flex-row justify-around items-center">
                    <div class="md:w-1/3 p-4 text-center">
                        <h3 class="text-xl font-medium text-gray-700 mb-2">Address</h3>
                        <p class="text-gray-600">
                            <a href="https://www.google.com/maps/place/Cavite+State+University+-+Don+Severino+Delas+Alas+Campus/@14.1932255,120.8683485,15.5z/data=!4m10!1m2!2m1!1scvsu!3m6!1s0x33bd821014e92dfd:0x6845fb3c06ec30c8!8m2!3d14.1978164!4d120.8814901!15sCgRjdnN1kgERcHVibGljX3VuaXZlcnNpdHngAQA!16zL20vMDdtcnFw?entry=ttu&g_ep=EgoyMDI1MDEwOC4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="text-blue-500 hover:underline">
                                Cavite State University - Don Severino Delas Alas Campus,<br>
                                Indang, Cavite, Philippines<br>
                                5VXJ+4H Indang, Cavite
                            </a>
                        </p>
                    </div>
                    <div class="md:w-1/3 p-4 text-center">
                        <h3 class="text-xl font-medium text-gray-700 mb-2">Telephone</h3>
                        <p class="text-gray-600">0464150010</p>
                    </div>
                    <div class="md:w-1/3 p-4 text-center">
                        <h3 class="text-xl font-medium text-gray-700 mb-2">Email</h3>
                        <p class="text-gray-600">Vehiclerentals@cvsu.edu.ph</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
