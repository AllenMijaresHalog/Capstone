@extends('layouts.landing-page')
@section('title', 'Partner With Us')
@section('content')
<style>
    .partner-section {
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        margin: 0 auto;
    }

    .partner-carousel {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        margin: 0 auto;
        max-width: 1200px;
    }

    .image-container {
        flex: 2;
        height: auto;
    }

    .image-container img {
        width: 100%;
        max-height: 350px;
        object-fit: cover;
    }

    .text-container {
        flex: 1;
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: left;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        display: none;
    }

    .carousel-control-prev,
    .carousel-control-next {
        width: 50%; 
        cursor: pointer;
        background: none; 
    }

    @media (max-width: 768px) {
        .partner-carousel {
            flex-direction: column;
            align-items: center;
        }

        .image-container,
        .text-container {
            width: 100%;
        }

        .image-container img {
            max-height: 250px;
        }

        .text-container {
            padding: 10px;
            text-align: center;
        }
    }
</style>

<hr class="m-0">
<!-- Partner With Us Section -->
<div class="partner-section">
    <h2 class="fw-bold font-header text-center m-3">Partner with us</h2>
    <hr>

    <!-- Carousel -->
    <div id="partnerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="partner-carousel">
                    <div class="image-container">
                        <img src="{{ asset('images/partnerwithus.png') }}" alt="Partner Image 1">
                    </div>
                    <div class="text-container">
                        <h5 class="font-header fw-bold">Why Partner With Us?</h5>
                        <p class="font-body" style="text-align: justify">
                            Partnering with our platform allows flower shops and funeral homes to connect with families seeking funeral and cemetery services. With a basic subscription, you can showcase essential details such as your location, contact information, and social media links, making it easy for families to reach you. Premium subscriptions offer advanced features, including detailed product and service listings with images, pricing, and availability. Whether you’re a flower shop offering delivery services or a funeral home providing caskets and urns, our platform helps you connect with your audience effectively and professionally, enhancing visibility, building trust, and growing your reputation as a reliable provider. To partner with us, visit the St. John the Evangelist Cathedral office at the Roman Catholic Cemetery.
                        </p>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="partner-carousel">
                    <div class="image-container">
                        <img src="{{ asset('images/basicsub.png') }}" alt="Partner Image 2">
                    </div>
                    <div class="text-container">
                        <h5 class="font-header fw-bold">Basic Subscription</h5>
                        <p class="font-body" style="text-align: justify">
                            Subscribing to our basic plan allows funeral homes to gain enhanced visibility among a highly targeted and relevant audience. This feature provides an opportunity to display essential business details such as location, email, phone number, and social media links, including Facebook. By partnering with our Roman Catholic Cemetery e-services system, your funeral home can effectively reach families actively searching for funeral-related services. The platform supports businesses specializing in funeral care, making it an ideal space to promote your offerings. Subscribing helps funeral homes build trust, grow their reach, and increase visibility within a trusted network of death care services, bridging the gap between families and the support they need during important moments.
                        </p>
                    </div>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="partner-carousel">
                    <div class="image-container">
                        <img src="{{ asset('images/premiumsub.jpg') }}" alt="Partner Image 3">
                    </div>
                    <div class="text-container">
                        <h5 class="font-header fw-bold">
                            Premium Subscription</h5>
                        <p class="font-body" style="text-align: justify">
                            Our premium plan offers flower shops and funeral homes a platform to showcase and sell their products and services directly within the system. Businesses gain access to a personalized account to list offerings like flower arrangements, delivery services, caskets, and urns with detailed descriptions, pricing, and availability. The premium plan also enables businesses to accept orders and service requests directly, streamlining the process for families in need. This ensures a professional and convenient way to connect with audiences and manage transactions efficiently. By subscribing, businesses maximize visibility, enhance their reputation, and build meaningful connections within a trusted network dedicated to funeral-related services.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#partnerCarousel" data-bs-slide="prev"></button>
        <button class="carousel-control-next" type="button" data-bs-target="#partnerCarousel" data-bs-slide="next"></button>
    </div>
</div>
<hr class="m-0">

<script>
    const partnerCarousel = document.querySelector('#partnerCarousel');
    new bootstrap.Carousel(partnerCarousel, {
        interval: 5000, 
        pause: false 
    });
</script>
@endsection