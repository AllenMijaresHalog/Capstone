<!-- resources/views/admin/side-bar/available-tomb.blade.php -->
@extends('admin.admin-layout') @section('title', 'Available Tomb') @section('content')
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
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Available Tomb Spaces</h2>
    <!-- Button to trigger Create New Announcement Modal -->
    <button type="button" class="btn btn-primary shadow font-header mx-3" style="font-size: 18px; width: 200px;" data-bs-toggle="modal" data-bs-target="#serviceModal" data-action="add">
        <i class="bi bi-plus-lg me-1"></i> Update Status
    </button>
</div>
<hr />
<div class="container-fluid" style="max-width: 1000px; margin: auto;">
    <div class="rounded" style="border: 1px grey solid;">
        <div class="mt-4 mx-3">
            <form action="{{ route('admin.available.tomb.space') }}" method="POST" class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                @csrf
                <div class="order-2 order-md-1 mt-2 mt-md-0">
                    <label class="font-header" style="font-size:19px">
                        Show
                        <select name="ShowTombSpace" class="form-select d-inline-block w-auto fw-bold" onchange="this.form.submit()">
                            <option value="">Select</option>
                            <option value="P1" {{ $selectedTombSpace == 'P1' ? 'selected' : '' }}>Phase 1</option>
                            <option value="P2" {{ $selectedTombSpace == 'P2' ? 'selected' : '' }}>Phase 2</option>
                            <option value="P3" {{ $selectedTombSpace == 'P3' ? 'selected' : '' }}>Phase 3</option>
                            <option value="P4" {{ $selectedTombSpace == 'P4' ? 'selected' : '' }}>Phase 4</option>
                            <option value="P5" {{ $selectedTombSpace == 'P5' ? 'selected' : '' }}>Phase 5</option>
                            <option value="T1" {{ $selectedTombSpace == 'T1' ? 'selected' : '' }}>Twin Grave 1</option>
                            <option value="T2" {{ $selectedTombSpace == 'T2' ? 'selected' : '' }}>Twin Grave 2</option>
                            <option value="T3" {{ $selectedTombSpace == 'T3' ? 'selected' : '' }}>Twin Grave 3</option>
                            <option value="T4" {{ $selectedTombSpace == 'T4' ? 'selected' : '' }}>Twin Grave 4</option>
                            <option value="T5" {{ $selectedTombSpace == 'T5' ? 'selected' : '' }}>Twin Grave 5</option>
                            <option value="T6" {{ $selectedTombSpace == 'T6' ? 'selected' : '' }}>Twin Grave 6</option>
                            <option value="T7" {{ $selectedTombSpace == 'T7' ? 'selected' : '' }}>Twin Grave 7</option>
                            <option value="T8" {{ $selectedTombSpace == 'T8' ? 'selected' : '' }}>Twin Grave 8</option>
                            <option value="T9" {{ $selectedTombSpace == 'T9' ? 'selected' : '' }}>Twin Grave 9</option>
                        </select>
                        Available Tomb Spaces
                    </label>
                </div>
            </form>
        </div>
        <div class="table-responsive mx-3">
            <table class="table table-bordered table-hover align-middle mt-1 mb-3">
                <thead class="font-header">
                    @if(!$selectedTombSpace)
                        <tr>
                            <td class="text-center font-header fw-bold">SELECT TOMB SPACE TO DISPLAY</td>
                        </tr>
                    @else
                        <tr>
                            <th class="py-3 px-5 text-center font-header fw-bold bg-light" style="font-size: 17px">Column Number</th>
                            @php
                                $maxColumns = str_contains($selectedTombSpace, 'T') ? 5 : 20;
                            @endphp
                            @for($i = 1; $i <= $maxColumns; $i++)
                                <th class="pb-4 px-5 text-center font-header fs-6 fw-bold bg-light">{{ $i }}</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $rowMapping = [
                                4 => 'Top',
                                3 => 'Middle',
                                2 => 'Middle',
                                1 => 'Bottom',
                            ];

                            if (str_contains($selectedTombSpace, 'T')) {
                                $rowMapping = [2 => 'Top', 1 => 'Bottom'];
                            }
                        @endphp

                        @foreach($rowMapping as $rowNumber => $rowName)
                            <tr>
                                <td class="font-body py-3 fw-bold text-center" style="font-size: 19px">{{ $rowName }}</td>

                                @for($column = 1; $column <= $maxColumns; $column++)
                                    @php
                                        $tomb = $tombSpaces->first(function ($tombSpace) use ($rowNumber, $column) {
                                            return $tombSpace->row_number == $rowNumber && $tombSpace->col_number == $column;
                                        });
                        
                                        $status = $tomb?->status ?? 'Available';
                                    @endphp
    
                                    <td class="{{ $status == 'Occupied' ? 'bg-danger text-white' : 'bg-success text-white' }} font-body text-center">
                                        {{ $status ?? 'Available' }}
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                @endif
            </table>
        </div>        
    </div>    
</div>
<!-- Update Modal -->
<div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true" data-base-url="#">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="serviceModalLabel">Update Tomb Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <form id="serviceForm" action="{{ route('admin.available.tomb.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation p-4">
                    @csrf
                    <!-- Tomb Space Selection -->
                    <div class="mb-3">
                        <label for="tomb_space" class="form-label font-header" style="font-size: 18px;">Tomb Space</label>
                        <select id="tomb_space" name="tomb_space" class="form-select font-body" required>
                            <option value="">Select which Tomb Space</option>
                            <option value="P1">Phase 1</option>
                            <option value="P2">Phase 2</option>
                            <option value="P3">Phase 3</option>
                            <option value="P4">Phase 4</option>
                            <option value="P5">Phase 5</option>
                            <option value="T1">Twin Grave 1</option>
                            <option value="T2">Twin Grave 2</option>
                            <option value="T3">Twin Grave 3</option>
                            <option value="T4">Twin Grave 4</option>
                            <option value="T5">Twin Grave 5</option>
                            <option value="T6">Twin Grave 6</option>
                            <option value="T7">Twin Grave 7</option>
                            <option value="T8">Twin Grave 8</option>
                            <option value="T9">Twin Grave 9</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select a tomb space.</p>
                        </div>
                    </div>

                    <!-- Row and Column Input -->
                    <div class="mb-3">
                        <label class="form-label font-header" style="font-size: 18px;">Tomb Space Location</label>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="row_number" class="form-label font-header" style="font-size: 18px;">Rows</label>
                                <input type="number" id="row_number" name="row_number" class="form-control font-body" min="1" max="4" required />
                                <div class="invalid-feedback">
                                    <p class="font-body fw-bold">Please enter a valid number of rows.</p>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="col_number" class="form-label font-header" style="font-size: 18px;">Columns</label>
                                <input type="number" id="col_number" name="col_number" class="form-control font-body" min="1" required />
                                <div class="invalid-feedback">
                                    <p class="font-body fw-bold">Please enter a valid number of columns.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="exceed_message font-body text-danger fw-bold"></p>
                    <table class="table table-bordered" id="tombTable">
                        <thead>
                            <tr>
                                <th class="font-header fw-bold" scope="col">Position</th>
                                <th class="font-header fw-bold" scope="col">Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th class="font-header" scope="row">Top</th>
                                <td class="message font-body" style="display: none;"></td>
                            </tr>
                            <tr class="phase-only" style="display: none;">
                                <th class="font-header" scope="row">Middle 1</th>
                                <td class="message font-body" style="display: none;"></td>
                            </tr>
                            <tr class="phase-only" style="display: none;">
                                <th class="font-header" scope="row">Middle 2</th>
                                <td class="message font-body" style="display: none;"></td>
                            </tr>
                            <tr>
                                <th class="font-header" scope="row">Bottom</th>
                                <td class="message font-body" style="display: none;"></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="mb-3">
                        <label for="status" class="form-label font-header" style="font-size: 18px;">Tomb Space Status</label>
                        <select id="status" name="status" class="form-select font-body" required>
                            <option value="">Select which Tomb Space Status</option>
                            <option value="Available">Available</option>
                            <option value="Occupied">Occupied</option>
                        </select>
                        <div class="invalid-feedback">
                            <p class="font-body fw-bold">Please select a tomb space.</p>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3" id="modal-submit-button">Update Tomb Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/admin/services.js') }}"></script>
@endpush
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const rowInput = document.getElementById("row_number");
        const columnInput = document.getElementById("col_number");
        const serviceSelect = document.getElementById("tomb_space");
        const tableRows = document.querySelectorAll("#tombTable tbody tr");

        let messageContainer = document.getElementById("messageContainer");
        if (!messageContainer) {
            messageContainer = document.createElement("div");
            messageContainer.id = "messageContainer";
            document.querySelector(".exceed_message").appendChild(messageContainer);
        }

        function resetTable() {
            tableRows.forEach((row) => {
                row.querySelector("th").style.backgroundColor = "";
                const messageTd = row.querySelector("td.message");
                if (messageTd) {
                    messageTd.style.display = "none";
                    messageTd.textContent = "";
                }
            });
            messageContainer.textContent = "";
        }

        function getRowIndex(rowNumber) {
            const selectedValue = serviceSelect.value;
            if (selectedValue.startsWith("T")) {
                return rowNumber === 1 ? 3 : 0;
            } else if (selectedValue.startsWith("P")) {
                return 4 - rowNumber;
            }
            return rowNumber - 1;
        }

        function updateTable() {
            const rowNumber = parseInt(rowInput.value);
            const columnNumber = parseInt(columnInput.value);
            const selectedValue = serviceSelect.value;

            resetTable();

            // Validation for Twin Grave (T)
            if (selectedValue.startsWith("T")) {
                if (rowNumber > 2) {
                    messageContainer.textContent = "This tomb space has only 2 rows. Please enter a valid row number for this tomb space.";
                    return;
                }
                if (columnNumber > 5) {
                    messageContainer.textContent = "This tomb space has only 5 columns. Please enter a valid column number for this tomb space.";
                    return;
                }
            }

            // Validation for Phase (P)
            if (selectedValue.startsWith("P")) {
                if (rowNumber > 4) {
                    messageContainer.textContent = "This tomb space has only 4 rows. Please enter a valid row number for this tomb space.";
                    return;
                }
                if (columnNumber > 20) {
                    messageContainer.textContent = "This tomb space has only 20 columns. Please enter a valid column number for this tomb space.";
                    return;
                }
            }

            if (isNaN(rowNumber) || rowNumber < 1 || rowNumber > tableRows.length) return;

            const selectedRow = tableRows[getRowIndex(rowNumber)];

            if (!isNaN(columnNumber) && columnNumber > 0) {
                selectedRow.querySelector("th").style.backgroundColor = "yellow";
                const messageTd = selectedRow.querySelector("td.message");
                if (messageTd) {
                    messageTd.style.display = "table-cell";
                    messageTd.textContent = `This tomb space is located at the ${rowInput.value} position, specifically in Column ${columnNumber}.`;
                }
            }
        }

        function handleTombSpaceSelection() {
            const selectedValue = serviceSelect.value;

            // Adjust max columns and rows for Twin Graves (T) and Phases (P)
            if (selectedValue.startsWith("T")) {
                columnInput.max = 5;
                rowInput.max = 2;
                tableRows.forEach((row, index) => {
                    row.style.display = index === 0 || index === 3 ? "table-row" : "none";
                });
            } else if (selectedValue.startsWith("P")) {
                columnInput.max = 20;
                rowInput.max = 4;
                tableRows.forEach((row) => (row.style.display = "table-row"));
            } else {
                columnInput.max = 10;
                rowInput.max = 4;
                tableRows.forEach((row) => (row.style.display = "none"));
            }

            resetTable();
        }

        rowInput.addEventListener("input", updateTable);
        columnInput.addEventListener("input", updateTable);
        serviceSelect.addEventListener("change", handleTombSpaceSelection);

        handleTombSpaceSelection();
    });
</script>