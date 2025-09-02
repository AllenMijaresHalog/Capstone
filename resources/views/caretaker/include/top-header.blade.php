<!-- resources/views/customer/include/top-header.blade.php -->
<!-- Header for Customer -->
<hr class="m-0" />
<div class="container-fluid px-3 px-sm-5 py-2 bg-white d-flex justify-content-between align-items-center header-landpage">
    <!-- Text on the left -->
    <div class="d-flex align-items-center">
        <!-- For Large screen -->
        <p class="fs-3 mb-0 font-rcc d-none d-sm-block">ROMAN CATHOLIC CEMETERY</p>
        <!-- For Small screen -->
        <p class="fs-3 mb-0 font-rcc d-block d-sm-none">RCC</p>
    </div>

    <!-- Icons on the right -->
    <div class="d-flex align-items-center">
        <!-- Map Icon -->
        <a href="{{ route('rcc-map.show') }}" class="icon-link me-3">
            <i class="fa-regular fa-map"></i>
        </a>
        <!-- User Icon with Dropdown -->
        <div class="dropdown">
            <a href="#" class="icon-link dropdown-toggle me-3" style="text-decoration: none" id="userDropdown" role="button" 
               data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-regular fa-user"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <!-- Username -->
                <li>
                    <a class="dropdown-item font-rcc text-center fw-bold mb-2 mt-1" href="{{route('caretaker.dashboard')}}">Caretaker</a>
                </li>                
                <hr class="m-0" />
                <!-- For Setting & Privacy -->
                <li>
                    <a class="dropdown-item font-header" href="{{route('caretaker.setting')}}">Account Setting</a>
                </li>
                <hr class="m-0" />
                <!-- For Logout -->
                <form method="POST" action="{{ route('logout') }}" class="mb-0">
                    @csrf
                    <li >
                        <a class="dropdown-item mt-1 font-header" href="{{ route('logout') }}" 
                        onclick="event.preventDefault(); this.closest('form').submit();">
                            Logout
                        </a>
                    </li>
                </form>
            </ul>
        </div>
    </div>
</div>