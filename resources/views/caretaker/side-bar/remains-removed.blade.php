<!-- resources/views/caretaker/side-bar/remains-removed.blade.php -->
@extends('caretaker.caretakers-layout') @section('title', 'Remains Removed') @section('content')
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
@endif @if (session('duplicate_record'))
<div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0" style="text-align: justify;">{{ session('duplicate_record') }}</p>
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
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Remains Removed List</h2>
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 160px;" data-bs-toggle="modal" data-bs-target="#remainsRemovedModal" data-action="add">
        <i class="bi bi-plus-lg me-1"></i> Add New
    </button>
</div>
<hr />
<div class="container-fluid">
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <form method="GET" action="{{route('caretaker.remains-removed.index')}}" class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                <div class="order-2 order-md-1 mt-2 mt-md-0">
                    <label class="font-header" style="font-size:19px">
                        Show
                        <select name="month" class="form-select d-inline-block w-auto fw-bold" onchange="this.form.submit()">
                            <option value="{{ date('m') }}">This Month</option>
                            <option value="01" {{ request('month') == '01' ? 'selected' : '' }}>January</option>
                            <option value="02" {{ request('month') == '02' ? 'selected' : '' }}>February</option>
                            <option value="03" {{ request('month') == '03' ? 'selected' : '' }}>March</option>
                            <option value="04" {{ request('month') == '04' ? 'selected' : '' }}>April</option>
                            <option value="05" {{ request('month') == '05' ? 'selected' : '' }}>May</option>
                            <option value="06" {{ request('month') == '06' ? 'selected' : '' }}>June</option>
                            <option value="07" {{ request('month') == '07' ? 'selected' : '' }}>July</option>
                            <option value="08" {{ request('month') == '08' ? 'selected' : '' }}>August</option>
                            <option value="09" {{ request('month') == '09' ? 'selected' : '' }}>September</option>
                            <option value="10" {{ request('month') == '10' ? 'selected' : '' }}>October</option>
                            <option value="11" {{ request('month') == '11' ? 'selected' : '' }}>November</option>
                            <option value="12" {{ request('month') == '12' ? 'selected' : '' }}>December</option>
                        </select>
                        {{date('Y')}} Removed Remains
                    </label>                    
                </div>
                <div class="order-1 order-md-2 mb-2 mb-md-0">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control font-body" style="font-size: 18px;" placeholder="Search Deceased Name">
                </div>
            </form>            
        </div>
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Deceased Name</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Birth Date</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Death Date</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Date Removed</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody id="remains-results">
                    @forelse($remainsRemoved as $remains)
                        <tr>
                            <td class="text-center font-body">{{ $remains->first_dname ?? ' ' }} {{ $remains->middle_dname ?? ' ' }} {{ $remains->last_dname ?? ' ' }}</td>
                            <td class="text-center font-body">{{ date('M d, Y', strtotime($remains->birth_date)) ?? 'N/A' }}</td>
                            <td class="text-center font-body">{{ date('M d, Y', strtotime($remains->deceased_date)) ?? 'N/A' }}</td>
                            <td class="text-center font-body">{{ date('M d, Y', strtotime($remains->date_removed)) ?? 'N/A' }}</td>
                            <td class="text-center">
                                <!-- Edit Button with Icon -->
                                <a href="#" class="text-warning me-2" style="text-decoration: none" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#remainsRemovedModal" 
                                    data-action="edit" 
                                    data-id="{{ $remains->id }}"
                                    data-deceased-fname="{{ e($remains->first_dname) }}"
                                    data-deceased-mname="{{ e($remains->middle_dname) }}"
                                    data-deceased-lname="{{ e($remains->last_dname) }}"
                                    data-birth-date="{{ $remains->birth_date->format('Y-m-d') }}"
                                    data-deceased-date="{{ $remains->deceased_date->format('Y-m-d') }}"
                                    data-date-removed="{{ $remains->date_removed->format('Y-m-d') }}"
                                    title="Edit Remains Removed">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
    
                                <!-- Delete Button with Icon -->
                                <form action="{{ route('caretaker.remains-removed.destroy', $remains->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure you want to delete this record?');" class="btn btn-link text-danger p-0" title="Delete Remains Removed">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center font-body fw-bold">No remains removed records available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>            
        </div>
        <div class="font-header d-flex justify-content-between align-items-center mx-3 mb-3 mt-2">
            <div>
                Showing {{ $remainsRemoved->firstItem() ?? 0 }} to {{ $remainsRemoved->lastItem() ?? 0 }} of {{ $remainsRemoved->total() }} entries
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
                {{ $remainsRemoved->appends(request()->input())->links('pagination::bootstrap-4') }}
            </div>
        </div>  
    </div>    
</div>
 <!-- Remains Removed Modal -->
 <div class="modal fade" id="remainsRemovedModal" tabindex="-1" aria-labelledby="remainsRemovedModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="remainsRemovedModalLabel">Add New Remains Removed</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form id="remainsRemovedForm" action="{{ route('caretaker.remains-removed.store') }}" method="POST" class="needs-validation p-4">
                    @csrf @method('POST')
                    <input type="hidden" id="id" name="id" value="" />

                    <!-- Form Fields -->
                    <div class="mb-3">
                        <label for="first_dname" class="form-label font-header" style="font-size: 18px;">Deceased First Name</label>
                        <input type="text" name="first_dname" class="form-control font-body" id="first_dname" placeholder="Enter Deceased First Name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the deceased first name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="middle_dname" class="form-label font-header" style="font-size: 18px;">Deceased Middle Name</label>
                        <input type="text" name="middle_dname" class="form-control font-body" id="middle_dname" placeholder="Enter Deceased Middle Name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the deceased middle name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="last_dname" class="form-label font-header" style="font-size: 18px;">Deceased Last Name</label>
                        <input type="text" name="last_dname" class="form-control font-body" id="last_dname" placeholder="Enter Deceased Last Name" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the deceased last name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="birth_date" class="form-label font-header" style="font-size: 18px;">Deceased Birth Date</label>
                        <input type="date" name="birth_date" class="form-control font-body" id="birth_date" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select the birth date.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deceased_date" class="form-label font-header" style="font-size: 18px;">Deceased Death Date</label>
                        <input type="date" name="deceased_date" class="form-control font-body" id="deceased_date" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select the deceased date.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="date_removed" class="form-label font-header" style="font-size: 18px;">Date Removed</label>
                        <input type="date" name="date_removed" class="form-control font-body" id="date_removed" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select the date removed.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- Submit Button (Visible when adding or editing) -->
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Add Remains</button>
                    </div>
                </form>
                <!-- View Section (Hidden by Default) -->
                <div id="viewContent" style="display: none;">
                    <div class="modal-body">
                        <!-- Textual Content -->
                        <div class="mb-3">
                            <p><strong>Deceased Name:</strong> <span id="view-deceased-fname"></span> <span id="view-deceased-mname"></span> <span id="view-deceased-lname"></span></p>
                            <p><strong>Birth Date:</strong> <span id="view-birth-date"></span></p>
                            <p><strong>Deceased Date:</strong> <span id="view-deceased-date"></span></p>
                            <p><strong>Date Removed:</strong> <span id="view-date-removed"></span></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- Modal Footer Button -->
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#search').on('keyup', function() {
            var search = $(this).val();

            $.ajax({
                url: "{{ route('remains-removal') }}",
                type: "GET",
                data: {
                    search: search
                },
                success: function(data) {
                    var remainsResults = $('#remains-results');
                    remainsResults.empty();

                    if (data.length > 0) {
                        $.each(data, function(index, remains) {
                            remainsResults.append(
                                '<tr>' +
                                    '<td class="text-center font-body">' + remains.first_dname + ' ' + remains.middle_dname + ' ' + remains.last_dname + '</td>' +
                                    '<td class="text-center font-body">' + new Date(remains.birth_date).toLocaleDateString() + '</td>' +
                                    '<td class="text-center font-body">' + new Date(remains.deceased_date).toLocaleDateString() + '</td>' +
                                    '<td class="text-center font-body">' + new Date(remains.date_removed).toLocaleDateString() + '</td>' +
                                    '<td class="text-center">' +
                                        // Edit Button
                                        '<a href="#" class="text-warning me-2" style="text-decoration: none" ' +
                                           'data-bs-toggle="modal" ' +
                                           'data-bs-target="#remainsRemovedModal" ' +
                                           'data-action="edit" ' +
                                           'data-id="' + remains.id + '" ' +
                                           'data-deceased-fname="' + remains.first_dname + '" ' +
                                           'data-deceased-mname="' + remains.middle_dname + '" ' +
                                           'data-deceased-lname="' + remains.last_dname + '" ' +
                                           'data-birth-date="' + remains.birth_date + '" ' +
                                           'data-deceased-date="' + remains.deceased_date + '" ' +
                                           'data-date-removed="' + remains.date_removed + '" ' +
                                           'title="Edit Remains Removed">' +
                                            '<i class="bi bi-pencil-square"></i>' +
                                        '</a>' +

                                        // Delete Button
                                        '<form action="{{ route('caretaker.remains-removed.destroy', '') }}/' + remains.id + '" method="POST" class="d-inline">' +
                                            '@csrf' +
                                            '@method("DELETE")' +
                                            '<button type="submit" onclick="return confirm(\'Are you sure you want to delete this record?\');" class="btn btn-link text-danger p-0" title="Delete Remains Removed">' +
                                                '<i class="bi bi-trash-fill"></i>' +
                                            '</button>' +
                                        '</form>' +
                                    '</td>' +
                                '</tr>'
                            );
                        });
                    } else {
                        remainsResults.append('<tr><td colspan="5" class="text-center font-body fw-bold">No record found.</td></tr>');
                    }
                }
            });
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var remainsRemovedModal = document.getElementById('remainsRemovedModal');
        remainsRemovedModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var action = button.getAttribute('data-action');
            var modalTitle = remainsRemovedModal.querySelector('.modal-title');
            var submitButton = remainsRemovedModal.querySelector('#modal-submit-button');
            var form = remainsRemovedModal.querySelector('#remainsRemovedForm');
            var viewContent = remainsRemovedModal.querySelector('#viewContent');

            form.reset();
            form.style.display = 'block';
            viewContent.style.display = 'none';
            submitButton.style.display = 'inline-block';

            if (action === 'add') {
                modalTitle.textContent = 'Add New Remains Removed';
                form.action = '{{ route('caretaker.remains-removed.store') }}';
                form.querySelector('input[name="_method"]').value = 'POST';
                submitButton.textContent = 'Add Remain';
            } else if (action === 'edit') {
                modalTitle.textContent = 'Edit Remains Removed';
                form.action = '{{ route('caretaker.remains-removed.store') }}';
                form.querySelector('input[name="_method"]').value = 'PUT';
                submitButton.textContent = 'Update Remain';

                var id = button.getAttribute('data-id');
                var deceasedFName = button.getAttribute('data-deceased-fname');
                var deceasedMName = button.getAttribute('data-deceased-mname');
                var deceasedLName = button.getAttribute('data-deceased-lname');
                var birthDate = button.getAttribute('data-birth-date');
                var deceasedDate = button.getAttribute('data-deceased-date');
                var dateRemoved = button.getAttribute('data-date-removed');

                form.action = '{{ url('caretaker/remains-removed') }}/' + id;
                form.querySelector('#id').value = id;
                form.querySelector('#first_dname').value = deceasedFName;
                form.querySelector('#middle_dname').value = deceasedMName;
                form.querySelector('#last_dname').value = deceasedLName;
                form.querySelector('#birth_date').value = birthDate;
                form.querySelector('#deceased_date').value = deceasedDate;
                form.querySelector('#date_removed').value = dateRemoved;
            }
        });

        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    });
</script>
@endpush