<!-- resources/views/flowershop/side-bar/flowers.blade.php -->
@extends('flowers.flower-layout') @section('title', 'Flowers') @section('content')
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
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Flowers</h2>
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 160px;" data-bs-toggle="modal" data-bs-target="#flowerModal" data-action="add"><i class="bi bi-plus-lg me-1"></i> Add New</button>
</div>
<hr />
<div class="container-fluid">
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <form method="GET" action="{{route('flowershop.flowers.index')}}" class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                <div class="order-2 order-md-1 mt-2 mt-md-0">
                    <label class="font-header" style="font-size:19px">
                        Show
                        <select name="showType" class="form-select d-inline-block w-auto fw-bold" onchange="this.form.submit()">
                            <option value="">All</option>
                            <option value="Available" {{ isset($showType) && $showType == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Not Available" {{ isset($showType) && $showType == 'Not Available' ? 'selected' : '' }}>Not Available</option>
                        </select>
                    </label>                    
                </div>
                <div class="order-1 order-md-2 mb-2 mb-md-0">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control font-body" style="font-size: 18px;" placeholder="Search Flower Name">
                </div>
            </form>            
        </div>
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Flower ID #</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Name</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Image</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Price</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Status</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Action</th>
                    </tr>                    
                </thead>
                <tbody id="results">
                    @forelse($flowers as $item)
                        <tr>
                            <td class="text-center font-body">{{ $item->id ?? '--'}}</td>
                            <td class="text-center font-body">{{ $item->name ?? 'N/A'}}</td>
                            <td class="text-center">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="Flower Image" class="img-thumbnail rounded shadow-sm" style="max-width: 100px;">
                                @else
                                    <p class="text-center font-body">Image Unavailable</p>
                                @endif
                            </td>
                            <td class="text-center font-body">₱{{ number_format($item->price, 2) ?? 'N/A' }}</td>
                            <td class="text-center font-body">{{ $item->status ?? 'N/A'}}</td>
                            <td class="text-center">
                                <!-- View Button with Icon -->
                                <a href="#" class="text-dark me-2" style="text-decoration: none" 
                                   data-bs-toggle="modal" 
                                   data-bs-target="#flowerModal"
                                   data-action="view"
                                   data-item-id="{{ $item->id }}"
                                   data-name="{{ e($item->name) }}" 
                                   data-description="{{ e($item->description) }}" 
                                   data-price="{{ $item->price }}" 
                                   data-image="{{ $item->image }}" 
                                   data-status="{{ $item->status }}"
                                   data-date="{{ $item->created_at->format('Y-m-d') }}"
                                   title="View Flower">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
    
                                <!-- Edit Button with Icon -->
                                <a href="#" class="text-warning me-2" style="text-decoration: none" 
                                   data-bs-toggle="modal" 
                                   data-bs-target="#flowerModal"
                                   data-action="edit"
                                   data-item-id="{{ $item->id }}"
                                   data-name="{{ e($item->name) }}" 
                                   data-description="{{ e($item->description) }}" 
                                   data-price="{{ $item->price }}" 
                                   data-image="{{ $item->image }}" 
                                   data-status="{{ $item->status }}"
                                   data-date="{{ $item->created_at->format('Y-m-d') }}"
                                   title="Edit Flower">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
    
                                <!-- Delete Button with Icon -->
                                <form action="{{ route('flowershop.flowers.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this flower?');" class="btn btn-link text-danger p-0" title="Delete Flower">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center font-body fw-bold">No flowers available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>            
        </div>
        <div class="font-header d-flex justify-content-between align-items-center mx-3 mb-3 mt-2">
            <div>
                Showing {{ $flowers->firstItem() ?? 0 }} to {{ $flowers->lastItem() ?? 0 }} of {{ $flowers->total() }} entries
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
                {{ $flowers->appends(request()->input())->links('pagination::bootstrap-4') }}
            </div>
        </div>    
    </div>    
</div>
<div class="modal fade" id="flowerModal" tabindex="-1" aria-labelledby="flowerModalLabel" aria-hidden="true" data-base-url="{{ url('flowershop/flowers') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="flowerModalLabel">Add New Flower</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
                <form id="flowerForm" action="{{ route('flowershop.flowers.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf
                    <!-- Hidden input for item ID (used in Edit) -->
                    <input type="hidden" id="item_id" name="item_id" value="" />

                    <!-- Form Fields -->
                    <div class="mb-3">
                        <label for="name" class="form-label font-header" style="font-size: 18px;">Name </label>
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
                        <label for="description" class="form-label font-header" style="font-size: 18px;">Description </label>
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

                    <!-- Status Field (Only Visible in Edit Mode) -->
                    <div class="mb-3" id="status-field" style="display: none;">
                        <label for="status" class="form-label font-header" style="font-size: 18px;">Status</label>
                        <select name="status" id="status" class="form-select font-body">
                            <option value="Available">Available</option>
                            <option value="Not Available">Not Available</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Add Flower</button>
                    </div>
                </form>
                <!-- View Flower Content -->
                <div id="viewContent" style="display: none; padding: 20px;">
                    <!-- Image at the top -->
                    <div id="view-image-container" class="d-flex justify-content-center mb-3">
                        <img id="view-image" class="img-fluid rounded shadow" alt="Flower Image" />
                    </div>
                    <hr />
                    <!-- Textual Content -->
                    <p class="font-body fw-bold text-left ms-4 my-0">Price | ₱<span id="view-price"></span></p>
                    <p class="font-header fs-5 fw-bold text-center my-2" id="view-name"></p>
                    <p class="font-body mx-4" style="text-align: justify;" id="view-description"></p>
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
<script src="{{ asset('js/flowers/flower.js') }}"></script>
<script>
    $(document).ready(function () {
        $("#search").on("keyup", function () {
            var search = $(this).val();

            $.ajax({
                url: "{{ route('flowershop.flowers.index') }}",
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
                                    <td class="text-center font-body">${item.id}</td>
                                    <td class="text-center font-body">${item.name}</td>
                                    <td class="text-center">
                                        ${item.image ? `<img src="{{ asset('storage/') }}/${item.image}" alt="Flower Image" class="img-thumbnail rounded shadow-sm" style="max-width: 100px;">` : '<p class="text-center font-body">N/A</p>'}
                                    </td>
                                    <td class="text-center font-body">${parseFloat(item.price).toFixed(2)}</td>
                                    <td class="text-center font-body">${item.status}</td>
                                    <td class="text-center">
                                        <!-- View Button with Icon -->
                                        <a href="#" class="text-dark me-2" style="text-decoration: none" 
                                           data-bs-toggle="modal" 
                                           data-bs-target="#flowerModal"
                                           data-action="view"
                                           data-item-id="${item.id}"
                                           data-name="${item.name}" 
                                           data-description="${item.description}" 
                                           data-price="${item.price}" 
                                           data-image="${item.image}" 
                                           data-status="${item.status}"
                                           data-date="${item.created_at}">
                                            <i class="bi bi-eye-fill"></i>
                                        </a>

                                        <!-- Edit Button with Icon -->
                                        <a href="#" class="text-warning me-2" style="text-decoration: none" 
                                           data-bs-toggle="modal" 
                                           data-bs-target="#flowerModal"
                                           data-action="edit"
                                           data-item-id="${item.id}"
                                           data-name="${item.name}" 
                                           data-description="${item.description}" 
                                           data-price="${item.price}" 
                                           data-image="${item.image}" 
                                           data-status="${item.status}"
                                           data-date="${item.created_at}">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <!-- Delete Button with Icon -->
                                        <form action="{{ route('flowershop.flowers.destroy', '') }}/${item.id}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this flower?');" class="btn btn-link text-danger p-0">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>`
                            );
                        });
                    } else {
                        results.append('<tr><td colspan="6" class="text-center font-body fw-bold" >No record found.</td></tr>');
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", error);
                    alert("An error occurred while fetching data.");
                },
            });
        });
    });
</script>
@endpush