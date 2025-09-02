<!-- resources/views/admin/side-bar/burial-spaces.blade.php -->
@extends('admin.admin-layout') @section('title', 'Burial Spaces') @section('content')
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
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Burial Spaces</h2>
    <!-- Button to trigger Create New Announcement Modal -->
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 160px;" data-bs-toggle="modal" data-bs-target="#burialSpaceModal" data-action="add">
        <i class="bi bi-plus-lg me-1"></i> Add New
    </button>
</div>
<hr />
<div class="container-fluid">
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <form method="GET" action="{{route('admin.burial-spaces.index')}}" class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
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
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control font-body" style="font-size: 18px;" placeholder="Search Burial Space Name" />
                </div>
            </form>
        </div>
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Burial Space</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Type</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Description</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Image</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody id="results">
                    @forelse($burialSpaces as $burialSpace)
                    <tr>
                        <td class="text-center font-body">{{ $burialSpace->name ?? 'N/A' }}</td>
                        <td class="text-center font-body">{{ $burialSpace->type ?? 'N/A' }}</td>
                        <td class="text-center font-body">{{ Str::limit($burialSpace->description, 40) ?? 'N/A' }}</td>
                        <td class="text-center">
                            @if($burialSpace->image)
                            <img src="{{ asset('images/burial-spaces/' . $burialSpace->image) }}" alt="Burial Space Image" class="img-thumbnail rounded shadow-sm" style="max-width: 100px;" />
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
                                data-bs-target="#burialSpaceModal"
                                data-action="view"
                                data-burial-space-name="{{ e($burialSpace->name) }}"
                                data-type="{{ e($burialSpace->type) }}"
                                data-description="{{ e($burialSpace->description) }}"
                                data-image="{{ $burialSpace->image }}"
                                title="View Burial Space"
                            >
                                <i class="bi bi-eye-fill"></i>
                            </a>

                            <!-- Edit Button with Icon -->
                            <a
                                href="#"
                                class="text-warning me-2"
                                style="text-decoration: none;"
                                data-bs-toggle="modal"
                                data-bs-target="#burialSpaceModal"
                                data-action="edit"
                                data-id="{{ $burialSpace->id }}"
                                data-name="{{ e($burialSpace->name) }}"
                                data-type="{{ e($burialSpace->type) }}"
                                data-description="{{ e($burialSpace->description) }}"
                                data-image="{{ $burialSpace->image }}"
                                title="Edit Burial Space"
                            >
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <!-- Delete Button with Icon -->
                            <form action="{{ route('admin.burial-spaces.destroy', $burialSpace->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this burial space?');" class="btn btn-link text-danger p-0" title="Delete Burial Space">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center font-body fw-bold">No burial spaces available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="font-header d-flex justify-content-between align-items-center mx-3 mb-3 mt-2">
            <div>
                Showing {{ $burialSpaces->firstItem() ?? 0 }} to {{ $burialSpaces->lastItem() ?? 0 }} of {{ $burialSpaces->total() }} entries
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
                {{ $burialSpaces->appends(request()->input())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
<!-- Burial Space Modal -->
<div class="modal fade" id="burialSpaceModal" tabindex="-1" aria-labelledby="burialSpaceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="burialSpaceModalLabel">Add New Burial Space</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body p-0">
                <!-- Form for Add/Edit -->
                <form id="burialSpaceForm" action="{{ route('admin.burial-spaces.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf
                    <input type="hidden" id="burial_space_id" name="burial_space_id" value="" />
                    <div class="mb-3">
                        <label for="name" class="form-label font-header" style="font-size: 18px;">Name</label>
                        <input type="text" name="name" class="form-control font-body" id="name" placeholder="Enter burial space name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the burial space name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label font-header" style="font-size: 18px;">Type</label>
                        <select name="type" class="form-select font-body" id="type" required>
                            <option value="" disabled selected>Select Burial Space Type</option>
                            <option value="Columbarium">Columbarium Spaces</option>
                            <option value="Renovated">Renovated Spaces</option>
                            <option value="Rental">Five-Year Rental Spaces</option>
                            <option value="Other">Other Burial Spaces</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select the burial space type.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label font-header" style="font-size: 18px;">Description</label>
                        <textarea name="description" class="form-control font-body" id="description" rows="4" placeholder="Enter burial space description" required></textarea>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the burial space description.</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label font-header" style="font-size: 18px;">Image</label>
                        <input type="file" name="image" class="form-control font-body" id="image" accept="image/*" />
                        <div class="mt-2" id="current-image" style="display: none;">
                            <p class="font-header" style="font-size: 18px;">Current Image:</p>
                            <img src="" alt="Current Image" class="img-thumbnail rounded shadow-sm" style="max-width: 150px;" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- Submit Button (Visible when adding or editing) -->
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Add Burial Space</button>
                    </div>
                </form>
                <!-- View Section (Hidden by Default) -->
                <div id="viewContent" style="display: none; padding: 20px;">
                    <!-- Image at the top -->
                    <div id="view-burial-space-image-container" class="d-flex justify-content-center mb-3">
                        <img id="view-burial-space-image" class="img-fluid rounded shadow" alt="Burial Space Image" />
                    </div>
                    <hr />
                    <!-- Textual Content -->
                    <p class="font-body fw-bold text-left ms-2 my-0"><span id="view-burial-space-type"></span> Space</p>
                    <p class="font-header fs-5 fw-bold text-center my-2" id="view-burial-space-name"></p>
                    <p class="font-body mx-4" style="text-align: justify;" id="view-burial-space-description"></p>
                    <p style="display: none;" class="font-body mx-4" id="view-burial-space-date"></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection @push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/admin/burial-spaces.js') }}"></script>
<script>
    $(document).ready(function() {
        // Real-time search handler
        $('#search').on('keyup', function() {
            var search = $(this).val();

            $.ajax({
                url: "{{ route('admin.burial-spaces.index') }}",
                type: "GET",
                data: {
                    search: search
                },
                success: function(data) {
                    var results = $('#results');
                    results.empty();

                    if(data.length > 0) {
                        $.each(data, function(index, burial) {
                            var truncatedDescription = burial.description.length > 40 ? burial.description.substring(0, 40) + '...' : burial.description;

                            results.append(
                                '<tr>' +
                                    '<td class="text-center font-body">' + burial.name + '</td>' +
                                    '<td class="text-center font-body">' + burial.type + '</td>' +
                                    '<td class="text-center font-body">' + truncatedDescription + '</td>' +
                                    '<td class="text-center">' +
                                        '<img src="{{ asset("images/burial-spaces/") }}/' + burial.image + '" alt="Burial Space Image" class="img-thumbnail rounded shadow-sm" style="max-width: 100px;">' +
                                    '</td>' +
                                    '<td class="text-center">' +
                                        // View Button
                                        '<a href="#" class="text-dark me-2" style="text-decoration: none" ' +
                                           'data-bs-toggle="modal" ' +
                                           'data-bs-target="#burialSpaceModal" ' +
                                           'data-action="view" ' +
                                           'data-burial-space-name="' + burial.name + '" ' +
                                           'data-type="' + burial.type + '" ' +
                                           'data-description="' + burial.description + '" ' +
                                           'data-image="' + burial.image + '" ' +
                                           'title="View Burial Space">' +
                                            '<i class="bi bi-eye-fill"></i>' +
                                        '</a>' +

                                        // Edit Button
                                        '<a href="#" class="text-warning me-2" style="text-decoration: none" ' +
                                           'data-bs-toggle="modal" ' +
                                           'data-bs-target="#burialSpaceModal" ' +
                                           'data-action="edit" ' +
                                           'data-id="' + burial.id + '" ' +
                                           'data-name="' + burial.name + '" ' +
                                           'data-type="' + burial.type + '" ' +
                                           'data-description="' + burial.description + '" ' +
                                           'data-image="' + burial.image + '" ' +
                                           'title="Edit Burial Space">' +
                                            '<i class="bi bi-pencil-square"></i>' +
                                        '</a>' +

                                        // Delete Button
                                        '<form action="{{ route('admin.burial-spaces.destroy', '') }}/' + burial.id + '" method="POST" class="d-inline">' +
                                            '@csrf' +
                                            '@method("DELETE")' +
                                            '<button type="submit" onclick="return confirm(\'Are you sure you want to delete this burial space?\');" class="btn btn-link text-danger p-0" title="Delete Burial Space">' +
                                                '<i class="bi bi-trash-fill"></i>' +
                                            '</button>' +
                                        '</form>' +
                                    '</td>' +
                                '</tr>'
                            );
                        });
                    } else {
                        results.append('<tr><td colspan="5" class="text-center font-body fw-bold">No record found.</td></tr>');
                    }
                }
            });
        });
    });
</script>
@endpush
