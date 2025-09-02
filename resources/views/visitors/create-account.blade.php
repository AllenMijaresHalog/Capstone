<!-- resources/views/visitors/create-account.blade.php -->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Create Account</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <style>
            @media (min-width: 768px) {
                .form-section {
                    max-height: 80vh;
                    overflow-y: auto;
                }
            }
        </style>
    </head>
    <body class="bg-light d-flex justify-content-center align-items-md-center vh-md-100">
        <div id="searchDiv" class="container bg-white rounded-4 shadow-lg p-0 my-5" style="max-width: 900px;display: {{ $errors->any() ? 'none' : 'block' }};">
            <div class="row g-0">
                <!-- Left Side (Login) -->
                <div class="col-md-6 p-5 d-flex bg-success text-white flex-column justify-content-center align-items-center">
                    <h3 class="mb-5 fw-bold text-center font-header">Roman Catholic Cemetery Website</h3>
                    <h5 class="font-header mb-3">Account Creation Requirement</h5>
                    <p class="text-center mb-4 font-body">
                        To create an account, you must connect your account to a family member buried in the Roman Catholic Cemetery. Please search for your family member in the next step. If their record is not found, you can add their
                        information.
                    </p>
                    <a href="{{ route('login') }}" style="border-radius: 20px;" class="btn w-50 btn-light font-header">Log in</a>
                    <a href="{{ route('home') }}" class="btn mt-4 font-header text-white"><u>Browse & Stay Logged out</u></a>
                </div>

                <!-- Right Side (Sign Up) -->
                <div class="col-12 col-md-6 order-md-2 bg-light p-5 form-section">
                    <h3 class="mb-4 text-center fw-bold font-header">Search Deceased</h3>
                    <form id="findDeceasedForm" action="{{ route('CreateAccount') }}" method="GET">
                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
                            <p class="font-header m-0" style="text-align: justify;"><strong>Success!</strong> {{ session('success') }}</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
                            <p class="font-header m-0" style="text-align: justify;">{{ session('error') }}</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif @if (session('exception_error'))
                        <div class="alert alert-danger alert-dismissible fade show shadow" role="alert">
                            <p class="font-header m-0" style="text-align: justify;">{{ session('exception_error') }}</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif
                        <div class="mb-3">
                            <label for="FindFDName" class="form-label font-header">First Name</label>
                            <input type="text" class="form-control font-body" id="FindFDName" placeholder="Enter deceased first name" name="FindFDName" required />
                        </div>
                        <div class="mb-3">
                            <label for="FindMDName" class="form-label font-header">Middle Name</label>
                            <input type="text" class="form-control font-body" id="FindMDName" placeholder="Enter deceased middle name" name="FindMDName" required />
                        </div><div class="mb-3">
                            <label for="FindLDName" class="form-label font-header">Last Name</label>
                            <input type="text" class="form-control font-body" id="FindLDName" placeholder="Enter deceased first name" name="FindLDName" required />
                        </div>
                        <div class="mb-3">
                            <label for="FindBDate" class="form-label font-header">Deceased Birth Date</label>
                            <input type="date" class="form-control font-body" id="FindBDate" name="FindBDate" required />
                        </div>
                        <div class="mb-3">
                            <label for="FindDDate" class="form-label font-header">Deceased Death Date</label>
                            <input type="date" class="form-control font-body" id="FindDDate" name="FindDDate" required />
                        </div>
                        <div class="mb-4">
                            <label for="FindLocation" class="form-label font-header">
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
                                <strong>Example:</strong> 'Green - 3' means the tomb is located in the green section on the third floor row."
                                >
                                </span>
                            </label>
                            <input list="location" class="form-control font-body" id="FindLocation" placeholder="Enter tomb location" name="FindLocation" required />
                            <datalist id="location" class="font-body">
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
                        </div>
                        <button id="findDeceasedBtn" type="button" class="btn btn-primary w-100 fs-6 font-header">Find Deceased</button>
                    </form>
                </div>
            </div>
        </div>
        <div id="addRecordDiv" class="container-fluid my-5" style="max-width: 1000px; display: {{ $errors->any() ? 'block' : 'none' }};">
            <div class="row shadow-lg overflow-hidden">
                <!-- Left Side (Login Info) -->
                <div class="col-12 col-md-6 order-md-1 bg-success text-white p-5 d-flex flex-column justify-content-center align-items-center">
                    <h3 class="fw-bold mb-5 text-center font-header">Roman Catholic Cemetery Website</h3>
                    <p class="text-center mb-5 mx-4 font-body">
                        Creating an account unlocks exclusive features like flower delivery services, tomb cleaning services, notifications, and tomb requests. If you need to change a deceased record, refresh the page.
                    </p>
                    <a href="{{ route('login') }}" style="border-radius: 20px;" class="btn w-50 btn-light font-header">Log in</a>
                    <a href="{{ route('home') }}" class="btn mt-4 font-header text-white"><u>Browse & Stay Logged out</u></a>
                </div>

                <!-- Right Side (Sign Up Form) -->
                <div class="col-12 col-md-6 order-md-2 bg-light p-5 form-section">
                    <h3 class="text-center fw-bold mb-4 font-header">Create Account</h3>
                    <form action="{{ route('create') }}" method="POST" class="successForm">
                        @csrf
                        <div class="mb-4">
                            <h6 class="fw-bold font-header mb-3">Deceased Family Information</h6>
                            <div id="success-message" style="display: none; color: green;"></div>
                            <label for="first_dname" class="form-label font-header">Deceased First Name</label>
                            <input type="text" class="form-control font-body" id="first_dname" name="first_dname" placeholder="Enter deceased first name" required value="{{ old('first_dname') }}" />
                            @error('first_dname')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror

                            <label for="middle_dname" class="form-label mt-3 font-header">Deceased Middle Name</label>
                            <input type="text" class="form-control font-body" id="middle_dname" name="middle_dname" placeholder="Enter deceased middle name" required value="{{ old('middle_dname') }}" />
                            @error('middle_dname')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror

                            <label for="last_dname" class="form-label mt-3 font-header">Deceased Last Name</label>
                            <input type="text" class="form-control font-body" id="last_dname" name="last_dname" placeholder="Enter deceased last name" required value="{{ old('last_dname') }}" />
                            @error('last_dname')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror

                            <label for="birth_date" class="form-label mt-3 font-header">Deceased Birth Date</label>
                            <input type="date" class="form-control font-body" id="birth_date" name="birth_date" required value="{{ old('birth_date') }}" />
                            @error('birth_date')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror

                            <label for="death_date" class="form-label mt-3 font-header">Deceased Death Date</label>
                            <input type="date" class="form-control font-body" id="death_date" name="death_date" required value="{{ old('death_date') }}" />
                            @error('death_date')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror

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
                            <strong>Example:</strong> 'Green - 3' means the tomb is located in the green section on the third floor row."
                                >
                                </span>
                            </label>
                            <input list="Location" class="form-control font-body" id="location" placeholder="Enter tomb location" name="location" required value="{{ old('location') }}" />
                            <datalist id="Location" class="font-body">
                                <option value="Green - "> </option>
                                <option value="Blue - "> </option>
                                <option value="White - "> </option>
                                <option value="Red - "> </option>
                            </datalist>

                            @error('location')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror

                            <label for="rel" class="form-label mt-3 font-header">Relationship with Deceased</label>
                            <select name="rel" id="rel" class="form-select font-body" required>
                                <option value="">Select Relationship</option>
                                <option value="Parent">Parent</option>
                                <option value="Child">Child</option>
                                <option value="Spouse/Partner">Spouse/Partner</option>
                                <option value="Sibling">Sibling</option>
                                <option value="Grandparent">Grandparent</option>
                                <option value="Grandchild">Grandchild</option>
                                <option value="Aunt/Uncle">Aunt/Uncle</option>
                                <option value="Niece/Nephew">Niece/Nephew</option>
                            </select>
                            @error('rel')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold font-header mb-3">User Information</h6>
                            <input type="hidden" name="role" value="Customer" />

                            <label for="username" class="form-label font-header">Username</label>
                            <input type="text" class="form-control font-body" id="username" placeholder="Enter Username" name="username" required value="{{ old('username') }}" />
                            @error('username')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror

                            <label for="email" class="form-label mt-3 font-header">Email</label>
                            <input type="email" class="form-control font-body" id="email" placeholder="Enter Email" name="email" required value="{{ old('email') }}" />
                            @error('email')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror

                            <label for="password" class="form-label mt-3 font-header">Password</label>
                            <input type="password" class="form-control font-body" id="password" placeholder="Enter Password" name="password" required />
                            @error('password')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror

                            <label for="password_confirmation" class="form-label mt-3 font-header">Confirm Password</label>
                            <input type="password" class="form-control font-body" id="password_confirmation" placeholder="Re-enter Password" name="password_confirmation" required />
                            @error('password_confirmation')
                            <div class="text-danger font-body" style="text-align: justify;">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="successBtn btn btn-primary w-100 rounded-pill fs-5 font-header">Create Account</button>
                    </form>
                </div>
            </div>
        </div>
        <div id="useRecordDiv" class="container-fluid my-5" style="max-width: 1000px; display: none;">
            <div class="row shadow-lg overflow-hidden">
                <!-- Left Side (Login Info) -->
                <div class="col-12 col-md-6 order-md-1 bg-success text-white p-5 d-flex flex-column justify-content-center align-items-center">
                    <h3 class="fw-bold mb-5 text-center fw-bold font-header">Roman Catholic Cemetery Website</h3>
                    <p class="text-center mb-5 mx-4 font-body">
                        Creating an account unlocks exclusive features like flower delivery services, tomb cleaning services, notifications, and tomb requests. If you need to change a deceased record, refresh the page.
                    </p>
                    <a href="{{ route('login') }}" style="border-radius: 20px;" class="btn w-50 btn-light font-header">Log in</a>
                    <a href="{{ route('home') }}" class="btn mt-4 font-header text-white"><u>Browse & Stay Logged out</u></a>
                </div>

                <!-- Right Side (Sign Up Form) -->
                <div class="col-12 col-md-6 order-md-2 bg-light p-5 form-section">
                    <h3 class="text-center fw-bold mb-4 font-header">Create Account</h3>
                    <div id="deceasedInfoContainer">
                        <!-- AJAX will insert deceased information form here -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="modal1" tabindex="-1" aria-labelledby="modal1Label" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title w-100 text-center fw-bold font-header" id="modal1Label">Deceased Record</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body pb-0" id="modalBodyContent">
                        <!-- Content will be injected here based on AJAX response -->
                    </div>
                    <div class="modal-footer d-flex justify-content-between" id="modalFooterContent">
                        <!-- Footer actions will be injected here based on AJAX response -->
                    </div>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.forEach(function (tooltipTriggerEl) {
                    new bootstrap.Tooltip(tooltipTriggerEl);
                });
            });
        </script>
        <script>
            $(document).ready(function () {
                $("#findDeceasedBtn").on("click", function (event) {
                    event.preventDefault();

                    let formData = $("#findDeceasedForm").serialize() + "&_token={{ csrf_token() }}";

                    $.ajax({
                        url: $("#findDeceasedForm").attr("action"),
                        type: "GET",
                        data: formData,
                        success: function (response) {
                            let content = "";
                            let deceasedFormContent = "";

                            if (response.deceased && response.deceased.length > 0) {
                                response.deceased.forEach(function (deceased) {
                                    if (deceased.userCount >= 3) {
                                        content = `
                                    <p class="mx-3 font-header">Deceased Name: <strong>${deceased.first_dname}&nbsp;${deceased.middle_dname}&nbsp;${deceased.last_dname}</strong></p>
                                    <p class="mx-3 font-header">Deceased Birth Date: <strong>${deceased.birth_date}</strong></p>
                                    <p class="mx-3 font-header">Deceased Death Date: <strong>${deceased.death_date}</strong></p>
                                    <p class="mx-3 font-header">Tomb Location: <strong>${deceased.location}</strong></p>
                                    <p class="mx-3 font-header text-danger" style="text-align:justify;">This deceased record cannot be used. Please note that this deceased record is currently associated with the maximum number of users (3). We recommend reaching out to the deceased's family for any additional information or updates.</p>
                                `;

                                        $("#modalBodyContent").html(content);
                                        $("#modalFooterContent").html(`
                                `);
                                        $("#modal1").modal("show");
                                    } else {
                                        content += `
                                    <p class="mx-3 font-header">Deceased Name: <strong>${deceased.first_dname}&nbsp;${deceased.middle_dname}&nbsp;${deceased.last_dname}</strong></p>
                                    <p class="mx-3 font-header">Deceased Birth Date: <strong>${deceased.birth_date}</strong></p>
                                    <p class="mx-3 font-header">Deceased Death Date: <strong>${deceased.death_date}</strong></p>
                                    <p class="mx-3 font-header">Tomb Location: <strong>${deceased.location}</strong></p>
                                `;

                                        deceasedFormContent += `
                                    <form action="{{ route('create') }}" method="POST" class="successForm">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <div class="mb-4">
                                            <h6 class="fw-bold font-header mb-3">Deceased Family Information</h6>
                                            <div id="success-message" style="display: none; color: green;"></div>
                                            <label for="first_dname" class="form-label font-header">Deceased First Name</label>
                                            <input type="text" class="form-control font-body" id="first_dname" value="${deceased.first_dname}" name="first_dname" readonly />

                                            <label for="middle_dname" class="form-label mt-3 font-header">Deceased Middle Name</label>
                                            <input type="text" class="form-control font-body" id="middle_dname" value="${deceased.middle_dname}" name="middle_dname" readonly />

                                            <label for="last_dname" class="form-label mt-3 font-header">Deceased Last Name</label>
                                            <input type="text" class="form-control font-body" id="last_dname" value="${deceased.last_dname}" name="last_dname" readonly />
    
                                            <label for="birth_date" class="form-label mt-3 font-header">Deceased Birth Date</label>
                                            <input type="date" class="form-control font-body" id="birth_date" value="${deceased.birth_date}" name="birth_date" readonly />
    
                                            <label for="death_date" class="form-label mt-3 font-header">Deceased Death Date</label>
                                            <input type="date" class="form-control font-body" id="death_date" value="${deceased.death_date}" name="death_date" readonly />
    
                                            <label for="location" class="form-label mt-3 font-header">Tomb Location
                                                <span class="fa-solid fa-info-circle ms-2"
                                                      data-bs-toggle="tooltip"
                                                      data-bs-placement="bottom"
                                                      data-bs-html="true"
                                                      title="<strong>Tomb Location Guide</strong><br><br>
                                                             <strong>Format:</strong> Section Color - Floor Row<br>
                                                             <strong>Section Color:</strong> Each section is color-coded on the RCC cemetery map to identify location.<br>
                                                             <strong>Floor Row:</strong> Indicates the tomb's floor level. For single-level tombs (i.e., no additional tombs stacked), this will be listed as '1st floor.'<br><br>
                                                             <strong>Example:</strong> 'Green - 3' means the tomb is located in the green section on the third floor row.">                         
                                                </span>
                                            </label>
                                            <input type="text" class="form-control font-body" id="location" value="${deceased.location}" name="location" readonly />
    
                                            <label for="rel" class="form-label mt-3 font-header">Relationship with Deceased</label>
                                            <select name="rel" id="rel" class="form-select font-body" required>
                                                <option value="">Select Relationship</option>
                                                <option value="Parent">Parent</option>
                                                <option value="Child">Child</option>
                                                <option value="Spouse/Partner">Spouse/Partner</option>
                                                <option value="Sibling">Sibling</option>
                                                <option value="Grandparent">Grandparent</option>
                                                <option value="Grandchild">Grandchild</option>
                                                <option value="Aunt/Uncle">Aunt/Uncle</option>
                                                <option value="Niece/Nephew">Niece/Nephew</option>
                                            </select>
                                            @error('rel')
                                                <div class="text-danger font-body" style="text-align: justify">{{ $message }}</div>
                                            @enderror
                                        </div>
    
                                        <div class="mb-4">
                                            <h6 class="fw-bold font-header mb-3">User Information</h6>
                                            <input type="hidden" name="role" value="Customer" />
    
                                            <label for="username" class="form-label font-header">Username</label>
                                            <input type="text" class="form-control font-body" id="username" placeholder="Enter Username" name="username" required value="{{ old('username') }}"/>
                                            @error('username')
                                                <div class="text-danger font-body" style="text-align: justify">{{ $message }}</div>
                                            @enderror

                                            <label for="email" class="form-label mt-3 font-header">Email</label>
                                            <input type="email" class="form-control font-body" id="email" placeholder="Enter Email" name="email" required value="{{ old('email') }}"/>
                                            @error('email')
                                                <div class="text-danger font-body" style="text-align: justify">{{ $message }}</div>
                                            @enderror
    
                                            <label for="password" class="form-label mt-3 font-header">Password</label>
                                            <input type="password" class="form-control font-body" id="password" placeholder="Enter Password" name="password" required />
                                            @error('password')
                                                <div class="text-danger font-body" style="text-align: justify">{{ $message }}</div>
                                            @enderror
    
                                            <label for="password_confirmation" class="form-label mt-3 font-header">Confirm Password</label>
                                            <input type="password" class="form-control font-body" id="password_confirmation" placeholder="Re-enter Password" name="password_confirmation" required />
                                            @error('password_confirmation')
                                                <div class="text-danger font-body" style="text-align: justify">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <button type="submit" class="successBtn btn btn-primary w-100 rounded-pill fs-5 font-header">Create Account</button>
                                    </form>
                                `;
                                        content += '<p class="mx-3 font-header" style="text-align:justify;">We\'ve found a matching record for the deceased. Would you like to use this information to proceed with creating your account?</p>';
                                        $("#modalBodyContent").html(content);
                                        $("#modalFooterContent").html(`
                                    <button type="button" class="btn btn-outline-secondary mx-3 font-header" data-bs-dismiss="modal">Search Again</button>
                                    <button id="useRecordBtn" class="btn btn-primary mx-3 font-header">Use Record</button>
                                `);

                                        $("#useRecordBtn").on("click", function () {
                                            $("#deceasedInfoContainer").html(deceasedFormContent);
                                            $("#useRecordDiv").css("display", "block");
                                            $("#searchDiv").css("display", "none");
                                            $("#modal1").modal("hide");
                                        });

                                        $("#modal1").modal("show");
                                    }
                                });
                            } else {
                                $("#modalBodyContent").html('<p class="mx-3 font-header" style="text-align:justify;">No deceased information available. Please search again or add a new record.</p>');
                                $("#modalFooterContent").html(`
                                <button type="button" class="btn btn-outline-secondary mx-3 font-header" data-bs-dismiss="modal">Search Again</button>
                                <button id="addRecordBtn" class="btn btn-primary mx-3 font-header">Add Record</button>
                            `);

                                $("#addRecordBtn").on("click", function () {
                                    $("#addRecordDiv").css("display", "block");
                                    $("#useRecordDiv").css("display", "none");
                                    $("#searchDiv").css("display", "none");
                                    $("#modal1").modal("hide");
                                });

                                $("#modal1").modal("show");
                            }
                        },
                        error: function (xhr) {
                            let errorMessage;

                            if (xhr.status === 422) {
                                errorMessage = "Please complete all required fields before submitting.";
                            } else {
                                errorMessage = "An unexpected error occurred. Please try again or contact support if the issue persists.";
                            }
                            alert(errorMessage);
                        },
                    });
                });
            });
        </script>
    </body>
</html>