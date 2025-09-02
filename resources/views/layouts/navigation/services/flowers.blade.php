<!-- resources/views/layouts/navigation/services/funeral-home-1.blade.php -->
@extends('layouts.landing-page')
@section('title', 'Funeral Home')
@section('content')
<style>
    /* Hidden by default */
    .hidden {
        display: none;
    }
    img {
        object-fit: cover; /* This makes sure the image covers the container fully */
    }
    /* Add a slight movement to the button when clicked */
    .move-right {
        transform: translateX(10px);
        transition: transform 0.3s ease;
    }
    #delivery_fee {
    border: none; /* Removes the border */
    outline: none; /* Removes the outline when the input is focused */
    background: transparent; /* Optional: Removes the background */
    padding: 0; /* Optional: Adjust padding if necessary */
}

</style>
<hr class="m-0">
<div>
    <h2 class="fw-bold font-header text-center m-3">Flower Delivery</h2>
    <hr>
</div>
<div class="my-4 mx-5">
    <div class="row">
        <div class="col-md-4">
            <div class="p-4 bg-light shadow mb-4">
                <p class="fs-5 font-header fw-bold ms-3">{{ $fdetails->name ?? 'Flower Shop'}}</p>
                <hr>
                <p class="font-body fw-bold ms-3">Opening & Closing Hours : </p>
                @if ($fdetails && $fdetails->service_hours)
                <p class="font-body ms-5 ms-md-3 ms-lg-5 mb-2">{{ $fdetails->service_hours }}</p>
                @else
                <p class="text-center font-body fw-bold mt-3">No available closing & opening hours</p>
                @endif
            </div>   
            <div class="border bg-light shadow mb-4">
                <div class="list-group">
                    <a href="#" id="flowerLink"
                       class="list-group-item list-group-item-action text-center border-top m-0 font-body py-3 fw-bold" style="font-size: 18px;">
                       <i class="fas fa-spa"></i>&nbsp;
                       View List of Flowers
                    </a>
                </div>
            </div>          
            <div class="border bg-light shadow mb-4">
                <div class="list-group">
                    <a href="{{route('flower.order')}}"
                       class="list-group-item list-group-item-action text-center border-top m-0 font-body py-3 fw-bold" style="font-size: 18px;">
                       View All Flower Orders
                    </a>
                </div>
            </div>         
        </div>
        <div class="col-md-8">
        <div id="flowerSection" class="hidden border">
            <div class="caskets-container mb-4" style="border: 1px solid grey;">
                <h5 class="fs-3 font-header fw-bold text-center my-3">List of Flowers</h5>
                <hr class="m-0" />
                <div class="row mx-2 mt-4 mb-2" id="flowerItems">
                    @forelse($flowers as $flower)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card h-100 shadow-sm">
                            <div class="card-img-top" style="height: 150px; overflow: hidden; border-bottom: 1px solid #ddd;">
                                @if($flower->image)
                                <img src="{{ Storage::url($flower->image) }}" alt="{{ $flower->name ?? 'No Image Available'}}" class="img-fluid w-100 h-100" style="object-fit: cover;" />
                                @else
                                <img src="{{ asset('images/placeholder.png') }}" alt="No Image Available" class="img-fluid w-100 h-100" style="object-fit: cover;" />
                                @endif
                            </div>
                            <div class="card-body text-center">
                                <p class="font-body fw-bold text-center m-0 p-0" style="font-size: 18px;">{{ $flower->name ?? 'Flower'}}</p>
                                <p class="font-body text-center mb-2">₱{{ number_format($flower->price, 2) ?? '--'}}</p>
                            
                                <!-- Buttons container -->
                                <div class="d-flex justify-content-center align-items-center mb-1">
                                    <button
                                        class="btn btn-primary btn-sm show-details font-body"
                                        style="font-size:17px"
                                        data-name="{{ $flower->name }}"
                                        data-status="{{ $flower->status }}"
                                        data-description="{{ $flower->description }}"
                                        data-price="₱{{ number_format($flower->price, 2) }}"
                                        data-image="{{ Storage::url($flower->image) }}"
                                    >
                                        More Details
                                    </button>
                                    @if($flower->status === 'Available')
                                    @auth
                                        <button class="btn btn-secondary bg-white ms-2 text-danger font-body order"
                                            style="font-size:25px; border: white;"
                                            data-id="{{ $flower->id }}"
                                            data-name="{{ $flower->name }}"
                                            data-price="{{ ($flower->price) }}"
                                            data-image="{{ Storage::url($flower->image) }}">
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
                    @empty
                    <p class="text-center font-header fw-bold">No flowers available.</p>
                    @endforelse
                </div>
                <div class="text-center" style="display: {{ (isset($flowers) && count($flowers) > 6) ? 'block' : 'none' }};">
                    <button class="btn btn-secondary font-body mb-3" id="showMoreFlowers">Show More</button>
                </div>
            </div>
        </div>
              
        <div id="defaultImageSection" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-inner">
                @if($fdetails) @php $images = is_array($fdetails->additional_images) ? $fdetails->additional_images : []; @endphp @if(!empty($images)) @foreach($images as $index => $image)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <img src="{{ Storage::url($image) }}" alt="Location Image {{ $index + 1 }}" class="img-fluid" style="height: 475px; width: 100%;" />
                    </div>
                @endforeach @else @endif @else @endif
            </div>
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

<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title font-header text-center fw-bold fs-5" id="productModalLabel">Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div> <hr class="m-0">
            <div class="modal-body">
                <div class="text-center mb-4">
                    <img src="" alt="Flower Image" id="modalProductImage" class="img-fluid rounded shadow-sm">
                </div>
                <!-- Product content section -->
                <div class="product-info mt-3 px-2">
                    <p class="mb-3 text-right font-body fw-bold">Price:</strong> <span id="modalProductPrice">₱ Price</span> | <span id="modalStatus"></span></p>
                    <h5 id="modalProductName" class="mb-3 text-center fw-bold font-header" style="font-size: 19px">Product Name</h5>
                    <p id="modalProductDescription" class=" text-muted font-body" style="text-align: justify">Product description will go here.</p>
                </div>
            </div>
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

<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header text-center fw-bold fs-5" id="checkoutModalLabel">Check Out Flowers</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('flowers.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="flower" id="orderId" value="">
                
                <!-- Checkout Body -->
                <div class="modal-body" id="checkoutBody">
                    <p class="text-muted font-body" style="text-align: justify;">
                        Please note: Flowers will be delivered to your loved one’s resting place on the same day your order is placed, provided it is within our service hours. Orders placed outside of service hours will be delivered the following day.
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
                    <div class="d-flex align-items-center mb-3">
                        <img src="" alt="Flower Image" id="orderImage" class="img-fluid rounded shadow-sm" style="width: 150px; height: 100px;">
                        <div class="ms-3">
                            <p class="mb-1 font-body fw-bold" id="orderName"></p>
                            <p class="mb-1 font-body">
                                ₱<span id="orderPrice">₱0.00</span>
                                <span class="fw-bold fs-5"> &nbsp;x </span>
                                <input class="text-center" style="width: 50px;" name="quantity" type="number" id="quantity" min="1" value="1" required> quantity
                            </p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="addNote" class="form-label font-body">Add a note to your order</label>
                        <input type="text" name="note" class="form-control font-body" id="addNote" placeholder="Enter your note">
                    </div>
                    <div class="border p-3 rounded">
                        <h6 class="font-body fw-bold mb-2" style="font-size: 18px;">Payment Details</h6>
                        <div class="d-flex justify-content-between">
                            <p class="mb-1 font-body">Flowers Subtotal</p>
                            <p class="mb-1 font-body"><span id="tfamount">0.00</span></p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p class="mb-1 font-body">Delivery Fee</p>
                            <p class="mb-1 font-body"><input style="text-align: right;" name="delivery_fee" id="delivery_fee" readonly></p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <p class="mb-1 font-body fw-bold">Total Payment</p>
                            <p class="mb-1 font-body fw-bold">₱<span id="texttotal">0.00</span></p>
                            <input type="hidden" name="total_fee" id="total">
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
<script src="{{ asset('js/flower.js') }}"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const quantityInput = document.getElementById("quantity");
        const flowerInput = document.getElementById("orderPrice");
        const deliveryFee = parseFloat({{ $fdetails->delivery_fee ?? '0' }});

        function calculateTotal() {
            const quantity = parseInt(quantityInput.value) || 1;
            const flower = parseFloat(flowerInput.textContent) || 0;
            const flowerSubtotal = flower * quantity;
            const total = flowerSubtotal + deliveryFee;

            document.getElementById("tfamount").innerText = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(flowerSubtotal);
            document.getElementById("texttotal").innerText = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(total);
            document.getElementById("total").value = total.toFixed(2);
            document.getElementById("delivery_fee").value = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(deliveryFee);
        }

        quantityInput.addEventListener("input", calculateTotal);

        document.querySelectorAll(".order").forEach((button) => {
            button.addEventListener("click", function () {
                const id = this.getAttribute("data-id");
                const name = this.getAttribute("data-name");
                const price = this.getAttribute("data-price");
                const image = this.getAttribute("data-image");

                document.getElementById("orderId").value = id;
                document.getElementById("orderName").textContent = name;
                document.getElementById("orderPrice").textContent = price;
                document.getElementById("orderImage").setAttribute("src", image);

                calculateTotal();

                const checkoutModal = new bootstrap.Modal(document.getElementById("checkoutModal"));
                checkoutModal.show();
            });
        });

        calculateTotal();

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
@endsection