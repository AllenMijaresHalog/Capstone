<!-- resources/views/admin/side-bar/burial-cost.blade.php -->
@extends('admin.admin-layout') @section('title', 'Burial Costs') @section('content')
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
@endif @if (session('notExist'))
<div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0">{{ session('notExist') }}</p>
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
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Burial Cost</h2>
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 160px;" data-bs-toggle="modal" data-bs-target="#costModal" data-action="add"><i class="bi bi-plus-lg me-1"></i> Add Cost</button>
</div>
<hr />
<div class="container-fluid" style="max-width: 1000px; margin: auto;">
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <form action="{{ route('admin.burial.cost.show') }}" method="POST" class="d-flex align-items-center">
                @csrf
                <div class="order-2 order-md-1 mt-2 mt-md-0">
                    <label class="font-header" style="font-size: 19px;">
                        Show
                        <select name="ShowBurialSpace" class="form-select d-inline-block w-auto fw-bold" onchange="this.form.submit()">
                            <option value="">Select</option>
                            <option value="Columbarium" {{ isset($selectedBurialSpace) && $selectedBurialSpace == 'Columbarium' ? 'selected' : '' }}>Columbarium Space</option>
                            <option value="Renovated" {{ isset($selectedBurialSpace) && $selectedBurialSpace == 'Renovated' ? 'selected' : '' }}>Renovated Space</option>
                            <option value="Rental" {{ isset($selectedBurialSpace) && $selectedBurialSpace == 'Rental' ? 'selected' : '' }}>Five-Year Rental Space</option>
                            <option value="Other" {{ isset($selectedBurialSpace) && $selectedBurialSpace == 'Other' ? 'selected' : '' }}>Other Burial Space</option>
                        </select>
                    </label>
                </div>
            </form>
        </div>
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle mt-1 mb-3">
                <thead class="font-header">
                    @if(!$selectedBurialSpace)
                    <tr>
                        <td class="text-center font-header fw-bold">SELECT BURIAL SPACE TO DISPLAY</td>
                    </tr>
                    @else
                    <tr class="table-dark">
                        <th class="py-3 px-5 text-center font-header fw-bold" style="font-size: 17px;">Burial Space Name</th>
                        <th class="py-3 px-5 text-center font-header fw-bold" style="font-size: 17px;">Row Place</th>
                        <th class="py-3 px-5 text-center font-header fw-bold" style="font-size: 17px;">Amount</th>
                        <th class="py-3 px-5 text-center font-header fw-bold" style="font-size: 17px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($BurialSpaces as $BurialCost)
                    <tr>
                        <td class="font-body text-center">{{$BurialCost->burialSpace->name ?? 'N/A'}}</td>
                        <td class="font-body text-center">{{$BurialCost->row_place	}}</td>
                        <td class="font-body text-center">₱{{number_format($BurialCost->amount, 2)}}</td>
                        <td class="text-center">
                            <!-- Edit Button with Icon -->
                            <a
                                href="#"
                                class="text-warning me-2"
                                style="text-decoration: none;"
                                data-bs-toggle="modal"
                                data-bs-target="#costModal"
                                data-action="edit"
                                data-cost-id="{{ $BurialCost->id }}"
                                data-burialspace-type="{{ e($BurialCost->burialSpace->type ?? '') }}"
                                data-type-name="{{ e($BurialCost->burialSpace->name ?? '') }}"
                                data-row-name="{{ e($BurialCost->row_place) }}"
                                data-amount="{{ e($BurialCost->amount) }}"
                                title="Edit Cost"
                            >
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <!-- Delete Button with Icon -->
                            <form action="{{ route('admin.burial.cost.destroy', $BurialCost->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this service?');" class="btn btn-link text-danger p-0" title="Delete Service">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center font-body fw-bold">No burial cost available.</td>
                    </tr>
                    @endforelse
                </tbody>
                @endif
            </table>
        </div>
    </div>
</div>
<div class="container-fluid mt-4" style="max-width: 1000px; margin: auto;">
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <div class="d-flex justify-content-between align-items-center mb-3 w-100">
                <p class="fw-bold font-header p-0 m-0 fs-5">Discount & Other fees</p>
                <button type="button" class="btn btn-dark shadow font-header mx-3" style="font-size: 17px; width: 150px;" data-bs-toggle="modal" data-bs-target="#infoModal" data-action="add">
                    <i class="bi bi-plus-lg me-1"></i> Edit Info
                </button>
            </div>
        </div>
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle mt-1 mb-3">
                <tr>
                    <td class="bg-light text-center font-header fw-bold py-3" style="width: 60%; font-size: 17px;">Spot Cash Discount</td>
                    <td class="font-body text-center" style="width: 60%; font-size: 17px;">{{$CostInfo->cash_discount ?? '0'}}%</td>
                </tr>
                <tr>
                    <td class="bg-light text-center font-header fw-bold py-3" style="width: 60%; font-size: 17px;">Reservation Fee Percent</td>
                    <td class="font-body text-center" style="width: 60%; font-size: 17px;">{{$CostInfo->reserve_fee ?? '0'}}%</td>
                </tr>
                <tr>
                    <td class="bg-light text-center font-header fw-bold py-3" style="width: 60%; font-size: 17px;">Downpayment Fee Percent</td>
                    <td class="font-body text-center" style="width: 60%; font-size: 17px;">{{$CostInfo->downpayment ?? '0'}}%</td>
                </tr>
            </table>
        </div>
    </div>
</div>
<!--Add and Edit for Burial Cost -->
<div class="modal fade" id="costModal" tabindex="-1" aria-labelledby="costModalLabel" aria-hidden="true" data-base-url="{{ url('admin/burial-cost') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="costModalLabel">Add Burial Cost</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form id="costForm" action="{{route('admin.burial.cost.store')}}" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf
                    <div class="mb-3">
                        <label for="type" class="form-label font-header" style="font-size: 18px;">Burial Space Type</label>
                        <select id="type" name="type" class="form-select font-body" required onchange="updateLabel(); updateRowPlaceOptions();">
                            <option value="">Select Burial Space</option>
                            <option value="Columbarium">Columbarium Space</option>
                            <option value="Renovated">Renovated Space</option>
                            <option value="Rental">Five-Year Rental Space</option>
                            <option value="Other">Other Burial Space</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select a burial space.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label id="name-label" for="name" class="form-label font-header" style="font-size: 18px;">Burial Space Name</label>
                        <input type="text" id="name" class="form-control font-body" placeholder="Enter the burial space name" name="name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the burial space name from the selected burial space type.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="row_place" class="form-label font-header" style="font-size: 18px;">Row Place</label>
                        <select id="row_place" name="row_place" class="form-select font-body" required>
                            <option value="">Select Row Place</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select a row place.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label font-header" style="font-size: 18px;">Burial Space Type Amount</label>
                        <input type="number" id="amount" name="amount" class="form-control font-body" placeholder="Enter Amount" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold"></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Add Cost</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--Edit for Burial Cost Info -->
<div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="#" aria-hidden="true" data-base-url="#">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="#">Edit Info</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form id="costForm" action="{{route('admin.cost.info.update')}}" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label id="type-label" for="cash" class="form-label font-header" style="font-size: 18px;">Spot Cash Discount</label>
                        <input type="text" id="cash" class="form-control font-body" placeholder="Enter the type" name="cash_discount" required value="{{$CostInfo->cash_discount}}" />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the type from the selected burial space.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label id="type-label" for="rf" class="form-label font-header" style="font-size: 18px;">Reservation Fee</label>
                        <input type="text" id="rf" class="form-control font-body" placeholder="Enter the type" name="reserve_fee" required value="{{$CostInfo->reserve_fee}}" />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the type from the selected burial space.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label id="type-label" for="dp" class="form-label font-header" style="font-size: 18px;">DownPayment Fee</label>
                        <input type="text" id="dp" class="form-control font-body" placeholder="Enter the type" name="downpayment" required value="{{$CostInfo->downpayment}}" />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the type from the selected burial space.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="#">Update Cost Info</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/admin/cost.js') }}"></script>
@endpush