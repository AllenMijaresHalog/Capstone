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
        <!-- Notification Icon -->
        <div class="dropdown">
            <a href="{{ route('home') }}" class="icon-link me-3 position-relative" id="notification-bell" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-bell" style="font-size: 1.5rem;"></i>
                @if($rents->where('notif', '2')->count() > 0)
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">New notifications</span>
                    </span>
                @endif
            </a>            
            <ul class="dropdown-menu dropdown-menu-end p-0 shadow" aria-labelledby="notification-bell" style="width: 200px;">
                @php
                    $hasNotifications = $rents->contains(function ($rent) {
                        return $rent->notif == '2';
                    });
                @endphp
            
                @if ($hasNotifications)
                    @foreach ($rents as $rent)
                        @if ($rent->notif == '2') 
                            <li class="list-group-item list-group-item-action d-flex align-items-start p-3 pb-1">
                                <div class="flex-grow-1">
                                    <p class="font-header fw-bold m-0 p-0 pb-1 small" style="text-align: justify">Deceased family : {{ $rent->deceased->first_dname }} {{ $rent->deceased->middle_dname }} {{ $rent->deceased->last_dname }}</p>
                                    <p class="mb-0 font-body fw-bold text-muted small" style="text-align: justify">
                                        @if ($rent->status == '3') 
                                            Your family member's tomb will expire next year. Please be reminded to pay.
                                        @elseif ($rent->status == '2') 
                                            Your family member's tomb will expire in 1 month. Please be reminded to pay.
                                        @elseif ($rent->status == '1') 
                                            Your family member's tomb will expire tomorrow. Please be reminded to pay.
                                        @elseif ($rent->status == '0') 
                                            Your family member's tomb will expire today. Please be reminded to pay.
                                        @endif
                                    </p>
                                    <hr class="my-2">
                                </div>
                            </li>
                        @endif
                    @endforeach
                @else
                    <li class="list-group-item text-center py-3 text-muted font-body fw-bold small">
                        <i class="bi bi-bell-slash-fill me-2"></i>
                        No rent due for today.
                    </li>
                @endif
            </ul>                   
        </div>

        <!-- User Icon with Dropdown -->
        <div class="dropdown">
            <a href="#" class="icon-link dropdown-toggle me-3" style="text-decoration: none" id="userDropdown" role="button" 
               data-bs-toggle="dropdown" aria-expanded="false">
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
                <!-- For Tracking status -->
                <li>
                    <a class="dropdown-item mb-1 font-header" href="{{route('flower.order')}}">Orders & Services Status</a>
                </li>
                <hr class="m-0" />
                <!-- For Account setting -->
                <li>
                    <a class="dropdown-item font-header" href="{{route('customer.settings')}}">Account Setting</a>
                </li>
                <hr class="m-0" />
                <!-- For Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <li>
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