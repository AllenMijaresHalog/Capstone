@extends('layouts.flowershop-layout')

@section('content')
<div class="container mt-5">
    <!-- Page Title and Subtitle -->
    <div class="mb-4">
        <h1>Flower Shop Name</h1>
        <p class="text-muted">Settings & Privacy</p>
    </div>

    <div class="row">
        <!-- Left Section: Account Overview -->
        <div class="col-md-4">
            <div class="card text-center p-2"> <!-- Reduced padding -->
                <div class="card-body">
                    <img src="https://via.placeholder.com/120" class="rounded-circle mb-3" alt="Account Image"> <!-- Smaller Image -->
                    <h5>Flower Shop Name</h5> <!-- Smaller Heading -->
                    <p class="text-muted fs-6">flowershop@gmail.com</p> <!-- Smaller Text -->
                </div>
            </div>
        </div>

        <!-- Right Section: Tabs for Settings -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <!-- Tab Navigation -->
                    <ul class="nav nav-tabs" id="settingsTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="account-details-tab" data-bs-toggle="tab" href="#account-details" role="tab" aria-controls="account-details" aria-selected="true">Account Details</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="change-password-tab" data-bs-toggle="tab" href="#change-password" role="tab" aria-controls="change-password" aria-selected="false">Change Password</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="terms-of-service-tab" data-bs-toggle="tab" href="#terms-of-service" role="tab" aria-controls="terms-of-service" aria-selected="false">Terms of Service</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="privacy-policy-tab" data-bs-toggle="tab" href="#privacy-policy" role="tab" aria-controls="privacy-policy" aria-selected="false">Privacy Policy</a>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content mt-3" id="settingsTabContent">
                        <!-- Account Details Tab -->
                        <div class="tab-pane fade show active" id="account-details" role="tabpanel" aria-labelledby="account-details-tab">
                            <form>
                                <div class="mb-3">
                                    <label for="accountImage" class="form-label">Account Image</label>
                                    <div class="d-flex flex-column align-items-start">
                                        <!-- Profile Image -->
                                        <img src="https://via.placeholder.com/100" class="rounded-circle mb-3" alt="Account Image">
                                        
                                        <!-- Choose File Input -->
                                        <input type="file" class="form-control mb-2" id="accountImage">
                                        
                                        <!-- Delete Button -->
                                        <button type="button" class="btn btn-danger">Delete</button>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="funeralHomeName" class="form-label">Flower Shop Name</label>
                                    <input type="text" class="form-control" id="funeralHomeName" value="Funeral Home Name">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" value="funeralhome@gmail.com">
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </form>
                        </div>

                        <!-- Change Password Tab -->
                        <div class="tab-pane fade" id="change-password" role="tabpanel" aria-labelledby="change-password-tab">
                            <form>
                                <div class="mb-3">
                                    <label for="currentPassword" class="form-label">Current Password</label>
                                    <input type="password" class="form-control" id="currentPassword">
                                </div>
                                <div class="mb-3">
                                    <label for="newPassword" class="form-label">New Password</label>
                                    <input type="password" class="form-control" id="newPassword">
                                </div>
                                <div class="mb-3">
                                    <label for="confirmPassword" class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control" id="confirmPassword">
                                </div>
                                <button type="submit" class="btn btn-primary">Change Password</button>
                            </form>
                        </div>

                        <!-- Terms of Service Tab -->
                        <div class="tab-pane fade" id="terms-of-service" role="tabpanel" aria-labelledby="terms-of-service-tab">
                            <h5>Terms of Service</h5>
                            <p>Terms of service content goes here.</p>
                        </div>

                        <!-- Privacy Policy Tab -->
                        <div class="tab-pane fade" id="privacy-policy" role="tabpanel" aria-labelledby="privacy-policy-tab">
                            <h5>Privacy Policy</h5>
                            <p>Privacy policy content goes here.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
@endsection