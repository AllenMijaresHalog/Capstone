<!-- resources/views/admin/side-bar/basic-subscription.blade.php -->
@extends('admin.admin-layout')  @section('title', 'Basic Subscription') @section('content')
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
<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-3 w-100">
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Basic Subscription</h2>
    <!-- Button to trigger Create New Announcement Modal -->
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 160px;" data-bs-toggle="modal" data-bs-target="#AddbasicModal" data-action="add"><i class="bi bi-plus-lg me-1"></i> Add New</button>
</div>
<hr />
<div>
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <form method="GET" action="{{ route('admin.basic.index') }}" class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                <div class="order-2 order-md-1 mt-2 mt-md-0">
                    <label class="font-header" style="font-size:19px">
                        Show
                        <select name="per_page" class="form-select d-inline-block w-auto fw-bold" onchange="this.form.submit()">
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                            <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                        </select>
                        entries
                    </label>
                </div>
                <div class="order-1 order-md-2 mb-2 mb-md-0">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control font-body" style="font-size: 18px;" placeholder="Search Funeral Name">
                </div>
            </form>
        </div>
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Funeral Name</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Start Date</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">End Date</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Status</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody id="results">
                    @forelse($basic as $basics)
                        <tr>
                            <td class="text-center font-body">{{ $basics->funeral_name }}</td>
                            <td class="text-center font-body">{{ date('M d, Y', strtotime($basics->start_date)) ?? 'N/A' }}</td>
                            <td class="text-center font-body">{{ date('M d, Y', strtotime($basics->end_date)) ?? 'N/A' }}</td>
                            <td class="text-center font-body">
                                @if ($basics->status === 'subscribed')
                                    <button class="btn btn-primary py-1 px-3 m-0" style="border-radius: 15px; width:115px;">Subscribed</button>
                                @else
                                    <button class="btn btn-danger py-1 px-3 m-0" style="border-radius: 15px; width:115px;">Expired</button>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($basics->status === 'expired')
                                    <a href="#" class="text-dark me-2" style="text-decoration: none" 
                                       data-bs-toggle="modal" data-bs-target="#viewSubscriptionModal"
                                       onclick="viewSubscriptionDetails({{ $basics->toJson() }})"
                                       title="View Subscription">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="#" class="text-success me-2" style="text-decoration: none" 
                                       data-bs-toggle="modal" data-bs-target="#renewSubscriptionModal"
                                       onclick="renewSubscription({{ $basics->toJson() }})"
                                       title="Renew Subscription">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </a>
                                @else
                                    <a href="#" class="text-dark me-2" style="text-decoration: none" 
                                       data-bs-toggle="modal" data-bs-target="#viewSubscriptionModal"
                                       onclick="viewSubscriptionDetails({{ $basics->toJson() }})"
                                       title="View Subscription">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="#" class="text-warning me-2" style="text-decoration: none" 
                                       data-bs-toggle="modal" data-bs-target="#editSubscriptionModal"
                                       onclick="editSubscriptionDetails({{ $basics->toJson() }})"
                                       title="Edit Subscription">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="#" class="text-success me-2" style="text-decoration: none" 
                                       data-bs-toggle="modal" data-bs-target="#renewSubscriptionModal"
                                       onclick="renewSubscription({{ $basics->toJson() }})"
                                       title="Renew Subscription">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center font-body fw-bold">No basic subscription available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="font-header d-flex justify-content-between align-items-center mx-3 mb-3 mt-2">
            <div>
                Showing {{ $basic->firstItem() ?? 0 }} to {{ $basic->lastItem() ?? 0 }} of {{ $basic->total() }} entries
            </div>
            <div class="pagination-links">
                <style>
                    .pagination .page-link {
                        color: black; 
                        background-color: white; 
                        border: 1px solid #ddd; 
                    }
                    .pagination .active .page-link {
                        background-color: black; 
                        color: white !important;
                        border-color: black; 
                    }
                </style>
                {{ $basic->appends(request()->input())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
<!-- Add Subscription Modal -->
<div class="modal fade" id="AddbasicModal" tabindex="-1" aria-labelledby="AddbasicModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="AddbasicModalLabel">Add New Subscription</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form id="subscriptionPlanForm" action="{{ route('admin.basic.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf
                    <!-- Funeral Name Field -->
                    <div class="mb-3">
                        <label for="funeral_name" class="form-label font-header" style="font-size: 18px;">Funeral Name</label>
                        <input type="text" name="funeral_name" class="form-control font-body" id="funeral_name" placeholder="Enter funeral name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the funeral name.</p>
                        </div>
                    </div>

                    <!-- Duration Field -->
                    <div class="mb-3">
                        <label for="duration" class="form-label font-header" style="font-size: 18px;">Duration</label>
                        <select name="duration" class="form-select font-body" id="duration" required>
                            <option value="" disabled selected>Select Duration</option>
                            <option value="1">One Month</option>
                            <option value="3">Three Months</option>
                            <option value="6">Six Months</option>
                            <option value="12">One Year</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the duration.</p>
                        </div>
                    </div>

                    <!-- Image Field -->
                    <div class="mb-3">
                        <label for="image" class="form-label font-header" style="font-size: 18px;">Image</label>
                        <input type="file" name="image" class="form-control font-body" id="image" accept="image/*" />
                    </div>
                    <!-- Location Field -->
                    <div class="mb-3">
                        <label for="location" class="form-label font-header" style="font-size: 18px;">Location</label>
                        <input type="text" name="location" class="form-control font-body" id="location" placeholder="Enter location" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the location.</p>
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="mb-3">
                        <label for="email" class="form-label font-header" style="font-size: 18px;">Email</label>
                        <input type="email" name="email" class="form-control font-body" id="email" placeholder="Enter email" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter a valid email.</p>
                        </div>
                    </div>

                    <!-- Phone Number Field -->
                    <div class="mb-3">
                        <label for="phone_number" class="form-label font-header" style="font-size: 18px;">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control font-body" id="phone_number" placeholder="Enter phone number" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the phone number.</p>
                        </div>
                    </div>
                    <!-- FB Page Field -->
                    <div class="mb-3">
                        <label for="fb_page" class="form-label font-header" style="font-size: 18px;">FB Page</label>
                        <input type="text" name="fb_page" class="form-control font-body" id="fb_page" placeholder="Enter Facebook page link" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the Facebook page link.</p>
                        </div>
                    </div>
                    <hr />
                    <!-- Payment Details Section -->
                    <h6 class="font-header mb-3 fw-bold" style="font-size: 19px;">Payment Details</h6>

                    <!-- Amount Field -->
                    <div class="mb-3">
                        <label for="amount" class="form-label font-header" style="font-size: 18px;">Amount</label>
                        <input type="number" name="amount" class="form-control font-body" id="amount" placeholder="Enter payment amount" />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the payment amount.</p>
                        </div>
                    </div>
                    <!-- Payment Date Field -->
                    <div class="mb-3">
                        <label for="payment_date" class="form-label font-header" style="font-size: 18px;">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control font-body" id="payment_date" />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the payment date.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="reciever_name" class="form-label font-header" style="font-size: 18px;">Payment Reciever</label>
                        <input type="text" name="reciever_name" class="form-control font-body" id="reciever_name" placeholder="Enter payment receiver name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the reciever of the payment.</p>
                        </div>
                    </div>
                    <!-- Hidden input for basic subscription -->
                    <input type="text" name="status" value="subscribed" style="display: none;" />
                    <input type="hidden" name="start_date" id="start_date_input" />
                    <input type="hidden" name="end_date" id="end_date_input" />
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Add Subscription</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- View Subscription Modal -->
<div class="modal fade" id="viewSubscriptionModal" tabindex="-1" aria-labelledby="viewSubscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="viewSubscriptionModalLabel">Basic Subscription Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="viewContent" style="padding: 20px;">
                    <div id="view-image-container" class="d-flex justify-content-center mb-3">
                        <img alt="Funeral Image" id="view-image" class="img-fluid rounded shadow" style="display: none;" />
                    </div>
                    <p class="font-header fs-5 fw-bold text-center my-2" id="view-funeral-name"></p>
                    <hr />
                    <!-- Subscription Details -->
                    <p class="font-body mx-4 mb-3" style="text-align: justify;"><strong>Duration:</strong> <span id="view-duration"></span> Month/s | <span class="fw-bold" id="view-status" style="text-transform: uppercase;"></span></p>
                    <div class="font-body mx-4">
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="fw-bold">Start Date :</p>
                            <p id="view-start-date"></p>
                        </div>
                    </div>
                    <div class="font-body mx-4">
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="fw-bold">End Date :</p>
                            <p id="view-end-date"></p>
                        </div>
                    </div>
                    <div class="font-body mx-4">
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="fw-bold">Location :</p>
                            <p id="view-location"></p>
                        </div>
                    </div>
                    <div class="font-body mx-4">
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="fw-bold">Email :</p>
                            <p id="view-email"></p>
                        </div>
                    </div>
                    <div class="font-body mx-4">
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="fw-bold">Phone Number :</p>
                            <p id="view-phone-number"></p>
                        </div>
                    </div>
                    <div class="font-body mx-4">
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="fw-bold">Facebook Page :</p>
                            <p id="view-fb-page"></p>
                        </div>
                    </div>
                    <hr />
                    <!-- Payment Details -->
                    <p class="font-body mx-4 mb-3 fw-bold">Payment Details</p>
                    <div class="font-body mx-4">
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="fw-bold">Amount :</p>
                            <p>₱<span id="view-amount"></span></p>
                        </div>
                    </div>
                    <div class="font-body mx-4">
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="fw-bold">Payment Date :</p>
                            <p id="view-payment-date"></p>
                        </div>
                    </div>
                    <div class="font-body mx-4">
                        <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                            <p class="fw-bold">Payment Reciever :</p>
                            <p id="view-reciever"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Edit Subscription Modal -->
<div class="modal fade" id="editSubscriptionModal" tabindex="-1" aria-labelledby="editSubscriptionModalLabel" aria-hidden="true" data-base-url="{{ url('admin/basic/subscription') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="AddbasicModalLabel">Edit Subscription</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form id="editSubscriptionForm" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label for="edit-funeral-name" class="form-label font-header" style="font-size: 18px;">Funeral Name</label>
                        <input type="text" name="funeral_name" class="form-control font-body" id="edit-funeral-name" placeholder="Enter funeral name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the funeral name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit-image" class="form-label font-header" style="font-size: 18px;">Image</label>
                        <input type="file" name="image" class="form-control font-body" id="edit-image" accept="image/*" />
                        <div class="mt-2" id="current-image" style="display: none;">
                            <p class="font-header" style="font-size: 18px;">Current Image:</p>
                            <img src="" alt="Current Image" class="img-thumbnail rounded shadow-sm" style="max-width: 150px;" />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit-location" class="form-label font-header" style="font-size: 18px;">Location</label>
                        <input type="text" name="location" class="form-control font-body" id="edit-location" placeholder="Enter location" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the location.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit-email" class="form-label font-header" style="font-size: 18px;">Email</label>
                        <input type="email" name="email" class="form-control font-body" id="edit-email" placeholder="Enter email" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter a valid email.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit-phone-number" class="form-label font-header" style="font-size: 18px;">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control font-body" id="edit-phone-number" placeholder="Enter phone number" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the phone number.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit-fb-page" class="form-label font-header" style="font-size: 18px;">FB Page</label>
                        <input type="text" name="fb_page" class="form-control font-body" id="edit-fb-page" placeholder="Enter Facebook page link" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the Facebook page link.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Update Subscription</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Renew Subscription Modal -->
<div class="modal fade" id="renewSubscriptionModal" tabindex="-1" aria-labelledby="renewSubscriptionModalLabel" aria-hidden="true" data-base-url="{{ url('admin/basic/subscription/renew') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="AddbasicModalLabel">Renew Subscription</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form id="renewSubscriptionForm" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf @method('PUT')
                    <!-- Funeral Name Field -->
                    <div class="mb-3">
                        <label for="renew-funeral-name" class="form-label font-header" style="font-size: 18px;">Funeral Name</label>
                        <input type="text" name="funeral_name" class="form-control font-body" id="renew-funeral-name" placeholder="Enter funeral name" readonly />
                    </div>

                    <!-- Duration Field -->
                    <div class="mb-3">
                        <label for="renew_duration" class="form-label font-header" style="font-size: 18px;">Duration</label>
                        <select name="duration" class="form-select font-body" id="renew_duration" required>
                            <option value="" disabled selected>Select Duration</option>
                            <option value="1">One Month</option>
                            <option value="3">Three Months</option>
                            <option value="6">Six Months</option>
                            <option value="12">One Year</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the duration.</p>
                        </div>
                    </div>

                    <!-- Payment Details Section -->
                    <h6 class="font-header mb-3 fw-bold" style="font-size: 19px;">Payment Details</h6>

                    <!-- Amount Field -->
                    <div class="mb-3">
                        <label for="amount" class="form-label font-header" style="font-size: 18px;">Amount</label>
                        <input type="number" name="amount" class="form-control font-body" id="amount" placeholder="Enter payment amount" />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the payment amount.</p>
                        </div>
                    </div>
                    <!-- Payment Date Field -->
                    <div class="mb-3">
                        <label for="renew_payment_date" class="form-label font-header" style="font-size: 18px;">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control font-body" id="renew_payment_date" />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the payment date.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="reciever" class="form-label font-header" style="font-size: 18px;">Payment Reciever</label>
                        <input type="text" name="reciever_name" class="form-control font-body" id="reciever" placeholder="Enter funeral name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the reciever of the payment.</p>
                        </div>
                    </div>
                    <!-- Hidden input for basic subscription -->
                    <input type="text" name="status" value="subscribed" style="display: none;" />
                    <input type="hidden" name="start_date" id="renew_start_date_input" />
                    <input type="hidden" name="end_date" id="renew_end_date_input" />
                    <div class="modal-footer">
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Renew Subscription</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/admin/basic.js') }}"></script>
<script>
    // AJAX search handler
    $(document).ready(function () {
        $("#search").on("keyup", function () {
            const search = $(this).val();

            $.ajax({
                url: "{{ route('admin.basic.index') }}",
                type: "GET",
                data: { search },
                success: function (data) {
                    const results = $("#results").empty();

                    if (data.length > 0) {
                        data.forEach((basic) => {
                            const actionButtons =
                                basic.status === "expired"
                                    ? `
                                    <a href="#" class="text-success me-2" style="text-decoration: none" 
                                       data-bs-toggle="modal" onclick="renewSubscription(${JSON.stringify(basic)})"
                                       title="Renew Subscription">
                                       <i class="bi bi-arrow-clockwise"></i>
                                    </a>`
                                    : `
                                    <a href="#" class="text-dark me-2" style="text-decoration: none" 
                                       onclick="viewSubscriptionDetails(${JSON.stringify(basic)})"
                                       title="View Subscription">
                                       <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="#" class="text-warning me-2" style="text-decoration: none" 
                                       onclick="editSubscriptionDetails(${JSON.stringify(basic)})"
                                       title="Edit Subscription">
                                       <i class="bi bi-pencil-square"></i>
                                    </a>`;

                            results.append(`
                                <tr>
                                    <td class="text-center font-body">${basic.funeral_name}</td>
                                    <td class="text-center font-body">${basic.start_date}</td>
                                    <td class="text-center font-body">${basic.end_date}</td>
                                    <td class="text-center font-body">
                                        <button class="btn py-1 px-3 m-0" style="border-radius: 15px;width:115px; background-color: ${
                                            basic.status === "subscribed" ? "blue" : "red"
                                        }; color: white;">
                                            ${basic.status.charAt(0).toUpperCase() + basic.status.slice(1)}
                                        </button>
                                    </td>
                                    <td class="text-center">${actionButtons}</td>
                                </tr>
                            `);
                        });
                    } else {
                        results.append(
                            '<tr><td colspan="5" class="text-center font-body fw-bold">No record found.</td></tr>'
                        );
                    }
                },
            });
        });
    });
</script>
@endpush