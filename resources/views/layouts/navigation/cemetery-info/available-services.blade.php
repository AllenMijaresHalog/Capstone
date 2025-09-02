<!-- resources/views/layouts/navigation/cemetery-info/available-services.blade.php -->
@extends('layouts.landing-page') @section('title', 'Available Services') @section('content')
<style>
    .custom-padding {
        padding-left: 0;
    }
    @media (min-width: 768px) {
        .custom-padding {
            padding-left: 40px;
        }
    }
    .service-item {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 10px;
        background-color: #f9f9f9;
    }
    img {
        max-width: 100%;
        height: auto;
    }
</style>

<hr class="m-0" />
<div>
    <h2 class="fw-bold font-header text-center m-3">Roman Catholic Cemetery Services</h2>
    <hr />
</div>
<!-- Services Section -->
<section class="pt-3 px-5">
    @forelse($services as $service)
    <div class="service-item mb-4">
        @if($service->service_name)
        <h3 class="text-left px-2 font-header fw-bold">{{ $service->service_name }}</h3>
        @else
        <h3 class="text-left px-2 font-header fw-bold">Roman Catholic Cemetery Service</h3>
        @endif
        <hr />
        <div class="my-3 d-flex flex-column flex-md-row align-items-center justify-content-between">
            @if(!empty($service->image))
            <div class="col-md-6 order-md-1 mb-2">
                <img src="{{ asset('images/services/' . $service->image) }}" alt="{{ $service->service_name ?? 'RCC Service Image' }}" class="img-fluid" />
            </div>
            <div class="col-md-6 order-md-2 custom-padding">
                <!-- Service Description -->
                @if($service->description)
                <p class="lead font-body mb-3" style="text-align: justify; font-size: 19px;">{{ $service->description }}</p>
                @else
                <p class="lead font-body mb-3" style="text-align: justify; font-size: 19px;">Service description is not available</p>
                @endif
                <!-- Price Description -->
                <p class="fw-bold fs-5 font-body mb-1">Price Description:</p>
                @if($service->price_description)
                <p class="lead font-body" style="text-align: justify; font-size: 19px;">{{ $service->price_description }}</p>
                @else
                <p class="lead font-body" style="text-align: justify; font-size: 19px;">Service price description is not available</p>
                @endif
            </div>
            @else
            <div class="col-12">
                <!-- Service Description -->
                @if($service->description)
                <p class="lead font-body mb-4" style="text-align: justify; font-size: 19px;">{{ $service->description }}</p>
                @else
                <p class="lead font-body mb-4" style="text-align: justify; font-size: 19px;">Service description is not available</p>
                @endif
                <!-- Price Description -->
                <p class="fw-bold fs-5 font-body mb-2">Price Description:</p>
                @if($service->price_description)
                <p class="lead font-body" style="text-align: justify; font-size: 19px;">{{ $service->price_description }}</p>
                @else
                <p class="lead font-body" style="text-align: justify; font-size: 19px;">Service price description is not available</p>
                @endif
            </div>
            @endif
        </div>
    </div>
    @empty
    <p class="text-center font-header fw-bold">No services available at the moment.</p>
    @endforelse
</section>
@endsection