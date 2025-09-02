@extends('layouts.landing-page')
@section('title', 'Tomb Cleaning')
@section('content')
<style>
    .hidden {
        display: none;
    }
</style>
<hr class="m-0">
<div class="container">
    <h2 class="fw-bold font-header text-center mt-5 mb-3">Tomb Cleaning</h2>
    <p class="font-body text-center mb-4" style="letter-spacing: 1px; word-spacing: 5px; margin-left: 70px; margin-right: 70px;">
        Request tomb cleaning services with ease. This feature enables users to book services for maintaining and restoring the cleanliness of tombs. Users can track the progress of their requests, view completed service proofs, and check cancellation reasons if applicable. Accessible to account holders, this service ensures burial spaces remain dignified and well-maintained.
    </p>
</div>
<hr class="mb-0">
<div class="bg-light pt-5">
    <div class="container">
        <div class="row">
            @forelse($tombs as $tomb) @if($tomb->type === 'Basic')
            <div class="col-md-6 mb-4">
                <div class="funeral-card-custom p-3" style="border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                    <h3 class="fw-bold mb-3 font-header fs-3 text-center mt-3">Basic Tomb Cleaning</h3>
                    @if($tomb->description)
                    <p class="font-body px-4 mb-4 description" style="text-align: justify; font-size: 17px;">{{ $tomb->description }}</p>
                    @else
                    <p class="font-body px-4 mb-4 description" style="text-align: justify; font-size: 19px;">No basic tomb care cleaning description available</p>
                    @endif
                    @if($tomb->price_description)
                    <p class="font-body fw-bold px-4" style="font-size: 17px;">Price Description:</p>
                    <p class="font-body px-4 mb-4 description" style="text-align: justify; font-size: 17px;">{{ $tomb->price_description }}</p>
                    @endif
                    <div class="price-container">
                        @if($tomb->price)
                        <div class="d-flex justify-content-between align-items-center px-4 mb-3">
                            <span class="font-body fs-5 fw-bold">₱{{ number_format($tomb->price, 2) ?? 'Price is unavailable' }}</span>
                            @endif
                            @if($tomb->type)
                                    @auth
                                        <button class="btn btn-secondary bg-white ms-2 text-danger font-body order"
                                            style="font-size:25px; border: white;"
                                            data-id="{{ $tomb->id }}"
                                            data-type="{{ $tomb->type }}"
                                            data-price="{{ ($tomb->price) }}"
                                            data-amount="{{ ($tomb->price) }}">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-secondary bg-white ms-2 text-danger font-body"
                                        style="font-size:25px; border: white;"
                                        data-bs-toggle="modal" data-bs-target="#loginModal">
                                        <i class="fas fa-cart-plus"></i>                                        </button>
                                    @endauth
                                @endif
                        </div>
                    </div>
                </div>
            </div>
            @elseif($tomb->type === 'Advanced')
            <div class="col-md-6 mb-4">
                <div class="funeral-card-custom p-3" style="border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                    <h3 class="fw-bold mb-3 font-header fs-3 text-center mt-3">Advanced Tomb Cleaning</h3>
                    @if($tomb->description)
                    <p class="font-body px-4 mb-4 description" style="text-align: justify; font-size: 17px;">{{ $tomb->description }}</p>
                    @else
                    <p class="font-body px-4 mb-4 description" style="text-align: justify; font-size: 19px;">No basic tomb care cleaning description available</p>
                    @endif
                    @if($tomb->price_description)
                    <p class="font-body fw-bold px-4" style="font-size: 17px;">Price Description:</p>
                    <p class="font-body px-4 mb-4 description" style="text-align: justify; font-size: 17px;">{{ $tomb->price_description }}</p>
                    @endif
                    <div class="price-container">
                        @if($tomb->price)
                        <div class="d-flex justify-content-between align-items-center px-4 mb-3">
                            <span class="font-body fs-5 fw-bold">₱{{ number_format($tomb->price, 2) ?? 'Price is unavailable' }}</span>
                            @endif
                            @if($tomb->type)
                                    @auth
                                        <button class="btn btn-secondary bg-white ms-2 text-danger font-body order"
                                            style="font-size:25px; border: white;"
                                            data-id="{{ $tomb->id }}"
                                            data-type="{{ $tomb->type }}"
                                            data-price="{{ ($tomb->price) }}"
                                            data-amount="{{ ($tomb->price) }}">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    @else
                                        <button class="btn btn-secondary bg-white ms-2 text-danger font-body"
                                        style="font-size:25px; border: white;"
                                        data-bs-toggle="modal" data-bs-target="#loginModal">
                                        <i class="fas fa-cart-plus"></i>                                        </button>
                                    @endauth
                                @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif @empty
            <p class="text-center font-header fw-bold">No basic & advanced tomb cleaning available at this time.</p>
            @endforelse
        </div>
    </div>
</div>
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold" id="loginModalLabel">Login Required</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="font-body" style="text-align: justify">You need to be logged in to place an order. Please log in to continue.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary font-header w-25" data-bs-dismiss="modal">Close</button>
                <a href="{{ route('login') }}" class="btn btn-primary font-header w-25">Login</a>
            </div>
        </div>
    </div>
</div>
<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header text-center fw-bold fs-5" id="checkoutModalLabel">Request Tomb Cleaning Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('tomb_cleaning.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="tombc" id="orderId" value="">
                <input type="hidden" name="total_fee" id="orderAmount" value="">
                <!-- Checkout Body -->
                <div class="modal-body" id="checkoutBody">
                    <p class="text-muted font-body" style="text-align: justify;">
                        Please note: Tomb cleaning services will be performed at your loved one’s resting place on the same day the service is requested, provided it is within our cemetery service hours. Requests made outside of service hours will be fulfilled the following day.
                    </p>
                    <div class="mb-3">
                        <label for="contactNumber" class="form-label font-body">Contact Number</label>
                        <input type="text" name="contact_num" class="form-control font-body" id="contactNumber" placeholder="Enter contact number" required>
                    </div>
                    <div class="mb-3">
                        <label for="recipientDeceased" class="form-label font-body">Recipient Deceased</label>
                        <select class="form-select font-body" name="deceased" id="recipientDeceased" required>
                            <option selected>Select recipient</option>
                            @if($deceaseds && $deceaseds->isNotEmpty())
                                @foreach($deceaseds as $deceased)
                                    <option value="{{ $deceased->id ?? '' }}">
                                        {{ ($deceased->first_dname ?? '') . ' ' . ($deceased->middle_dname ?? '') . ' ' . ($deceased->last_dname ?? ' ') }} | {{ $deceased->location ?? 'Unknown Location' }}
                                        (
                                        @if(isset($deceased->birth_date) && isset($deceased->death_date))
                                            {{ date('M j, Y', strtotime($deceased->birth_date)) }} - {{ date('M j, Y', strtotime($deceased->death_date)) }}
                                        @else
                                            Dates Unknown
                                        @endif
                                        )
                                    </option>
                                @endforeach
                            @else
                                <option value="">No deceased records available</option>
                            @endif 
                        </select>
                    </div>
                    <div class="border p-3 rounded">
                        <h6 class="font-body fw-bold mb-2" style="font-size: 18px;">Payment Details</h6>
                        <div class="d-flex justify-content-between">
                            <p class="mb-1 font-body"><span id="orderType"></span> Tomb Cleaning Total</p>
                            <p class="mb-1 font-body">₱<span id="orderPrice">0.00</span></p>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Form Body (Hidden Initially) -->
                <div class="modal-body hidden" id="paymentFormBody">
                    <h6 class="fw-bold font-body">Payment Form</h6>
                    <p class="text-muted font-body" style="text-align: justify;">
                        Select a payment method and fill out the form below to verify your payment.
                    </p>
                    
                    <!-- Payment Method Selection -->
                    <div class="mb-3">
                        <label for="paymentMethod" class="form-label font-body">Payment Method</label>
                        <select class="form-select font-body" name="payment_method" id="paymentMethod" onchange="togglePaymentDetails();" required>
                            <option value="">Select Payment Method</option>
                            @foreach ($methods as $method)
                                <option value="{{ $method->payment_method }}">
                                    {{ $method->payment_method }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Payment Details (Conditional) -->
                    <div id="paymentDetails" class="hidden mt-3 border p-3 rounded">
                        <h6 class="fw-bold font-body" id="paymentMethodName">Select payment method</h6>
                        <p class="text-muted font-body" id="paymentInstructions">Send the payment via N/A to N/A and fill out this form.</p>
                        <input type="hidden" name="number" id="paymentNumber" value="N/A">
                        
                        <div class="mb-3">
                            <label for="transactionProof" class="form-label font-body">Transaction Proof</label>
                            <input name="image" type="file" class="form-control font-body" accept="image/*" id="transactionProof" required>
                        </div>         
                        <div class="mb-3">
                            <label for="senderName" class="form-label font-body">Sender Account Name</label>
                            <input type="text" name="sender_name" class="form-control font-body" id="senderName" placeholder="Enter Sender Name">
                        </div>
                        <div class="mb-3">
                            <label for="senderNumber" class="form-label font-body">Sender Account Number</label>
                            <input type="text" name="sender_num" class="form-control font-body" id="senderNumber" placeholder="Enter Sender Number">
                        </div>
                        <div class="mb-3">
                            <label for="amount" class="form-label font-body">Amount Paid</label>
                            <input type="number" name="amount" class="form-control font-body" id="amount" placeholder="Enter Amount" required>
                        </div>
                        <div class="mb-3">
                            <label for="transactionDateTime" class="form-label font-body">Payment Date & Time</label>
                            <input type="datetime-local" name="transaction_dt" class="form-control font-body" id="transactionDateTime" placeholder="Transaction Date & Time" required>
                        </div>
                        <div class="mb-3">
                            <label for="referenceNumber" class="form-label font-body">Payment Transaction Reference Number</label>
                            <input type="text" name="transaction_rn" class="form-control font-body" id="referenceNumber" placeholder="Enter Reference Number" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 font-header">Place Order</button>
                    </div>
                </div>
                
                <!-- Modal Footer with Toggle Button -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary font-header" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="toggleButton" class="btn btn-primary font-header me-4" onclick="toggleView()">Go for Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header text-center fw-bold fs-5" id="successModalLabel">Order Placed Successfully</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="font-body" style="text-align: justify;">
                    {{ session('success') }}
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary font-header w-25" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection
<script>
    function toggleView() {
        const checkoutBody = document.getElementById("checkoutBody");
        const paymentFormBody = document.getElementById("paymentFormBody");
        const toggleButton = document.getElementById("toggleButton");
    
        if (checkoutBody.classList.contains("hidden")) {
            checkoutBody.classList.remove("hidden");
            paymentFormBody.classList.add("hidden");
            toggleButton.textContent = "Go for Payment";
        } else {
            checkoutBody.classList.add("hidden");
            paymentFormBody.classList.remove("hidden");
            toggleButton.textContent = "Back";
        }
    }
    </script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".order").forEach((button) => {
            button.addEventListener("click", function () {
                const id = this.getAttribute("data-id");
                const type = this.getAttribute("data-type");
                const price = this.getAttribute("data-price");
                const amount = this.getAttribute("data-amount");

                document.getElementById("orderId").value = id;
                document.getElementById("orderType").textContent = type;
                document.getElementById("orderPrice").textContent = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(price);
                document.getElementById("orderAmount").value = amount;

                const checkoutModal = new bootstrap.Modal(document.getElementById("checkoutModal"));
                checkoutModal.show();
            });
        });

        var paymentMethods = {};

        @foreach ($methods as $method)
            paymentMethods["{{ $method->payment_method }}"] = "{{ $method->number }}";
        @endforeach

        function togglePaymentDetails() {
            const paymentMethodSelect = document.getElementById("paymentMethod");
            const paymentMethod = paymentMethodSelect.value;
            const paymentDetails = document.getElementById("paymentDetails");

            if (paymentMethod) {
                paymentDetails.classList.remove("hidden");

                const methodNumber = paymentMethods[paymentMethod] || "N/A";
                document.getElementById("paymentMethodName").innerText = paymentMethod;
                document.getElementById("paymentInstructions").innerText =
                    `Send the payment via ${paymentMethod} to ${methodNumber} and fill out this form.`;
                document.getElementById("paymentNumber").value = methodNumber;
            } else {
                paymentDetails.classList.add("hidden");
            }
        }

        document.getElementById("paymentMethod").addEventListener("change", togglePaymentDetails);
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        @if(session('success'))
            var successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
        @endif
    });
</script>