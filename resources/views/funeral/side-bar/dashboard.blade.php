<!-- resources/views/funeral/side-bar/dashboard.blade.php -->
@extends('funeral.funeral-layout') @section('title', 'Dashboard') @section('content')
<!-- Header Section -->
<div>
    <h2 class="fw-bold font-header text-left p-0 m-0 fs-3">Dashboard</h2>
    <hr />
</div>
<div class="row">
    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">Casket & Urns</p>
                    <h2 class="font-header fw-bold fs-1">{{$casketUrn ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size: 19px;">Total Number</p>
                </div>
                <div>
                    <i class="bi bi-box2 me-4" style="font-size: 4.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">List of Products</p>
                    <h2 class="font-header fw-bold fs-1">{{$products ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size: 19px;">Total Number</p>
                </div>
                <div>
                    <i class="bi bi-tags me-4" style="font-size: 4.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">List of Services</p>
                    <h2 class="font-header fw-bold fs-1">{{$services ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size: 19px;">Total Number</p>
                </div>
                <div>
                    <i class="bi bi-people-fill me-4" style="font-size: 4.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">Products & Services</p>
                    <h2 class="font-header fw-bold fs-1">{{$total ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size: 19px;">Total Number</p>
                </div>
                <div>
                    <i class="bi bi-list-ul me-4" style="font-size: 4.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection