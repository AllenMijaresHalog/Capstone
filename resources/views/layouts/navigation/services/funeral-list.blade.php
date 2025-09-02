@extends('layouts.landing-page') @section('title', 'List of Funerals in Dagupan') @section('content')

<style>
    .funeral-card-custom {
        border-radius: 10px;
        box-shadow: 0 5px 5px rgba(0, 0, 0, 0.1);
        padding: 20px;
        border: 1px solid #ddd;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .funeral-card-custom img {
        max-width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 5px;
        margin-bottom: 10px;
    }
    .btn-primary-custom {
        background-color: blue;
        border: none;
        border-radius: 5px;
        padding: 6px 20px;
        text-decoration: none;
    }
</style>
<hr class="mb-0" />
<!-- Header Section -->
<div class="container">
    <h2 class="fw-bold font-header text-center mt-5 mb-3">List of Funerals in Dagupan City</h2>
    <p class="font-body text-center mb-4" style="letter-spacing: 1px; word-spacing: 5px; margin: 0 70px;">
        A list of funeral homes located in Dagupan City, offering essential funeral services such as funeral arrangements, embalming, cremation, burial, and memorial services. These funeral homes are committed to providing compassionate and professional support to families during difficult times. If you are interested in their services, you can easily reach out using the contact details provided. Each listing includes their phone number, email address, Facebook link for messaging, and physical address for visits. Contact them directly to inquire about their services and how they can assist in honoring your loved ones.
    </p>
</div>

<hr class="mb-0" />

<!-- Funeral List -->
<div class="bg-light pt-5">
    <div class="container">
        <div class="row">
            @forelse($basic as $basics)
            <div class="col-md-4 mb-4">
                <div class="funeral-card-custom p-3">
                    <!-- Image -->
                    <img src="{{ $basics->image ? asset('images/basic/' . $basics->image) : asset('default-image.jpg') }}" alt="{{ $basics->funeral_name ?? 'Funeral Home Image' }}" class="img-fluid" />

                    <!-- Name -->
                    <h5 class="font-header text-center fw-bold fs-5">
                        {{ $basics->funeral_name ?? 'Funeral Home' }}
                    </h5>

                    <!-- Details -->
                    <div class="mx-3 mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 17px;">Location</p>
                            <p class="font-body" style="font-size: 17px;">{{ $basics->location ?? 'Dagupan City' }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 17px;">Number</p>
                            <p class="font-body" style="font-size: 17px;">{{ $basics->phone_number ?? 'Number Unavailable' }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 17px;">Email</p>
                            <p class="font-body" style="font-size: 17px;">{{ $basics->email ?? 'Gmail Unavailable' }}</p>
                        </div>
                    </div>

                    <!-- Facebook Page -->
                    @if($basics->fb_page)
                    <a href="{{ $basics->fb_page }}" target="_blank" class="btn-primary-custom text-white font-body fw-bold mx-3 text-center mb-3" style="font-size: 17px;">ⓕ Visit Facebook Page</a>
                    @else
                    <p class="font-body text-center" style="font-size: 17px;">Facebook Page Unavailable</p>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-center font-header fw-bold">No funeral list available at this time.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection