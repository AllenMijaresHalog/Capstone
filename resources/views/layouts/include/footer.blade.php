<!-- resources/views/layouts/include/footer.blade.php -->
<!-- Landing page footer -->
<footer class="footer bg-light mt-4 pt-4 pb-0">
    <div class="container px-4 px-md-0">
        <div class="row justify-content-between">
            <!-- Contact Info -->
            <div class="col-12 col-md-6 col-lg-3 mb-3">
                <h5 class="fw-bold font-header fs-4">Contact Info</h5>
                <p class="font-header fs-6">
                    <i class="fa-solid fa-location-dot"></i> 
                    Careenan Street Dagupan City, Pangasinan, 2400
                </p>
                <p class="font-header fs-6">
                    <i class="fa-solid fa-phone"></i> 
                    {{ $details->tel_number ?? 'No contact available' }}
                </p>
                <p class="font-header fs-6">
                    <i class="fa-solid fa-envelope"></i> 
                    {{ $details->rcc_email ?? 'No email address available' }}
                </p>
            </div>

            <!-- Opening and Closing time -->
            <div class="col-12 col-md-6 col-lg-3 mb-3">
                <h5 class="fw-bold font-header fs-4">Operating Hours</h5>
                <p class="font-header fs-6 fw-bold">Cemetery Hours:</p>
                <p class="font-header fs-6">{{ $details->cemetery_hours ?? 'No cemetery hours available' }}</p>
                <p class="font-header fs-6 fw-bold">Office Hours:</p>
                <p class="font-header fs-6">{{ $details->office_hours ?? 'No office hours available' }}</p>
            </div>

            <!-- Helps, Terms, and Privacy -->
            <div class="col-12 col-md-6 col-lg-3 mb-3">
                <h5 class="fw-bold font-header fs-4">Helps, Terms, and Privacy</h5>
                <ul class="list-unstyled">
                    <li>
                        <a class="text-dark font-header fs-6" href="{{route('help-support')}}">Help & Support</a>
                    </li>
                    <li>
                        <a class="text-dark font-header fs-6" href="{{route('term-service')}}">Terms of Service</a>
                    </li>
                    <li>
                        <a class="text-dark font-header fs-6" href="{{route('privacy-policy')}}">Privacy Policy</a>
                    </li>
                </ul>
            </div>

            <!-- About RCC -->
            <div class="col-12 col-md-6 col-lg-3 mb-3">
                <h5 class="fw-bold font-header fs-4">About RCC</h5>
                <ul class="list-unstyled">
                    <li>
                        <a class="text-dark font-header fs-6" href="{{ route('available-services') }}">
                            Available Services
                        </a>
                    </li>
                    <li>
                        <a class="text-dark font-header fs-6" href="{{ route('available-tomb') }}">
                            Available Tomb
                        </a>
                    </li>
                    <li>
                        <a class="text-dark font-header fs-6" href="{{ route('burial-space') }}">
                            Burial Space
                        </a>
                    </li>
                    <li>
                        <a class="text-dark font-header fs-6" href="{{ route('tomb-niche-care') }}">
                            Tomb & Niche Care
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <hr class="mt-0" />

    <!-- Footer Bottom -->
    <div class="footer-bottom mx-3 mx-md-5"> <!-- Add margins for smaller screens -->
        <p class="fw-bold fs-6 mb-1 font-header text-center text-md-start">
            &copy; UdDEV, All rights reserved.
        </p>
    </div>
</footer>
