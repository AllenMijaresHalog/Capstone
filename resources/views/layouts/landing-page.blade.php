<!-- resources/views/layouts/landing-page.blade.php -->
<!-- Landing Page -->
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <title>@yield('title', 'Roman Catholic Cemetery')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
        <link rel="apple-touch-icon" type="image/png" href="" />
    </head>
    <body>
        <!-- Header for Landing -->
        @if (Auth::check()) @php $user = Auth::user(); @endphp @if ($user->role === 'Customer')
        <!-- Header for Customer -->
        @include('customer.include.top-header') @elseif ($user->role === 'Admin')
        <!-- Header for Admin -->
        @include('admin.include.top-header') @elseif ($user->role === 'Caretaker')
        <!-- Header for Caretaker -->
        @include('caretaker.include.top-header') @elseif ($user->role === 'Funeral')
        <!-- Header for Funeral -->
        @include('funeral.include.top-header') @elseif ($user->role === 'Flower')
        <!-- Header for Flower -->
        @include('flowers.include.top-header') @endif @else
        <!-- Header for Visitors -->
        @include('visitors.include.top-header') @endif

        <!-- Top Nav Bar -->
        @include('layouts.include.top-nav')
        <!-- Main Content -->
        @yield('content')
        <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' });" id="scrollToTopBtn" class="scroll-to-top">
            <i class='fas fa-arrow-up'></i>
        </button>
        <!-- Footer-->
        @include('layouts.include.footer')
    </body>
</html>
<style>
    .scroll-to-top {
        position: fixed;
        bottom: 40px;
        right: 30px;
        background-color: black;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 50%;
        cursor: pointer;
        z-index: 2000;
        font-size: 18px;
        display: none; 
    }
</style>
    
<script>
    window.onscroll = function() {
        const scrollToTopBtn = document.getElementById("scrollToTopBtn");
        if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
            scrollToTopBtn.style.display = "block";
        } else {
            scrollToTopBtn.style.display = "none"; 
        }
    };
</script>