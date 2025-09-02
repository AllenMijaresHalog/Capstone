<!-- resources/views/flowershop/side-bar/order.blade.php -->
@extends('flowers.flower-layout') @section('title', 'Orders') @section('content')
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
<div class="d-flex justify-content-between align-items-center mb-3 w-100">
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Flower Orders</h2>
</div>
<hr>
<div class="container-fluid">
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                <div class="order-2 order-md-1 mt-2 mt-md-0">
                    <label class="font-header" style="font-size:19px">
                        Show
                        <select id="statusFilter" name="statusFilter" class="form-select d-inline-block w-auto fw-bold">
                            <option value="">All Orders</option>
                            <option value="pending" {{ request('statusFilter') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('statusFilter') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('statusFilter') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </label>                    
                </div>
                <div class="order-1 order-md-2 mb-2 mb-md-0">
                    <input type="text" id="searchInput" name="searchInput" value="{{ request('searchInput') }}" class="form-control font-body" style="font-size: 18px; width:310px;" placeholder="Search User/Customer Name">
                </div>
            </div>
        </div> 
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Order #</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Customer</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Flower Order</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Date & Time</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Status</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody id="ordersTableBody">
                    @forelse($orders as $order)
                    <tr>
                        <td class="text-center font-body">{{ $order->id ?? '--'}}</td>
                        <td class="text-center font-body">{{ $order->user->username ?? 'N/A' }}</td>
                        <td class="text-center font-body">{{ optional($order->flower)->name ?? 'N/A' }} (x{{ $order->quantity ?? '1'}})</td>
                        <td class="text-center font-body">{{ $order->created_at ? $order->created_at->format('M d, Y H:i') : 'N/A' }}</td>
                        <td class="text-center font-body">{{ ucfirst($order->status) ?? '--'}}</td>
                        <td class="text-center font-body">
                            <!-- View Order Button triggers modal -->
                            <button type="button" class="btn btn-info btn-sm mx-1 my-2" data-bs-toggle="modal" data-bs-target="#orderDetailsModal" onclick="loadOrderDetails({{ $order->id }})">
                                View Order
                            </button>
                            <!-- Take Action Button triggers modal -->
                            <button type="button" class="btn btn-warning btn-sm mx-1 my-2" data-bs-toggle="modal" data-bs-target="#takeActionModal" onclick="setOrderId({{ $order->id }})">
                                Take Action
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center font-body fw-bold">No orders available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div> 
        <div class="font-header d-flex justify-content-between align-items-center mx-3 mb-3 mt-2">
            <div>
                Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} entries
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
            {{ $orders->appends(request()->input())->links('pagination::bootstrap-4') }}
        </div>            
    </div>
</div>
<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5">Order Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Tab Navigation -->
                <ul class="nav nav-tabs d-flex" id="orderDetailsTabs" role="tablist">
                    <li class="nav-item flex-fill font-header fw-bold">
                        <a class="nav-link active text-center" id="order-details-tab" data-bs-toggle="tab" href="#order-details" role="tab">Order Details</a>
                    </li>
                    <li class="nav-item flex-fillfont-header fw-bold">
                        <a class="nav-link text-center" id="payment-details-tab" data-bs-toggle="tab" href="#payment-details" role="tab">Payment Details</a>
                    </li>
                    <li class="nav-item flex-fill font-header fw-bold">
                        <a class="nav-link text-center" id="receiver-details-tab" data-bs-toggle="tab" href="#receiver-details" role="tab">Receiver Details</a>
                    </li>
                </ul>
                <div class="tab-content mt-3 ms-3 me-4">
                    <!-- Order Details Tab -->
                    <div class="tab-pane fade show active" id="order-details" role="tabpanel">
                        <p class="font-body fw-bold" style="font-size: 18px;">Order # : <span id="order-id"></span></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Order by :</p>
                            <p class="font-body" style="font-size: 17px;" id="order-user"></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Flowers:</p>
                            <p class="font-body" style="font-size: 17px;"><span id="order-flower"></span> x <span id="order-quantity"></span></p>
                        </div>
                        <hr class="mt-0" />
                        <p class="font-body fw-bold" style="font-size: 18px;">Fees :</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Flower Total :</p>
                            <p class="font-body" style="font-size: 17px;">₱<span id="flower-total">0.00</span></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Delovery Fee :</p>
                            <p class="font-body" style="font-size: 17px;">₱<span id="delivery-fee">0.00</span></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Order Total Amount :</p>
                            <p class="font-body" style="font-size: 17px;">₱<span id="total-fee">0.00</span></p>
                        </div>
                        <!-- Conditional rendering for Completed Status -->
                        <div id="completed-details" style="display: none;">
                            <hr class="mt-2" />
                            <p class="font-body fw-bold" style="font-size: 18px;">Order Completed Details:</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="font-body fw-bold" style="font-size: 17px;">Flower Image :</p>
                                <div>
                                    <img id="flower-image" src="" alt="Flower Image" class="img-fluid rounded shadow" />
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <p class="font-body fw-bold" style="font-size: 17px;">Proof of Delivery :</p>
                                <div>
                                    <img id="delivery-proof-image" src="" alt="Delivery Proof" class="img-fluid rounded shadow" />
                                </div>
                            </div>
                        </div>
                        <!-- Cancelled Details Section (Moved Inside Order Details Tab) -->
                        <div id="cancelled-details" style="display: none;">
                            <hr class="mt-2" />
                            <p class="font-body fw-bold" style="font-size: 18px;">Order Cancelled Details:</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="font-body fw-bold" style="font-size: 17px;">Reason for Cancellation:</p>
                                <p class="font-body" style="font-size: 17px;" id="cancel-reason"></p>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <p class="font-body fw-bold" style="font-size: 17px;">Proof of Refund:</p>
                                <div>
                                    <img id="refund-proof" src="" alt="Refund Proof" class="img-fluid rounded shadow" />
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <p class="font-body fw-bold" style="font-size: 17px;">Transaction Reference Number:</p>
                                <p class="font-body" style="font-size: 17px;" id="transaction-ref"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details Tab -->
                    <div class="tab-pane fade" id="payment-details" role="tabpanel">
                        <p class="font-body fw-bold" style="font-size: 17px;">Payment Proof :</p>
                        <div class="text-center mb-3">
                            <img id="payment-proof" src="" alt="Payment Proof" class="img-fluid rounded shadow"/>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Account Name :</p>
                            <p class="font-body" style="font-size: 17px;" id="account-name"></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Account Number :</p>
                            <p class="font-body" style="font-size: 17px;" id="account-number"></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Payment Method :</p>
                            <p class="font-body" style="font-size: 17px;" id="payment-method"></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Transaction Reference Number :</p>
                            <p class="font-body" style="font-size: 17px;" id="reference-number"></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Paid Amount :</p>
                            <p class="font-body" style="font-size: 17px;">₱<span id="total-amount">0.00</span></p>
                        </div>
                    </div>

                    <!-- Receiver Details Tab -->
                    <div class="tab-pane fade" id="receiver-details" role="tabpanel">
                        <p class="font-body fw-bold text-center" style="font-size: 19px;">Deceased Receiver Details</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Deceased Name :</p>
                            <p class="font-body" style="font-size: 17px;"><span id="deceased-fname"></span> <span id="deceased-mname"></span> <span id="deceased-lname"></span></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Birth Date :</p>
                            <p class="font-body" style="font-size: 17px;" id="birth-date"></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Death Date :</p>
                            <p class="font-body" style="font-size: 17px;" id="death-date"></p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="font-body fw-bold" style="font-size: 17px;">Tomb Location :</p>
                            <p class="font-body" style="font-size: 17px;" id="location"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Take Action Modal -->
<div class="modal fade" id="takeActionModal" tabindex="-1" aria-labelledby="takeActionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5">Order Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Form to handle Accept or Cancel actions -->
                <form id="actionForm" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf
                    <input type="hidden" name="order_id" id="actionOrderId" />
                    <div class="mb-3">
                        <label for="statusDropdown" class="form-label font-header" style="font-size: 18px;">Select Status</label>
                        <select id="statusDropdown" class="form-select font-body" name="status" onchange="toggleActionContent()" required>
                            <option value="">-- Select Status --</option>
                            <option value="accepted">Accept</option>
                            <option value="cancelled">Cancel</option>
                        </select>
                    </div>

                    <!-- Accepted Content -->
                    <div id="acceptedContent" style="display: none;">
                        <div class="mb-3">
                            <label for="flowerImage" class="form-label font-header" style="font-size: 18px;">Flower Image</label>
                            <input type="file" id="flowerImage" name="flower_image" class="form-control font-body" required />
                        </div>
                        <div class="mb-3">
                            <label for="deliveryProof" class="form-label font-header" style="font-size: 18px;">Product Delivered Proof</label>
                            <input type="file" id="deliveryProof" name="delivery_proof" class="form-control font-body" required />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success font-header mb-0 mx-0 mt-3 px-4" onclick="submitActionForm()">Complete Order</button>
                        </div>
                    </div>

                    <!-- Cancelled Content -->
                    <div id="cancelledContent" style="display: none;">
                        <div class="mb-3">
                            <label for="cancelReason" class="form-label font-header" style="font-size: 18px;">Reason</label>
                            <select id="cancelReason" class="form-select font-body" name="reasons" onchange="toggleReasonFields()" required>
                                <option value="">-- Select Reason --</option>
                                <option value="out of stock">Out of Stock</option>
                                <option value="customer request">Customer Request</option>
                                <option value="payment issue">Payment Issue</option>
                                <option value="payment not received">Payment Not Received</option>
                            </select>
                        </div>
                        <div class="mb-3" id="referenceNumberField">
                            <label for="referenceNumber" class="form-label font-header" style="font-size: 18px;">Transaction Reference Number</label>
                            <input type="text" id="referenceNumber" name="reference_number" class="form-control font-body" placeholder="Enter transaction reference number" />
                        </div>
                        <div class="mb-3" id="refundProofField">
                            <label for="refundProof" class="form-label font-header" style="font-size: 18px;">Refund Proof</label>
                            <input type="file" id="refundProof" name="refund_proof" class="form-control font-body" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger mb-0 mx-0 mt-3 px-4" id="cancelOrderButton" onclick="submitActionForm()">Cancel Order</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $("#statusFilter").on("change", function () {
            fetchOrders();
        });

        $("#searchInput").on("input", function () {
            fetchOrders();
        });

        function fetchOrders() {
            var status = $("#statusFilter").val();
            var search = $("#searchInput").val();

            $.ajax({
                url: "{{ route('flowershop.order') }}",
                type: "GET",
                data: {
                    status: status,
                    search: search,
                },
                success: function (data) {
                    var results = $("#ordersTableBody");
                    results.empty();

                    if (data.length > 0) {
                        $.each(data, function (index, order) {
                            var orderRow = `
                            <tr>
                                <td class="text-center font-body">${order.id}</td>
                                <td class="text-center font-body">${order.user.username}</td>
                                <td class="text-center font-body">${order.flower.name} (x${order.quantity})</td>
                                <td class="text-center font-body">${order.created_at_formatted}</td>
                                <td class="text-center font-body">${order.status_formatted}</td>
                                <td class="text-center font-body">
                                    <!-- View Order Button triggers modal -->
                                    <button type="button" class="btn btn-info btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#orderDetailsModal" onclick="loadOrderDetails(${order.id})">
                                        View Order
                                    </button>
                                    <!-- Take Action Button triggers modal -->
                                    <button type="button" class="btn btn-warning btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#takeActionModal" onclick="setOrderId(${order.id})">
                                        Take Action
                                    </button>
                                </td>
                            </tr>
                        `;
                            results.append(orderRow);
                        });
                    } else {
                        results.append('<tr><td colspan="6" class="text-center font-body fw-bold">No order found.</td></tr>');
                    }
                },
                error: function (xhr) {
                    console.error("Error fetching orders:", xhr);
                    alert("Failed to fetch orders. Please try again.");
                },
            });
        }
    });

    function loadOrderDetails(orderId) {
    $.ajax({
        url: `/flowershop/order/${orderId}`,
        method: "GET",
        success: function (response) {
            // Update order details
            $("#order-id").text(response.id);
            $("#order-user").text(response.user.username || "N/A");
            $("#order-flower").text(response.flower.name || "N/A");
            $("#order-quantity").text(response.quantity);
            $("#flower-total").text(
                (parseFloat(response.total_fee) - parseFloat(response.delivery_fee)).toFixed(2)
            );
            $("#delivery-fee").text(parseFloat(response.delivery_fee).toFixed(2));
            $("#total-fee").text(parseFloat(response.total_fee).toFixed(2));

            // Update payment details
            $('#account-name').text(response.payment.sender_name || 'N/A');
                $('#account-number').text(response.payment.sender_num || 'N/A');
                $('#payment-method').text(response.payment.payment_method || 'N/A');
                $('#reference-number').text(response.payment.transaction_rn || 'N/A');
                $('#total-amount').text(parseFloat(response.payment.amount).toFixed(2) || 'N/A');
                $('#payment-proof').attr('src', response.payment.image ? `/images/order/${response.payment.image}` : '');

            // Update receiver details
            $("#deceased-fname").text(response.deceased.first_dname || " ");
            $("#deceased-mname").text(response.deceased.middle_dname || " ");
            $("#deceased-lname").text(response.deceased.last_dname || " ");
            $("#birth-date").text(response.deceased.birth_date || "N/A");
            $("#death-date").text(response.deceased.death_date || "N/A");
            $("#location").text(response.deceased.location || "N/A");

            // Handle Completed Status
            if (response.status === "completed") {
                $("#completed-details").show();
                $("#cancelled-details").hide();

                $("#flower-image").attr("src", response.completedOrder.flower_image_url || "");
                $("#flower-image").attr("alt", "No image available");
                $("#flower-image").css({ width: "500px", height: "200px", objectFit: "cover" });

                $("#delivery-proof-image").attr("src", response.completedOrder.delivery_proof_url || "");
                $("#delivery-proof-image").attr("alt", "No image available");
                $("#delivery-proof-image").css({ width: "500px", height: "200px", objectFit: "cover" });
            }
            // Handle Cancelled Status
            else if (response.status === "cancelled") {
                $("#cancelled-details").show();
                $("#completed-details").hide();

                $("#cancel-reason").text(response.cancelledOrder.reason || "N/A");
                $("#refund-proof").attr("src", response.cancelledOrder.refund_proof_url || "");
                $("#refund-proof").attr("alt", "No image available");
                $("#refund-proof").css({ width: "500px", height: "200px", objectFit: "cover" });

                $("#transaction-ref").text(response.cancelledOrder.reference_number || "N/A");
            }

            // Ensure that tabs reset to the first tab when the modal opens
            $('#orderDetailsTabs a:first').tab('show');
        },
        error: function (error) {
            console.error("Error fetching order details:", error);
            alert("Failed to load order details.");
        },
    });
}
    function setOrderId(orderId) {
        $("#actionOrderId").val(orderId);
    }

    function toggleActionContent() {
        var status = document.getElementById("statusDropdown").value;
        document.getElementById("acceptedContent").style.display = "none";
        document.getElementById("cancelledContent").style.display = "none";

        if (status === "accepted") {
            document.getElementById("acceptedContent").style.display = "block";
        } else if (status === "cancelled") {
            document.getElementById("cancelledContent").style.display = "block";
        }
    }

    function toggleReasonFields() {
        var reason = document.getElementById('cancelReason').value;
        var referenceNumberField = document.getElementById('referenceNumberField');
        var referenceNumberInput = document.getElementById('referenceNumber');
        var refundProofField = document.getElementById('refundProofField');
        var refundProofInput = document.getElementById('refundProof');
        var cancelOrderButton = document.getElementById('cancelOrderButton');

        if (reason === 'payment not received') {
            referenceNumberField.style.display = 'none';
            refundProofField.style.display = 'none';
            referenceNumberInput.disabled = true; // Disable the input
            refundProofInput.disabled = true;     // Disable the input
            cancelOrderButton.textContent = 'Cancel Order';
        } else {
            referenceNumberField.style.display = 'block';
            refundProofField.style.display = 'block';
            referenceNumberInput.disabled = false; // Enable the input
            refundProofInput.disabled = false;     // Enable the input
            cancelOrderButton.textContent = 'Report Completed';
        }
    }

    function submitActionForm() {
        var formData = new FormData(document.getElementById('actionForm'));
        var orderId = $('#actionOrderId').val();

        $.ajax({
            url: `/flowershop/order/${orderId}/update`, // Ensure this URL matches your route
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    location.reload(); // Reload on success
                } else {
                    window.alert('Something went wrong. Please try again.');
                }
            },
            error: function(xhr) {
                console.error('Error processing order action:', xhr);

                if (xhr.responseJSON && xhr.responseJSON.error) {
                    // Display specific error message in the popup
                    window.alert(xhr.responseJSON.error);
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    // Display validation errors
                    var errors = xhr.responseJSON.errors;
                    var errorMessages = '';
                    $.each(errors, function (key, value) {
                        errorMessages += `- ${value}\n`;
                    });
                    window.alert('Validation Errors:\n' + errorMessages);
                } else {
                    window.alert('An unexpected error occurred while processing the order action.');
                }
            }
        });
    }
</script>
@endpush