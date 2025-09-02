<!-- resources/views/admin/side-bar/announcements.blade.php -->
@extends('admin.admin-layout') @section('title', 'Announcements') @section('content')
<style>
    .table-responsive {
        overflow-x: auto;
        white-space: nowrap;
    }
</style>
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
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Announcements</h2>
    <!-- Button to trigger Create New Announcement Modal -->
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 160px;" data-bs-toggle="modal" data-bs-target="#announcementModal" data-action="add">
        <i class="bi bi-plus-lg me-1"></i> Add New
    </button>
</div>
<hr />
<div class="container-fluid">
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <form method="GET" action="{{route('admin.announcements.index')}}" class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                <div class="order-2 order-md-1 mt-2 mt-md-0">
                    <label class="font-header" style="font-size: 19px;">
                        Show
                        <select name="showType" class="form-select d-inline-block w-auto fw-bold" onchange="this.form.submit()">
                            <option value="">All Announcements</option>
                            <option value="Important Announcement" {{ isset($showType) && $showType == 'Important Announcement' ? 'selected' : '' }}>Important Announcement</option>
                            <option value="Normal Announcement" {{ isset($showType) && $showType == 'Normal Announcement' ? 'selected' : '' }}>Normal Announcement</option>
                        </select>
                    </label>
                </div>

                <div class="order-1 order-md-2 mb-2 mb-md-0">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control font-body" style="font-size: 18px;" placeholder="Search Announcement Title" />
                </div>
            </form>
        </div>
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Announcement Title</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Type</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Image</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Date</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody id="results">
                    @forelse($announcements as $announcement)
                    <tr>
                        <td class="text-center font-body">{{ $announcement->announce_title ?? 'N/A'}}</td>
                        <td class="text-center font-body">{{ $announcement->type ?? 'N/A'}}</td>
                        <td class="text-center">
                            @if($announcement->image)
                            <img src="{{ asset('images/announcements/' . $announcement->image) }}" alt="Announcement Image" class="img-thumbnail rounded shadow-sm" style="max-width: 100px;" />
                            @else
                            <p class="text-center font-body">Image Unavailable</p>
                            @endif
                        </td>
                        <td class="text-center font-body">
                            {{ date('M d, Y', strtotime($announcement->created_at)) ?? 'N/A'}}
                        </td>
                        <td class="text-center">
                            <!-- View Button -->
                            <a
                                href="#"
                                class="text-dark me-2"
                                style="text-decoration: none;"
                                data-bs-toggle="modal"
                                data-bs-target="#announcementModal"
                                data-action="view"
                                data-announcement-id="{{ $announcement->AnnounceId }}"
                                data-announcement-title="{{ e($announcement->announce_title) }}"
                                data-announcement-content="{{ e($announcement->content) }}"
                                data-announcement-type="{{ e($announcement->type) }}"
                                data-announcement-img="{{ $announcement->image }}"
                                data-created-at="{{ $announcement->created_at->format('m-d-Y') }}"
                                title="View Announcement"
                            >
                                <i class="bi bi-eye-fill"></i>
                            </a>

                            <!-- Edit Button -->
                            <a
                                href="#"
                                class="text-warning me-2"
                                style="text-decoration: none;"
                                data-bs-toggle="modal"
                                data-bs-target="#announcementModal"
                                data-action="edit"
                                data-announcement-id="{{ $announcement->AnnounceId }}"
                                data-announcement-title="{{ e($announcement->announce_title) }}"
                                data-announcement-content="{{ e($announcement->content) }}"
                                data-announcement-type="{{ e($announcement->type) }}"
                                data-announcement-img="{{ $announcement->image }}"
                                data-created-at="{{ $announcement->created_at->format('m-d-Y') }}"
                                title="Edit Announcement"
                            >
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <!-- Delete Button -->
                            <form action="{{ route('admin.announcements.destroy', $announcement->AnnounceId) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this announcement?');" class="btn btn-link text-danger p-0" title="Delete Announcement">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center font-body fw-bold">No announcements available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="font-header d-flex justify-content-between align-items-center mx-3 mb-3 mt-2">
            <div>
                Showing {{ $announcements->firstItem() ?? 0 }} to {{ $announcements->lastItem() ?? 0 }} of {{ $announcements->total() }} entries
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
                {{ $announcements->appends(request()->input())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>

<!-- Unified Announcement Modal for Create, View, and Edit -->
<div class="modal fade" id="announcementModal" tabindex="-1" aria-labelledby="announcementModalLabel" aria-hidden="true" data-base-url="{{ url('admin/announcements') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="announcementModalLabel">Create New Announcement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-0">
                <!-- Form for Create and Edit -->
                <form id="announcementForm" action="{{ route('admin.announcements.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf
                    <input type="hidden" id="announcement_id" name="announcement_id" value="" />

                    <div class="mb-3">
                        <label for="announce_title" class="form-label font-header" style="font-size: 18px;">Name</label>
                        <input type="text" name="announce_title" class="form-control font-body" id="announce_title" placeholder="Enter announcement name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the announcement name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label font-header" style="font-size: 18px;">Description</label>
                        <textarea name="content" class="form-control font-body" id="content" rows="4" placeholder="Enter announcement description" required></textarea>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the announcement description.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label font-header" style="font-size: 18px;">Type</label>
                        <select name="type" class="form-select font-body" id="type" required>
                            <option value="" disabled selected>Select Announcement Type</option>
                            <option value="Important Announcement">Important Announcement</option>
                            <option value="Normal Announcement">Normal Announcement</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select the announcement type.</p>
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
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Create Announcement</button>
                    </div>
                </form>

                <!-- View Announcement Content (Hidden by Default) -->
                <div id="viewContent" style="display: none; padding: 20px;">
                    <!-- Image at the top -->
                    <div id="view-announcement-image-container" class="d-flex justify-content-center mb-3">
                        <img id="view-announcement-image" class="img-fluid rounded shadow" alt="Announcement Image" />
                    </div>
                    <hr />
                    <!-- Textual Content -->
                    <p class="font-body fw-bold text-left ms-2 my-0"><span id="view-announcement-type"></span> | <span id="view-announcement-date"></span></p>
                    <p class="font-header fs-5 fw-bold text-center my-2" id="view-announcement-title"></p>
                    <p class="font-body mx-4" style="text-align: justify;" id="view-announcement-content"></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection @push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/admin/announcements.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#search').on('keyup', function() {
            var search = $(this).val();

            $.ajax({
                url: "{{ route('admin.announcements.index') }}",
                type: "GET",
                data: {
                    search: search
                },
                success: function(data) {
                    var results = $('#results');
                    results.empty(); // Clear the current search results

                    if(data.length > 0) {
                        // If matching records are found, loop through them and display in the table
                        $.each(data, function(index, announce) {
                            results.append(
                                '<tr>' +
                                    '<td class="text-center font-body">' + announce.announce_title + '</td>' +
                                    '<td class="text-center font-body">' + announce.type + '</td>' +
                                    '<td class="text-center">' +
                                        '<img src="{{ asset("images/announcements/") }}/' + announce.image + '" alt="Announcement Image" class="img-thumbnail rounded shadow-sm" style="max-width: 100px;">' +
                                    '</td>' +
                                    '<td class="text-center font-body">' + new Date(announce.created_at).toLocaleDateString() + '</td>' +
                                    '<td class="text-center">' +
                                        // View Button
                                        '<a href="#" class="text-dark me-2" style="text-decoration: none" ' +
                                           'data-bs-toggle="modal" ' +
                                           'data-bs-target="#announcementModal" ' +
                                           'data-action="view" ' +
                                           'data-announcement-id="' + announce.AnnounceId + '" ' +
                                           'data-announcement-title="' + announce.announce_title + '" ' +
                                           'data-announcement-content="' + announce.content + '" ' +
                                           'data-announcement-type="' + announce.type + '" ' +
                                           'data-announcement-img="' + announce.image + '" ' +
                                           'data-created-at="' + new Date(announce.created_at).toLocaleDateString() + '" ' +
                                           'title="View Announcement">' +
                                            '<i class="bi bi-eye-fill"></i>' +
                                        '</a>' +

                                        // Edit Button
                                        '<a href="#" class="text-warning me-2" style="text-decoration: none" ' +
                                           'data-bs-toggle="modal" ' +
                                           'data-bs-target="#announcementModal" ' +
                                           'data-action="edit" ' +
                                           'data-announcement-id="' + announce.AnnounceId + '" ' +
                                           'data-announcement-title="' + announce.announce_title + '" ' +
                                           'data-announcement-content="' + announce.content + '" ' +
                                           'data-announcement-type="' + announce.type + '" ' +
                                           'data-announcement-img="' + announce.image + '" ' +
                                           'data-created-at="' + new Date(announce.created_at).toLocaleDateString() + '" ' +
                                           'title="Edit Announcement">' +
                                            '<i class="bi bi-pencil-square"></i>' +
                                        '</a>' +

                                        // Delete Button
                                        '<form action="{{ route('admin.announcements.destroy', "") }}/' + announce.AnnounceId + '" method="POST" class="d-inline">' +
                                            '@csrf' +
                                            '@method("DELETE")' +
                                            '<button type="submit" onclick="return confirm(\'Are you sure you want to delete this announcement?\');" class="btn btn-link text-danger p-0" title="Delete Announcement">' +
                                                '<i class="bi bi-trash-fill"></i>' +
                                            '</button>' +
                                        '</form>' +
                                    '</td>' +
                                '</tr>'
                            );
                        });
                    } else {
                        results.append('<tr><td colspan="5" class="text-center fw-bold font-body">No record found.</td></tr>');
                    }
                }
            });
        });
    });
</script>
@endpush
