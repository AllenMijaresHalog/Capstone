<!-- resources/views/layouts/navigation/services/funeral-home-1.blade.php -->
@extends('layouts.landing-page') @section('title', 'Funeral Home') @section('content')
<style>
    .hidden {
        display: none;
    }
    img {
        object-fit: cover;
    }
    .move-right {
        transform: translateX(10px);
        transition: transform 0.3s ease;
    }
</style>
<hr class="m-0" />
<div>
    <h2 class="fw-bold font-header text-center m-3">Funeral Homes in Dagupan City</h2>
    <hr />
</div>
<div class="my-4 mx-5">
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="p-4 bg-light shadow mb-4">
                <p class="fs-5 font-header fw-bold ms-3">{{ $fdetails->name ?? 'Funeral Home'}}</p>
                <hr />
                <p class="font-body fw-bold ms-3">Opening & Closing Hours : </p>
                @if ($fdetails && $fdetails->service_hours)
                <p class="font-body ms-5 ms-md-3 ms-lg-5 mb-2">{{ $fdetails->service_hours }}</p>
                @else
                <p class="text-center font-body fw-bold mt-3">No available closing & opening hours</p>
                @endif
            </div>
            <div class="border bg-light shadow">
                <p class="fs-5 fw-bold ms-3 mb-0 p-3 font-header">Products & Services</p>
                <div class="list-group">
                    <!-- Casket & Urns Link with Toggle -->
                    <a href="#" id="casketUrnsLink" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-top m-0 ps-5 ps-md-3 ps-lg-5 font-body pe-4 py-3 fw-bold" style="font-size: 18px;">
                        Casket & Urns
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <!-- For Purchase Link with Toggle -->
                    <a href="#" id="forPurchaseLink" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-top m-0 ps-5 ps-md-3 ps-lg-5 font-body pe-4 py-3 fw-bold" style="font-size: 18px;">
                        For Purchase
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    <!-- For Rent Link with Toggle -->
                    <a href="#" id="forRentLink" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-top m-0 ps-5 ps-md-3 ps-lg-5 font-body pe-4 py-3 fw-bold" style="font-size: 18px;">
                        For Rent
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <!-- Casket & Urn Types Section (Initially Hidden) -->
            <div id="casketUrnsSection" class="hidden border">
                <!-- Caskets Container -->
                <div class="caskets-container mb-4" style="border: 1px solid grey;">
                    <h5 class="fs-3 font-header fw-bold mx-4 my-3">Caskets</h5>
                    <hr class="m-0" />
                    <div class="row mx-2 mt-4 mb-2" id="casketItems">
                        @forelse($caskets as $casket)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 shadow-sm">
                                <div class="card-img-top" style="height: 150px; overflow: hidden; border-bottom: 1px solid #ddd;">
                                    @if($casket->image)
                                    <img src="{{ Storage::url($casket->image) }}" alt="{{ $casket->name ?? 'No Image Available'}}" class="img-fluid w-100 h-100" style="object-fit: cover;" />
                                    @else
                                    <img src="{{ asset('images/placeholder.png') }}" alt="No Image Available" class="img-fluid w-100 h-100" style="object-fit: cover;" />
                                    @endif
                                </div>
                                <div class="card-body text-center">
                                    <p class="font-body fw-bold text-center m-0 p-0" style="font-size: 18px;">{{ $casket->name ?? 'Casket'}}</p>
                                    <p class="font-body text-center mb-2">₱ {{ number_format($casket->price, 2) ?? '--'}}</p>
                                    <button
                                        class="btn btn-primary btn-sm show-details font-body"
                                        data-name="{{ $casket->name }}"
                                        data-description="{{ $casket->description }}"
                                        data-price="₱{{ number_format($casket->price, 2) }}"
                                        data-image="{{ Storage::url($casket->image) }}"
                                        data-pdescription="{{ $casket->price_description }}"
                                    >
                                        More Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-center font-header fw-bold">No caskets available.</p>
                        @endforelse
                    </div>
                    <div class="text-center" style="display: {{ (isset($caskets) && count($caskets) > 6) ? 'block' : 'none' }};">
                        <button class="btn btn-secondary font-body mb-3" id="showMoreCaskets">Show More</button>
                    </div>
                </div>
                <!-- Urns Container -->
                <div class="urns-container" style="border: 1px solid grey;">
                    <h5 class="fs-3 font-header fw-bold mx-4 my-3">Urns</h5>
                    <hr class="m-0" />
                    <div class="row mx-2 mt-4 mb-2" id="urnItems">
                        @forelse($urns as $urn)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 shadow-sm">
                                <div class="card-img-top" style="height: 150px; overflow: hidden; border-bottom: 1px solid #ddd;">
                                    @if($urn->image)
                                    <img src="{{ Storage::url($urn->image) }}" alt="{{ $urn->name }}" class="img-fluid w-100 h-100" style="object-fit: cover;" />
                                    @else
                                    <img src="{{ asset('images/placeholder.png') }}" alt="No Image Available" class="img-fluid w-100 h-100" style="object-fit: cover;" />
                                    @endif
                                </div>
                                <div class="card-body text-center">
                                    <p class="font-body fw-bold text-center m-0 p-0" style="font-size: 18px;">{{ $urn->name ?? 'Urn'}}</p>
                                    <p class="font-body text-center mb-2">₱ {{ number_format($urn->price, 2) ?? '--'}}</p>
                                    <button
                                        class="btn btn-primary btn-sm show-details font-body"
                                        data-name="{{ $urn->name }}"
                                        data-description="{{ $urn->description }}"
                                        data-price="₱{{ number_format($urn->price, 2) }}"
                                        data-image="{{ Storage::url($urn->image) }}"
                                        data-pdescription="{{ $urn->price_description }}"
                                    >
                                        More Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-center font-header fw-bold">No urns available.</p>
                        @endforelse
                    </div>
                    <div class="text-center" style="display: {{ (isset($urns) && count($urns) > 6) ? 'block' : 'none' }};">
                        <button class="btn btn-secondary font-body mb-3" id="showMoreUrns">Show More</button>
                    </div>
                </div>
            </div>
            <!-- For Purchase Section (Initially Hidden) -->
            <div id="forPurchaseSection" class="hidden border">
                <div class="products-container mb-4" style="border: 1px solid grey;">
                    <h5 class="fs-3 font-header fw-bold mx-4 my-3">Products</h5>
                    <hr class="m-0" />
                    <div class="row mx-2 mt-4 mb-2" id="productItems">
                        @forelse($purchaseProducts as $product)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 shadow-sm">
                                <div class="card-img-top" style="height: 150px; overflow: hidden; border-bottom: 1px solid #ddd;">
                                    @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name ?? 'No Image Available'}}" class="img-fluid w-100 h-100" />
                                    @else
                                    <img src="{{ asset('images/placeholder.png') }}" alt="No Image Available" class="img-fluid w-100 h-100" />
                                    @endif
                                </div>
                                <div class="card-body text-center">
                                    <p class="font-body fw-bold text-center m-0 p-0" style="font-size: 18px;">{{ $product->name ?? 'Product'}}</p>
                                    <p class="font-body text-center mb-2">₱ {{ number_format($product->price, 2) ?? '--'}}</p>
                                    <button
                                        class="btn btn-primary btn-sm show-details font-body"
                                        data-name="{{ $product->name }}"
                                        data-description="{{ $product->description }}"
                                        data-price="₱{{ number_format($product->price, 2) }}"
                                        data-image="{{ Storage::url($product->image) }}"
                                        data-pdescription="{{ $product->price_description }}"
                                    >
                                        More Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-center font-body fw-bold">No products available.</p>
                        @endforelse
                    </div>
                    <div class="text-center" style="display: {{ (isset($purchaseProducts) && count($purchaseProducts) > 6) ? 'block' : 'none' }};">
                        <button class="btn btn-secondary font-body mb-3" id="showMoreProducts">Show More</button>
                    </div>
                </div>
                <!-- Services Container -->
                <div class="services-container" style="border: 1px solid grey;">
                    <h5 class="fs-3 font-header fw-bold mx-4 my-3">Services</h5>
                    <hr class="m-0" />
                    <div class="row mx-2 mt-4 mb-2" id="serviceItems">
                        <!-- Dynamically Rendered Service Items -->
                        @forelse($purchaseServices as $service)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 shadow-sm">
                                <div class="card-img-top" style="height: 150px; overflow: hidden; border-bottom: 1px solid #ddd;">
                                    @if($service->image)
                                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->name ?? 'No Image Available'}}" class="img-fluid w-100 h-100" />
                                    @else
                                    <img src="{{ asset('images/placeholder.png') }}" alt="No Image Available" class="img-fluid w-100 h-100" />
                                    @endif
                                </div>
                                <div class="card-body text-center">
                                    <p class="font-body fw-bold text-center m-0 p-0" style="font-size: 18px;">{{ $service->name ?? 'Service'}}</p>
                                    <p class="font-body text-center mb-2">₱ {{ number_format($service->price, 2) ?? '--'}}</p>
                                    <button
                                        class="btn btn-primary btn-sm show-details font-body"
                                        data-name="{{ $service->name }}"
                                        data-description="{{ $service->description }}"
                                        data-price="₱{{ number_format($service->price, 2) }}"
                                        data-image="{{ Storage::url($service->image) }}"
                                        data-pdescription="{{ $service->price_description }}"
                                    >
                                        More Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-center font-body fw-bold">No services available.</p>
                        @endforelse
                    </div>
                    <div class="text-center" style="display: {{ (isset($purchaseServices) && count($purchaseServices) > 6) ? 'block' : 'none' }};">
                        <button class="btn btn-secondary font-body mb-3" id="showMoreServices">Show More</button>
                    </div>
                </div>
            </div>
            <!-- For Rent Section (Updated to Display Dynamic Data) -->
            <div id="forRentSection" class="hidden border">
                <!-- Products Container -->
                <div class="products-container mb-4" style="border: 1px solid grey;">
                    <h5 class="fs-3 font-header fw-bold mx-4 my-3">Products</h5>
                    <hr class="m-0" />
                    <div class="row mx-2 mt-4 mb-2" id="rentProductItems">
                        <!-- Dynamically Rendered Rent Product Items -->
                        @forelse($rentProducts as $rentProduct)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 shadow-sm">
                                <div class="card-img-top" style="height: 150px; overflow: hidden; border-bottom: 1px solid #ddd;">
                                    @if($rentProduct->image)
                                    <img src="{{ Storage::url($rentProduct->image) }}" alt="{{ $rentProduct->name ?? 'No Image Available'}}" class="img-fluid w-100 h-100" />
                                    @else
                                    <img src="{{ asset('images/placeholder.png') }}" alt="No Image Available" class="img-fluid w-100 h-100" />
                                    @endif
                                </div>
                                <div class="card-body text-center">
                                    <p class="font-body fw-bold text-center m-0 p-0" style="font-size: 18px;">{{ $rentProduct->name ?? 'Product'}}</p>
                                    <p class="font-body text-center mb-2">₱ {{ number_format($rentProduct->price, 2) ?? '--'}}</p>
                                    <button
                                        class="btn btn-primary btn-sm show-details font-body"
                                        data-name="{{ $rentProduct->name }}"
                                        data-description="{{ $rentProduct->description }}"
                                        data-price="₱{{ number_format($rentProduct->price, 2) }}"
                                        data-image="{{ Storage::url($rentProduct->image) }}"
                                        data-pdescription="{{ $rentProduct->price_description }}"
                                    >
                                        More Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-center font-body fw-bold">No rent products available.</p>
                        @endforelse
                    </div>
                    <div class="text-center" style="display: {{ (isset($rentProducts) && count($rentProducts) > 6) ? 'block' : 'none' }};">
                        <button class="btn btn-secondary font-body mb-3" id="showMoreRentProducts">Show More</button>
                    </div>
                </div>
                <!-- Services Container -->
                <div class="services-container" style="border: 1px solid grey;">
                    <h5 class="fs-3 font-header fw-bold mx-4 my-3">Services</h5>
                    <hr class="m-0" />
                    <div class="row mx-2 mt-4 mb-2" id="rentServiceItems">
                        <!-- Dynamically Rendered Rent Service Items -->
                        @forelse($rentServices as $rentService)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 shadow-sm">
                                <div class="card-img-top" style="height: 150px; overflow: hidden; border-bottom: 1px solid #ddd;">
                                    @if($rentService->image)
                                    <img src="{{ Storage::url($rentService->image) }}" alt="{{ $rentService->name ?? 'No Image Available'}}" class="img-fluid w-100 h-100" />
                                    @else
                                    <img src="{{ asset('images/placeholder.png') }}" alt="No Image Available" class="img-fluid w-100 h-100" />
                                    @endif
                                </div>
                                <div class="card-body text-center">
                                    <p class="font-body fw-bold text-center m-0 p-0" style="font-size: 18px;">{{ $rentService->name ?? 'Service'}}</p>
                                    <p class="font-body text-center mb-2">₱ {{ number_format($rentService->price, 2) ?? '--'}}</p>
                                    <button
                                        class="btn btn-primary btn-sm show-details font-body"
                                        data-name="{{ $rentService->name }}"
                                        data-description="{{ $rentService->description }}"
                                        data-price="₱{{ number_format($rentService->price, 2) }}"
                                        data-image="{{ Storage::url($rentService->image) }}"
                                        data-pdescription="{{ $rentService->price_description }}"
                                    >
                                        More Details
                                    </button>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-center font-body fw-bold">No rent services available.</p>
                        @endforelse
                    </div>
                    <div class="text-center" style="display: {{ (isset($rentServices) && count($rentServices) > 6) ? 'block' : 'none' }};">
                        <button class="btn btn-secondary font-body mb-3" id="showMoreRentServices">Show More</button>
                    </div>
                </div>
            </div>

            <div id="defaultImageSection" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                <div class="carousel-inner">
                    @if($fdetails) @php $images = is_array($fdetails->additional_images) ? $fdetails->additional_images : []; @endphp @if(!empty($images)) @foreach($images as $index => $image)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <img src="{{ Storage::url($image) }}" alt="Location Image {{ $index + 1 }}" class="img-fluid" style="height: 475px; width: 100%;" />
                    </div>
                    @endforeach @else @endif @else @endif
                </div>                
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title font-header text-center fw-bold fs-5" id="productModalLabel">Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div> <hr class="m-0">
            <div class="modal-body">
                <div class="text-center mb-4">
                    <img src="" alt="Product Image" id="modalProductImage" class="img-fluid rounded shadow-sm">
                </div>
                <div class="product-info mt-3 px-2">
                    <p class="mb-3 text-right font-body fw-bold">Price:</strong> <span id="modalProductPrice">₱ Price</span></p>
                    <h5 id="modalProductName" class="mb-3 text-center fw-bold font-header" style="font-size: 19px">Product Name</h5>
                    <p id="modalProductDescription" class=" text-muted font-body" style="text-align: justify">Product description will go here.</p>
                    <p class="font-body fw-bold">Price Description : </p>
                    <p id="modalPriceDescription" class=" text-muted font-body" style="text-align: justify">Product price description will go here.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var myCarousel = document.querySelector("#defaultImageSection");
    var carousel = new bootstrap.Carousel(myCarousel, {
        interval: 3000,
        pause: false,
    });

    function hideAllSections() {
        document.getElementById("casketUrnsSection").classList.add("hidden");
        document.getElementById("forPurchaseSection").classList.add("hidden");
        document.getElementById("forRentSection").classList.add("hidden");
        document.getElementById("defaultImageSection").classList.add("hidden");
    }

    function moveButtonRight(activeButton) {
        const buttons = document.querySelectorAll(".list-group-item");
        buttons.forEach((button) => {
            button.classList.remove("move-right");
            button.classList.remove("active");
        });
        activeButton.classList.add("move-right");
        activeButton.classList.add("active");
    }
    function toggleSection(buttonId, sectionId) {
        const button = document.getElementById(buttonId);
        const section = document.getElementById(sectionId);
        const defaultImageSection = document.getElementById("defaultImageSection");

        button.addEventListener("click", function (e) {
            e.preventDefault();

            const isVisible = !section.classList.contains("hidden");

            hideAllSections();

            if (isVisible) {
                section.classList.add("hidden");
                defaultImageSection.classList.remove("hidden");
                button.classList.remove("move-right");
                button.classList.remove("active");
            } else {
                section.classList.remove("hidden");
                defaultImageSection.classList.add("hidden");
                moveButtonRight(button);
            }
        });
    }

    function showDefaultItems(containerId, showMoreButtonId, defaultItems) {
        const container = document.getElementById(containerId);
        const items = container.querySelectorAll(".col-md-6");
        const showMoreButton = document.getElementById(showMoreButtonId);

        for (let i = 0; i < items.length; i++) {
            if (i >= defaultItems) {
                items[i].classList.add("hidden");
            } else {
                items[i].classList.remove("hidden");
            }
        }

        showMoreButton.addEventListener("click", function () {
            const isShowingMore = showMoreButton.textContent === "Show More";
            if (isShowingMore) {
                items.forEach((item) => item.classList.remove("hidden"));
                showMoreButton.textContent = "Show Less";
            } else {
                for (let i = 0; i < items.length; i++) {
                    if (i >= defaultItems) {
                        items[i].classList.add("hidden");
                    }
                }
                showMoreButton.textContent = "Show More";
                container.scrollIntoView({
                    behavior: "smooth",
                });
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        toggleSection("casketUrnsLink", "casketUrnsSection");
        toggleSection("forPurchaseLink", "forPurchaseSection");
        toggleSection("forRentLink", "forRentSection");

        showDefaultItems("casketItems", "showMoreCaskets", 6);
        showDefaultItems("urnItems", "showMoreUrns", 6);
        showDefaultItems("productItems", "showMoreProducts", 6);
        showDefaultItems("serviceItems", "showMoreServices", 6);
        showDefaultItems("rentProductItems", "showMoreRentProducts", 6);
        showDefaultItems("rentServiceItems", "showMoreRentServices", 6);

        document.querySelectorAll(".show-details").forEach((button) => {
            button.addEventListener("click", function () {
                const name = this.getAttribute("data-name");
                const description = this.getAttribute("data-description");
                const price = this.getAttribute("data-price");
                const image = this.getAttribute("data-image");
                const pdescription = this.getAttribute("data-pdescription");

                document.getElementById("modalProductName").textContent = name;
                document.getElementById("modalProductDescription").textContent = description;
                document.getElementById("modalProductPrice").textContent = price;
                document.getElementById("modalProductImage").setAttribute("src", image);
                document.getElementById("modalPriceDescription").textContent = pdescription;

                const productModal = new bootstrap.Modal(document.getElementById("productModal"));
                productModal.show();
            });
        });
    });
</script>
@endsection