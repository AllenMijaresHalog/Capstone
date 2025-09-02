<!-- resources/views/layouts/navigation/cemetery-info/about-rcc.blade.php -->
@extends('layouts.landing-page') @section('title', 'About Roman Catholic Cemetery') @section('content')
<style>
    .custom-padding {
        padding-left: 0;
    }

    @media (min-width: 768px) {
        .custom-padding {
            padding-left: 40px;
        }
    }
    img {
        max-width: 100%;
        height: 180px;
        object-fit: cover;
    }
</style>

<hr class="m-0" />
<!-- Header Section -->
<div>
    <h2 class="fw-bold font-header text-center m-3">ROMAN CATHOLIC CEMETERY</h2>
    <hr />
    <div class="mx-5 my-4 d-flex flex-column flex-md-row align-items-center justify-content-between">
        <!-- Image Section -->
        <div class="col-md-6 col-lg-6 order-md-1">
            <img src="images/about.jpg" alt="Cemetery Image" class="img-fluid" />
        </div>
        <!-- Contact Information Section -->
        <div class="col-md-6 col-lg-6 order-md-2 custom-padding">
            <p class="lead fs-5 font-body" style="text-align: justify;">
                <br />
                The Roman Catholic Cemetery (RCC) is a long-standing public cemetery in Dagupan City, serving as the final resting place for over 20,000 remains. It holds significance as a burial ground for the local Catholic community and
                provides an affordable resting place for Dagupenos.
            </p>
            <br />
            <p class="fs-5 fw-bold font-body"><i class="fas fa-phone-alt"></i> For Inquiries → {{ $details->tel_number ?? 'N/A'}}</p>
        </div>
    </div>
</div>
<hr class="m-0" />

<!-- Location Section -->
<div>
    <!-- Left-aligned Title with slight right adjustment -->
    <h3 class="text-left px-5 my-3 font-header fw-bold">Location</h3>
    <hr />
    <div class="mx-5 my-4 d-flex flex-column flex-md-row align-items-center justify-content-between">
        <!-- Content Section with Image and Text -->
        <div class="col-md-6 order-md-1">
            <!-- Image Carousel -->
            <div id="imageCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="images/location1.jpeg" alt="Location Image" class="img-fluid" style="height: 350px; width: 100%;" />
                    </div>
                    <div class="carousel-item">
                        <img src="images/location2.jpeg" alt="Location Image" class="img-fluid" style="height: 350px; width: 100%;" />
                    </div>
                    <div class="carousel-item">
                        <img src="images/location3.jpeg" alt="Location Image" class="img-fluid" style="height: 350px; width: 100%;" />
                    </div>
                    <div class="carousel-item">
                        <img src="images/location4.jpeg" alt="Location Image" class="img-fluid" style="height: 350px; width: 100%;" />
                    </div>
                    <div class="carousel-item">
                        <img src="images/location5.jpeg" alt="Location Image" class="img-fluid" style="height: 350px; width: 100%;" />
                    </div>
                </div>
            </div>
        </div>
        <!-- Text Section -->
        <div class="col-md-6 order-md-2 custom-padding">
            <br />
            <h4 class="fw-bold font-body">Cemetery and Office Location</h4>
            <p class="fs-5 font-body" style="text-align: justify;">
                The Roman Catholic Cemetery is located on Careenan Street, with two cemeteries along the road; the Roman Catholic Cemetery is on the right side. To reach the cemetery office, head towards the Metropolitan Cathedral of St. John the Evangelist. The Parish Office is 270 meters away from the cemetery.
            </p>
        </div>
    </div>
</div>
<hr class="m-0" />

<!-- Cemetery & Office Hours Section -->
<div>
    <h3 class="text-left px-5 my-3 font-header fw-bold">Cemetery & Office Hours</h3>
    <hr />
    <div class="table-responsive mx-auto my-3">
        <table class="table table-bordered text-center w-75 mx-auto my-4">
            <thead>
                <tr class="bg-dark text-white">
                    <th class="py-3 fs-5 fw-bold font-header" colspan="2">Cemetery Services Opening & Closing Hours</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="py-3 fs-6 fw-bold font-body">Cemetery Opening & Closing Hours</td>
                    <td class="py-3 fs-6 font-body">{{ $details->cemetery_hours ?? 'Cemetery hours not available' }}</td>
                </tr>
                <tr>
                    <td class="py-3 fs-6 fw-bold font-body">Parish Office Opening & Closing Hours</td>
                    <td class="py-3 fs-6 font-body">{{ $details->office_hours ?? 'Office hours not available' }}</td>
                </tr>
                <tr>
                    <td class="py-3 fs-6 fw-bold font-body">Parish Office Break Time</td>
                    <td class="py-3 fs-6 font-body">{{ $details->office_break ?? 'Office break hours not available' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
<script>
    var myCarousel = document.querySelector("#imageCarousel");
    var carousel = new bootstrap.Carousel(myCarousel, {
        interval: 3000,
        pause: false,
    });
</script>