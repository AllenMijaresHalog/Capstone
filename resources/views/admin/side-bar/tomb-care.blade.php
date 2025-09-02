<!-- resources/views/admin/side-bar/tomb-care.blade.php -->
@extends('admin.admin-layout') @section('title', 'Tomb Care') @section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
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
    <h2 class="fw-bold font-header text-left p-0 m-0 fs-3">Tomb Care Service</h2>
    <hr>
</div>
<div>
    <div class="card w-100">
        <div class="card-body">
            <ul class="nav nav-tabs text-center" id="overviewTab" role="tablist" style="width: 100%">
                <li class="nav-item flex-fill">
                    <a class="nav-link text-dark font-header active" style="font-size: 18px;" id="overview-details-tab" data-bs-toggle="tab" href="#overview-details" role="tab" aria-controls="overview-details" aria-selected="true">Overview Tomb Care</a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link text-dark font-header" style="font-size: 18px;" id="edit-details-tab" data-bs-toggle="tab" href="#edit-details" role="tab" aria-controls="edit-details" aria-selected="false">Edit Tomb Care</a>
                </li>
            </ul>
            <hr class="m-0">
            <div class="tab-content mt-3" id="overviewTabContent">
                <div class="tab-pane fade show active" id="overview-details" role="tabpanel" aria-labelledby="overview-details-tab">
                    <div class="mx-3 mb-3 mt-4">
                        <h3 class="font-header fw-bold fs-5 mb-3">Tomb Care Description</h3> 
                        <div class="mx-4">
                            <p class="font-body" style="text-align: justify; font-size:17px; word-spacing:5px;">{{$tombCares->description ?? 'Tomb care description are currently unavailable. Please provide a description.'}}</p>
                        </div>
                    </div>
        
                    <div class="mx-3 mb-3 mt-4">
                        <h3 class="font-header fw-bold mb-3" style="font-size: 18px;">Price Description</h3>
                        <div class="mx-4">
                            <p class="font-body" style="text-align: justify; font-size:17px; word-spacing:5px;">{{$tombCares->price_description ?? 'Tomb care price description are currently unavailable. Please provide a description.'}}</p>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="edit-details" role="tabpanel" aria-labelledby="edit-details-tab">
                    <form id="rcc-info-form" action="{{ route('admin.tomb.care.update') }}" method="POST" enctype="multipart/form-data" class="needs-validation">
                        @csrf
                        <input type="hidden" name="care_type" value="Tomb Care">
                        <div class="mb-4 mx-3">
                            <label class="form-label font-header" style="font-size:19px" for="desc">Tomb Care Description</label>
                            <textarea name="description" style="font-size:17px; text-align:justify;" id="desc" class="form-control font-body" rows="5" required>{{$tombCares->description ?? 'Enter the tomb care description here...'}}</textarea>
                        </div>
        
                        <div class="mb-4 mx-3">
                            <label class="form-label font-header" style="font-size:19px" for="pdesc">Tomb Care Price Description</label>
                            <textarea name="price_description" style="font-size:17px; text-align:justify;"  id="pdesc" class="form-control font-body" rows="5" required>{{$tombCares->price_description ?? 'Enter the tomb care price description here...'}}</textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end mb-2">
                        <button type="submit" class="btn btn-primary mx-3 font-header" style="width:180px;">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection