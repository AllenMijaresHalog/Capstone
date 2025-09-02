<!-- resources/views/layouts/navigation/services/funeral-home.blade.php -->
@extends('layouts.landing-page') @section('title', 'Funeral Home') @section('content')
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
<hr class="m-0" />
<div class="container">
    <h2 class="fw-bold font-header text-center mt-5 mb-3">Funeral Homes in Dagupan City</h2>
    <p class="font-body text-center mb-4" style="letter-spacing: 1px; word-spacing: 5px; margin-left: 70px; margin-right: 70px;">
        Discover detailed profiles of funeral homes within the system. This feature allows users to view essential information about each funeral home, including their services, location, and contact numbers. Funeral homes can update their profiles with product listings, service descriptions, and subscription details, ensuring accurate and up-to-date information for families seeking support. Users can explore products and services such as caskets, urns, and funeral packages from each provider, helping them make informed choices during times of need.
    </p>
</div>
<hr class="mb-0" />
<!-- Header Section -->
<section class="bg-light px-5 mt-5">
    <div id="funeral1" class="service-item mb-4" style="display: {{ $funeralOwners >= 1 ? 'block' : 'none' }};">
        @forelse($data1 as $data)
        <div class="my-3 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <div class="col-md-6 order-md-1">
                @if ($data->image)
                <img class="w-100" style="height: 25rem;" src="{{ Storage::url($data->image) }}" alt="Funeral 1" class="img-fluid" style="max-height: 400px;" />
                @else
                <img src="images/funeral.png" alt="Funeral Home Image" class="img-fluid" />
                @endif
            </div>
            <div class="col-md-6 order-md-2 custom-padding px-3">
                <br />
                @if ($data->name)
                <p class="font-header fw-bold fs-3 text-center">{{ $data->name }}</p>
                @else
                <p class="font-header fw-bold fs-3 text-center">Funeral Home Name</p>
                @endif @if ($data->tagline)
                <p class="font-body text-center mb-5" style="font-size: 18px; font-style: italic;">"{{ $data->tagline }}"</p>
                @else
                <p class="font-body text-center mb-5" style="font-size: 18px; font-style: italic;">"Explore our wide selection of caskets, urns, and other products and services. Click to discover the options we have available for you."</p>
                @endif

                <div class="button font-header fw-bold mb-5 me-3 me-md-0" style="font-size: 18px;">
                    <a href="{{ route('products_services.one') }}">
                        <button>View Products & Services <i class="fa-solid fa-arrow-right p-2"></i></button>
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
                            <a style="text-decoration: none;" href="{{ $data->fb_link }}">Funeral Home FB Page</a>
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
                <img src="images/funeral.png" alt="Funeral Home Image" class="img-fluid" />
            </div>
            <div class="col-md-6 order-md-2 custom-padding px-3">
                <br />
                @foreach($funeral1 as $funeral)
                <p class="font-header fw-bold fs-3 text-center">{{$funeral->user->username}}</p>
                <p class="font-body text-center mb-5" style="font-size: 18px; font-style: italic;">"Explore our wide selection of caskets, urns, and other products and services. Click to discover the options we have available for you."</p>

                <div class="button font-header fw-bold mb-5 me-3 me-md-0" style="font-size: 18px;">
                    <a href="{{ route('products_services.one') }}">
                        <button>View Products & Services <i class="fa-solid fa-arrow-right p-2"></i></button>
                    </a>
                </div>
                <hr />
                <div class="m-0 p-0">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        <p class="font-header" style="font-size: 17px;"><i class="fa-solid fa-location-dot"></i> {{$funeral->location}}</p>
                        <p class="font-body" style="font-size: 17px;"><i class="fa-solid fa-phone"></i> {{$funeral->phone_number}}</p>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        <p class="font-header" style="font-size: 17px;"><i class="fa-regular fa-envelope"></i> {{$funeral->user->email}}</p>
                        <p class="font-header" style="font-size: 17px;"><i class="fa-brands fa-facebook"></i> No available facebook page</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforelse
    </div>

    <div id="funeral2" class="service-item mb-4" style="display: {{ $funeralOwners == 2 ? 'block' : 'none' }};">
        @forelse($data2 as $data)
        <div class="my-3 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <div class="col-md-6 order-md-1">
                @if ($data->image)
                <img class="w-100" style="height: 25rem;" src="{{ Storage::url($data->image) }}" alt="Funeral 1" class="img-fluid" style="max-height: 400px;" />
                @else
                <img src="images/funeral2.png" alt="Funeral Home Image" class="img-fluid" />
                @endif
            </div>
            <div class="col-md-6 order-md-2 custom-padding px-3">
                <br />
                @if ($data->name)
                <p class="font-header fw-bold fs-3 text-center">{{ $data->name }}</p>
                @else
                <p class="font-header fw-bold fs-3 text-center">Funeral Home Name</p>
                @endif @if ($data->tagline)
                <p class="font-body text-center mb-5" style="font-size: 18px; font-style: italic;">"{{ $data->tagline }}"</p>
                @else
                <p class="font-body text-center mb-5" style="font-size: 18px; font-style: italic;">
                    "Explore our wide selection of caskets, urns, and other products and services. Click to discover the options we have available for you."
                </p>
                @endif
                <div class="button font-header fw-bold mb-5 me-3 me-md-0" style="font-size: 18px;">
                    <a href="{{ route('products_services.two') }}">
                        <button>View Products & Services <i class="fa-solid fa-arrow-right p-2"></i></button>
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
                            <a style="text-decoration: none;" href="{{ $data->fb_link }}">Funeral Home FB Page</a>
                        </p>
                        @else
                        <p class="font-header" style="font-size: 17px;"><i class="fa-brands fa-facebook"></i> No available facebook page</p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="my-3 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <div class="col-md-6 order-md-1">
                    <img src="images/funeral2.png" alt="Funeral Home Image" class="img-fluid" />
                </div>
                <div class="col-md-6 order-md-2 custom-padding px-3">
                    <br />
                    @foreach($funeral2 as $funeral)
                    <p class="font-header fw-bold fs-3 text-center">{{$funeral->user->username}}</p>
                    <p class="font-body text-center mb-5" style="font-size: 18px; font-style: italic;">
                        "Explore our wide selection of caskets, urns, and other products and services. Click to discover the options we have available for you."
                    </p>

                    <div class="button font-header fw-bold mb-5 me-3 me-md-0" style="font-size: 18px;">
                        <a href="{{ route('products_services.two') }}">
                            <button>View Products & Services <i class="fa-solid fa-arrow-right p-2"></i></button>
                        </a>
                    </div>
                    <hr />
                    <div class="m-0 p-0">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                            <p class="font-header" style="font-size: 17px;"><i class="fa-solid fa-location-dot"></i> {{$funeral->location}}</p>
                            <p class="font-body" style="font-size: 17px;"><i class="fa-solid fa-phone"></i> {{$funeral->phone_number }}</p>
                        </div>

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                            <p class="font-header" style="font-size: 17px;"><i class="fa-regular fa-envelope"></i> {{$funeral->user->email}}</p>
                            <p class="font-header" style="font-size: 17px;"><i class="fa-brands fa-facebook"></i> No available facebook page</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforelse
        </div>
        <div id="funeral2" class="service-item mb-4" style="display: {{ $funeralOwners >= 1 ? 'none' : 'block' }};">
            <p class="text-center font-header fw-bold">No funeral homes available at this time.</p>
        </div>
    </div>
</section>
@endsection