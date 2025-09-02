<!-- resources/views/layouts/navigation/cemetery-info/burial-space.blade.php -->
@extends('layouts.landing-page') @section('title', 'RCC Burial Spaces') @section('content')
<hr class="m-0" />
<h2 class="fw-bold font-header text-center m-3">RCC Burial Spaces</h2>
<hr />
<div class="container">
    <p class="font-body text-center mb-4" style="letter-spacing: 1px; word-spacing: 5px; margin-left: 70px; margin-right: 70px;">
        A burial space is a designated area for interring the deceased, typically in a cemetery or burial ground. In Roman Catholic Cemetery, we have rental cemetery burial spaces and renovated burial spaces. In the rental burial spaces, we have the apartment-type tomb, which is rented every five years; a columbarium, which has a structure with niches for storing cremated remains; and a mausoleum, an above-ground structure that houses one or more burial chambers. In the renovated burial spaces, we have phases with four columns that have been rent-free for 50 years, and twin graves, which have a double row and are often used for couples, siblings, or close family members, allowing them to be interred together.
    </p>
</div>
<hr class="mb-0" />
<div class="bg-light pt-5">
    <div class="container">
        <div class="row">
            @forelse($burialSpaces as $burialSpace)
            <div class="col-md-6 mb-4">
                <div class="funeral-card-custom p-3" style="border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                    <!-- Image -->
                    @if(!empty($burialSpace->image))
                    <img src="{{ asset('images/burial-spaces/' . $burialSpace->image) }}" alt="{{ $burialSpace->name ?? 'Burial Space Image' }}" class="img-fluid" style="width: 100%; height: 230px; object-fit: cover; border-radius: 5px;" />
                    @if($burialSpace->name)
                    <h5 class="font-header text-center fw-bold fs-5 mt-2 mb-1">{{ $burialSpace->name }}</h5>
                    @else
                    <h5 class="font-header text-center fw-bold fs-5 mt-2 mb-1">Burial Space Name</h5>
                    @endif @if($burialSpace->type)
                    <p class="font-body fw-bold mt-0 mb-2 text-center" style="font-size: 15px;">{{ $burialSpace->type }} Burial Space Type</p>
                    @else
                    <p class="font-body fw-bold mt-0 mb-2 text-center" style="font-size: 15px;">No available burial space type</p>
                    @endif @if($burialSpace->description)
                    <p class="font-body mx-3 mb-0" style="text-align: justify;">{{ $burialSpace->description }}</p>
                    @else
                    <p class="font-body mx-3 mb-0" style="text-align: justify;">No available description for burial space</p>
                    @endif @else @if($burialSpace->name)
                    <h5 class="font-header text-center fw-bold fs-5 mt-2 mb-1">{{ $burialSpace->name }}</h5>
                    @else
                    <h5 class="font-header text-center fw-bold fs-5 mt-2 mb-1">Burial Space Name</h5>
                    @endif @if($burialSpace->type)
                    <p class="font-body fw-bold mt-0 mb-2 text-center" style="font-size: 15px;">{{ $burialSpace->type }} Burial Space Type</p>
                    @else
                    <p class="font-body fw-bold mt-0 mb-2 text-center" style="font-size: 15px;">No available burial space type</p>
                    @endif @if($burialSpace->description)
                    <p class="font-body mx-3 mb-0" style="text-align: justify;">{{ $burialSpace->description }}</p>
                    @else
                    <p class="font-body mx-3 mb-0" style="text-align: justify;">No available description for burial space</p>
                    @endif @endif
                </div>
            </div>
            @empty
            <p class="text-center font-header fw-bold">No burial space available at this time.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection