<!-- resources/views/customer/header/flower-order.blade.php --> 
@extends('layouts.landing-page') @section('title', 'Order & Services Status') @section('content')
<hr class="m-0" />
<div class="container">
    <div class="row">
        <!-- Left Sidebar: Service Navigation -->
        <div class="col-12 col-lg-4 my-4">
            <div class="card text-center mb-3">
                <div class="card-body m-0 pt-3 pb-2">
                    <h5 class="font-header mb-2 fw-bold">Service & Request Status</h5>
                    <p class="text-muted fs-6 font-body"></i> Stay informed about the status of your flower delivery and tomb cleaning services.</p>
                </div>
            </div>

            <!-- Account Setting Navigation -->
            <div class="card">
                <div class="border bg-light shadow">
                    <p class="fs-5 fw-bold ms-3 mb-0 p-3 font-header">Account Settings</p>
                </div>
                <div class="list-group">
                    <a href="#" class="active list-group-item list-group-item-action d-flex justify-content-between align-items-center border-top m-0 ps-5 ps-md-3 ps-lg-5 font-body pe-4 py-3 fw-bold" style="font-size: 18px;">
                        Flower Delivery Services
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="{{route('tomb.order')}}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-top m-0 ps-5 ps-md-3 ps-lg-5 font-body pe-4 py-3 fw-bold" style="font-size: 18px;">
                        Tomb Cleaning Services
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- Right Section: Content -->
        <div class="col-md-8 mt-lg-4">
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
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                        <div class="mb-2 mb-md-0">
                            <label class="font-header fw-bold me-2">Show</label>
                            <select class="form-select d-inline-block w-auto font-body" id="flowerDeliveryFilter">
                                <option value="all" selected>All</option>
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                    <hr>
                    <div id="flowerDeliveryList">
                        @foreach($orders as $order)
                            <div class="status-item mb-3 d-flex justify-content-between align-items-center" data-status="{{ strtolower($order->status) }}" data-order-id="{{ $order->id }}">
                                <!-- Left Side: Status -->
                                <div class="status-left font-body">
                                    <strong>{{ ucfirst($order->status) }}</strong>
                                </div>

                                <!-- Center: Order Information -->
                                <div class="status-center text-center flex-grow-1">
                                    <p class="mb-0 font-body">{{ $order->created_at->format('F j, Y') }} Flower Delivery</p>
                                </div>
                            </div>
                        @endforeach
                        @if($orders->isEmpty())
                            <div class=" text-center" role="alert">
                                <p class="font-header fw-bold">No service requests found.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-header fw-bold fs-5">Flower Delivery Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="timeline" id="detailsTimeline">
                    </ul>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="#" class="btn btn-primary text-white font-header view-order-details">View Order Details</a>
                        <a href="#" id="viewProofOfDeliveryLink" class="btn btn-primary text-white font-header view-proof-of-delivery">View Proof of Delivery</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1"
        aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-header fw-bold fs-5">Order Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="recipient-details">
                        <p class="font-body mb-2"><strong>Recipient Deceased |</strong>
                            <span id="recipientFName"></span> <span id="recipientMName"></span> <span id="recipientLName"></span>
                        </p>
                        <p class="font-body mb-2" id="deceasedDates">Birth Date - Death Date</p>
                        <p class="font-body mb-2" id="deceasedLocation">Location</p>
                    </div>
                    <hr>
                    <div class="order-summary">
                        <p class="font-body mb-2"><strong id="orderSummary">Flower Name (₱0.00 × 1)</strong></p>
                        <p class="font-body mb-2">Flowers Subtotal:
                            <span class="float-end" id="flowersSubtotal">₱0.00</span></p>
                        <p class="font-body mb-2">Delivery Fee:
                            <span class="float-end" id="deliveryFeeDisplay">₱0.00</span></p>
                        <p class="font-body mb-2">Total Payment:
                            <span class="float-end" id="totalPayment">₱0.00</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Proof of Delivery Modal -->
    <div class="modal fade" id="proofOfDeliveryModal" tabindex="-1"
        aria-labelledby="proofOfDeliveryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-header fw-bold fs-5">Proof of Delivery</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="proof-image-placeholder1 mb-2"
                        style="background-color: #ddd;
                        display: flex; justify-content: center;
                        align-items: center; border-radius: 8px;">
                    </div>
                    <p class="mt-3 mx-3 font-body fw-bold text-muted text-center">Flower Image</p>

                    <hr class="m-0">
                    <div class="proof-image-placeholder2"
                        style="background-color: #ddd;
                        display: flex; justify-content: center;
                        align-items: center; border-radius: 8px;">
                    </div>
                    <p class="mt-3 mx-3 font-body fw-bold text-muted text-center">Proof of Delivery</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Refund Proof Modal -->
    <div class="modal fade" id="refundProofModal" tabindex="-1"
        aria-labelledby="refundProofModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-header fw-bold fs-5">Proof of Refund</h5>
                    <button type="button" class="btn-close"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="proof-image-placeholder"
                        style="background-color: #ddd;
                        display: flex; justify-content: center;
                        align-items: center; border-radius: 8px;">
                    </div>
                    <p class="mt-3 mx-3 font-body fw-bold text-muted text-center">Refund Proof Image</p>
                    <p id="refundReason" class="mt-2 font-body fw-bold text-muted text-center">Cancellation Due To: N/A</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancelled Status Modal -->
    <div class="modal fade" id="cancelledModal" tabindex="-1" aria-labelledby="cancelledModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-header fw-bold fs-5">Flower Delivery Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="timeline" id="cancelledTimeline">
                    </ul>
                    <div class="d-flex justify-content-between mt-3">
                        <a href="#" class="btn btn-primary text-white font-header view-order-details">View Order Details</a>
                        <a href="#" class="btn btn-primary text-white font-header view-refund-proof">View Proof of Refund</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
    // Pass the orders data to JavaScript, keyed by order ID for easy access
    const ordersData = @json($orders->keyBy('id'));

    document.addEventListener('DOMContentLoaded', function () {
        // Retrieve necessary DOM elements

        // Filters and lists
        const flowerDeliveryFilter = document.getElementById('flowerDeliveryFilter');
        const flowerDeliveryList = document.getElementById('flowerDeliveryList');

        // Initialize Bootstrap modals
        const detailsModal = new bootstrap.Modal(document.getElementById('detailsModal'));
        const cancelledModal = new bootstrap.Modal(document.getElementById('cancelledModal'));
        const orderDetailsModal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
        const proofOfDeliveryModal = new bootstrap.Modal(document.getElementById('proofOfDeliveryModal'));
        const refundProofModal = new bootstrap.Modal(document.getElementById('refundProofModal'));

        // Function to fetch and update orders based on selected status
        function fetchAndUpdateOrders() {
            const selectedStatus = flowerDeliveryFilter.value;

            // Prepare the query parameters
            const params = new URLSearchParams({
                status: selectedStatus
            });

            // Make the AJAX GET request
            fetch(`{{ route('flower.order') }}?${params.toString()}`, {
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                // Clear the current orders list
                flowerDeliveryList.innerHTML = '';

                if (data.orders.length > 0) {
                    // Iterate through each order and create the HTML elements
                    data.orders.forEach(order => {
                        const orderDiv = document.createElement('div');
                        orderDiv.classList.add('status-item', 'mb-3', 'd-flex', 'justify-content-between', 'align-items-center');
                        orderDiv.setAttribute('data-status', order.status_lower);
                        orderDiv.setAttribute('data-order-id', order.id);

                        // Left Side: Status
                        const leftDiv = document.createElement('div');
                        leftDiv.classList.add('status-left');

                        const statusStrong = document.createElement('strong');
                        statusStrong.textContent = order.status;

                        leftDiv.appendChild(statusStrong);

                        // Center: Order Information
                        const centerDiv = document.createElement('div');
                        centerDiv.classList.add('status-center', 'text-center', 'flex-grow-1');

                        const dateP = document.createElement('p');
                        dateP.classList.add('mb-0');
                        dateP.textContent = `${order.created_at} Flower Delivery`;

                        centerDiv.appendChild(dateP);

                        // Append all to orderDiv
                        orderDiv.appendChild(leftDiv);
                        orderDiv.appendChild(centerDiv);

                        // Append the orderDiv to the flowerDeliveryList
                        flowerDeliveryList.appendChild(orderDiv);
                    });
                } else {
                    // Display a message if no orders are found
                    const noOrdersDiv = document.createElement('div');
                    noOrdersDiv.classList.add('text-center');
                    noOrdersDiv.setAttribute('role', 'alert');
                    noOrdersDiv.textContent = 'No service requests found.';
                    flowerDeliveryList.appendChild(noOrdersDiv);
                }
            })
            .catch(error => {
                console.error('Error fetching filtered orders:', error);
                // Optionally, display an error message to the user
                flowerDeliveryList.innerHTML = `
                    <div class="alert alert-danger text-center" role="alert">
                        Failed to load service requests. Please try again later.
                    </div>
                `;
            });
        }

        // Attach event listener to the status filter dropdown
        flowerDeliveryFilter.addEventListener('change', function () {
            fetchAndUpdateOrders();
        });

        // Handle Flower Delivery Status Clicks using Event Delegation
        flowerDeliveryList.addEventListener('click', function (e) {
            const statusItem = e.target.closest('.status-item');
            if (statusItem) {

                const orderId = statusItem.getAttribute('data-order-id');
                const orderData = ordersData[orderId];

                // Debugging: Log the order data
                console.log('Clicked Order ID:', orderId);
                console.log('Order Data:', orderData);

                const statusType = orderData.status.toLowerCase();

                if (statusType === 'cancelled') {
                    updateCancelledModal(orderData);
                    cancelledModal.show();
                } else {
                    updateFlowerDeliveryModal(statusType, orderData);
                    detailsModal.show();
                }
            }
        });

        function updateFlowerDeliveryModal(statusType, orderData) {
            const timeline = document.getElementById('detailsTimeline');
            let timelineHTML = '';

            // Generate timeline based on orderData
            let steps = [
                { title: 'Order Sent', date: orderData.created_at },
                { title: 'Pending', date: orderData.created_at },
            ];

            if (statusType === 'completed') {
                steps.push({ title: 'Completed Order', date: orderData.updated_at });
            }

            // Generate timeline HTML
            steps.forEach(step => {
                timelineHTML += `
                    <li>
                        <div class="timeline-step font-body"></div>
                        <div class="timeline-content font-body">
                            <strong>${step.title}</strong> | <span>${new Date(step.date).toLocaleString()}</span>
                        </div>
                    </li>
                `;
            });

            // Set the timeline innerHTML
            timeline.innerHTML = timelineHTML;

            // Hide or show the "View Proof of Delivery" link based on status
            const proofLink = document.getElementById('viewProofOfDeliveryLink');
            if (statusType === 'pending') {
                proofLink.style.display = 'none';
            } else {
                proofLink.style.display = 'inline';
            }

            // Store the current order data for use in other modals
            detailsModal.currentOrderData = orderData;
        }

        function updateCancelledModal(orderData) {
            const timeline = document.getElementById('cancelledTimeline');
            let timelineHTML = `
                <li>
                    <div class="timeline-step font-body"></div>
                    <div class="timeline-content font-body">
                        <strong>Order Sent</strong> | <span>${new Date(orderData.created_at).toLocaleString()}</span>
                    </div>
                </li>
                <li>
                    <div class="timeline-step font-body"></div>
                    <div class="timeline-content font-body">
                        <strong>Pending</strong> | <span>${new Date(orderData.created_at).toLocaleString()}</span>
                    </div>
                </li>
                <li>
                    <div class="timeline-step font-body"></div>
                    <div class="timeline-content font-body">
                        <strong>Cancelled Order</strong> | <span>${new Date(orderData.updated_at).toLocaleString()}</span>
                    </div>
                </li>
            `;
            timeline.innerHTML = timelineHTML;

            cancelledModal.currentOrderData = orderData;
        }

        // View Order Details Button in Modals
        document.querySelectorAll('.view-order-details').forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                detailsModal.hide();
                cancelledModal.hide();

                const orderData = detailsModal.currentOrderData || cancelledModal.currentOrderData;

                // Debugging: Log the order data being passed to Order Details Modal
                console.log('Order Details:', orderData);

                updateOrderDetailsModal(orderData);

                orderDetailsModal.show();
            });
        });

        function updateOrderDetailsModal(orderData) {
            // Update the modal with the order data
            document.querySelector('#orderDetailsModal .recipient-details p strong').textContent = `Recipient Deceased | ${orderData.deceased.first_dname} ${orderData.deceased.middle_dname} ${orderData.deceased.last_dname}`;
            document.querySelector('#orderDetailsModal .recipient-details p:nth-child(2)').textContent = `${orderData.deceased.birth_date} - ${orderData.deceased.death_date}`;
            document.querySelector('#orderDetailsModal .recipient-details p:nth-child(3)').textContent = orderData.deceased.location;

            // Update the order summary
            const quantity = orderData.quantity;
            const flowerPrice = parseFloat(orderData.flower.price);
            const subtotal = flowerPrice * quantity;
            const deliveryFee = parseFloat(orderData.delivery_fee);
            const totalPayment = parseFloat(orderData.total_fee);

            document.querySelector('#orderDetailsModal #orderSummary').textContent = `${orderData.flower.name} (₱${flowerPrice.toFixed(2)} × ${quantity})`;
            document.querySelector('#orderDetailsModal #flowersSubtotal').textContent = `₱${subtotal.toFixed(2)}`;
            document.querySelector('#orderDetailsModal #deliveryFeeDisplay').textContent = `₱${deliveryFee.toFixed(2)}`;
            document.querySelector('#orderDetailsModal #totalPayment').textContent = `₱${totalPayment.toFixed(2)}`;
        }

        // View Proof of Delivery Button in Modals
        document.querySelectorAll('.view-proof-of-delivery').forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                detailsModal.hide();

                const orderData = detailsModal.currentOrderData;

                // Debugging: Log the order data for Proof of Delivery
                console.log('Proof of Delivery Order Data:', orderData);

                updateProofOfDeliveryModal(orderData);

                proofOfDeliveryModal.show();
            });
        });

        function updateProofOfDeliveryModal(orderData) {
            const proofImagePlaceholder1 = document.querySelector('#proofOfDeliveryModal .proof-image-placeholder1');
            const proofImagePlaceholder2 = document.querySelector('#proofOfDeliveryModal .proof-image-placeholder2');
            
            if (orderData.complete) {
                const imageUrl1 = `/storage/${orderData.complete.flower_image}`;
                const imageUrl2 = `/storage/${orderData.complete.delivery_image}`;
                proofImagePlaceholder1.innerHTML = `<img src="${imageUrl1}" alt="Proof of Delivery" class="img-fluid" />`;
                proofImagePlaceholder2.innerHTML = `<img src="${imageUrl2}" alt="Proof of Delivery" class="img-fluid" />`;
            } else {
                proofImagePlaceholder.innerHTML = `
                    <div class="proof-image-placeholder"
                        style="background-color: #ddd; height: 300px;
                        display: flex; justify-content: center;
                        align-items: center; border-radius: 8px;">
                        <i class="fas fa-image"
                            style="font-size: 64px; color: #999;"></i>
                    </div>
                `;
            }
        }

        // View Proof of Refund Button in Modals
        document.querySelectorAll('.view-refund-proof').forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                cancelledModal.hide();

                const orderData = cancelledModal.currentOrderData;

                // Debugging: Log the order data for Refund Proof
                console.log('Refund Proof Order Data:', orderData);

                updateRefundProofModal(orderData);

                refundProofModal.show();
            });
        });

        function updateRefundProofModal(orderData) {
            const refundImagePlaceholder = document.querySelector('#refundProofModal .proof-image-placeholder');
            const refundReasonElement = document.getElementById('refundReason'); // New element for reason
            
            if (orderData.cancel && orderData.cancel.refund_image) {
                const imageUrl = `/storage/${orderData.cancel.refund_image}`;
                // Debugging: Log the image URL
                console.log('Refund Proof Image URL:', imageUrl);
                refundImagePlaceholder.innerHTML = `<img src="${imageUrl}" alt="Proof of Refund" class="img-fluid" />`;
            } else {
                refundImagePlaceholder.innerHTML = `
                    <div class="proof-image-placeholder"
                        style="background-color: #ddd; height: 300px;
                        display: flex; justify-content: center;
                        align-items: center; border-radius: 8px;">
                        <i class="fas fa-receipt"
                            style="font-size: 64px; color: #999;"></i>
                    </div>
                `;
            }

            // Set the cancellation reason
            if (orderData.cancel && orderData.cancel.reasons) {
                refundReasonElement.textContent = `Cancellation due to: ${orderData.cancel.reasons}`;
            } else {
                refundReasonElement.textContent = 'Cancellation due to: N/A';
            }
        }
        // Attach the handler to confirmDelete button initially
        document.getElementById('confirmDelete').addEventListener('click', handleConfirmDelete);
    });
</script>

<!-- CSS Styling -->
<style>
    .timeline {
        list-style: none;
        padding: 0;
        position: relative;
        margin: 0;
    }

    .timeline li {
        display: flex;
        align-items: flex-start;
        position: relative;
        margin-bottom: 20px;
    }

    .timeline li::before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: -20px; /* To extend the line to the next step */
        width: 2px;
        background-color: #d3d3d3;
        z-index: 0;
    }

    .timeline li:last-child::before {
        bottom: auto;
        height: 0; /* Remove line for the last item */
    }

    .timeline-step {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background-color: #d3d3d3; /* Default gray */
        z-index: 1;
        margin-right: 15px;
        position: relative;
    }

    .timeline-content {
        z-index: 2;
        position: relative;
        font-weight: bold;
        color: #333;
    }

    /* Step Circle */
    .step-circle {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background-color: #bcbcbc; /* Default gray color */
        border: 2px solid #bcbcbc;
        flex-shrink: 0;
    }

    .modal-content {
        border-radius: 8px;
    }

    .btn-link {
        text-decoration: underline;
    }

    /* Additional Styling for Status Items */
    .status-item {
        cursor: pointer;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        transition: background-color 0.3s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .status-item:hover {
        background-color: #f9f9f9;
    }

    /* Left Side: Status */
    .status-left {
        flex: 0 0 auto;
        margin-right: 15px;
    }

    /* Center: Order Information */
    .status-center {
        flex: 1;
        text-align: center;
    }

    /* Right Side: Delete Icon */
    .status-right {
        flex: 0 0 auto;
    }


    /* Responsive Adjustments */
    @media (max-width: 767.98px) {
        .status-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .status-center {
            text-align: left;
            margin-top: 5px;
            margin-bottom: 5px;
        }

        .status-right {
            align-self: flex-end;
        }
    }

    /* Proof Image Placeholder */
    .proof-image-placeholder {
        background-color: #ddd;
        height: 300px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 8px;
    }

    .proof-image-placeholder i {
        font-size: 64px;
        color: #999;
    }
</style>

@endsection