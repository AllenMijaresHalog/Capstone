<!-- resources/views/layouts/include/top-nav.blade.php -->
<!-- Top Navigation Bar -->
<hr class="m-0" />
<style>
    @media (max-width: 991px) {
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            transform: none;
        }
        .dropdown-submenu .dropdown-menu {
            position: absolute !important;
            top: 40% !important;
            left: 50% !important;
            transform: none !important;
        }
        .nav-link,
        .button {
            margin-left: 35px;
        }
        .button {
            margin-top: 8px;
        }
        .sub {
            margin-left: 10px;
        }
        .dropdown-menu {
            width: auto;
            max-width: 240px;
            white-space: nowrap;
            left: 50%;
            transform: translateX(16%);
        }
        .dropdown-sub {
            width: auto;
            max-width: 200px;
            white-space: nowrap;
            left: 20%;
            transform: translateX(5%);
        }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-white bg-white top-nav">
    <div class="container">
        <button class="navbar-toggler d-block d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel" style="width: 360px;">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title font-header ms-4 mt-2 fw-bold" id="offcanvasNavbarLabel">RCC</h5>
                <button type="button" class="btn-close text-reset fw-bold me-3" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link font-header" style="{{ request()->routeIs('home') ? 'font-weight: bold;' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>

                    <!-- Cemetery Info Dropdown -->
                    <li class="nav-item dropdown">
                        <a
                            class="nav-link dropdown-toggle font-header"
                            href="#"
                            id="cemeteryDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            style="{{ request()->is('about-rcc') || request()->is('available-services') || request()->is('available-tomb') || request()->is('burial-space') || request()->is('tomb-niche-care') ? 'font-weight: bold;' : '' }}"
                        >
                            Cemetery Info
                        </a>
                        <ul class="dropdown-menu m-0" aria-labelledby="cemeteryDropdown" style="font-size: 18px;">
                            <li class="sub"><a href="{{route('about-rcc')}}" class="dropdown-item font-header mb-1" style="{{ request()->routeIs('about-rcc') ? 'font-weight: bold;' : '' }}">About RCC</a></li>
                            <hr class="m-0" />
                            <li class="sub"><a href="{{route('available-services')}}" class="dropdown-item font-header mb-1" style="{{ request()->routeIs('available-services') ? 'font-weight: bold;' : '' }}">Available Services</a></li>
                            <hr class="m-0" />
                            <li class="sub"><a href="{{route('available-tomb')}}" class="dropdown-item font-header style=" {{ request()->routeIs('available-tomb') ? 'font-weight: bold;' : '' }}">Available Tomb</a></li>
                            <hr class="m-0" />
                            <li class="sub"><a href="{{route('burial-space')}}" class="dropdown-item font-header" style="{{ request()->routeIs('burial-space') ? 'font-weight: bold;' : '' }}">Burial Space</a></li>
                            <hr class="m-0" />
                            <li class="sub"><a href="{{route('tomb-niche-care')}}" class="dropdown-item font-header mt-1" style="{{ request()->routeIs('tomb-niche-care') ? 'font-weight: bold;' : '' }}">Tomb & Niche Care</a></li>
                        </ul>
                    </li>
                    <!-- Cost Estimator -->
                    <li class="nav-item">
                        <a class="nav-link font-header" style="{{ request()->routeIs('cost') ? 'font-weight: bold;' : '' }}" href="{{route('cost')}}">Cost Estimator</a>
                    </li>
                    <!-- Services Dropdown -->
                    <li class="nav-item dropdown">
                        <a
                            class="nav-link dropdown-toggle font-header"
                            href="#"
                            id="servicesDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            style="{{ request()->routeIs('list.funeral') || request()->routeIs('funeral_homes') || request()->routeIs('flower_shop') || request()->routeIs('') ? 'font-weight: bold;' : '' }}"
                        >
                            Services
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="servicesDropdown" style="font-size: 18px;">
                            <!-- Burial Info Submenu -->
                            <li class="dropdown-submenu sub">
                                <a class="dropdown-item dropdown-toggle font-header mb-1" style="{{ request()->routeIs('list.funeral') || request()->routeIs('funeral_homes') ? 'font-weight: bold;' : '' }}" href="#">Burial Info</a>
                                <ul class="dropdown-menu dropdown-sub" style="font-size: 18px;">
                                    <li><a class="dropdown-item font-header mb-1" style="{{ request()->routeIs('list.funeral') ? 'font-weight: bold;' : '' }}" href="{{route('list.funeral')}}">List of Funerals</a></li>
                                    <hr class="m-0" />
                                    <li><a class="dropdown-item font-header mt-1" style="{{ request()->routeIs('funeral_homes') ? 'font-weight: bold;' : '' }}" href="{{route('funeral_homes')}}">Funeral Homes</a></li>
                                </ul>
                            </li>
                            <hr class="m-0" />
                            <li class="sub"><a class="dropdown-item font-header" style="{{ request()->routeIs('flower_shop') ? 'font-weight: bold;' : '' }}" href="{{route('flower_shop')}}">Flower Delivery</a></li>
                            <hr class="m-0" />
                            <li class="sub"><a class="dropdown-item font-header" style="{{ request()->routeIs('tomb_cleaning') ? 'font-weight: bold;' : '' }}" href="{{route('tomb_cleaning')}}">Tomb Cleaning</a></li>
                        </ul>
                    </li>
                    <!-- Remains Removal Info -->
                    <li class="nav-item">
                        @auth
                        <a class="nav-link font-header" style="{{ request()->routeIs('remains-removal') ? 'font-weight: bold;' : '' }}" href="{{ route('remains-removal') }}">
                            Remains Removal Info
                        </a>
                        @else
                        <a class="nav-link font-header" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#authModal">
                            Remains Removal Info
                        </a>
                        @endauth
                    </li>
                    <li class="nav-item button">
                        <!-- Partner With Us -->
                        <a href="{{route('partner')}}" class="btn btn-outline-dark font-header ms-2 mt-1">Partner with Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-header fw-bold" id="authModalLabel">Login Required</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="font-body ms-3 my-0" style="font-size: 17px;">Please log in to access the Remains Removal Info.</p>
                </div>
                <div class="modal-footer">
                    <a href="{{ route('login') }}" class="btn btn-primary me-4 w-25 font-header">Login</a>
                </div>
            </div>
        </div>
    </div>
</nav>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const submenus = document.querySelectorAll(".dropdown-submenu > a");
        submenus.forEach(function (submenu) {
            submenu.addEventListener("click", function (e) {
                const nextMenu = this.nextElementSibling;
                if (nextMenu) nextMenu.classList.toggle("show");
                e.preventDefault();
                e.stopPropagation();
            });
        });

        document.addEventListener("click", function () {
            document.querySelectorAll(".dropdown-submenu .dropdown-menu.show").forEach(function (menu) {
                menu.classList.remove("show");
            });
        });
    });
</script>