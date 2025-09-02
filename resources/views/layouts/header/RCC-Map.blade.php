<!-- resources/views/layouts/header/RCC-Map.blade.php -->
@extends('layouts.landing-page') @section('title', 'RCC Map') @section('content')
<link rel="stylesheet" href="{{ asset('css/map.css') }}" />
<hr class="m-0" />
<div>
    <h2 class="fw-bold font-header text-center m-3">Roman Catholic Cemetery Map</h2>
    <hr />
    <!-- Map -->
    <div class="map-container">
        <div id="custom-map" class="custom-map" style="background-image: url('{{ isset($details) && isset($details->rcc_image) ? asset('storage/' . $details->rcc_image) : '' }}');">
            @if (isset($details) && isset($details->rcc_image) && $details->rcc_image)
            <!-- Download Map Button -->
            <button class="download-btn font-header" data-bs-toggle="modal" data-bs-target="#downloadMapModal">
                Download Map
            </button>
            <div class="zoom-controls">
                <button class="fw-bold" id="zoom-in">+</button>
                <button class="fw-bold" id="zoom-out">-</button>
            </div>
            @else
            <p class="font-header fw-bold text-center">No map image is available at the moment.</p>
            @endif
        </div>
    </div>

    <!-- Hidden Download Link -->
    <a
        id="download-link"
        href="{{ isset($details) && isset($details->rcc_image) ? asset('storage/' . $details->rcc_image) : '#' }}"
        download="{{ isset($details) && isset($details->rcc_image) ? asset('storage/' . $details->rcc_image) : '#' }}"
        style="display: none;"
    ></a>
    <br />

    <!-- Map Legend Section -->
    <div class="map-legend-section">
        <h4 class="font-header fs-5 fw-bold mb-3 text-left">Map Legend:</h4>
        <div class="map-legend-image">
            @if(isset($details) && isset($details->legend_image) && $details->legend_image)
            <img src="{{ asset('storage/' . $details->legend_image) }}" alt="Map Legend Image" id="legend-image" class="img-fluid" />
            @else
            <p class="font-header fw-bold text-center">No legend image is available at the moment.</p>
            @endif
        </div>
    </div>

    <!-- Download Map Modal -->
    <div class="modal fade" id="downloadMapModal" tabindex="-1" aria-labelledby="downloadMapModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold font-header" id="downloadMapModalLabel"><i class="fa-solid fa-question-circle"></i> Download Map</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p class="font-body">Do you want to download the Roman Catholic Cemetery map?</p>
                    <div class="d-flex justify-content-center">
                        <button type="button" id="confirm-download" class="btn btn-primary mx-4 w-25 font-header">Yes</button>
                        <button type="button" class="btn btn-secondary mx-4 w-25 font-header" data-bs-dismiss="modal">No</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links Section -->
    <hr class="mb-0 mt-4" />
    <div class="quick-links-section">
        <h3 class="text-left px-5 my-3 font-header fw-bold">Quick Links</h3>
        <hr class="mb-4" />
        <div class="quick-links-grid">
            <!-- Flower Delivery -->
            <div class="quick-link-item">
                <img src="/images/flower-delivery.jpeg" alt="Flower Delivery" class="img-fluid" />
                <p class="link-description font-body">
                    Give flowers to your loved ones wherever you are. Select your favorite flowers from our partnered flower shop, and they will deliver them for you.
                </p>
                <a href="{{ route('flower_shop') }}" class="quick-link-btn fw-bold font-header">Flower Delivery &nbsp; &rarr;</a>
            </div>

            <!-- Tomb Cleaning -->
            <div class="quick-link-item">
                <img src="/images/tomb-cleaning.jpeg" alt="Tomb Cleaning" class="img-fluid" />
                <p class="link-description font-body">
                    Ensure your loved one's resting place remains clean and beautiful with our tomb cleaning service, even when you cannot visit personally.
                </p>
                <a href="{{route('tomb_cleaning')}}" class="quick-link-btn font-header">Tomb Cleaning &nbsp; &rarr;</a>
            </div>

            <!-- Tomb Update Request -->
            <div class="quick-link-item">
                <img src="/images/remains-removal.jpeg" alt="Tomb Update Request" class="img-fluid" />
                <p class="link-description font-body">
                    Stay informed about the condition of your deceased loved one with our remains removal information. Simply log in to access this feature.
                </p>
                <a href="{{route('remains-removal')}}" class="quick-link-btn font-header">Remains Removal Info &nbsp; &rarr;</a>
            </div>
        </div>
    </div>
</div>
@endsection
<script src="{{ asset('js/map.js') }}"></script>