<!-- resources/views/layouts/include/news-updates.blade.php -->
<!-- Important News Section -->
<style>
    @media (max-width: 1024px) {
        .news-item,
        .news-grid-item {
            flex: 0 0 calc(50% - 20px);
        }
    }
    @media (max-width: 992px) {
        #prev-news,
        #next-news {
            margin: 0 5px;
            position: static;
            left: -30px;
            right: -30px;
        }
    }
    @media (max-width: 768px) {
        .news-item,
        .news-grid-item {
            flex: 0 0 calc(100% - 20px);
        }
        .news-carousel-wrapper {
            max-width: 100%;
        }
    }
    @media (max-width: 576px) {
        #prev-news,
        #next-news {
            margin: 0 5px;
            position: static;
            left: -30px;
            right: -30px;
        }
        .news-carousel-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
    }
    .pagination .page-link {
        color: black;
        background-color: white;
        border: 1px solid #ddd;
        border-radius: 50%;
        padding: 8px 15px;
        font-size: 18px;
    }
    .pagination .active .page-link {
        background-color: black;
        color: white !important;
        border-color: black;
    }
    .pagination .page-link span {
        display: none;
    }
</style>

<hr class="mb-0" />
<section id="important-news" style="position: relative;">
    <h2 class="text-center text-dark px-5 m-3 font-header fw-bold">Important News & Updates</h2>
    <hr class="m-0" />
    <div class="py-4">
        <div class="news-carousel-wrapper d-flex align-items-center">
            <!-- Previous Button -->
            <button id="prev-news" class="carousel-nav btn me-3">
                <i class="fas fa-chevron-left"></i>
            </button>

            <!-- News Carousel -->
            <div class="news-carousel flex-grow-1 d-flex flex-wrap justify-content-center">
                @if(isset($important) && $important->isNotEmpty()) @foreach($important as $announcement)
                <div
                    class="news-item"
                    data-date="{{ $announcement->created_at?->format('F d, Y') ?? 'Date Unavailable' }}"
                    data-title="{{ e($announcement->announce_title ?? 'Title Unavailable') }}"
                    data-description="{{ e($announcement->content ?? 'Description Unavailable') }}"
                    data-bs-toggle="modal"
                    data-bs-target="#newsModal"
                    data-announcement-img="{{ $announcement->image ?? '' }}"
                >
                    @if(!empty($announcement->image))
                    <img src="{{ asset('images/announcements/' . $announcement->image) }}" alt="{{ e($announcement->announce_title ?? 'No Image Available') }}" class="img-fluid" />
                    @else
                    <p class="text-center font-body">Image Unavailable</p>
                    @endif

                    <div class="news-info pb-0">
                        <h3 class="fw-body font-header">{{ $announcement->announce_title ?? 'Title Unavailable' }}</h3>
                        <p class="m-0 font-body">{{ $announcement->created_at?->format('F d, Y') ?? 'Date Unavailable' }}</p>
                    </div>
                </div>
                @endforeach @else
                <div class="text-center text-muted fs-6 fw-bold font-header">
                    No important news and updates available at this time.
                </div>
                @endif
            </div>

            <!-- Next Button -->
            <button id="next-news" class="carousel-nav btn ms-3">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<hr class="m-0" />

<!-- News & Updates Section -->
<section class="m-0">
    <h2 class="text-center text-dark px-5 m-3 font-header fw-bold">News & Updates</h2>
    <hr class="m-0" />
    <br />

    <!-- Month Navigation -->
    <div class="month-navigation text-center mb-4">
        <form method="GET" action="{{ route('home') }}">
            <select name="showType" class="form-select d-inline-block w-auto fw-bold font-header text-center" 
                    style="font-size: 18px;" onchange="this.form.submit()">
                <option value="{{ date('m') }}">This Month's News</option>
                @foreach(range(1, 12) as $month)
                    <option value="{{ str_pad($month, 2, '0', STR_PAD_LEFT) }}" 
                            {{ request('showType') == str_pad($month, 2, '0', STR_PAD_LEFT) ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::createFromDate(null, $month)->format('F') }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- News Grid -->
    <div class="news-grid d-flex flex-wrap justify-content-center">
        @forelse($announcements as $announcement)
        <div
            class="news-grid-item mb-3"
            data-month="{{ $announcement->created_at?->format('F') ?? 'Unknown Month' }}"
            data-date="{{ $announcement->created_at?->format('F d, Y') ?? 'Unknown Date' }}"
            data-title="{{ e($announcement->announce_title ?? 'Title Unavailable') }}"
            data-description="{{ e($announcement->content ?? 'Description Unavailable') }}"
            data-bs-toggle="modal"
            data-bs-target="#newsModal"
            data-announcement-img="{{ $announcement->image ?? '' }}"
        >
            @if(!empty($announcement->image))
            <img src="{{ asset('images/announcements/' . $announcement->image) }}" alt="{{ e($announcement->announce_title ?? 'No Image Available') }}" class="img-fluid" />
            @else
            <p class="text-center font-body">Image Unavailable</p>
            @endif

            <div class="news-info">
                <h3 class="fw-bold font-header">{{ $announcement->announce_title ?? 'Title Unavailable' }}</h3>
                <p class="font-body">Date: {{ $announcement->created_at?->format('F d, Y') ?? 'Date Unavailable' }}</p>
            </div>
        </div>
        @empty
        <div class="text-center text-muted fs-6 fw-bold font-header">
            No news and updates available at this month.
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-end me-5 mt-3">
        {{ $announcements->appends(request()->input())->links('pagination::bootstrap-4') }}
    </div>
</section>

<!-- Modal -->
<div class="modal fade" id="newsModal" tabindex="-1" aria-labelledby="newsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold font-header" id="newsModalLabel">Date</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- News Image -->
                <img id="newsModalImage" src="" alt="News Image" class="img-fluid mb-3" />
                <!-- News Title and Description -->
                <h4 id="newsModalTitle" class="text-center fw-bold font-header">Title</h4>
                <p id="newsModalDescription" class="mx-3 font-body" style="text-align: justify;">Description</p>
            </div>
        </div>
    </div>
</div>