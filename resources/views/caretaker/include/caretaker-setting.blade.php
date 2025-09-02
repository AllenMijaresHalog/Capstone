<!-- resources/views/layouts/include/caretakers-setting.blade.php -->
@extends('caretaker.caretakers-layout') @section('title', 'Setting & Privacy') @section('content')
<!-- Error Handling -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show shadow" role="alert">
    <p class="font-header m-0" style="text-align: justify;"><strong>Success!</strong> {{ session('success') }}</p>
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
    <p class="font-header m-0" style="text-align: justify;">{{ session('exception_error') }}</p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<!-- Content -->
<div class="d-flex justify-content-between align-items-center mb-3 w-100">
    <h2 class="fw-bold font-header p-0 m-0 fs-3">Account Setting</h2>
</div>
<div>
    <div class="card w-100">
        <div class="card-body">
            <ul class="nav nav-tabs text-center" id="accountTab" role="tablist" style="width: 100%;">
                <li class="nav-item flex-fill">
                    <a class="nav-link text-dark font-header active" style="font-size: 18px;" id="account-details-tab" data-bs-toggle="tab" href="#account-details" role="tab" aria-controls="account-details" aria-selected="true">
                        Account Details
                    </a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link text-dark font-header" style="font-size: 18px;" id="password-details-tab" data-bs-toggle="tab" href="#password-details" role="tab" aria-controls="password-details" aria-selected="false">
                        Change Password
                    </a>
                </li>
            </ul>
            <hr class="m-0" />
            <div class="tab-content mt-3" id="accountTabContent">
                <div class="tab-pane fade show active" id="account-details" role="tabpanel" aria-labelledby="account-details-tab">
                    <form id="rcc-info-form" action="{{ route('caretaker.setting.details') }}" method="POST" enctype="multipart/form-data" class="needs-validation">
                        @csrf
                        <div class="mb-4 mx-3">
                            <label class="form-label font-header" style="font-size: 19px;" for="username">Username</label>
                            <input type="text" class="form-control font-body" style="font-size: 17px;" id="username" name="username" value="{{Auth::user()->username}}" />
                        </div>

                        <div class="mb-4 mx-3">
                            <label class="form-label font-header" style="font-size: 19px;" for="email">Account Email</label>
                            <input type="text" class="form-control font-body" style="font-size: 17px;" id="email" name="email" value="{{Auth::user()->email}}" />
                        </div>
                        <div class="text-end mb-2">
                            <button type="submit" class="btn btn-primary mx-3 font-header" style="width: 180px;">Save Changes</button>
                        </div>
                    </form>
                </div>

                <div class="tab-pane fade" id="password-details" role="tabpanel" aria-labelledby="password-details-tab">
                    <form id="rcc-info-form" action="{{ route('caretaker.setting.password') }}" method="POST" enctype="multipart/form-data" class="needs-validation">
                        @csrf
                        <div class="mb-4 mx-3">
                            <label class="form-label font-header" style="font-size: 19px;" for="current_password">Current Password</label>
                            <input type="password" class="form-control font-body" style="font-size: 17px;" id="current_password" name="current_password" required />
                        </div>

                        <div class="mb-4 mx-3">
                            <label class="form-label font-header" style="font-size: 19px;" for="password">New Password</label>
                            <input type="password" class="form-control font-body" style="font-size: 17px;" id="password" name="password" required />
                        </div>

                        <div class="mb-4 mx-3">
                            <label class="form-label font-header" style="font-size: 19px;" for="password_confirmation">Confirm Password</label>
                            <input type="password" class="form-control font-body" style="font-size: 17px;" id="password_confirmation" name="password_confirmation" required />
                        </div>

                        <div class="text-end mb-2">
                            <button type="submit" class="btn btn-primary mx-3 font-header" style="width: 180px;">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection