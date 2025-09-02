<!-- resources/views/customer/header/setting.blade.php -->
@extends('layouts.landing-page') @section('title', 'Account Settings') @section('content')
<style>
    .toggle-button {
        background-color: transparent;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
    }
</style>
<hr class="m-0" />
<div class="container">
    <div class="row">
        <!-- Left Sidebar: Account Settings Navigation -->
        <div class="col-12 col-lg-4 my-4">
            <div class="card text-center mb-3">
                <div class="card-body m-0 pt-3 pb-2">
                    <h5 class="font-header mb-2 fw-bold">{{ Auth::user()->username }}</h5>
                    <p class="text-muted fs-6 font-body"><i class="fas fa-envelope"></i> {{ Auth::user()->email }}</p>
                </div>
            </div>

            <!-- Account Setting Navigation -->
            <div class="card">
                <div class="border bg-light shadow">
                    <p class="fs-5 fw-bold ms-3 mb-0 p-3 font-header">Account Settings</p>
                </div>
                <div class="list-group">
                    <a href="#" id="accountDetailsButton" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-top m-0 ps-5 ps-md-3 ps-lg-5 font-body pe-4 py-3 fw-bold" style="font-size: 18px;">
                        Account Details
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="#" id="deceasedFamilyButton" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-top m-0 ps-5 ps-md-3 ps-lg-5 font-body pe-4 py-3 fw-bold" style="font-size: 18px;">
                        Deceased Family
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="#" id="rentdueButton" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-top m-0 ps-5 ps-md-3 ps-lg-5 font-body pe-4 py-3 fw-bold" style="font-size: 18px;">
                        Tomb Rental
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <a href="#" id="changePasswordButton" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-top m-0 ps-5 ps-md-3 ps-lg-5 font-body pe-4 py-3 fw-bold" style="font-size: 18px;">
                        Change Password
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-8 mt-lg-4">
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
            <!-- Account Details Section -->
            <div id="accountDetailsSection" class="card d-none">
                <div class="card-body">
                    <h5 class="font-body fw-bold my-1 ms-2">Account Details</h5>
                    <hr />
                    <form id="updateAccountForm" action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data" class="needs-validation">
                        @csrf
                        <!-- Username -->
                        <div class="mb-4 mx-3">
                            <label for="username" class="form-label font-header" style="font-size: 19px;">Username</label>
                            <input type="text" class="form-control font-body" style="font-size: 17px;" id="username" name="username" value="{{ Auth::user()->username }}" required />
                        </div>
                        <!-- Email -->
                        <div class="mb-4 mx-3">
                            <label for="email" class="form-label font-header" style="font-size: 19px;">Email</label>
                            <input type="email" class="form-control font-body" style="font-size: 17px;" id="email" name="email" value="{{ Auth::user()->email }}" required />
                        </div>
                        <!-- Phone Number -->
                        <div class="mb-4 mx-3">
                            <label for="phone" class="form-label font-header" style="font-size: 19px;">Phone Number</label>
                            <input type="text" class="form-control font-body" style="font-size: 17px;" id="phone" name="phone" value="{{ Auth::user()->familyInfo->phone_number ?? '' }}" />
                        </div>
                        <!-- Address -->
                        <div class="mb-4 mx-3">
                            <label for="address" class="form-label font-header" style="font-size: 19px;">Address</label>
                            <textarea class="form-control font-body" style="font-size: 17px;" id="address" name="address" rows="3">{{ Auth::user()->familyInfo->address ?? '' }}</textarea>
                        </div>
                    </form>
                    <div class="d-flex justify-content-between mx-3 font-header">
                        <!-- Delete Account Form and Button -->
                        <form action="{{ route('account.delete') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');" class="m-0">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete Account</button>
                        </form>
                        <!-- Save Changes Button -->
                        <button type="submit" form="updateAccountForm" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>
            </div>
            <!-- Deceased Family Section -->
            <div id="deceasedFamilySection" class="card mb-3 d-none">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="font-body fw-bold my-1 ms-2">Deceased Family</h5>
                        <button id="toggleDescriptionButton" class="toggle-button fs-4 me-0 py-0 px-4 fw-bold">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div id="descriptionText" class="d-none mx-2 font-body mt-2">
                        <p style="text-align: justify;">You can connect with up to three deceased family members to access services like flower orders and tomb cleaning requests. To maintain data accuracy, only the burial location can be updated, while other details remain locked. RCC caretakers monitor all records, and any fake or inaccurate entries may be deleted. If a deleted record was your primary family connection used during account creation, you may lose access to your account, so please ensure all data provided is truthful and accurate.</p>
                    </div>
                    <hr />
                    <div class="deceased-family-entry mb-3">
                        @if($data1)
                        <div class="d-flex justify-content-between align-items-center m-0 p-0 mb-1">
                            <p class="font-body fw-bold m-0 p-0 mb-1">{{ $data1->pivot->relationship ?? 'N/A'}} | {{ $data1->first_dname ?? ' '}} {{ $data1->middle_dname ?? ' '}} {{ $data1->last_dname ?? ' '}}</p>
                            <a
                                href="#"
                                class="text-white edit-link btn btn-primary btn-sm float-end edit-record-link font-header"
                                data-id="{{ $data1->id}}"
                                data-fname="{{ $data1->first_dname }}"
                                data-mname="{{ $data1->middle_dname }}"
                                data-lname="{{ $data1->last_dname }}"
                                data-birthdate="{{ $data1->birth_date }}"
                                data-deathdate="{{ $data1->death_date }}"
                                data-location="{{ $data1->location }}"
                            >
                                <i class="fas fa-edit"></i> Edit Location
                            </a>
                        </div>
                        <p class="font-body m-0 p-0 mb-1">
                            {{ isset($data1->birth_date) ? date('F d, Y', strtotime($data1->birth_date)) : 'N/A' }} - 
                            {{ isset($data1->death_date) ? date('F d, Y', strtotime($data1->death_date)) : 'N/A' }}
                        </p>                        
                        <p class="font-body m-0 p-0 mb-1">{{ $data1->location ?? 'N/A'}}</p>
                        @else
                        <p class="font-body fw-bold m-0 p-0 mb-1"><a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#findRecordModal">Add another Deceased Family</a></p>
                        <p class="font-body m-0 p-0 mb-1">Birth Date - Death Date</p>
                        <p class="font-body m-0 p-0 mb-1">Location</p>
                        @endif
                    </div>
                    <div class="deceased-family-entry mb-3">
                        @if($data2)
                        <div class="d-flex justify-content-between align-items-center m-0 p-0 mb-1">
                            <p class="font-body fw-bold m-0 p-0 mb-1">{{ $data2->pivot->relationship ?? 'N/A'}} | {{ $data2->first_dname ?? ' '}} {{ $data2->middle_dname ?? ' '}} {{ $data2->last_dname ?? ' '}}</p>
                            <a
                                href="#"
                                class="text-white edit-link btn btn-primary btn-sm float-end edit-record-link font-header"
                                data-id="{{ $data2->id}}"
                                data-fname="{{ $data2->first_dname }}"
                                data-mname="{{ $data2->middle_dname }}"
                                data-lname="{{ $data2->last_dname }}"
                                data-birthdate="{{ $data2->birth_date }}"
                                data-deathdate="{{ $data2->death_date }}"
                                data-location="{{ $data2->location }}"
                            >
                                <i class="fas fa-edit"></i> Edit Location
                            </a>
                        </div>
                        <p class="font-body m-0 p-0 mb-1">
                            {{ isset($data2->birth_date) ? date('F d, Y', strtotime($data2->birth_date)) : 'N/A' }} - 
                            {{ isset($data2->death_date) ? date('F d, Y', strtotime($data2->death_date)) : 'N/A' }}
                        </p>                        
                        <p class="font-body m-0 p-0 mb-1">{{ $data2->location ?? 'N/A'}}</p>
                        @else
                        <p class="font-body fw-bold m-0 p-0 mb-1"><a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#findRecordModal">Add another Deceased Family</a></p>
                        <p class="font-body m-0 p-0 mb-1">Birth Date - Death Date</p>
                        <p class="font-body m-0 p-0 mb-1">Location</p>
                        @endif
                    </div>
                    <div class="deceased-family-entry mb-3">
                        @if($data3)
                        <div class="d-flex justify-content-between align-items-center m-0 p-0 mb-1">
                            <p class="font-body fw-bold m-0 p-0 mb-1">{{ $data3->pivot->relationship ?? 'N/A'}} | {{ $data3->first_dname ?? ' '}} {{ $data3->middle_dname ?? ' '}} {{ $data3->last_dname ?? ' '}}</p>
                            <a
                                href="#"
                                class="text-white edit-link btn btn-primary btn-sm float-end edit-record-link font-header"
                                data-id="{{ $data3->id}}"
                                data-fname="{{ $data3->first_dname }}"
                                data-mname="{{ $data3->middle_dname }}"
                                data-lname="{{ $data3->last_dname }}"
                                data-birthdate="{{ $data3->birth_date }}"
                                data-deathdate="{{ $data3->death_date }}"
                                data-location="{{ $data3->location }}"
                            >
                                <i class="fas fa-edit"></i> Edit Location
                            </a>
                        </div>
                        <p class="font-body m-0 p-0 mb-1">
                            {{ isset($data3->birth_date) ? date('F d, Y', strtotime($data3->birth_date)) : 'N/A' }} - 
                            {{ isset($data3->death_date) ? date('F d, Y', strtotime($data3->death_date)) : 'N/A' }}
                        </p>                        
                        <p class="font-body m-0 p-0 mb-1">{{ $data3->location ?? 'N/A'}}</p>
                        @else
                        <p class="font-body fw-bold m-0 p-0 mb-1"><a href="#" class="text-primary" data-bs-toggle="modal" data-bs-target="#findRecordModal">Add another Deceased Family</a></p>
                        <p class="font-body m-0 p-0 mb-1">Birth Date - Death Date</p>
                        <p class="font-body m-0 p-0 mb-1">Location</p>
                        @endif
                    </div>
                </div>
            </div>
            <!-- Rent due Section -->
            <div id="rentdueSection" class="card mb-3 d-none">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="font-body fw-bold my-1 ms-2">Tomb Rental</h5>
                        <button id="toggleDescriptionButton2" class="toggle-button fs-4 me-0 py-0 px-4 fw-bold" style="font-size: 1.2em;">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div id="descriptionText2" class="d-none mx-2 font-body mt-2">
                        <p style="text-align: justify;">Enter your information about your apartment tomb rental to receive notifications when your rental is nearing its due date. Notifications will be sent 1 year, 1 month, 1 day, and on the due date. Simply provide the necessary details to stay updated.</p>
                    </div>
                    <hr />
                    @foreach($rents as $rent)
                    <div class="deceased-family-entry mb-3">
                        <div class="d-flex justify-content-between align-items-center m-0 p-0 mb-1">
                            <p class="font-body fw-bold m-0 p-0 mb-1">Deceased Name</p>
                            <p class="font-body fw-bold m-0 p-0 mb-1">
                                {{ $rent->deceased ? $rent->deceased->first_dname . ' ' . $rent->deceased->middle_dname . ' ' . $rent->deceased->last_dname : ' ' }}
                            </p>                            
                        </div>
                        <div class="d-flex justify-content-between align-items-center m-0 p-0 mb-1">
                            <p class="font-body m-0 p-0 mb-1">Tomb rent start date</p>
                            <p class="font-body m-0 p-0 mb-1">{{ isset($rent->start_date) ? date('F d, Y', strtotime($rent->start_date)) : 'N/A' }}</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center m-0 p-0 mb-1">
                            <p class="font-body m-0 p-0 mb-1">Tomb rent duration</p>
                            <p class="font-body m-0 p-0 mb-1">{{ $rent->duration ?? 'N/A'}} months</p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center m-0 p-0 mb-1">
                            <form action="{{ route('rent.destroy', $rent->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this record?');" class="btn font-header btn-danger text-white btn-sm"  title="Delete Announcement">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                            <a
                                href="#"
                                class="text-white font-header btn btn-primary btn-sm float-end"
                                data-bs-toggle="modal"
                                data-bs-target="#rentModal"
                                data-action="edit"
                                data-deceased-id="{{ $rent->id }}"
                                data-start="{{ $rent->start_date }}"
                                data-duration="{{ $rent->duration }}"
                                data-end="{{ $rent->end_date }}"
                                title="Edit Cost"
                                >
                                <i class="fas fa-edit"></i> Edit Record
                            </a>
                        </div>
                    </div>
                    @endforeach
                    <a href="#" class="text-white font-header btn btn-primary btn-sm float-end" style="font-size: 17px;" data-bs-toggle="modal" data-bs-target="#rentModal" data-action="add"> <i class="fas fa-add"></i> Add Rent </a>   
                </div>
            </div>
    
            <!-- Change Password Section -->
            <div id="changePasswordSection" class="card mb-3 d-none">
                <div class="card-body">
                    <h5 class="font-body fw-bold my-1 ms-2">Change Password</h5>
                    <hr />
                    <form action="{{ route('change.password') }}" method="POST">
                        @csrf
                        <div class="mb-4 mx-3">
                            <label for="current_password" class="form-label font-header" style="font-size: 19px;">Current Password</label>
                            <input type="password" class="form-control font-body" style="font-size: 17px;"  id="current_password" name="current_password" required />
                        </div>
                        <div class="mb-4 mx-3">
                            <label for="password" class="form-label font-header" style="font-size: 19px;">New Password</label>
                            <input type="password" class="form-control font-body" style="font-size: 17px;"  id="password" name="password" required />
                        </div>
                        <div class="mb-4 mx-3">
                            <label for="password_confirmation" class="form-label font-header" style="font-size: 19px;">Confirm Password</label>
                            <input type="password" class="form-control font-body" style="font-size: 17px;"  id="password_confirmation" name="password_confirmation" required />
                        </div>
                        <div class="text-end me-3 mb-2">
                            <button type="submit" class="btn btn-primary font-header">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>        
    </div>
</div>
<div class="modal fade" id="editRecordModal" tabindex="-1" aria-labelledby="editRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5" id="editRecordModalLabel">Edit Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('location.update') }}" method="POST" enctype="multipart/form-data" class="needs-validation ">
                    @csrf <!-- Include CSRF Token -->
                    <input type="hidden" id="did" name="did">
                    <div class="mb-3">
                        <label for="showfname" class="form-label font-header" style="font-size: 18px;">Deceased First Name</label>
                        <input type="text" id="showfname" class="form-control font-body" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="showmname" class="form-label font-header" style="font-size: 18px;">Deceased Middle Name</label>
                        <input type="text" id="showmname" class="form-control font-body" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="showlname" class="form-label font-header" style="font-size: 18px;">Deceased Last Name</label>
                        <input type="text" id="showlname" class="form-control font-body" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="showbdate" class="form-label font-header" style="font-size: 18px;">Deceased Birth Date</label>
                        <input type="date" id="showbdate" class="form-control font-body" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="showddate" class="form-label font-header" style="font-size: 18px;">Deceased Death Date</label>
                        <input type="date" id="showddate" class="form-control font-body" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="showloc" class="form-label font-header" style="font-size: 18px;">Tomb Location </label>
                        <input list="location" class="form-control font-body" id="showloc" placeholder="Enter tomb location" name="location" required />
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
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="findRecordModal" tabindex="-1" aria-labelledby="editRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5" id="editRecordModalLabel">Find Deceased</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="findDeceasedForm" action="{{ route('find.deceased') }}" method="GET">
                    <div class="mb-3">
                        <label for="FindFDName" class="form-label font-header" style="font-size: 18px;">Deceased First Name</label>
                        <input type="text" class="form-control font-body" id="FindFDName" placeholder="Enter deceased first name" name="FindFDName" required />
                    </div>
                    <div class="mb-3">
                        <label for="FindMDName" class="form-label font-header" style="font-size: 18px;">Deceased Middle Name</label>
                        <input type="text" class="form-control font-body" id="FindMDName" placeholder="Enter deceased middle name" name="FindMDName" required />
                    </div>
                    <div class="mb-3">
                        <label for="FindLDName" class="form-label font-header" style="font-size: 18px;">Deceased Last Name</label>
                        <input type="text" class="form-control font-body" id="FindLDName" placeholder="Enter deceased last name" name="FindLDName" required />
                    </div>
                    <div class="mb-3">
                        <label for="FindBDate" class="form-label font-header" style="font-size: 18px;">Deceased Birth Date</label>
                        <input type="date" class="form-control font-body" id="FindBDate" name="FindBDate" required />
                    </div>
                    <div class="mb-3">
                        <label for="FindDDate" class="form-label font-header" style="font-size: 18px;">Deceased Death Date</label>
                        <input type="date" class="form-control font-body" id="FindDDate" name="FindDDate" required />
                    </div>
                    <div class="mb-4">
                        <label for="FindLocation" class="form-label font-header" style="font-size: 18px;">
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
                                <strong>Example:</strong> 'Yellow - 3' means the tomb is located in the yellow section on the third floor row.">                         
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
                    <button id="findDeceasedBtn" type="button" class="btn btn-primary w-100 fs-6 font-header mb-2" >Find Deceased</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="useRecord" tabindex="-1" aria-labelledby="useRecordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title w-100 text-center fw-bold font-header" 
                id="useRecordLabel">Use Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{route('deceased.store')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body pb-0" id="modaluseBodyContent">
                <!-- Content will be injected here based on AJAX response -->
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button class="btn btn-outline-secondary mx-3 font-header" type="button" id="useSearch">Search Again</button>
                <button class="btn btn-primary mx-3 font-header" type="submit">Use a Record</button>
            </div>
        </form>
        </div>
    </div>
</div>
<div class="modal fade" id="addRecord" tabindex="-1" aria-labelledby="addRecordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title font-header fw-bold fs-5" id="addRecordLabel">Add Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pb-0">
                <form action="{{route('deceased.store')}}" method="POST" enctype="multipart/form-data" class="needs-validation">
                    @csrf                        
                    <div class="mb-3">
                        <label for="fdname" class="form-label font-header font-header" style="font-size: 18px">Deceased First Name</label>
                        <input type="text" class="form-control font-body" id="fdname" placeholder="Enter deceased first name" name="fdname" required />
                    </div>
                    <div class="mb-3">
                        <label for="mdname" class="form-label font-header font-header" style="font-size: 18px">Deceased Middle Name</label>
                        <input type="text" class="form-control font-body" id="mdname" placeholder="Enter deceased middle name" name="mdname" required />
                    </div>
                    <div class="mb-3">
                        <label for="ldname" class="form-label font-header font-header" style="font-size: 18px">Deceased Last Name</label>
                        <input type="text" class="form-control font-body" id="ldname" placeholder="Enter deceased last name" name="ldname" required />
                    </div>
                    <div class="mb-3">
                        <label for="bdate" class="form-label font-header font-header" style="font-size: 18px">Deceased Birth Date</label>
                        <input type="date" class="form-control font-body" id="bdate" name="bdate" required />
                    </div>
                    <div class="mb-3">
                        <label for="ddate" class="form-label font-header font-header" style="font-size: 18px">Deceased Death Date</label>
                        <input type="date" class="form-control font-body" id="ddate" name="ddate" required />
                    </div>
                    <div class="mb-2">
                        <label for="dlocation" class="form-label font-header font-header" style="font-size: 18px">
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
                                <strong>Example:</strong> 'Yellow - 3' means the tomb is located in the yellow section on the third floor row.">                         
                            </span>
                        </label>                        
                        <input list="location" class="form-control font-body" id="dlocation" placeholder="Enter tomb location" name="dlocation" required />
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
                    <div class="mb-3">
                        <label for="rel" class="form-label mt-3 font-header" style="font-size: 18px">Relationship with Deceased</label>
                            <select name="drelationship" id="rel" class="form-select font-body" required>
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
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fs-6 font-header mb-3" >Add Deceased</button>
                </form>
            </div>
        </div>
    </div>
</div>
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
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary mx-3 font-header" id="addSearch" >Search Again</button>
                <button type="submit" class="btn btn-primary mx-3 font-header" id="addBtn">Add a Record</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="rentModal" tabindex="-1" aria-labelledby="rentModalLabel" aria-hidden="true" data-base-url="{{ url('account/settings') }}">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title font-header fw-bold fs-5" id="rentModalLabel">Add Tomb Rental Info</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Form for Add/Edit -->
            <form id="serviceForm" action="{{route('rent.store')}}" method="POST" enctype="multipart/form-data" class="needs-validation">
                @csrf
                <!-- Hidden input for service ID (used in Edit) -->
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="recipientDeceased" class="form-label font-header" style="font-size: 18px;">Deceased Name</label>
                        <select class="form-select font-body" name="deceased" id="recipientDeceased" required>
                            <option selected>Select recipient</option>
                            @if($deceaseds && $deceaseds->isNotEmpty())
                                @foreach($deceaseds as $deceased)
                                    <option value="{{ $deceased->id ?? '' }}">
                                        {{ ($deceased->first_dname ?? '') . ' ' . ($deceased->middle_dname ?? '') . ' ' . ($deceased->last_dname ?? ' ') }} | {{ $deceased->location ?? 'Unknown Location' }}
                                        (
                                        @if(isset($deceased->birth_date) && isset($deceased->death_date))
                                            {{ date('M j, Y', strtotime($deceased->birth_date)) }} - {{ date('M j, Y', strtotime($deceased->death_date)) }}
                                        @else
                                            Dates Unknown
                                        @endif
                                        )
                                    </option>
                                @endforeach
                            @else
                            <option value="">No deceased records available</option>
                        @endif 
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label id="name-label" for="start_date" class="form-label font-header" style="font-size:18px">Start Date</label>
                        <input type="date" id="start_date" class="form-control font-body" name="start_date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label id="name-label" for="duration" class="form-label font-header" style="font-size:18px">Duration</label>
                        <input type="number" id="duration" class="form-control font-body" name="duration" placeholder="Enter rent duration in months" required>
                    </div>
                    <input type="hidden" name="end_date" id="end_date_input">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary font-header mb-0 mx-0 mt-3 px-4"   id="modal-submit-button">Add Info</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const paymentDateField = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date_input');
        const durationField = document.getElementById('duration');
    
        function calculateEndDate() {
            const startDateValue = paymentDateField.value;
            const durationValue = parseInt(durationField.value, 10);
    
            if (startDateValue && !isNaN(durationValue)) {
                const startDate = new Date(startDateValue);
    
                startDate.setMonth(startDate.getMonth() + durationValue);
    
                const endDateFormatted = startDate.toISOString().split('T')[0];
                endDateInput.value = endDateFormatted;
            }
        }
    
        paymentDateField.addEventListener('input', calculateEndDate); 
        durationField.addEventListener('input', calculateEndDate); 
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const rentModal = document.getElementById('rentModal'); 
        const modalTitleElement = document.getElementById('rentModalLabel');
        const serviceForm = document.getElementById('serviceForm');
        const submitButton = document.getElementById('modal-submit-button');
    
        rentModal.addEventListener('show.bs.modal', function (event) { 
            const button = event.relatedTarget;
            const action = button.getAttribute('data-action');
            const baseUrl = rentModal.getAttribute('data-base-url'); 
    
            let methodField = serviceForm.querySelector('input[name="_method"]');
            if (methodField) methodField.remove();
    
            ['recipientDeceased', 'start_date', 'duration', 'end_date_input'].forEach(id => {
                const field = document.getElementById(id);
                if (field) {
                    field.value = '';
                    field.removeAttribute('disabled');
                }
            });
    
            if (action === 'add') {
                modalTitleElement.textContent = 'Add Tomb Rental Info';
                submitButton.textContent = 'Add Info';
                submitButton.style.display = 'block';
    
                serviceForm.setAttribute('action', baseUrl);
                serviceForm.removeAttribute('data-method');
            } else if (action === 'edit') {
                const deceasedId = button.getAttribute('data-deceased-id');
                const start = button.getAttribute('data-start') || '';
                const duration = button.getAttribute('data-duration') || '';
                const end = button.getAttribute('data-end') || '';
    
                modalTitleElement.textContent = 'Edit Tomb Rental Info';
                submitButton.textContent = 'Update Info';
                submitButton.style.display = 'block';
    
                document.getElementById('recipientDeceased').value = deceasedId;
                document.getElementById('start_date').value = start; 
                document.getElementById('duration').value = duration;
                document.getElementById('end_date_input').value = end;
    
                serviceForm.setAttribute('action', `${baseUrl}/${deceasedId}`);
    
                methodField = document.createElement('input');
                methodField.setAttribute('type', 'hidden');
                methodField.setAttribute('name', '_method');
                methodField.setAttribute('value', 'PUT');
                serviceForm.appendChild(methodField);
            }
        });
    });
</script>    
<script>
    function closeAllModals() {
        const openModals = document.querySelectorAll('.modal.show');
        openModals.forEach(modal => {
            const modalInstance = bootstrap.Modal.getInstance(modal);
            if (modalInstance) {
                modalInstance.hide();
            }
        });
    }

    document.getElementById('useSearch').addEventListener('click', function () {
        closeAllModals();
        const findRecordModal = new bootstrap.Modal(document.getElementById('findRecordModal'));
        findRecordModal.show();
    });

    document.getElementById('addSearch').addEventListener('click', function () {
        closeAllModals();
        const findRecordModal = new bootstrap.Modal(document.getElementById('findRecordModal'));
        findRecordModal.show();
    });

    document.getElementById('addBtn').addEventListener('click', function () {
        closeAllModals();
        const addRecord = new bootstrap.Modal(document.getElementById('addRecord'));
        addRecord.show();
    });
</script>

<script>
    $(document).ready(function () {
        $('#findDeceasedBtn').on('click', function (event) {
            event.preventDefault();

            let formData = $('#findDeceasedForm').serialize() + '&_token={{ csrf_token() }}';

            $.ajax({
                url: $('#findDeceasedForm').attr('action'),
                type: 'GET',
                data: formData,
                success: function (response) {
                    let content = '';
                    let deceasedFormContent = '';

                    // Check if deceased data is found
                    if (response.deceased && response.deceased.length > 0) {
                        response.deceased.forEach(function (deceased) {
                            if (deceased.userCount >= 3) {
                                content = `
                                    <p class="mx-3 font-header">Deceased Name: <strong>${deceased.first_dname}&nbsp;${deceased.middle_dname}&nbsp;${deceased.last_dname}</strong></p>
                                    <p class="mx-3 font-header">Deceased Birth Date: <strong>${deceased.birth_date}</strong></p>
                                    <p class="mx-3 font-header">Deceased Death Date: <strong>${deceased.death_date}</strong></p>
                                    <p class="mx-3 font-header">Tomb Location: <strong>${deceased.location}</strong></p>
                                    <p class="mx-3 font-header text-danger" style="text-align:justify;">
                                        This deceased record cannot be used. It is currently associated with the maximum number of users (3). Please contact the deceased's family for updates.
                                    </p>
                                `;

                                $('#modalBodyContent').html(content);
                                $('#modal1').modal('show');
                            } else {
                                content = `
                                    <p class="mx-3 font-header">Deceased Name: <strong>${deceased.first_dname} ${deceased.middle_dname} ${deceased.last_dname}</strong></p>
                                    <input type="hidden" name="fdname" value="${deceased.first_dname}">
                                    <input type="hidden" name="mdname" value="${deceased.middle_dname}">
                                    <input type="hidden" name="ldname" value="${deceased.last_dname}">
                                    <p class="mx-3 font-header">Deceased Birth Date: <strong>${deceased.birth_date}</strong></p>
                                    <input type="hidden" name="bdate" value="${deceased.birth_date}">
                                    <p class="mx-3 font-header">Deceased Death Date: <strong>${deceased.death_date}</strong></p>
                                    <input type="hidden" name="ddate" value="${deceased.death_date}">
                                    <p class="mx-3 font-header">Tomb Location: <strong>${deceased.location}</strong></p>
                                    <input type="hidden" name="dlocation" value="${deceased.location}">
                                    <label for="rel" class="form-label mt-3 font-header">Relationship with Deceased</label>
                                    <select name="drelationship" id="rel" class="form-select font-body" required>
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
                                    <p class="mx-3 font-header text-justify">
                                        We've found a matching record for the deceased. Would you like to use this information to proceed?
                                    </p>
                                `;

                                $('#modaluseBodyContent').html(content);
                                $('#useRecord').modal('show');
                            }
                        });
                    } else {
                        $('#modalBodyContent').html('<p class="mx-3 font-header">No deceased information found. Please search again or add a new record.</p>');

                        $('#modal1').modal('show');
                    }
                },
                error: function (xhr) {
                    let errorMessage = xhr.status === 422 
                        ? 'Please complete all required fields before submitting.' 
                        : 'An unexpected error occurred. Please try again.';
                    alert(errorMessage);
                }
            });
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".edit-link").forEach((button) => {
            button.addEventListener("click", function () {
                const id = this.getAttribute("data-id");
                const fname = this.getAttribute("data-fname");
                const mname = this.getAttribute("data-mname");
                const lname = this.getAttribute("data-lname");
                const bdate = this.getAttribute("data-birthdate");
                const ddate = this.getAttribute("data-deathdate");
                const location = this.getAttribute("data-location");

                document.getElementById("did").value = id;
                document.getElementById("showfname").value = fname;
                document.getElementById("showmname").value = mname;
                document.getElementById("showlname").value = lname;
                document.getElementById("showbdate").value = bdate;
                document.getElementById("showddate").value = ddate;
                document.getElementById("showloc").value = location;

                // Trigger the modal
                const editRecordModal = new bootstrap.Modal(document.getElementById("editRecordModal"));
                editRecordModal.show();
            });
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const accountDetailsButton = document.getElementById('accountDetailsButton');
        const deceasedFamilyButton = document.getElementById('deceasedFamilyButton');
        const rentdueButton = document.getElementById('rentdueButton');
        const changePasswordButton = document.getElementById('changePasswordButton');
        const accountDetailsSection = document.getElementById('accountDetailsSection');
        const deceasedFamilySection = document.getElementById('deceasedFamilySection');
        const rentdueSection = document.getElementById('rentdueSection');
        const changePasswordSection = document.getElementById('changePasswordSection');
        const toggleDescriptionButton = document.getElementById('toggleDescriptionButton');
        const toggleDescriptionButton2 = document.getElementById('toggleDescriptionButton2');
        const descriptionText = document.getElementById('descriptionText');
        const descriptionText2 = document.getElementById('descriptionText2');

        function toggleSection(button, section) {
            if (!section.classList.contains('d-none')) {
                section.classList.add('d-none');
                button.classList.remove('active');
            } else {
                [accountDetailsSection, deceasedFamilySection, rentdueSection, changePasswordSection].forEach(sec => sec.classList.add('d-none'));
                [accountDetailsButton, deceasedFamilyButton, rentdueButton, changePasswordButton].forEach(btn => btn.classList.remove('active'));
                section.classList.remove('d-none');
                button.classList.add('active');
            }
        }

        accountDetailsButton.addEventListener('click', function(event) {
            event.preventDefault();
            toggleSection(accountDetailsButton, accountDetailsSection);
        });

        deceasedFamilyButton.addEventListener('click', function(event) {
            event.preventDefault();
            toggleSection(deceasedFamilyButton, deceasedFamilySection);
        });

        rentdueButton.addEventListener('click', function(event) {
            event.preventDefault();
            toggleSection(rentdueButton, rentdueSection);
        });

        changePasswordButton.addEventListener('click', function(event) {
            event.preventDefault();
            toggleSection(changePasswordButton, changePasswordSection);
        });

        toggleDescriptionButton.addEventListener('click', function() {
            descriptionText.classList.toggle('d-none');
            const icon = toggleDescriptionButton.querySelector('i');
            icon.classList.toggle('fa-plus');
            icon.classList.toggle('fa-minus');
        });
        toggleDescriptionButton2.addEventListener('click', function() {
            descriptionText2.classList.toggle('d-none');
            const icon = toggleDescriptionButton.querySelector('i');
            icon.classList.toggle('fa-plus');
            icon.classList.toggle('fa-minus');
        });
    });
</script>

<style>
    .list-group-item {
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    .list-group-item.active {
        transform: translateX(10px);
        background-color: #e9ecef;
        color: black
    }
    .form-control {
        border-radius: 6px;
    }

    .deceased-family-entry {
        border: 1px solid #ccc;
        border-radius: 8px;
        padding: 15px;
        background-color: #ffffff;
    }

    .modal-content {
        border-radius: 15px;
        background-color: #f8f9fa;
    }

    #accountDetailsSection .d-flex > form {
        display: inline;
        margin: 0;
    }
    #accountDetailsSection .d-flex > form button {
        margin-left: 5px;
    }
</style>

@endsection