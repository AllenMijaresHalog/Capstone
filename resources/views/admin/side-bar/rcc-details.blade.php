<!-- resources/views/admin/side-bar/rcc-details.blade.php -->
@extends('admin.admin-layout') @section('title', 'RCC Details') @section('content')
<link rel="stylesheet" href="{{ asset('css/rcc-info.css') }}" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
<meta name="csrf-token" content="{{ csrf_token() }}" />
<style>
    .nav-link.active {
        font-weight: bold;
    }
</style>
<!-- Error Handling -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0"><strong>Success!</strong> {{ session('success') }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif @if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show shadow" style="text-align: justify;" role="alert">
    <p class="font-header m-0">An error occurred. Please try again and resolve the following issues:</p>
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li class="ms-2 mt-1 font-body">{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif @if (session('exception_error'))
<div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0">{{ session('exception_error') }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<!-- Content -->
<div>
    <h2 class="fw-bold font-header text-left p-0 m-0 fs-3">Roman Catholic Cemetery Details</h2>
    <hr />
</div>
<div>
    <div class="card w-100">
        <div class="card-body">
            <ul class="nav nav-tabs text-center" id="overview" role="tablist" style="width: 100%;">
                <li class="nav-item flex-fill">
                    <a class="nav-link text-dark font-header active" style="font-size: 18px;" id="overview-details-tab" data-bs-toggle="tab" href="#overview-details" role="tab" aria-controls="overview-details" aria-selected="true">
                        Overview RCC Details
                    </a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link text-dark font-header" style="font-size: 18px;" id="edit-details-tab" data-bs-toggle="tab" href="#edit-details" role="tab" aria-controls="edit-details" aria-selected="false">Edit RCC Details</a>
                </li>
            </ul>
            <hr class="m-0" />
            <div class="tab-content mt-3" id="overviewContent">
                <div class="tab-pane fade show active" id="overview-details" role="tabpanel" aria-labelledby="overview-details-tab">
                    <div class="mx-3 mb-3 mt-4">
                        <h3 class="font-header fw-bold fs-5 mb-3">Roman Catholic Cemetery Map</h3>
                        <div class="text-center">
                            @if ($details && $details->rcc_image)
                            <img class="w-100" style="height: 25rem;" src="{{ asset('storage/' . $details->rcc_image) }}" alt="RCC Map" />
                            @else
                            <p class="font-body">Insert Roman Catholic Cemetery Map.</p>
                            @endif
                        </div>
                    </div>

                    <div class="mx-3 mb-3 mt-4">
                        <h3 class="font-header fw-bold fs-5 mb-3">Map Legend</h3>
                        <div class="text-center">
                            @if ($details && $details->legend_image)
                            <img class="w-100" style="height: 13rem;" src="{{ asset('storage/' . $details->legend_image) }}" alt="RCC Map Legend" />
                            @else
                            <p class="font-body">Insert Map legend</p>
                            @endif
                        </div>
                    </div>
                    <hr />
                    <div class="mx-3 mt-4">
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Telephone Number :</p>
                            <p class="font-body" style="font-size: 18px;">{{ $details->tel_number ?? 'Insert contact number' }}</p>
                        </div>
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Email Address :</p>
                            <p class="font-body" style="font-size: 18px;">{{ $details->rcc_email ?? 'Insert email address' }}</p>
                        </div>
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Cemetery Hours :</p>
                            <p class="font-body" style="font-size: 18px;">{{ $details->cemetery_hours ?? 'Insert cemetery hours' }}</p>
                        </div>
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Office Hours :</p>
                            <p class="font-body" style="font-size: 18px;">{{ $details->office_hours ?? 'Insert office hours' }}</p>
                        </div>
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Office Break Time :</p>
                            <p class="font-body" style="font-size: 18px;">{{ $details->office_break ?? 'Insert office break time' }}</p>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="edit-details" role="tabpanel" aria-labelledby="edit-details-tab">
                    <form id="rcc-info-form" action="{{ route('admin.rcc.details.update') }}" method="POST" enctype="multipart/form-data" class="needs-validation">
                        @csrf
                        <div class="mb-3 mx-3">
                            <label class="font-header" style="font-size: 18px;" for="rcc_image">Roman Catholic Cemetery Map Image</label>
                            <input type="file" class="font-body" id="rcc_image" name="rcc_image" />
                        </div>

                        <div class="mb-3 mx-3">
                            <label class="font-header" style="font-size: 18px;" for="legend_image">Map Legend Image</label>
                            <input type="file" class="font-body" id="legend_image" name="legend_image" />
                        </div>

                        <div class="mb-3 mx-3">
                            <label class="font-header" style="font-size: 18px;" for="tel_number">Telephone Number</label>
                            <input type="text" class="font-body" id="tel_number" name="tel_number" value="{{ $details->tel_number ?? ''}}" placeholder="Enter telephone number" required />
                        </div>

                        <div class="mb-3 mx-3">
                            <label class="font-header" style="font-size: 18px;" for="rcc_email">Email Address</label>
                            <input type="text" class="font-body" id="rcc_email" name="rcc_email" value="{{ $details->rcc_email ?? ''}}" placeholder="Enter email address" required />
                        </div>

                        <div class="mb-3 mx-3">
                            <label class="font-header" style="font-size: 18px;" for="cemetery_hours">Cemetery Hours</label>
                            <input type="text" class="font-body" id="cemetery_hours" name="cemetery_hours" value="{{ $details->cemetery_hours ?? ''}}" placeholder="Enter cemetery hours (e.g., 7:00 AM – 4:00 PM)." required />
                        </div>

                        <div class="mb-3 mx-3">
                            <label class="font-header" style="font-size: 18px;" for="office_hours">Office Hours</label>
                            <input type="text" class="font-body" id="office_hours" name="office_hours" value="{{ $details->office_hours ?? ''}}" placeholder="Enter office hours (e.g., 7:00 AM – 4:00 PM)." required />
                        </div>

                        <div class="mb-3 mx-3">
                            <label class="font-header" style="font-size: 18px;" for="office_break">Office Break Hours</label>
                            <input type="text" class="font-body" id="office_break" name="office_break" value="{{ $details->office_break ?? ''}}" placeholder="Enter office break hours (e.g., 7:00 AM – 4:00 PM)." required />
                        </div>
                        <div class="text-end mb-2">
                            <button type="submit" class="btn btn-primary mx-3 font-header" style="width: 180px;">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection