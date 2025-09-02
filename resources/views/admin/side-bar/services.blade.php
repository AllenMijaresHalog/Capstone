<!-- resources/views/admin/side-bar/rcc-details.blade.php -->
@extends('admin.admin-layout') @section('title', 'RCC Services') @section('content')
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
    <h2 class="fw-bold font-header p-0 m-0 fs-3">RCC Services</h2>
    <!-- Button to trigger Create New Announcement Modal -->
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 200px;" data-bs-toggle="modal" data-bs-target="#serviceModal" data-action="add">
        <i class="bi bi-plus-lg me-1"></i> Add New
    </button>
</div>
<hr />
<div>
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <form method="GET" action="{{route('admin.services.index')}}" class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                <div class="order-2 order-md-1 mt-2 mt-md-0">
                    <label class="font-header" style="font-size: 19px;">
                        Show
                        <select name="per_page" class="form-select d-inline-block w-auto fw-bold" onchange="this.form.submit()">
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                            <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                            <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                        </select> entries
                    </label>
                </div>
                <div class="order-1 order-md-2 mb-2 mb-md-0">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control font-body" style="font-size: 18px;" placeholder="Search Service Name" />
                </div>
            </form>
        </div>
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Service Name</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Description</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Price</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Image</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody id="results">
                    @forelse($services as $service)
                    <tr>
                        <td class="text-center font-body">{{ $service->service_name ?? 'N/A' }}</td>
                        <td class="text-center font-body">{{ Str::limit($service->description, 40) ?? 'N/A' }}</td>
                        <td class="text-center font-body">{{ Str::limit($service->price_description, 20) ?? 'N/A' }}</td>
                        <td class="text-center">
                            @if($service->image)
                            <img src="{{ asset('images/services/' . $service->image) }}" alt="RCC Service Image" class="img-thumbnail rounded shadow-sm" style="max-width: 100px;" />
                            @else
                            <p class="text-center font-body">Image Unavailable</p>
                            @endif
                        </td>
                        <td class="text-center">
                            <!-- View Button with Icon -->
                            <a
                                href="#"
                                class="text-dark me-2"
                                style="text-decoration: none;"
                                data-bs-toggle="modal"
                                data-bs-target="#serviceModal"
                                data-action="view"
                                data-service-id="{{ $service->id }}"
                                data-service-name="{{ e($service->service_name) }}"
                                data-description="{{ e($service->description) }}"
                                data-price-description="{{ e($service->price_description) }}"
                                data-image="{{ $service->image }}"
                                title="View Service"
                            >
                                <i class="bi bi-eye-fill"></i>
                            </a>

                            <!-- Edit Button with Icon -->
                            <a
                                href="#"
                                class="text-warning me-2"
                                style="text-decoration: none;"
                                data-bs-toggle="modal"
                                data-bs-target="#serviceModal"
                                data-action="edit"
                                data-service-id="{{ $service->id }}"
                                data-service-name="{{ e($service->service_name) }}"
                                data-description="{{ e($service->description) }}"
                                data-price-description="{{ e($service->price_description) }}"
                                data-image="{{ $service->image }}"
                                title="Edit Service"
                            >
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <!-- Delete Button with Icon -->
                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this service?');" class="btn btn-link text-danger p-0" title="Delete Service">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center fw-bold font-body">No services available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="font-header d-flex justify-content-between align-items-center mx-3 mb-3 mt-2">
            <div>
                Showing {{ $services->firstItem() ?? 0 }} to {{ $services->lastItem() ?? 0 }} of {{ $services->total() }} entries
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
                {{ $services->appends(request()->input())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
<!-- Unified Service Modal for Add, View, and Edit -->
<div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true" data-base-url="{{ url('admin/services') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="serviceModalLabel">Add New Service</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-0">
                <!-- Form for Add/Edit -->
                <form id="serviceForm" action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="needs- p-4">
                    @csrf
                    <input type="hidden" id="service_id" name="service_id" value="" />

                    <!-- Form Fields -->
                    <div class="mb-3">
                        <label for="service_name" class="form-label font-header" style="font-size: 18px;">Service Name</label>
                        <input type="text" name="service_name" class="form-control font-body" id="service_name" placeholder="Enter service name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the service name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label font-header" style="font-size: 18px;">Description</label>
                        <textarea name="description" class="form-control font-body" id="description" rows="4" placeholder="Enter service description" required></textarea>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the service description.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="price_description" class="form-label font-header" style="font-size: 18px;">Price Description</label>
                        <textarea name="price_description" class="form-control font-body" id="price_description" rows="4" placeholder="Enter price description" required></textarea>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the price description.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label font-header" style="font-size: 18px;">Service Image</label>
                        <input type="file" name="image" class="form-control font-body" id="image" accept="image/*" />
                        <div class="mt-2" id="current-image" style="display: none;">
                            <p class="font-header" style="font-size: 18px;">Current Image:</p>
                            <img src="" alt="Current Image" class="img-thumbnail rounded shadow-sm" style="max-width: 150px;" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Add Service</button>
                    </div>
                </form>
                <!-- View Service Content (Hidden by Default) -->
                <div id="viewContent" style="display: none; padding: 20px;">
                    <!-- Image Section -->
                    <div id="view-services-image-container" class="d-flex justify-content-center mb-3">
                        <img alt="Service Image" id="view-service-image" class="img-fluid rounded shadow" />
                    </div>
                    <hr />
                    <p class="font-header fs-5 fw-bold text-center my-2" id="view-service-name"></p>
                    <p class="font-body mx-4" style="text-align: justify;" id="view-description"></p>
                    <p class="font-body mx-4 text-left fw-bold">Price Description</p>
                    <p class="font-body mx-4" style="text-align: justify;" id="view-price-description"></p>
                    <p style="display: none;" class="font-body mx-4" id="view-date"></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection @push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/admin/services.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#search').on('keyup', function() {
            var search = $(this).val();

            $.ajax({
                url: "{{ route('admin.services.index') }}",
                type: "GET",
                data: {
                    search: search
                },
                success: function(data) {
                    var results = $('#results');
                    results.empty();

                    if(data.length > 0) {
                        $.each(data, function(index, services) {
                            var truncatedDescription = services.description.length > 40 ? services.description.substring(0, 40) + '...' : services.description;
                            var truncatedPriceDescription = services.price_description.length > 20 ? services.price_description.substring(0, 20) + '...' : services.price_description;

                            results.append(
                                '<tr>' +
                                    '<td class="text-center font-body">' + services.service_name + '</td>' +
                                    '<td class="text-center font-body">' + truncatedDescription + '</td>' +
                                    '<td class="text-center font-body">' + truncatedPriceDescription + '</td>' +
                                    '<td class="text-center">' +
                                        '<img src="{{ asset("images/services/") }}/' + services.image + '" alt="RCC Service Image" class="img-thumbnail rounded shadow-sm" style="max-width: 100px;">' +
                                    '</td>' +
                                    '<td class="text-center">' +
                                        // View Button
                                        '<a href="#" class="text-dark me-2" style="text-decoration: none" ' +
                                           'data-bs-toggle="modal" ' +
                                           'data-bs-target="#serviceModal" ' +
                                           'data-action="view" ' +
                                           'data-service-id="' + services.id + '" ' +
                                           'data-service-name="' + services.service_name + '" ' +
                                           'data-description="' + services.description + '" ' +
                                           'data-price-description="' + services.price_description + '" ' +
                                           'data-image="' + services.image + '" ' +
                                           'title="View Service">' +
                                            '<i class="bi bi-eye-fill"></i>' +
                                        '</a>' +

                                        // Edit Button
                                        '<a href="#" class="text-warning me-2" style="text-decoration: none" ' +
                                           'data-bs-toggle="modal" ' +
                                           'data-bs-target="#serviceModal" ' +
                                           'data-action="edit" ' +
                                           'data-service-id="' + services.id + '" ' +
                                           'data-service-name="' + services.service_name + '" ' +
                                           'data-description="' + services.description + '" ' +
                                           'data-price-description="' + services.price_description + '" ' +
                                           'data-image="' + services.image + '" ' +
                                           'title="Edit Service">' +
                                            '<i class="bi bi-pencil-square"></i>' +
                                        '</a>' +

                                        // Delete Button
                                        '<form action="{{ route('admin.services.destroy', '') }}/' + services.id + '" method="POST" class="d-inline">' +
                                            '@csrf' +
                                            '@method("DELETE")' +
                                            '<button type="submit" onclick="return confirm(\'Are you sure you want to delete this service?\');" class="btn btn-link text-danger p-0" title="Delete Burial Space">' +
                                                '<i class="bi bi-trash-fill"></i>' +
                                            '</button>' +
                                        '</form>' +
                                    '</td>' +
                                '</tr>'
                            );
                        });
                    } else {
                        results.append('<tr><td colspan="5" class="text-center font-body fw-bold">No records found.</td></tr>');
                    }
                }
            });
        });
    });
</script>
@endpush