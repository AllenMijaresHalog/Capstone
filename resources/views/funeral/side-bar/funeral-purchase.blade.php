<!-- resources/views/funeral/funeral-purchase.blade.php -->
@extends('funeral.funeral-layout') @section('title', 'Purchase Services & Products') @section('content')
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
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Products and Services for Purchase</h2>
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 160px;" data-bs-toggle="modal" data-bs-target="#funeralPurchaseModal" data-action="add">
        <i class="bi bi-plus-lg me-1"></i> Add New
    </button>
</div>
<hr />
<div class="container-fluid">
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <form method="GET" action="{{ route('funeral.purchase.index') }}" class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                <div class="order-2 order-md-1 mt-2 mt-md-0">
                    <label class="font-header" style="font-size:19px">
                        Show
                        <select name="showType" class="form-select d-inline-block w-auto fw-bold" onchange="this.form.submit()">
                            <option value="">All</option>
                            <option value="product" {{ isset($showType) && $showType == 'product' ? 'selected' : '' }}>Products</option>
                            <option value="service" {{ isset($showType) && $showType == 'service' ? 'selected' : '' }}>Services</option>
                        </select>
                    </label>
                </div>
                <div class="order-1 order-md-2 mb-2 mb-md-0">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control font-body" style="font-size: 18px;" placeholder="Search Product/Service Name">
                </div>
            </form>
        </div>
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Name</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Type</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Image</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Price</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody id="results">
                    @forelse($funeralPurchases as $item)
                        <tr>
                            <td class="text-center font-body">{{ $item->name }}</td>
                            <td class="text-center font-body">{{ ucfirst($item->type) }}</td>
                            <td class="text-center">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="Product/Service Image" class="img-thumbnail rounded shadow-sm" style="max-width: 100px;">
                                @else
                                    <p class="text-center font-body">N/A</p>
                                @endif
                            </td>
                            <td class="text-center font-body">₱{{ number_format($item->price, 2) }}</td>
                            <td class="text-center">
                                <!-- View Button with Icon -->
                                <a href="#" class="text-dark me-2" style="text-decoration: none" 
                                   data-bs-toggle="modal" 
                                   data-bs-target="#funeralPurchaseModal"
                                   data-action="view"
                                   data-item-id="{{ $item->id }}"
                                   data-name="{{ e($item->name) }}" 
                                   data-type="{{ e($item->type) }}" 
                                   data-description="{{ e($item->description) }}" 
                                   data-price-description="{{ e($item->price_description) }}" 
                                   data-price="{{ $item->price }}" 
                                   data-image="{{ $item->image }}" 
                                   data-date="{{ $item->created_at->format('Y-m-d') }}"
                                   title="View Product/Service">
                                    <i class="bi bi-eye-fill"></i>
                                </a>

                                <!-- Edit Button with Icon -->
                                <a href="#" class="text-warning me-2" style="text-decoration: none" 
                                   data-bs-toggle="modal" 
                                   data-bs-target="#funeralPurchaseModal"
                                   data-action="edit"
                                   data-item-id="{{ $item->id }}"
                                   data-name="{{ e($item->name) }}" 
                                   data-type="{{ e($item->type) }}" 
                                   data-description="{{ e($item->description) }}" 
                                   data-price-description="{{ e($item->price_description) }}"  
                                   data-price="{{ $item->price }}" 
                                   data-image="{{ $item->image }}" 
                                   data-date="{{ $item->created_at->format('Y-m-d') }}"
                                   title="Edit Product/Service">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <!-- Delete Button with Icon -->
                                <form action="{{ route('funeral.purchase.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this item?');" class="btn btn-link text-danger p-0" title="Delete Product/Service">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center font-body fw-bold">No products or services available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="font-header d-flex justify-content-between align-items-center mx-3 mb-3 mt-2">
            <div>
                Showing {{ $funeralPurchases->firstItem() ?? 0 }} to {{ $funeralPurchases->lastItem() ?? 0 }} of {{ $funeralPurchases->total() }} entries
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
                {{ $funeralPurchases->appends(request()->input())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="funeralPurchaseModal" tabindex="-1" aria-labelledby="funeralPurchaseModalLabel" aria-hidden="true" data-base-url="{{ url('funeral/purchase') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="funeralPurchaseModalLabel">Add New Service/Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Form for Add/Edit -->
                <form id="funeralPurchaseForm" action="{{ route('funeral.purchase.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf
                    <!-- Hidden input for item ID (used in Edit) -->
                    <input type="hidden" id="item_id" name="item_id" value="" />

                    <!-- Form Fields -->
                    <div class="mb-3">
                        <label for="name" class="form-label font-header" style="font-size: 18px;">Name</label>
                        <input type="text" name="name" class="form-control font-body" id="name" placeholder="Enter name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label font-header" style="font-size: 18px;">Image</label>
                        <input type="file" name="image" class="form-control font-body" id="image" accept="image/*" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select an image.</p>
                        </div>
                        <div class="mt-2" id="current-image" style="display: none;">
                            <p class="font-header" style="font-size: 18px;">Current Image:</p>
                            <img src="" alt="Current Image" class="img-thumbnail rounded shadow-sm" style="max-width: 150px;" />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label font-header" style="font-size: 18px;">Type</label>
                        <select name="type" class="form-select font-body" id="type" required>
                            <option value="">Select Type</option>
                            <option value="product">Product</option>
                            <option value="service">Service</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select the type.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label font-header" style="font-size: 18px;">Description</label>
                        <textarea name="description" class="form-control font-body" id="description" rows="4" placeholder="Enter description" required></textarea>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the description.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label font-header" style="font-size: 18px;">Price</label>
                        <input type="number" name="price" class="form-control font-body" id="price" placeholder="Enter price" step="0.01" min="0" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter a valid price.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="price_description" class="form-label font-header" style="font-size: 18px;">Price Description</label>
                        <textarea name="price_description" class="form-control font-body" id="price_description" rows="3" placeholder="Enter price description" required></textarea>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the price description.</p>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <!-- Submit Button (Visible when adding or editing) -->
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Add Service/Product</button>
                    </div>
                </form>
                <!-- View Service/Product Content (Hidden by Default) -->
                <div id="viewContent" style="display: none; padding: 20px;">
                    <!-- Image at the top -->
                    <div id="view-image-container" class="d-flex justify-content-center mb-3">
                        <img id="view-image" class="img-fluid rounded shadow" alt="Product/Service Image" />
                    </div>
                    <hr />
                    <!-- Textual Content -->
                    <p class="font-body fw-bold text-left ms-4 my-0">For Purchase<span id="view-type"></span> | ₱<span id="view-price"></span></p>
                    <p class="font-header fs-5 fw-bold text-center my-2" id="view-name"></p>
                    <p class="font-body mx-4" style="text-align: justify;" id="view-description"></p>
                    <p class="font-body mx-4 text-left fw-bold">Price Description</p>
                    <p class="font-body mx-4" style="text-align: justify;" id="view-price-description"></p>
                    <p style="display: none;" class="font-body mx-4" id="view-date"></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/funeral/purchase.js') }}"></script>
<script>
    $(document).ready(function () {
        $("#search").on("keyup", function () {
            var search = $(this).val();

            $.ajax({
                url: "{{ route('funeral.purchase.index') }}",
                type: "GET",
                data: {
                    search: search,
                },
                success: function (data) {
                    var results = $("#results");
                    results.empty();

                    if (data.length > 0) {
                        $.each(data, function (index, item) {
                            results.append(
                                `<tr>
                                    <td class="text-center font-body">${item.name}</td>
                                    <td class="text-center font-body">${item.type.charAt(0).toUpperCase() + item.type.slice(1)}</td>
                                    <td class="text-center">
                                        ${
                                            item.image
                                                ? `<img src="{{ asset('storage/') }}/${item.image}" alt="Casket/Urn Image" class="img-thumbnail rounded shadow-sm" style="max-width: 100px;">`
                                                : '<p class="text-center font-body">N/A</p>'
                                        }
                                    </td>
                                    <td class="text-center font-body">₱${parseFloat(item.price).toFixed(2)}</td>
                                    <td class="text-center">
                                        <!-- View Button with Icon -->
                                        <a href="#" class="text-dark me-2" style="text-decoration: none" 
                                           data-bs-toggle="modal" 
                                           data-bs-target="#casketUrnModal"
                                           data-action="view"
                                           data-item-id="${item.id}"
                                           data-name="${item.name}" 
                                           data-type="${item.type}" 
                                           data-description="${item.description}" 
                                           data-price-description="${item.price_description}" 
                                           data-price="${item.price}" 
                                           data-image="${item.image}" 
                                           data-date="${item.created_at}">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>

                                        <!-- Edit Button with Icon -->
                                        <a href="#" class="text-warning me-2" style="text-decoration: none" 
                                           data-bs-toggle="modal" 
                                           data-bs-target="#casketUrnModal"
                                           data-action="edit"
                                           data-item-id="${item.id}"
                                           data-name="${item.name}" 
                                           data-type="${item.type}" 
                                           data-description="${item.description}" 
                                           data-price-description="${item.price_description}"  
                                           data-price="${item.price}" 
                                           data-image="${item.image}" 
                                           data-date="${item.created_at}">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <!-- Delete Button with Icon -->
                                        <form action="{{ route('funeral.purchase.destroy', '') }}/${item.id}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this casket/urn?');" class="btn btn-link text-danger p-0">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>`
                            );
                        });
                    } else {
                        results.append('<tr><td colspan="5" class="text-center font-body fw-bold"> No record found.</td></tr>');
                    }
                },
            });
        });
    });
</script>
@endpush