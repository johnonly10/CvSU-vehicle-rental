@extends('layouts.myapp')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header Section -->
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold text-primary">Meet Our Team</h1>
                <p class="lead text-muted">We are Fourth-Year Information Technology Students from CvSU, driving innovation and excellence in technology.</p>
            </div>

            <!-- Team Members Section -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                @foreach($team as $member)
                <div class="col">
                    <div class="card h-100 border-0 shadow-lg rounded-3">
                        <div class="card-body text-center">
                            <!-- Member Image -->
                            <div class="mb-4">
                                <img src="{{ asset('images/team/' . $member['image']) }}" 
                                     class="rounded-circle img-fluid mb-3" 
                                     style="width: 150px; height: 150px; object-fit: cover;" 
                                     alt="{{ $member['name'] }}">
                                <h5 class="card-title mb-1">{{ $member['name'] }}</h5>
                                <p class="text-muted small mb-3">{{ $member['skills'][0] }}</p> <!-- Show one skill as a title/role -->
                            </div>
                            <!-- Member Description -->
                            <p class="card-text text-muted mb-3">{{ $member['description'] }}</p>
                            <!-- Skills Badges -->
                            <div class="d-flex justify-content-center flex-wrap">
                                @foreach($member['skills'] as $skill)
                                    <span class="badge bg-primary me-2 mb-2">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Vision Section -->
            <div class="text-center mt-5">
                <h2 class="mb-4 text-secondary">Our Collective Vision</h2>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <p class="lead text-muted">
                            As IT students at Cavite State University, we are committed to exploring the frontier of technology, creating solutions that matter, and preparing ourselves to lead in the digital world.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Roboto', sans-serif;
    }

    .container {
        max-width: 1200px;
    }

    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }

    .card-body {
        padding: 1.5rem;
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: 600;
    }

    .card-text {
        font-size: 1rem;
    }

    .badge {
        font-size: 0.875rem;
        padding: 8px 15px;
        border-radius: 20px;
    }

    .lead {
        font-size: 1.125rem;
    }

    .text-primary {
        color: #007bff;
    }

    .text-secondary {
        color: #6c757d;
    }

    .text-muted {
        color: #6c757d;
    }
</style>
@endpush
