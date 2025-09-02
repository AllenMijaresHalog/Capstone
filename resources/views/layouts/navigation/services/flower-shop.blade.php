<!-- resources/views/layouts/navigation/services/flower-shop.blade.php -->
@extends('layouts.landing-page') @section('title', 'Flower Shop') @section('content')
<style>
    .service-item {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 10px;
        background-color: white;
    }
    .button {
        text-align: center;
    }
</style>
<hr class="m-0" />
<div class="container">
    <h2 class="fw-bold font-header text-center mt-5 mb-3">Flower Delivery</h2>
    <p class="font-body text-center mb-4" style="letter-spacing: 1px; word-spacing: 5px; margin-left: 70px; margin-right: 70px;">
        Order flowers seamlessly for memorial services or tomb visits through the system. Users can browse floral arrangements from partner flower shops, select their preferred designs, and schedule deliveries. The service ensures timely arrival at the cemetery or funeral home, helping families honor their loved ones with beautiful tributes. This feature is available exclusively to registered users.
    </p>
</div>
<hr class="mb-0" />
<!-- Header Section -->
<section class="bg-light px-5 mt-5">
    <div class="service-item mb-4" style="display: {{ $flowerOwner >= 1 ? 'block' : 'none' }};">
        @forelse($datas as $data)
        <div class="my-3 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <div class="col-md-6 order-md-1">
                @if ($data->image)
                <img class="w-100" style="height: 25rem;" src="{{ Storage::url($data->image) }}" alt="Flower Shop" class="img-fluid" style="max-height: 400px;" />
                @else
                <img src="images/flower.jpg" alt="Flower Shop Image" class="img-fluid" />
                @endif
            </div>
            <div class="col-md-6 order-md-2 custom-padding px-3">
                <br />
                @if ($data->name)
                <p class="font-header fw-bold fs-3 text-center">{{ $data->name }}</p>
                @else
                <p class="font-header fw-bold fs-3 text-center">Flower Shop Name</p>
                @endif @if ($data->tagline)
                <p class="font-body text-center mb-5" style="font-size: 18px; font-style: italic;">"{{ $data->tagline }}"</p>
                @else
                <p class="font-body text-center mb-5" style="font-size: 18px; font-style: italic;">
                    "Explore our beautiful selection of flowers, available for direct delivery to your loved one's resting place. Click to discover the flowers we have for you."
                </p>
                @endif

                <div class="button font-header fw-bold mb-5 me-3 me-md-0" style="font-size: 18px;">
                    <a href="{{route('flowers')}}">
                        <button>View Available Flowers <i class="fa-solid fa-arrow-right p-2"></i></button>
                    </a>
                </div>
                <hr />
                <div class="m-0 p-0">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        @if ($data->location)
                        <p class="font-header" style="font-size: 17px;"><i class="fa-solid fa-location-dot"></i> {{ $data->location }}</p>
                        @else
                        <p class="font-header" style="font-size: 17px;"><i class="fa-solid fa-location-dot"></i> Dagupan City, Pangasinan</p>
                        @endif @if ($data->phone_number)
                        <p class="font-body" style="font-size: 17px;"><i class="fa-solid fa-phone"></i> {{ $data->phone_number }}</p>
                        @else
                        <p class="font-body" style="font-size: 17px;"><i class="fa-solid fa-phone"></i> No available number</p>
                        @endif
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        @if ($data->email)
                        <p class="font-header" style="font-size: 17px;"><i class="fa-regular fa-envelope"></i> {{ $data->email }}</p>
                        @else
                        <p class="font-header" style="font-size: 17px;"><i class="fa-regular fa-envelope"></i> No available email address</p>
                        @endif @if ($data->fb_link)
                        <p class="font-body" style="font-size: 17px;">
                            <i class="fa-brands fa-facebook"></i>
                            <a style="text-decoration: none;" href="{{ $data->fb_link }}">Flower Shop FB Page</a>
                        </p>
                        @else
                        <p class="font-header" style="font-size: 17px;"><i class="fa-brands fa-facebook"></i> No available facebook page</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="my-3 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <div class="col-md-6 order-md-1">
                <img src="images/flower.jpg" alt="Funeral Home Image" class="img-fluid" />
            </div>
            <div class="col-md-6 order-md-2 custom-padding px-3">
                <br />
                @foreach($flowers as $flower)
                <p class="font-header fw-bold fs-3 text-center">{{$flower->user->username}}</p>
                <p class="font-body text-center mb-5" style="font-size: 18px; font-style: italic;">
                    "Explore our beautiful selection of flowers, available for direct delivery to your loved one's resting place. Click to discover the flowers we have for you."
                </p>

                <div class="button font-header fw-bold mb-5 me-3 me-md-0" style="font-size: 18px;">
                    <a href="{{route('flowers')}}">
                        <button>View Flowers <i class="fa-solid fa-arrow-right p-2"></i></button>
                    </a>
                </div>
                <hr />
                <div class="m-0 p-0">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        <p class="font-header" style="font-size: 17px;"><i class="fa-solid fa-location-dot"></i> {{$flower->location}}</p>
                        <p class="font-body" style="font-size: 17px;"><i class="fa-solid fa-phone"></i> {{$flower->phone_number }}</p>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        <p class="font-header" style="font-size: 17px;"><i class="fa-regular fa-envelope"></i> {{$flower->user->email}}</p>
                        <p class="font-header" style="font-size: 17px;"><i class="fa-brands fa-facebook"></i> No available facebook page</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforelse
    </div>
    <div class="service-item mb-4" style="display: {{ $flowerOwner >= 1 ? 'none' : 'block' }};">
        <p class="text-center font-header fw-bold">No flower shop available at this time.</p>
    </div>
</section>
@endsection