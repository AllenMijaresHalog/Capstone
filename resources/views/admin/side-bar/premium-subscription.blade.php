<!-- resources/views/admin/side-bar/premium-subscription.blade.php -->
@extends('admin.admin-layout') @section('title', 'Premium Subscription') @section('content')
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
@endif @if (session('limit'))
<div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0">{{ session('limit') }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif @if (session('exception_error'))
<div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0">{{ session('exception_error') }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<!-- Content -->
<div class="d-flex justify-content-between align-items-center mb-3 w-100">
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Premium Subscription</h2>
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 160px;" data-bs-toggle="modal" data-bs-target="#AddpremiumModal" data-action="add"><i class="bi bi-plus-lg me-1"></i> Add New</button>
</div>
<hr />
<div class="container-fluid" style="max-width: 1000px; margin: auto;">
    <div class="rounded" style="border: 1px grey solid;">
        <div class="table-responsive mx-3 mt-4">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Name</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Type</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Start Date</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">End Date</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Status</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody id="results">
                    @forelse($premium as $premiums)
                    <tr>
                        <td class="text-center font-body">{{ $premiums->user ? $premiums->user->username : 'N/A' }}</td>
                        <td class="text-center font-body">{{ $premiums->user ? $premiums->user->role : 'N/A' }}</td>
                        <td class="text-center font-body">{{ date('M d, Y', strtotime($premiums->start_date)) ?? 'N/A'}}</td>
                        <td class="text-center font-body">{{ date('M d, Y', strtotime($premiums->end_date)) ?? 'N/A'}}</td>
                        <td class="text-center font-body">
                            @if ($premiums->status === 'subscribed')
                            <button class="btn btn-primary py-1 px-3 m-0" style="border-radius: 15px; width: 115px;">Subscribed</button>
                            @else
                            <button class="btn btn-danger py-1 px-3 m-0" style="border-radius: 15px; width: 115px;">Expired</button>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="#" class="text-dark me-2" sytle="text-decoration: none" data-bs-toggle="modal" data-bs-target="#viewSubscriptionModal" onclick="viewSubscriptionDetails({{ $premiums->toJson() }})" title="View Subscription">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <a href="#" class="text-success me-2" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#renewSubscriptionModal" onclick="renewSubscription({{ $premiums->toJson() }})" title="Renew Subscription">
                                <i class="bi bi-arrow-clockwise"></i>
                            </a>
                        </td>                        
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center font-header fw-bold">No premium subscription available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Add Subscription Modal -->
<div class="modal fade" id="AddpremiumModal" tabindex="-1" aria-labelledby="AddpremiumModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="AddpremiumModalLabel">Add New Subscription</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form id="subscriptionPlanForm" action="{{ route('admin.premium.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label font-header" style="font-size: 18px;">Funeral/ Flower Shop Name</label>
                        <input type="text" name="username" class="form-control font-body" id="username" placeholder="Enter Funeral/Flower name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the Funeral/Flower name.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label font-header" style="font-size: 18px;">Premium Subscription Type</label>
                        <select name="role" class="form-select font-body" id="role" required>
                            <option value="">Select Premium Subscription Type</option>
                            <option value="Flower">Flower Shop</option>
                            <option value="Funeral">Funeral Home</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the premium subscription type.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="duration" class="form-label font-header" style="font-size: 18px;">Duration</label>
                        <select name="duration" class="form-select font-body" id="duration" required>
                            <option value="" disabled selected>Select Subscription Duration</option>
                            <option value="1">One Month</option>
                            <option value="3">Three Months</option>
                            <option value="6">Six Months</option>
                            <option value="12">One Year</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the subscription duration.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label font-header" style="font-size: 18px;">Location</label>
                        <input type="text" name="location" class="form-control font-body" id="location" placeholder="Enter Funeral/Flower location" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the Funeral/Flower location.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="Infoemail" class="form-label font-header" style="font-size: 18px;">Email</label>
                        <input type="email" name="Infoemail" class="form-control font-body" id="Infoemail" placeholder="Enter Funeral/Flower email" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the Funeral/Flower email.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="phone_number" class="form-label font-header" style="font-size: 18px;">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control font-body" id="phone_number" placeholder="Enter Funeral/Flower phone number" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the Funeral/Flower phone number.</p>
                        </div>
                    </div>
                    <hr />
                    <h6 class="font-header mb-3 fw-bold" style="font-size: 19px;">Account Details</h6>
                    <div class="mb-3">
                        <label for="email" class="form-label font-header" style="font-size: 18px;">Account Email</label>
                        <input type="email" name="email" class="form-control font-body" id="email" placeholder="Enter email for account creation" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter a valid email.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label font-header" style="font-size: 18px;">Account Password</label>
                        <input type="password" name="password" class="form-control font-body" id="password" placeholder="Enter password for account creation" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter valid password.</p>
                        </div>
                    </div>
                    <h6 class="font-header mb-3 fw-bold" style="font-size: 19px;">Payment Details</h6>
                    <div class="mb-3">
                        <label for="amount" class="form-label font-header" style="font-size: 18px;">Amount</label>
                        <input type="number" name="amount" class="form-control font-body" id="amount" placeholder="Enter payment amount" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the payment amount.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="payment_date" class="form-label font-header" style="font-size: 18px;">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control font-body" id="payment_date" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the payment date.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="reciever_name" class="form-label font-header" style="font-size: 18px;">Payment Reciever</label>
                        <input type="text" name="reciever_name" class="form-control font-body" id="reciever_name" placeholder="Enter payment receiver name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please Enter payment receiver name.</p>
                        </div>
                    </div>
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
                <h5 class="modal-title font-header fw-bold fs-5" id="viewSubscriptionModalLabel">Premium Subscription Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="viewContent" style="padding: 20px;">
                    <p class="font-header fs-3 fw-bold text-center m-0" id="view-name"></p>
                    <p class="font-header fs-6 text-center mt-0 mb-2">Subscription Type - <span id="view-role"></span></p>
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
                    <hr class="mt-0 mb-3" />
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
<!-- Renew Subscription Modal -->
<div class="modal fade" id="renewSubscriptionModal" tabindex="-1" aria-labelledby="renewSubscriptionModalLabel" aria-hidden="true" data-base-url="{{ url('admin/premium/subscription/renew') }}">>
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="renewSubscriptionModalLabel">Renew Subscription</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form id="renewSubscriptionForm" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                @csrf
                @method('PUT')
                    <div class="mb-3">
                        <label for="renew-funeral-name" class="form-label font-header" style="font-size:18px">Funeral Name</label>
                        <input type="text" name="funeral_name" class="form-control font-body" id="renew-funeral-name" placeholder="Enter funeral name" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="renew_duration" class="form-label font-header" style="font-size:18px">Duration</label>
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
                    <h6 class="font-header mb-3 fw-bold" style="font-size:19px">Payment Details</h6>

                    <div class="mb-3">
                        <label for="amount" class="form-label font-header" style="font-size:18px">Amount</label>
                        <input type="number" name="amount" class="form-control font-body" id="amount" placeholder="Enter payment amount">
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the payment amount.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="renew_payment_date" class="form-label font-header" style="font-size:18px">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control font-body" id="renew_payment_date">
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the payment date.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="reciever" class="form-label font-header" style="font-size:18px">Payment Reciever</label>
                        <input type="text" name="reciever_name" class="form-control font-body" id="reciever" placeholder="Enter funeral name" required>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please Enter payment receiver name.</p>
                        </div>
                    </div>
                    <input type="text" name="status" value="subscribed" style="display: none">
                    <input type="hidden" name="start_date" id="renew_start_date_input">
                    <input type="hidden" name="end_date" id="renew_end_date_input">
                    <div class="modal-footer">
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4"  id="modal-submit-button">Update Subscription</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/admin/premium.js') }}"></script>
@endpush