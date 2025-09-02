<!-- resources/views/layouts/navigation/home.blade.php -->
@extends('layouts.landing-page') @section('title', 'Home') @section('content')
<div class="fullscreen-banner" style="background-image: url('{{ asset('images/RCC.jpg') }}');">
    <div class="content">
        <h1 class="fw-bold text-white font-header">Roman Catholic Cemetery Website</h1>
        <p class="text-white fs-4 font-header">
            Welcome to the Roman Catholic Cemetery website, your gateway to a variety of cemetery services. Explore our features, including tomb cleaning, flower delivery, remains updates, cost estimation, and more. Manage your needs and
            stay informed with ease.
        </p>
        <!-- Latest News & Updates Button -->
        <a href="#important-news" class="latest-news-button fw-bold font-header">Latest News & Updates <i class="fa-regular fa-circle-down"></i></a>
    </div>
</div>
@include('layouts.include.news-updates') 
<script src="{{ asset('js/news.js') }}"></script>
@endsection