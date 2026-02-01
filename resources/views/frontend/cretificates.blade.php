@extends('layouts.frontend-2')
@section('title','Certificates')

@section('content')
<!-- Hero (Certificates) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $cover = $allCoverImages
            ->where('name', 'certificates')->where('status', 1)->first()
            ?? $allCoverImages->where('name', 'about_us')->where('status', 1)->first();
      @endphp

      @if ($cover && $cover->cover_image)
         <img src="{{ asset('storage/' . $cover->cover_image) }}" alt="Certificates">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Certificates">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">Official Recognitions & Certificates</span>
         <h1 class="page-header__title">Our Credentials</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Certificates</li>
         </ol>
      </nav>
   </div>
</section>

<div class="main-content pt-0">
    <section class="s-our-certificates tf-py-120">
        <div class="tf-container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="certificate-grid">

                        @foreach ($certificates as $cert)
                        <div class="certificate-card"
                             data-image="{{ $cert['image'] }}"
                             data-title="{{ $cert['title'] }}"
                             data-authority="{{ $cert['authority'] }}"
                             data-description="{{ $cert['description'] }}">
                            <div class="card-thumbnail" style="background-image: url('{{ $cert['thumbnail'] }}');"></div>
                            <div class="card-content">
                                <h4 class="card-title">{{ $cert['title'] }}</h4>
                                <p class="card-authority">{{ $cert['authority'] }}</p>
                                <div class="view-button">View Certificate</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div id="certificate-lightbox" class="certificate-lightbox">
    <span class="lightbox-close">&times;</span>
    <div class="lightbox-content">
        <div class="lightbox-image-wrapper">
            <div id="lightbox-image" class="lightbox-image">
                </div>
        </div>
        <div class="lightbox-details">
            <h3 id="lightbox-title"></h3>
            <p><strong>Issuing Authority:</strong> <span id="lightbox-authority"></span></p>
            <hr>
            <p id="lightbox-description"></p>
            <div class="copyright-notice">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved. Unauthorized duplication or distribution is prohibited.
            </div>
        </div>
    </div>
</div>
@endsection
@push('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const lightbox = document.getElementById('certificate-lightbox');
    if (!lightbox) return;

    const certificateCards = document.querySelectorAll('.certificate-card');
    const closeBtn = document.querySelector('.lightbox-close');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxTitle = document.getElementById('lightbox-title');
    const lightboxAuthority = document.getElementById('lightbox-authority');
    const lightboxDescription = document.getElementById('lightbox-description');

    certificateCards.forEach(card => {
        card.addEventListener('click', function() {
            // Populate lightbox with data from the card's data attributes
            lightboxImage.style.backgroundImage = `url('${this.dataset.image}')`;
            lightboxTitle.textContent = this.dataset.title;
            lightboxAuthority.textContent = this.dataset.authority;
            lightboxDescription.textContent = this.dataset.description;

            // Show the lightbox
            lightbox.style.display = 'flex';
        });
    });

    // Function to close the lightbox
    function closeLightbox() {
        lightbox.style.display = 'none';
    }

    // Close lightbox when clicking the close button or the background overlay
    closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    // --- SECURITY MEASURES ---

    // 1. Disable right-click context menu on the entire lightbox
    lightbox.addEventListener('contextmenu', function(e) {
        e.preventDefault();
    });

    // 2. Disable dragging for the image (already handled with CSS `user-drag: none;` but this is a fallback)
    lightboxImage.addEventListener('dragstart', function(e) {
        e.preventDefault();
    });

});
</script>
@endpush
@push('style')
<style>
    /*-----------------------------
    Certificate Grid
------------------------------*/
.s-our-certificates {
    background-color: #f9f9f9;
}

.certificate-grid {
    display: grid;
    /* This creates two equal columns with a gap */
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
    margin-top: 60px;
}

/* For screens smaller than 768px (tablets/phones), stack them in one column */
@media (max-width: 767px) {
    .certificate-grid {
        grid-template-columns: 1fr;
    }
}
.certificate-card {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.certificate-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.card-thumbnail {
    /* Height increased from 200px to 250px */
    height: 350px;
    background-size: cover;
    background-position: center;
    border-bottom: 1px solid #eee;
}

.card-content {
    padding: 20px;
}

.card-title {
    /* font-size: rem; */
    font-weight: 600;
    margin-bottom: 5px;
    color: var(--primary); /* Using your theme's primary color */
}

.card-authority {
    font-size: 1.5rem;
    color: #777;
    margin-bottom: 15px;
}

.view-button {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--secondary); /* Using your theme's secondary color */
    transition: color 0.3s ease;
}

.certificate-card:hover .view-button {
    text-decoration: underline;
}

/*-----------------------------
    Secure Lightbox
------------------------------*/
.certificate-lightbox {
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.85);
    display: none; /* Hidden by default */
    align-items: center;
    justify-content: center;
    padding: 20px;
    -webkit-user-select: none; /* Safari */
    -ms-user-select: none; /* IE 10+ */
    user-select: none; /* Standard */
}

.lightbox-content {
    display: flex;
    flex-direction: column;
    max-width: 1200px;
    width: 100%;
    max-height: 95vh;
    animation: zoomIn 0.4s ease-out;
}

@media (min-width: 1024px) {
    .lightbox-content {
        flex-direction: row;
    }
}

.lightbox-image-wrapper {
    flex: 2; /* Takes 2/3 of the space on larger screens */
    background: #111;
    padding: 20px;
    border-radius: 8px 8px 0 0;
}
@media (min-width: 1024px) {
    .lightbox-image-wrapper {
        border-radius: 8px 0 0 8px;
    }
}

.lightbox-image {
    width: 100%;
    height: 100%;
    min-height: 60vh;
    background-size: contain;
    background-position: center;
    background-repeat: no-repeat;
    position: relative;
    /* Disable dragging */
    -webkit-user-drag: none;
    -khtml-user-drag: none;
    -moz-user-drag: none;
    -o-user-drag: none;
    user-drag: none;
}

/* THE WATERMARK - Add your logo here */
.lightbox-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('{{ asset("frontend/assets/images/logo-watermark.png") }}'); /* IMPORTANT: Create a semi-transparent version of your logo */
    background-repeat: space;
    background-size: 150px;
    opacity: 0.1; /* Adjust opacity as needed */
    pointer-events: none; /* Allows clicks to pass through if ever needed */
}


.lightbox-details {
    flex: 1; /* Takes 1/3 of the space */
    background-color: #fff;
    padding: 30px;
    overflow-y: auto;
    border-radius: 0 0 8px 8px;
}
@media (min-width: 1024px) {
    .lightbox-details {
        border-radius: 0 8px 8px 0;
    }
}

.lightbox-details h3 {
    margin-top: 0;
    color: var(--primary);
}

.copyright-notice {
    margin-top: 25px;
    padding-top: 15px;
    border-top: 1px solid #eee;
    font-size: 0.8rem;
    color: #999;
}

.lightbox-close {
    position: absolute;
    top: 15px;
    right: 35px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    transition: 0.3s;
    cursor: pointer;
}

.lightbox-close:hover,
.lightbox-close:focus {
    color: #bbb;
    text-decoration: none;
}

@keyframes zoomIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
</style>

<script>
  // Disables right-clicking on the entire page
  document.addEventListener('contextmenu', event => event.preventDefault());
</script>
@endpush
