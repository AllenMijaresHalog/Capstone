<!-- resources/views/caretaker/side-bar/deceased-record.blade.php -->
@extends('caretaker.caretakers-layout') @section('title', 'Deceased Record') @section('content')
<!-- Error Handling -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0" ><strong>Success!</strong> {{ session('success') }}</p>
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
    <p class="font-header m-0" style="text-align: justify;">{{ session('exception_error') }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<!-- Content -->
<div class="d-flex justify-content-between align-items-center mb-3 w-100">
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Deceased Records</h2>
    <!-- Button to trigger Create New Deceased Modal -->
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 200px;" data-bs-toggle="modal" data-bs-target="#deceasedModal" data-action="add"><i class="bi bi-plus-lg me-1"></i> Add Record</button>
</div>
<hr />
<div>
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <form method="GET" action="{{route('caretaker.deceased.index')}}" class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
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
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control font-body" style="font-size: 18px; width: 310px;" placeholder="Search Deceased Name" />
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
                        <th class="py-3 text-center font-body fs-5 fw-bold">Location</th>
                        <th class="py-3 text-center font-body fs-5 fw-bold">Action</th>
                    </tr>
                </thead>
                <tbody id="results">
                    @forelse($deceaseds as $deceased) 
                    @php $firstUser = $deceased->users->first(); $familyInfo = $firstUser ? $firstUser->familyInfo : null; @endphp
                    <tr>
                        <!-- Deceased Name -->
                        <td class="text-center font-body">{{ $deceased->first_dname ?? ' ' }} {{ $deceased->middle_dname ?? ' ' }} {{ $deceased->last_dname ?? ' ' }}</td>
                
                        <!-- Birth Date -->
                        <td class="text-center font-body">{{ date('M d, Y', strtotime($deceased->birth_date)) ?? 'N/A' }}</td>
                
                        <!-- Death Date -->
                        <td class="text-center font-body">{{ date('M d, Y', strtotime($deceased->death_date)) ?? 'N/A' }}</td>
                
                        <!-- Phone Number from FamilyInfo -->
                        <td class="text-center font-body">{{ $deceased->location ?? 'N/A' }}</td>
                
                        <!-- Action Buttons -->
                        <td class="text-center">
                            <!-- View Button with Icon -->
                            <a
                                href="#"
                                class="text-dark me-2"
                                style="text-decoration: none;"
                                data-bs-toggle="modal"
                                data-bs-target="#deceasedModal"
                                data-action="view"
                                data-deceased-id="{{ $deceased->id }}"
                                data-fname="{{ e($deceased->first_dname) }}"
                                data-mname="{{ e($deceased->middle_dname) }}"
                                data-lname="{{ e($deceased->last_dname) }}"
                                data-birthdate="{{ $deceased->birth_date }}"
                                data-deathdate="{{ $deceased->death_date }}"
                                data-location="{{ e($deceased->location) }}"
                                data-number="{{ $familyInfo->phone_number ?? 'No deceased family phone number available' }}"
                                data-address="{{ $familyInfo->address ?? 'No deceased family address available' }}"
                                title="View Deceased"
                            >
                                <i class="bi bi-eye-fill"></i>
                            </a>
                
                            <!-- Edit Button with Icon -->
                            <a
                                href="#"
                                class="text-warning me-2"
                                style="text-decoration: none;"
                                data-bs-toggle="modal"
                                data-bs-target="#deceasedModal"
                                data-action="edit"
                                data-deceased-id="{{ $deceased->id }}"
                                 data-fname="{{ e($deceased->first_dname) }}"
                                data-mname="{{ e($deceased->middle_dname) }}"
                                data-lname="{{ e($deceased->last_dname) }}"
                                data-birthdate="{{ $deceased->birth_date }}"
                                data-deathdate="{{ $deceased->death_date }}"
                                data-location="{{ e($deceased->location) }}"
                                title="Edit Deceased"
                            >
                                <i class="bi bi-pencil-square"></i>
                            </a>
                
                            <!-- Delete Button with Icon -->
                            <form action="{{ route('caretaker.deceased.destroy', $deceased->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this deceased record?');" class="btn btn-link text-danger p-0" title="Delete Deceased">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center font-body fw-bold">No deceased records available.</td>
                    </tr>
                    @endforelse
                </tbody>  
            </table>
        </div>
        <div class="font-header d-flex justify-content-between align-items-center mx-3 mb-3 mt-2">
            <div>
                Showing {{ $deceaseds->firstItem() ?? 0 }} to {{ $deceaseds->lastItem() ?? 0 }} of {{ $deceaseds->total() }} entries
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
                {{ $deceaseds->appends(request()->input())->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
<!-- Unified Deceased Modal for Add, View, and Edit -->
<div class="modal fade" id="deceasedModal" tabindex="-1" aria-labelledby="deceasedModalLabel" aria-hidden="true" data-base-url="{{ url('caretaker/deceased') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="deceasedModalLabel">Add New Deceased</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Form for Add/Edit -->
                <form id="deceasedForm" action="{{ route('caretaker.deceased.store') }}" method="POST" class="needs-validation p-4">
                    @csrf
                    <!-- Hidden input for deceased ID (used in Edit) -->
                    <input type="hidden" id="deceased_id" name="deceased_id" value="" />
                    <!-- Form Fields -->
                    <div class="mb-3">
                        <label for="first_dname" class="form-label font-header" style="font-size: 18px;">Deceased First Name</label>
                        <input type="text" name="first_dname" class="form-control font-body" id="first_dname" placeholder="Enter deceased first name" value="{{ old('first_dname') }}" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the deceased first name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="middle_dname" class="form-label font-header" style="font-size: 18px;">Deceased Middle Name</label>
                        <input type="text" name="middle_dname" class="form-control font-body" id="middle_dname" placeholder="Enter deceased middle name" value="{{ old('middle_dname') }}" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the deceased middle name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="last_dname" class="form-label font-header" style="font-size: 18px;">Deceased Last Name</label>
                        <input type="text" name="last_dname" class="form-control font-body" id="last_dname" placeholder="Enter deceased last name" value="{{ old('last_dname') }}" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the deceased last name.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="birth_date" class="form-label font-header" style="font-size: 18px;">Birth Date</label>
                        <input type="date" name="birth_date" class="form-control font-body" id="birth_date" value="{{ old('birth_date') }}" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the birth date.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="death_date" class="form-label font-header" style="font-size: 18px;">Death Date</label>
                        <input type="date" name="death_date" class="form-control font-body" id="death_date" value="{{ old('death_date') }}" required />
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the death date.</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label mt-3 font-header">
                            Tomb Location
                            <span
                                class="fa-solid fa-info-circle ms-2"
                                data-bs-toggle="tooltip"
                                data-bs-placement="bottom"
                                data-bs-html="true"
                                title="<strong>Tomb Location Guide</strong><br><br>
                                <strong>Format:</strong> Section Color - Floor Row<br>
                                <strong>Section Color:</strong> Each section is color-coded on the RCC cemetery map to identify location.<br>
                                <strong>Floor Row:</strong> Indicates the tomb's floor level. For single-level tombs (i.e., no additional tombs stacked), this will be listed as '1st floor.'<br><br>
                                <strong>Example:</strong> 'Yellow - 3' means the tomb is located in the yellow section on the third floor row."
                            >
                            </span>
                        </label>
                        <input list="Location" class="form-control font-body" id="location" placeholder="Enter tomb location" name="location" required value="{{ old('location') }}" />
                        <datalist id="Location" class="font-body">
                            <option value="Yellow - "> </option>
                                <option value="Gold - "> </option>
                                <option value="Orange - "> </option>
                                <option value="Aqua Blue - "> </option>
                                <option value="Brown - "> </option>
                                <option value="Light Green - "> </option>
                                <option value="Light Blue - "> </option>
                                <option value="Teal-Gray - "> </option>
                                <option value="Peach - "> </option>
                                <option value="Light Pink - "> </option>
                                <option value="Coral Red - "> </option>
                                <option value="Purple - "> </option>
                                <option value="Pale Green - "> </option>
                        </datalist>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please enter the tomb location.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <!-- Submit Button (Visible when adding or editing) -->
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4" id="modal-submit-button">Add Deceased</button>
                    </div>
                </form>

                <!-- View Deceased Content (Hidden by Default) -->
                <div id="viewContent" style="display: none; padding: 20px;">
                    <!-- Details Section -->
                    <h5 class="font-header text-center mb-3 fw-bold" style="font-size: 19px;"><span id="view-fname"></span> <span id="view-mname"></span> <span id="view-lname"></span></h5>
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="font-header fw-bold" style="font-size: 18px;">Deceased Birth Date :</p>
                        <p class="font-body" style="font-size: 17px;" id="view-birthdate"></p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="font-header fw-bold" style="font-size: 18px;">Deceased Death Date :</p>
                        <p class="font-body" style="font-size: 17px;" id="view-deathdate"></p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="font-header fw-bold" style="font-size: 18px;">Tomb Location :</p>
                        <p class="font-body" style="font-size: 17px;" id="view-location"></p>
                    </div>
                    <hr>
                    <h3 class="font-header fw-bold mb-3 text-center" style="font-size: 19px;">Deceased Family Information</h3>
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="font-header fw-bold" style="font-size: 18px;">Family Phone Number :</p>
                        <p class="font-body" style="font-size: 17px;" id="view-number"></p>
                    </div>
                
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="font-header fw-bold" style="font-size: 18px;">Deceased Family Address :</p>
                        <p class="font-body" style="font-size: 17px;" id="view-address"></p>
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
    document.addEventListener("DOMContentLoaded", function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function (tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    window.deceasedRoutes = {
        index: "{{ route('caretaker.deceased.index') }}",
        store: "{{ route('caretaker.deceased.store') }}",
        update: "{{ url('caretaker/deceased') }}",
        destroy: "{{ url('caretaker/deceased') }}",
    };
    window.csrfToken = "{{ csrf_token() }}";
</script>
<script src="{{ asset('js/caretaker/deceased-record.js') }}"></script>
@if (session('duplicate_record'))
<script>
    $(document).ready(function() {
        $('#deceasedModal').modal('show');

        $('#deceasedModalLabel').text('Add Record');
        $('#modal-submit-button').text('Add Deceased');

        $('#first_dname').removeAttr('disabled');
        $('#middle_dname').removeAttr('disabled');
        $('#last_dname').removeAttr('disabled');
        $('#birth_date').removeAttr('disabled');
        $('#death_date').removeAttr('disabled');
        $('#location').removeAttr('disabled');

        $('#viewContent').hide();
        $('#deceasedForm').show();

        $('#deceasedForm').removeClass('was-validated');

        @if(old('first_dname'))
            $('#first_dname').val("{{ old('first_dname') }}");
        @endif
        @if(old('middle_dname'))
            $('#middle_dname').val("{{ old('middle_dname') }}");
        @endif
        @if(old('last_dname'))
            $('#last_dname').val("{{ old('last_dname') }}");
        @endif
        @if(old('birth_date'))
            $('#birth_date').val("{{ old('birth_date') }}");
        @endif
        @if(old('death_date'))
            $('#death_date').val("{{ old('death_date') }}");
        @endif
        @if(old('location'))
            $('#location').val("{{ old('location') }}");
        @endif
    });
</script>
@endif @endpush