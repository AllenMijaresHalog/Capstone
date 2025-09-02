<!-- resources/views/caretaker/side-bar/payment.blade.php -->
@extends('caretaker.caretakers-layout') @section('title', 'Payment Methods') @section('content')
<!-- Error Handling -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0" style="text-align: justify;"><strong>Success!</strong> {{ session('success') }}</p>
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
    <p class="font-header m-0" style="text-align: justify;">{{ session('exception_error') }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<!-- Content -->
<div class="d-flex justify-content-between align-items-center mb-3 w-100">
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Online Payment</h2>
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 160px;" data-bs-toggle="modal" data-bs-target="#addPaymentMethodModal"><i class="bi bi-plus-lg me-1"></i> Add</button>
</div>
<hr />
@if($hasPaymentMethods)
<div class="container-fluid">
    <div class="rounded px-4 pt-4 pb-2" style="border: 1px grey solid;">
        @foreach($paymentMethods as $paymentMethod)
        <div class="row align-items-center mb-3">
            <div class="col-md-3 mb-lg-1 mb-3">
                <label class="font-header" style="font-size: 18px;">Payment Method</label>
                <input type="text" class="form-control font-body" value="{{ $paymentMethod->payment_method }}" readonly />
            </div>
            <div class="col-md-3 mb-lg-1 mb-3">
                <label class="font-header" style="font-size: 18px;">Number</label>
                <input type="text" class="form-control font-body" value="{{ $paymentMethod->number }}" readonly />
            </div>
            <div class="col-md-3 mb-lg-1 mb-3">
                <label class="font-header pe-2" style="font-size: 18px;">Status</label>
                @if($paymentMethod->status === 'Active')
                <span class="badge bg-success font-body" style="font-size: 15px;">Active</span>
                @else
                <span class="badge bg-secondary font-body" style="font-size: 15px;">Inactive</span>
                @endif
            </div>
            <div class="col-md-3 text-end">
                <button
                    type="button"
                    class="btn btn-secondary edit-button"
                    data-bs-toggle="modal"
                    data-bs-target="#editPaymentMethodModal"
                    data-id="{{ $paymentMethod->id }}"
                    data-payment_method="{{ $paymentMethod->payment_method }}"
                    data-number="{{ $paymentMethod->number }}"
                    data-status="{{ $paymentMethod->status }}"
                >
                    <i class="bi bi-pencil-square me-1 font-header"></i> Edit
                </button>
            </div>
        </div>
        <hr />
        @endforeach
    </div>
</div>
@else
<p class="font-body fw-bold">No payment methods available. Please add a new payment method.</p>
@endif
<!-- Add Payment Method Modal -->
<div class="modal fade" id="addPaymentMethodModal" tabindex="-1" aria-labelledby="addPaymentMethodModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5" id="addPaymentMethodModalLabel">Add Payment Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('caretaker.payment.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="payment_method" class="form-label font-header" style="font-size: 18px;">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-select font-body" required>
                            <option value="">Select Payment Method</option>
                            <option value="G-Cash">G-Cash</option>
                            <option value="PayMaya">PayMaya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="number" class="form-label font-header" style="font-size: 18px;">Number</label>
                        <input type="text" name="number" id="number" class="form-control font-body" placeholder="Enter Number" required />
                    </div>
                    <input type="hidden" name="status" value="Inactive" />
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4">Save Payment Method</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Edit Payment Method Modal -->
<div class="modal fade" id="editPaymentMethodModal" tabindex="-1" aria-labelledby="editPaymentMethodModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5" id="editPaymentMethodModalLabel">Edit Payment Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editPaymentMethodForm" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label for="edit_payment_method" class="form-label font-header" style="font-size: 18px;">Payment Method</label>
                        <select name="payment_method" id="edit_payment_method" class="form-select font-body" required>
                            <option value="">Select Payment Method</option>
                            <option value="G-Cash">G-Cash</option>
                            <option value="PayMaya">PayMaya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit_number" class="form-label font-header" style="font-size: 18px;">Number</label>
                        <input type="text" name="number" id="edit_number" class="form-control font-body" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Status</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input font-body" type="radio" name="status" id="editStatusActive" value="Active" />
                                <label class="form-check-label font-body" for="editStatusActive">Active</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input font-body" type="radio" name="status" id="editStatusInactive" value="Inactive" />
                                <label class="form-check-label font-body" for="editStatusInactive">Inactive</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" form="editPaymentMethodForm" class="btn btn-primary font-header mb-0 ms-0 me-2 mt-2 px-4">Update Payment Method</button>
                <form action="" method="POST" id="deletePaymentMethodForm" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger font-header mb-0 mx-0 mt-2 px-4" onclick="return confirm('Are you sure you want to delete this payment method?');">
                        Delete Payment Method
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var editPaymentMethodModal = document.getElementById("editPaymentMethodModal");
        editPaymentMethodModal.addEventListener("show.bs.modal", function (event) {
            var button = event.relatedTarget;
            var paymentMethodId = button.getAttribute("data-id");
            var paymentMethod = button.getAttribute("data-payment_method");
            var number = button.getAttribute("data-number");
            var status = button.getAttribute("data-status");

            var updateForm = document.getElementById("editPaymentMethodForm");
            updateForm.action = '{{ route("caretaker.payment.update", ":id") }}'.replace(":id", paymentMethodId);

            var deleteForm = document.getElementById("deletePaymentMethodForm");
            deleteForm.action = '{{ route("caretaker.payment.destroy", ":id") }}'.replace(":id", paymentMethodId);

            var paymentMethodSelect = document.getElementById("edit_payment_method");
            paymentMethodSelect.value = paymentMethod;

            var numberInput = document.getElementById("edit_number");
            numberInput.value = number;

            if (status === "Active") {
                document.getElementById("editStatusActive").checked = true;
            } else {
                document.getElementById("editStatusInactive").checked = true;
            }
        });
    });
</script>
@endsection