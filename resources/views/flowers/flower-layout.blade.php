
<!-- resources/views/admin/admin-layout.blade.php -->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>@yield('title', 'Roman Catholic Cemetery')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <style>
            .header-landpage {
                position: sticky;
                top: 0;
                z-index: 1000;
                background-color: white;
            }
            .sidebar {
                position: sticky;
                top: 1px;
            }
        </style>
    </head>
    <body>
        <div class="container-fluid px-3 px-sm-5 py-2 bg-white d-flex justify-content-between align-items-center header-landpage">
            <!-- Text on the left with Burger -->
            <div class="d-flex align-items-center">
                <button class="btn btn-light d-block d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenuMobile" aria-controls="sidebarMenuMobile" aria-expanded="false" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <!-- RCC Text -->
                <p class="fs-3 mb-0 font-rcc d-none d-sm-block">
                    <a href="{{ route('home') }}" class="text-dark" style="text-decoration: none;">ROMAN CATHOLIC CEMETERY</a>
                </p>
                <p class="fs-3 mb-0 font-rcc d-block d-sm-none">
                    <a href="{{ route('home') }}" class="text-dark" style="text-decoration: none;">RCC</a>
                </p>
            </div>
            <!-- Icons on the right -->
            <div class="d-flex align-items-center">
                <!-- User Icon with Dropdown -->
                <div class="dropdown">
                    <a href="#" class="icon-link dropdown-toggle me-3" style="text-decoration: none;" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-regular fa-user"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <!-- Username -->
                        <li>
                            @if (Auth::check())
                            <a class="dropdown-item text-center fw-bold mb-2 mt-1 font-rcc" href="#">{{ Auth::user()->username }}</a>
                            @endif
                        </li>
                        <hr class="m-0" />
                        <!-- For Subscription & Setting -->
                        <li>
                            <a class="dropdown-item font-header" href="{{route('flowershop.setting')}}">Subscription & Setting</a>
                        </li>
                        <hr class="m-0" />
                        <!-- For Logout -->
                        <form method="POST" action="{{ route('logout') }}" class="mb-0">
                            @csrf
                            <li>
                                <a class="dropdown-item mt-1 font-header" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Logout
                                </a>
                            </li>
                        </form>
                    </ul>
                </div>
            </div>
        </div>
        <hr class="m-0" />
        <div class="d-flex">
            <!-- Sidebar -->
            <nav id="sidebarMenu" class="sidebar bg-white p-3 collapse d-none d-md-block" style="width: 300px; height: 100vh; border: 1px #e8e4c9 solid;">
                <ul class="nav flex-column">
                    <li class="nav-item mb-2 font-header ms-2 fw-bold" style="font-size:18px;">
                        <a class="nav-link text-dark" href="{{ route('flowershop.dashboard') }}">
                            <i class="fas fa-th-large"></i>&nbsp; Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-2 font-header ms-2 fw-bold" style="font-size:18px;">
                        <a class="nav-link text-dark" href="{{ route('flowershop.details') }}">
                            <i class="fas fa-edit"></i>&nbsp; Shop Details
                        </a>
                    </li>
                    <li class="nav-item mb-2 font-header ms-2 fw-bold" style="font-size:18px;">
                        <a class="nav-link text-dark" href="{{route('flowershop.payment')}}">
                            <i class="fas fa-wallet"></i></i>&nbsp; Payment Method
                        </a>
                    </li>
                    <li class="nav-item mb-2 font-header ms-2 fw-bold" style="font-size:18px;">
                        <a class="nav-link text-dark" href="{{route('flowershop.flowers.index')}}">
                            <i class="fa-solid fa-seedling"></i>&nbsp; Flowers
                        </a>
                    </li>
                    <li class="nav-item mb-2 font-header ms-2 fw-bold" style="font-size:18px;">
                        <a class="nav-link text-dark" href="{{route('flowershop.order')}}">
                            <i class="fa-solid fa-shopping-cart"></i>&nbsp; Orders
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- Sidebar -->
            <div id="sidebarMenuMobile" class="offcanvas offcanvas-start bg-white p-3 d-block d-md-none" tabindex="-1" style="width: 300px; border: 1px #e8e4c9 solid;">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title font-header fw-bold">Menu</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2 font-header ms-2 fw-bold" style="font-size:18px;">
                            <a class="nav-link text-dark" href="{{ route('flowershop.dashboard') }}">
                                <i class="fas fa-th-large"></i>&nbsp; Dashboard
                            </a>
                        </li>
                        <li class="nav-item mb-2 font-header ms-2 fw-bold" style="font-size:18px;">
                            <a class="nav-link text-dark" href="{{ route('flowershop.details') }}">
                                <i class="fas fa-edit"></i>&nbsp; Shop Details
                            </a>
                        </li>
                        <li class="nav-item mb-2 font-header ms-2 fw-bold" style="font-size:18px;">
                            <a class="nav-link text-dark" href="{{route('flowershop.payment')}}">
                                <i class="fas fa-wallet"></i></i>&nbsp; Payment Method
                            </a>
                        </li>
                        <li class="nav-item mb-2 font-header ms-2 fw-bold" style="font-size:18px;">
                            <a class="nav-link text-dark" href="{{route('flowershop.flowers.index')}}">
                                <i class="fa-solid fa-seedling"></i>&nbsp; Flowers
                            </a>
                        </li>
                        <!-- Updated Orders Link with FontAwesome Icon -->
                        <li class="nav-item mb-2 font-header ms-2 fw-bold" style="font-size:18px;">
                            <a class="nav-link text-dark" href="{{route('flowershop.order')}}">
                                <i class="fa-solid fa-shopping-cart"></i>&nbsp; Orders
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- Main Content -->
            <div class="container-fluid flex-grow-1 p-4">
                @yield('content')
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
        @stack('scripts')
    </body>
</html>