<!-- resources/views/caretaker/side-bar/dashboard.blade.php -->
@extends('caretaker.caretakers-layout') @section('title', 'Dashboard') @section('content')
<!-- Header Section -->
<div>
    <h2 class="fw-bold font-header text-left p-0 m-0 fs-3">Dashboard</h2>
    <hr>
</div>
<div class="row">
    <!-- Pending Orders Card -->
    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">Today | {{date("m-d-Y")}} </p>
                    <h2 class="font-header fw-bold fs-1">{{$pending ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size:19px">Pending Service &nbsp; &nbsp; &nbsp;</p>
                </div>
                <div>
                    <i class="bi bi-cart text-warning me-4" style="font-size: 4.5rem"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Completed Orders Card -->
    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">Today | {{date("m-d-Y")}}</p>
                    <h2 class="font-header fw-bold fs-1">{{$completeToday ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size:19px">Completed Service &nbsp; &nbsp;</p>
                </div>
                <div>
                    <i class="bi bi-cart-check text-success me-4" style="font-size: 4.5rem"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Canceled Orders Card -->
    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">Today | {{date("m-d-Y")}}</p>
                    <h2 class="font-header fw-bold fs-1">{{$cancelled ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size:19px">Cancelled Service &nbsp;</p>
                </div>
                <div>
                    <i class="bi bi-cart-x text-danger me-4" style="font-size: 4.5rem"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Completed Orders Card -->
    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">This Month | {{date("F")}}</p>
                    <h2 class="font-header fw-bold fs-1">{{$completeMonth ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size:19px">Completed Services</p>
                </div>
                <div>
                    <i class="bi bi-cart-check text-success me-4" style="font-size: 4.5rem"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection