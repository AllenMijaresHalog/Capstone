<!-- resources/views/layouts/navigation/burial-cost.blade.php -->
@extends('layouts.landing-page') @section('title', 'Burial Cost') @section('content')
<hr class="m-0" />
<!-- Header Section -->
<div>
    <h2 class="fw-bold font-header text-center m-3">Burial Space Cost Estimator</h2>
    <hr />
</div>
<div class="my-4 mx-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="p-4 bg-light shadow">
                <p class="fs-5 font-body fw-bold">What is Burial Cost Estimator?</p>
                <hr />
                <p class="fs-6 font-body" style="text-align: justify;">
                    Easily calculate the cost of your chosen burial space with our Burial Cost Estimator. Simply select the type of burial space (e.g., Columbarium, Renovated, Rental, Other), choose a specific location, and pick your preferred payment method. The estimator will automatically display the total cost, including any applicable discounts and fees, providing you with a clear and comprehensive overview to make informed burial arrangements.
                </p>
            </div>
        </div>
        <div class="col-md-8">
            <div class="px-4 pt-2 pb-0 bg-light shadow">
                <form action="{{ route('cost.show') }}" method="POST">
                    @csrf
                    <div class="container my-4">
                        <div class="mb-3">
                            <label for="ShowBurialSpace" class="form-label font-header" style="font-size: 18px;">Choose Burial Space Type</label>
                            <select class="form-select font-body" name="ShowBurialSpace" id="ShowBurialSpace" onchange="this.form.submit()">
                                <option value="">Select Burial Space Type</option>
                                <option value="Columbarium" {{ $selectedBurialSpace == 'Columbarium' ? 'selected' : '' }}>Columbarium Space</option>
                                <option value="Renovated" {{ $selectedBurialSpace == 'Renovated' ? 'selected' : '' }}>Renovated Space</option>
                                <option value="Rental" {{ $selectedBurialSpace == 'Rental' ? 'selected' : '' }}>Five-Year Rental Space</option>
                                <option value="Other" {{ $selectedBurialSpace == 'Other' ? 'selected' : '' }}>Other Burial Space</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label font-header" style="font-size: 18px;">{{ $selectedBurialSpace ?? ' ' }} Burial Space Name</label>
                            <select class="form-select font-body" name="name" id="name" onchange="this.form.submit();">
                                <option value="">Select Burial Space Name</option>
                                @foreach($BurialSpaces->unique('burialSpace.name') as $BurialCost)
                                    <option value="{{ $BurialCost->burialSpace->name }}" {{ $selectedName == $BurialCost->burialSpace->name ? 'selected' : '' }}>
                                        {{ $BurialCost->burialSpace->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <div class="mb-3">
                                <label for="position" class="form-label font-header mb-3" style="font-size: 18px;">Tomb Place</label>
                                <select class="form-select font-body" name="row_place" id="position" onchange="this.form.submit()">
                                    <option value="">Select Tomb Position</option>
                                    @foreach($BurialRows as $BurialRow)
                                    <option value="{{ $BurialRow->row_place }}" {{ $row_place == $BurialRow->row_place ? 'selected' : '' }}>
                                        {{ $BurialRow->row_place }}
                                    </option>
                                @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3" id="method" style="display: none;">
                            <label for="payment" class="form-label font-header" style="font-size: 18px;">Payment Method</label>
                            <select class="form-select font-body" id="payment" onchange="handlePaymentSelection()">
                                <option value="">Select Method of Payment</option>
                                <option value="Cash">Spot Cash Payment</option>
                                <option value="Downpayment">Downpayment</option>
                            </select>
                        </div>
                        <div class="mb-3" id="enterMeter" style="display: none;">
                            <p class="form-label font-header" style="font-size: 18px;">Square Meters</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="length" class="form-label font-header" style="font-size: 17px;">Length in meters :</label>
                                    <input type="number" id="length" class="form-control" />
                                </div>
                                <div class="col-md-6">
                                    <label for="width" class="form-label font-header" style="font-size: 17px;">Width in meters :</label>
                                    <input type="number" id="width" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <hr class="mt-0" />
                        <div id="total">
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="fs-5 font-body">Burial Space Amount :</p>
                                <p class="text-right fs-5 fw-bold font-body">₱{{ number_format($BurialAmount->amount ?? 0, 2) }}</p>
                            </div>
                        </div>
                        <div id="cash" style="display: none;">
                            <script>
                                document.addEventListener("DOMContentLoaded", function () {
                                    var amount = parseFloat({{ $BurialAmount->amount ?? '0.00' }});
                                    var Sdiscount = parseFloat({{ $CostInfo->cash_discount ?? '0.00' }});
                                    var rfee = parseFloat({{ $CostInfo->reserve_fee ?? '0.00' }});

                                    var sdamount = amount * (Sdiscount / 100);
                                    var tsamount = amount - sdamount;
                                    var rvamount = amount * (rfee / 100);

                                    document.getElementById("discountedAmount").innerText = 
                                        new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(sdamount);
                                    document.getElementById("tdiscountedAmount").innerText = 
                                        new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(tsamount);
                                    document.getElementById("reservationFee").innerText = 
                                        new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(rvamount);
                                });
                            </script>
                            <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                                <p class="font-body">Spot Cash Discount :</p>
                                <p class="text-right font-body">- ₱<span id="discountedAmount"></span></p>
                            </div>
                            <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                                <p class="fs-5 font-body">Total Amount :</p>
                                <p class="text-right fs-5 fw-bold font-body">₱<span id="tdiscountedAmount"></span></p>
                            </div>
                            <div class="m-0 p-0">
                                <p class="pb-3 font-body fst-italic fw-bold" style="text-align: justify; font-size: 13px;">
                                    For reservation of the {{ $selectedName ?? 'select burial space name' }} {{ $selectedBurialSpace ?? ' & type' }} burial space, you will need to pay an additional ₱<span id="reservationFee"></span> on top of the
                                    total amount.
                                </p>
                            </div>
                        </div>
                        <div id="downp" style="display: none;">
                            <script>
                                document.addEventListener("DOMContentLoaded", function () {
                                    var amount = parseFloat({{ $BurialAmount->amount ?? '0.00' }});
                                    var dfee = parseFloat({{ $CostInfo->downpayment ?? '0.00' }});
                                    var rfee = parseFloat({{ $CostInfo->reserve_fee ?? '0.00' }});

                                    var damount = amount * (dfee / 100); 
                                    var ramount = amount - damount;    
                                    var rdvamount = amount * (rfee / 100);

                                    document.getElementById("downPayment").innerText = 
                                        new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(damount);
                                    document.getElementById("remainingAmount").innerText = 
                                        new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(ramount);
                                    document.getElementById("reservationFee2").innerText = 
                                        new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(rdvamount);
                                });
                            </script>
                            <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                                <p class="font-body">Downpayment :</p>
                                <p class="text-right font-body">₱<span id="downPayment"></span></p>
                            </div>
                            <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                                <p class="font-body">Remaining Payment :</p>
                                <p class="text-right font-body">+ ₱<span id="remainingAmount"></span></p>
                            </div>
                            <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                                <p class="fs-5 font-body">Total Amount :</p>
                                <p class="text-right fs-5 fw-bold font-body">₱{{ number_format($BurialAmount->amount ?? 0, 2) }}</p>
                            </div>
                            <div class="m-0 p-0">
                                <p class="pb-3 font-body fst-italic fw-bold" style="text-align: justify; font-size: 13px;">
                                    For reservation of the {{ $selectedName ?? 'select burial space name' }} {{ $selectedBurialSpace ?? ' & type' }} burial space, you will need to pay an additional ₱<span id="reservationFee2"></span> on top of the
                                    total amount.
                                </p>
                            </div>
                        </div>
                        <div id="rental" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="fs-5 font-body">Total Amount :</p>
                                <p class="text-right fs-5 fw-bold font-body">₱{{ number_format($BurialAmount->amount ?? 0, 2) }}</p>
                            </div>
                            <div class="m-0 p-0">
                                <p class="pb-3 font-body fst-italic fw-bold" style="text-align: justify; font-size: 13px;">
                                    The total amount for the rental spaces covers only the tomb (land). The construction of the tomb is paid separately and varies depending on the design.
                                </p>
                            </div>
                        </div>
                        <div id="meter" style="display: none;">
                            <script>
                                document.addEventListener("DOMContentLoaded", function () {
                                    var amount = parseFloat({{ $BurialAmount->amount ?? '0.00' }});
                                    var lengthInput = document.getElementById("length");
                                    var widthInput = document.getElementById("width");
        
                                    function updateAmount() {
                                        var length = parseInt(lengthInput.value || 1, 10);
                                        var width = parseInt(widthInput.value || 1, 10);
                                        var totalAmount = (length * width) * amount;
        
                                        document.getElementById("tlength").innerText = length;
                                        document.getElementById("twidth").innerText = width;
                                        document.getElementById("permeterAmount").innerText = new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(totalAmount);
                                    }
        
                                    // Initial calculation on page load
                                    updateAmount();
        
                                    // Recalculate when user inputs new values
                                    lengthInput.addEventListener('input', updateAmount);
                                    widthInput.addEventListener('input', updateAmount);
                                });
                            </script>
                            <div class="m-0 p-0 d-flex justify-content-between align-items-center">
                                <p class="fs-5 font-body">Total Amount :</p>
                                <p class="text-right fs-5 fw-bold font-body">₱<span id="permeterAmount"></span></p>
                            </div>
                            <div class="m-0 p-0">
                                <p class="pb-3 font-body fst-italic fw-bold" style="text-align: justify; font-size: 13px;">
                                    The total amount covers only the cost of the <span id="tlength"></span> x <span id="twidth"></span> meter burial space (land). Any additional structures are paid separately based on the customer’s preferences.
                                </p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const burialSpaceSelect = document.getElementById("ShowBurialSpace");
        const paymentMethodDiv = document.getElementById("method"); 
        const paymentSelect = document.getElementById("payment"); 
        const meterSelect = document.getElementById("enterMeter");
        const totalDiv = document.getElementById("total");
        const cashDiv = document.getElementById("cash");
        const downpDiv = document.getElementById("downp");
        const rentalDiv = document.getElementById("rental");
        const meterDiv = document.getElementById("meter");

        function handleBurialSpaceSelection() {
            const selectedType = burialSpaceSelect.value;

            if (selectedType === "Columbarium" || selectedType === "Renovated") {
                paymentMethodDiv.style.display = "block";
                meterSelect.style.display = "none";
                rentalDiv.style.display = "none";
                meterDiv.style.display = "none";
                handlePaymentSelection();
            } else if (selectedType === "Other") {
                meterSelect.style.display = "block";
                meterDiv.style.display = "block";
                paymentMethodDiv.style.display = "none";
                totalDiv.style.display = "none";
                cashDiv.style.display = "none";
                downpDiv.style.display = "none";
                rentalDiv.style.display = "none";
            } else if (selectedType === "Rental") {
                rentalDiv.style.display = "block";
                paymentMethodDiv.style.display = "none";
                meterSelect.style.display = "none";
                totalDiv.style.display = "none";
                cashDiv.style.display = "none";
                downpDiv.style.display = "none";
                meterDiv.style.display = "none";
            } else {
                paymentMethodDiv.style.display = "none";
                meterSelect.style.display = "none";
                totalDiv.style.display = "none";
                cashDiv.style.display = "none";
                downpDiv.style.display = "none";
                rentalDiv.style.display = "none";
                meterDiv.style.display = "none";
            }
        }

        function handlePaymentSelection() {
            const paymentMethod = paymentSelect.value; 
            totalDiv.style.display = "block";
            cashDiv.style.display = paymentMethod === "Cash" ? "block" : "none";
            downpDiv.style.display = paymentMethod === "Downpayment" ? "block" : "none";
        }

        burialSpaceSelect.addEventListener("change", handleBurialSpaceSelection);
        paymentSelect.addEventListener("change", handlePaymentSelection);
        handleBurialSpaceSelection();
    });
</script>