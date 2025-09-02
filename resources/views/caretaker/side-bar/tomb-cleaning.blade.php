<!-- resources/views/caretaker/side-bar/tomb-cleaning.blade.php -->
@extends('caretaker.caretakers-layout')
@section('title', 'Tomb Cleaning Services')
@section('content')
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
@endif
@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0">An error occurred. Please resolve the following issues:</p>
    <ul>
        @foreach ($errors->all() as $error)
        <li class="font-body">{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
@if (session('exception_error'))
<div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0">{{ session('exception_error') }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<!-- Content -->
<div>
    <h2 class="fw-bold font-header">Tomb Cleaning Services</h2>
    <hr />
</div>
<div>
    <div class="card">
        <div class="card-body">
            <ul class="nav nav-tabs text-center" id="tombCleaningTab" role="tablist">
                <li class="nav-item flex-fill">
                    <a class="nav-link text-dark font-header active" style="font-size: 18px;" id="basic-tab" data-bs-toggle="tab" href="#basic" role="tab" aria-controls="basic" aria-selected="true">Basic Cleaning</a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link text-dark font-header" style="font-size: 18px;" id="advanced-tab" data-bs-toggle="tab" href="#advanced" role="tab" aria-controls="advanced" aria-selected="false">Advanced Cleaning</a>
                </li>
            </ul>
            <hr class="m-0">
            <div class="tab-content mt-3" id="tombCleaningTabContent">
                <!-- Basic Cleaning Tab -->
                <div class="tab-pane fade show active" id="basic" role="tabpanel" aria-labelledby="basic-tab">
                    <h4 class="font-header fs-4 fw-bold text-center mb-4 mt-4">Basic Tomb Cleaning</h4>
                    <hr>
                    <div class="mx-3">
                        <p class="font-header fw-bold" style="font-size: 19px;" >Description:</p>
                        <p class="font-body mx-4" style="font-size: 18px; text-align:justify;">{{ $basicCleaning->description ?? 'Basic tomb cleaning description is unavailable' }}</p>

                        <p class="font-header fw-bold" style="font-size: 19px;">Price:</p>
                        <p class="font-body mx-4" style="font-size: 18px;">
                            {{ isset($basicCleaning) ? number_format($basicCleaning->price, 2) : 'Basic tomb cleaning price is unavailable' }}
                        </p>

                        <p class="font-header fw-bold" style="font-size: 19px;">Price Description:</p>
                        <p class="font-body mx-4" style="font-size: 18px; text-align:justify;">{{ $basicCleaning->price_description ?? 'Basic tomb cleaning price description is unavailable' }}</p>
                    </div>
                    <hr>
                    <div class="text-end">
                        <button class="btn btn-primary font-header" data-bs-toggle="modal" data-bs-target="#editBasicCleaningModal">Edit Details</button>
                    </div>
                </div>
                <!-- Advanced Cleaning Tab -->
                <div class="tab-pane fade" id="advanced" role="tabpanel" aria-labelledby="advanced-tab">
                    <h4 class="font-header fw-bold text-center mb-4">Advanced Tomb Cleaning</h4>
                    <hr>
                    <div class="mx-3">
                        <p class="font-header fw-bold" style="font-size: 19px;">Description:</p>
                        <p class="font-body mx-4" style="font-size: 18px; text-align:justify;">{{ $advancedCleaning->description ?? 'Advanced tomb cleaning description is unavailable' }}</p>

                        <p class="font-header fw-bold" style="font-size: 19px;">Price:</p>
                        <p class="font-body mx-4" style="font-size: 18px;">
                            {{ isset($advancedCleaning) ? number_format($advancedCleaning->price, 2) : 'Advanced tomb cleaning price is unavailable' }}
                        </p>                        
                        <p class="font-header fw-bold" style="font-size: 19px;">Price Description:</p>
                        <p class="font-body mx-4" style="font-size: 18px; text-align:justify;">{{ $advancedCleaning->price_description ?? 'Advanced tomb cleaning price description is unavailable' }}</p>
                    </div>
                    <hr>
                    <div class="text-end">
                        <button class="btn btn-primary font-header" data-bs-toggle="modal" data-bs-target="#editAdvancedCleaningModal">Edit Details</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Basic Cleaning Modal -->
<div class="modal fade" id="editBasicCleaningModal" tabindex="-1" aria-labelledby="editBasicCleaningModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold">Edit Basic Cleaning Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('caretaker.tombcleaning.update-basic') }}" method="POST" class="needs-validation">
                    @csrf
                    <input type="hidden" name="type" value="Basic">
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size:19px">Description</label>
                        <textarea class="form-control font-body" style="font-size:17px; text-align:justify;" name="description" rows="5" placeholder="Enter the basic tomb cleaning description here..." required>{{ $basicCleaning->description ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size:19px">Price</label>
                        <input type="number" step="0.01" class="form-control font-body" style="font-size:17px" name="price" value="{{ $basicCleaning->price ?? '' }}" placeholder="Enter the basic tomb cleaning price" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size:19px">Price Description</label>
                        <textarea class="form-control font-body" style="font-size:17px; text-align:justify;" name="price_description" rows="3" placeholder="Enter the basic tomb cleaning price description here..." required>{{ $basicCleaning->price_description ?? '' }}</textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary font-header">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Advanced Cleaning Modal -->
<div class="modal fade" id="editAdvancedCleaningModal" tabindex="-1" aria-labelledby="editAdvancedCleaningModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold">Edit Advanced Cleaning Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('caretaker.tombcleaning.update-advanced') }}" method="POST" class="needs-validation">
                    @csrf
                    <input type="hidden" name="type" value="Advanced">
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size:19px">Description</label>
                        <textarea class="form-control font-body" style="font-size:17px; text-align:justify;" name="description" rows="5" placeholder="Enter the advanced tomb cleaning description here..." required>{{ $advancedCleaning->description ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size:19px">Price</label>
                        <input type="number" step="0.01" class="form-control font-body" style="font-size:17px" name="price" value="{{ $advancedCleaning->price ?? '' }}" placeholder="Enter the advanced tomb cleaning price" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size:19px">Price Description</label>
                        <textarea class="form-control font-body" style="font-size:17px; text-align:justify;" name="price_description" rows="3" placeholder="Enter the advanced tomb cleaning price description here..." required>{{ $advancedCleaning->price_description ?? '' }}</textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary font-header">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

<!-- Initialize Tooltips (if any) -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function (tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>