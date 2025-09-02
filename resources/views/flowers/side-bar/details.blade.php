<!-- resources/views/flowers/side-bar/details.blade.php -->
@extends('flowers.flower-layout') @section('title', 'Flowershop Details') @section('content')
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
    <h2 class="fw-bold font-header text-left p-0 m-0 fs-3">Flowershop Details</h2>
    <hr />
</div>
<div>
    <div class="card w-100">
        <div class="card-body">
            <ul class="nav nav-tabs text-center" id="flowerTab" role="tablist" style="width: 100%;">
                <li class="nav-item flex-fill">
                    <a class="nav-link text-dark font-header active" style="font-size: 18px;" id="basic-details-tab" data-bs-toggle="tab" href="#basic-details" role="tab" aria-controls="basic-details" aria-selected="true">Basic Flowershop Details</a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link text-dark font-header" style="font-size: 18px;" id="additional-details-tab" data-bs-toggle="tab" href="#additional-details" role="tab" aria-controls="additional-details" aria-selected="false">Additional Flowershop Details</a>
                </li>
            </ul>
            <hr class="m-0">
            <div class="tab-content mt-3" id="flowerTabContent">
                <div class="tab-pane fade show active" id="basic-details" role="tabpanel" aria-labelledby="basic-details-tab">
                    <h4 class="font-header fs-4 fw-bold text-center mb-4 mt-4">{{ $flowershop->name ?? Auth::user()->username ?? 'Flower Shop' }}</h4>
                    <hr>
                    <h3 class="font-header fw-bold fs-5 my-3 ms-4">Flowershop Image</h3>
                    <div class="text-center">
                        @if ($flowershop && $flowershop->image)
                            <img class="w-100" style="height: 25rem;" src="{{ Storage::url($flowershop->image) }}" alt="Flowershop Image">
                        @else
                            <p class="font-body">Flower Shop image is unavailable.</p>
                        @endif
                    </div>
                    <hr>
                    <h3 class="font-header fw-bold fs-5 my-3 ms-4">Flowershop Tagline</h3>
                    <p style="font-size: 17px; font-style: italic;" class="font-body mx-4 text-center">{{ $flowershop->tagline ?? 'Funeral home tagline is unavailable.' }}</p>
                    <hr>
                    <div class="mx-3 mt-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Location:</p>
                            <p class="font-body" style="font-size: 18px;">{{ $flowershop->location ?? $premium->location ?? 'Flower shop location is unavailable' }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Phone Number:</p>
                            <p class="font-body" style="font-size: 18px;">{{ $flowershop->phone_number ?? $premium->phone_number ?? 'Flower shop phone number is unavailable' }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Email:</p>
                            <p class="font-body" style="font-size: 18px;">{{ $flowershop->email ?? $premium->email ?? 'Flower shop email is unavailable' }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Facebook Page:</p>
                            <p class="font-body" style="font-size: 18px;"><a class="font-body" href="{{ $flowershop->fb_link ?? '#' }}" style="text-decoration: none;">{{ $flowershop->name ?? 'Facebook link is unavailable' }}</a></p>
                        </div>
                    </div>
                    <hr class="mb-1">
                    <div class="text-end mb-2">
                        <button class="btn btn-primary font-header mb-0 mx-4 mt-3 px-4" data-bs-toggle="modal" data-bs-target="#editBasicDetailsModal">Edit Details</button>
                    </div>
                </div>
                <div class="tab-pane fade" id="additional-details" role="tabpanel" aria-labelledby="additional-details-tab">
                    <h4 class="font-header fs-4 fw-bold text-center mb-4 mt-4">{{ $flowershop->name ?? Auth::user()->username ?? 'Flower Shop' }}</h4>
                    <hr>
                    <h3 class="font-header fw-bold fs-5 my-3 ms-4">Flowershop Additional Images <i class="bi bi-info-circle ms-2" data-bs-toggle="tooltip" data-bs-placement="right" title="These additional images will be displayed when your flowershop is clicked, providing users with a more detailed view of your services and facilities."></i></h3>
                    <div class="text-center">
                        @if ($flowershop && $flowershop->additional_images)
                            @forelse($flowershop->additional_images as $image)
                                <div class="col-12 mb-3">
                                    <div class="border-box border-box--small p-2">
                                        <img src="{{ Storage::url($image) }}" alt="Additional Image" class="img-fluid rounded">
                                    </div>
                                </div>
                            @empty
                                <p class="font-body">No additional images uploaded yet.</p>
                            @endforelse
                        @else
                            <p class="font-body">No additional images uploaded yet.</p>
                        @endif
                    </div>
                    <hr>
                    <div class="mx-4 mt-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Service Hours:</p>
                            <p class="font-body" style="font-size: 18px;">{{ $flowershop->service_hours ?? 'Opening & closing hours is unavailable' }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-header fw-bold" style="font-size: 19px;">Delivery Fee:</p>
                            <p class="font-body" style="font-size: 18px;">
                                ₱{{ isset($flowershop->delivery_fee) ? number_format($flowershop->delivery_fee, 2) : 'No delivery fee available' }}
                            </p>                            
                        </div>
                    </div>
                    <hr class="mb-1">
                    <div class="text-end mb-2">
                        <button class="btn btn-primary font-header mb-0 mx-4 mt-3 px-4" data-bs-toggle="modal" data-bs-target="#editAdditionalDetailsModal">Edit Details</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Edit Basic Details Modal -->
<div class="modal fade" id="editBasicDetailsModal" tabindex="-1" aria-labelledby="editBasicDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5">Edit Flowershop Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form action="{{ route('flowershop.details.update-basic') }}" method="POST" enctype="multipart/form-data" class="needs-validation pb-2 pt-3 px-4">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Flowershop Image</label>
                        <div class="border-box border-box--large text-center mb-3">
                            @if($flowershop && $flowershop->image)
                            <img src="{{ Storage::url($flowershop->image) }}" alt="Flowershop Image" class="img-fluid rounded font-body" />
                            @else
                            <p class="text-muted font-body fw-bold">No image uploaded yet.</p>
                            @endif
                        </div>
                        <input type="file" class="form-control" name="image" accept="image/*" />
                        <small class="form-text text-muted font-body">Upload a new image to replace the existing one. Leave blank to keep the current image.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Flowershop Name</label>
                        <input type="text" class="form-control font-body" name="name" placeholder="Enter Flower Shop Name" value="{{ $flowershop->name ?? Auth::user()->username ?? '' }}" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Flowershop Tagline</label>
                        <input type="text" class="form-control font-body" name="tagline" placeholder="Enter Flower Shop Tagline" value="{{ $flowershop->tagline ?? '' }}" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Flowershop Location</label>
                        <input type="text" class="form-control font-body" name="location" placeholder="Enter Flower Shop Location" value="{{ $flowershop->location ?? $premium->location ?? '' }}" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Phone Number</label>
                        <input type="tel" class="form-control font-body" name="phone_number" placeholder="Enter Phone Number" value="{{ $flowershop->phone_number ?? $premium->phone_number ?? '' }}" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Email</label>
                        <input type="email" class="form-control font-body" name="email" placeholder="Enter Email" value="{{ $flowershop->email ?? $premium->email ?? '' }}" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Facebook Page Link</label>
                        <input type="url" class="form-control font-body" name="fb_link" placeholder="Enter Facebook Page Link" value="{{ $flowershop->fb_link ?? '' }}" />
                        <small class="form-text text-muted font-body">Enter a valid URL (e.g., https://facebook.com/yourpage).</small>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Edit Additional Details Modal -->
<div class="modal fade" id="editAdditionalDetailsModal" tabindex="-1" aria-labelledby="editAdditionalDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5">Edit Additional Flowershop Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form action="{{ route('flowershop.details.update-additional') }}" method="POST" enctype="multipart/form-data" class="needs-validation pb-2 pt-3 px-4">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label font-header" style="font-size: 18px;">
                            Additional Images
                            <i class="bi bi-info-circle ms-2" data-bs-toggle="tooltip" data-bs-placement="right" title="These additional images will be displayed when your flowershop is clicked, providing users with a more detailed view of your services and facilities."></i>
                        </label>
                        <div class="row mt-2">
                            @for ($i = 0; $i < 4; $i++)
                                <div class="col-6 mb-3">
                                    <label class="form-label font-header" style="font-size: 18px;">Image {{ $i + 1 }}</label>
                                    <div class="d-flex align-items-center mb-2">
                                        @if (isset($flowershop->additional_images[$i]))
                                            <img src="{{ Storage::url($flowershop->additional_images[$i]) }}" alt="Additional Image {{ $i + 1 }}" class="img-thumbnail me-2" style="width: 100px; height: 100px; object-fit: cover;">
                                        @else
                                            <div class="me-2 text-muted" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center; border: 1px dashed #ced4da;">
                                                No Image
                                            </div>
                                        @endif
                                        <input type="file" name="additional_images[]" class="form-control" accept="image/*">
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Mon-Fri Opening & Closing Hours</label>
                        <input type="text" class="form-control font-body" name="service_hours" placeholder="ex. 7:00 am - 5:00 pm (Monday to Friday)" value="{{ $flowershop->service_hours ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Delivery Fee</label>
                        <input type="text" class="form-control font-body" name="delivery_fee" placeholder="Enter order delivery fee" value="{{ $flowershop->delivery_fee	 ?? '' }}">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function (tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
