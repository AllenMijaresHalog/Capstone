<!-- resources/views/layouts/navigation/cemetery-info/tomb-niche.blade.php -->
@extends('layouts.landing-page') @section('title', 'RCC Tomb & Niche Care') @section('content')
<style>
    .maintenance-section {
        border: 1px solid #ccc;
        padding: 20px;
        background-color: #fff;
        margin-bottom: 20px;
    }

    .maintenance-section h3 {
        border-bottom: 1px solid #ddd;
        padding-bottom: 10px;
    }
</style>

<hr class="m-0" />
<!-- Header Section -->
<div>
    <h2 class="fw-bold font-header text-center m-3">Roman Catholic Cemetery Tomb & Niche Care</h2>
    <hr />
</div>

<div class="my-4 mx-5">
    <!-- Loop through the care services -->
    @forelse($tombNicheCares as $care) @if($care->care_type === 'Tomb Care')
    <!-- Tomb Maintenance Section -->
    <div class="maintenance-section mb-4">
        <h3 class="fw-bold mb-3 font-header fs-3">Tomb Maintenance</h3>
        @if($care->description)
        <p class="font-body px-4 mb-4" style="text-align: justify; font-size: 19px;">{{ $care->description }}</p>
        @else
        <p class="font-body px-4 mb-4" style="text-align: justify; font-size: 19px;">No tomb care maintenance description available</p>
        @endif
        <p class="fw-bold fs-5 font-body px-4 mb-2">Price Description:</p>
        @if($care->price_description)
        <p class="font-body px-4" style="text-align: justify; font-size: 19px;">{{ $care->price_description }}</p>
        @else
        <p class="font-body px-4" style="text-align: justify; font-size: 19px;">No tomb care maintenance price description available</p>
        @endif
    </div>
    @elseif($care->care_type === 'Niche Care')
    <!-- Niche Maintenance Section -->
    <div class="maintenance-section">
        <h3 class="fw-bold mb-3 font-header fs-3">Niche Maintenance</h3>
        @if($care->description)
        <p class="font-body px-4 mb-4" style="text-align: justify; font-size: 19px;">{{ $care->description }}</p>
        @else
        <p class="font-body px-4 mb-4" style="text-align: justify; font-size: 19px;">No niche care maintenance description available</p>
        @endif
        <p class="fw-bold fs-5 font-body px-4 mb-2">Price Description:</p>
        @if($care->price_description)
        <p class="font-body px-4" style="text-align: justify; font-size: 19px;">{{ $care->price_description }}</p>
        @else
        <p class="font-body px-4" style="text-align: justify; font-size: 19px;">No niche care maintenance price description available'</p>
        @endif
    </div>
    @endif @empty
    <p class="text-center font-header fw-bold">No tomb & niche information available at this time.</p>
    @endforelse
</div>
@endsection