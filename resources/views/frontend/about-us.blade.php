@extends('layouts.frontend-2')
@section('title','About Us')
@push('style')
<link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/member.css">
<link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/text-editor-custom.css">
@endpush
@section('content')
<style>
   .s-our-history .content-section .heading-section {
   margin-top: 0px !important;
   color: #ffffff;
   }
   .s-our-history .content-section .heading-section p {
   width: 625px;
   }
   .heading-section.style-3 .sub-title {
   color: var(--Secondary) !important;
   }
</style>
<style>
.s-history {
    background-color: var(--Bg-16);
    padding-top: 75px;
    padding-bottom: 75px;
    margin-top: 0;
}
.main-history {
    padding-top: 60px;
    padding-bottom: 9px;
    position: relative;
}
.main-history::before {
    content: "";
    position: absolute;
    width: 13px;
    height: 13px;
    border-radius: 50%;
    background-color: var(--Bg-6);
    left: 50%;
    transform: translate(-63%, 0%);
    bottom: 0;
}
.main-history .line {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
}
.main-history .line::after {
    content: "";
    position: absolute;
    width: 1px;
    height: 100%;
    background-color: var(--Bg-7);
    top: 0;
    left: 50%;
    z-index: 1;
    transform: translate(-2px, 0%);
}
.wg-history {
    display: -webkit-box;
    display: -moz-box;
    display: -ms-flexbox;
    display: -webkit-flex;
    display: flex
;
    align-items: center;
    justify-content: center;
    gap: 41px;
    position: relative;
    z-index: 5;
}
.wg-history.mb-50 {
    margin-bottom: 50px;
}
.wg-history .image {
    max-width: 562px;
    width: 100%;
    border-radius: 15px;
    overflow: hidden;
}
.tf-img-hover .hover14::before {
    position: absolute;
    top: 0;
    left: -75%;
    z-index: 2;
    display: block;
    content: "";
    width: 50%;
    height: 100%;
    background: -webkit-linear-gradient(left, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.3) 100%);
    background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.3) 100%);
    -webkit-transform: skewX(-25deg);
    transform: skewX(-25deg);
}
.tf-img-hover .hover14::before {
    position: absolute;
    top: 0;
    left: -75%;
    z-index: 2;
    display: block;
    content: "";
    width: 50%;
    height: 100%;
    background: -webkit-linear-gradient(left, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.3) 100%);
    background: linear-gradient(to right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.3) 100%);
    -webkit-transform: skewX(-25deg);
    transform: skewX(-25deg);
}
.wg-history .year {
    width: 88px;
    height: 88px;
    display: -webkit-box;
    display: -moz-box;
    display: -ms-flexbox;
    display: -webkit-flex;
    display: flex
;
    align-items: center;
    justify-content: center;
    background-color: var(--Bg-6);
    border-radius: 50%;
    -webkit-transition: all 0.3s 
ease;
    -moz-transition: all 0.3s ease;
    -ms-transition: all 0.3s ease;
    -o-transition: all 0.3s ease;
    transition: all 0.3s 
ease;
    flex-shrink: 0;
}
.wg-history .year p {
    -webkit-transition: all 0.3s 
ease;
    -moz-transition: all 0.3s ease;
    -ms-transition: all 0.3s ease;
    -o-transition: all 0.3s ease;
    transition: all 0.3s 
ease;
    color: var(--White);
}
.wg-history .content {
    max-width: 562px;
    width: 100%;
    flex-grow: 1;
}





</style>

<section class="hero aos-init aos-animate" data-aos="fade">
   <div class="hero-bg">
      @php
      $aboutImage = $allCoverImages->where('name','about_us')->where('status',1)->first();
      @endphp
      @if ($aboutImage && $aboutImage->cover_image)
      <img src="{{ asset('storage/'.$aboutImage->cover_image) }}" alt="About Us">
      @else
      <img src="{{ asset('frontend/assets/images/page-bg.jpg') }}" alt="About Us">
      @endif
   </div>
   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">Nurturing the Earth, Feeding the World</span>
         <h1 class="page-header__title">About Us</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home.page') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">About Us</li>
         </ol>
      </nav>
   </div>
</section>
@if ($about)
<!-- Main-content -->
<div class="main-content pb-0 pt-0">
   <!-- About Us section start (Detail Page) -->
   <section class="difference-two">
      <div class="container">
         <div class="row">
            <!-- Left: Image -->
            <div class="col-12 col-lg-4 col-xxl-5 d-none d-lg-block">
               <div class="difference-two__thumb-wrapper">
                  <div class="difference-two__thumb">
                     <div class="thumb-lg" data-aos="fade-right" data-aos-duration="1000">
                        @if(!empty($about->image))
                        <img src="{{ asset('storage/' . $about->image) }}" alt="{{ $about->title ?? 'About' }}">
                        @endif
                     </div>
                  </div>
               </div>
            </div>
            <!-- Right: Full Content (no CTA) -->
            <div class="col-12 col-lg-8 col-xxl-7">
               <div class="difference-two__content">
                  <span class="sub-title-main">
                  <i class="fa-solid fa-user-graduate"></i>
                  {{ $about->title }}
                  </span>
                  @php
                  $subtitle = trim($about->sub_title ?? '');
                  $parts = preg_split('/\s+/', $subtitle, 2);
                  $firstWord = $parts[0] ?? '';
                  $restWords = $parts[1] ?? '';
                  @endphp
                  <h2 class="title-animation mb-3">
                     @if($firstWord)<span>{{ $firstWord }}</span>@endif {{ $restWords }}
                  </h2>
                  <div class="custom-description">
                     {!! $about->description !!}
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!--  About Us section end -->
   <section class="difference-two">
      <div class="container">
         <div class="row ">
            <!-- Right column (dynamic) -->
            <div class="col-12 col-lg-8 col-xxl-7">
               <div class="difference-two__content">
                  <span class="sub-title-main"><i class="fa-solid fa-user-graduate"></i>About Us</span>
                  <h2 class="title-animation mb-3"><span>Our</span> Purpose</h2>
                  <div class="difference-two__inner cta">
                     <div class="difference-two__inner-content">
                        <div class="difference-two__tab">
                           {{-- Tab Buttons --}}
                           <div class="difference-two__tab-btns">
                              @php
                              $icons = [
                              'bx bx-fullscreen bx-tada',
                              'bx bxs-doughnut-chart bx-flashing',
                              'bx bx-shape-square bx-tada',
                              ];
                              @endphp
                              @foreach($purposes as $index => $purpose)
                              <button
                                 class="difference-two__tab-btn {{ $loop->first ? 'active' : '' }}"
                                 data-target="#purpose-{{ $loop->index }}"
                                 aria-label="{{ $purpose->title }}"
                                 title="{{ $purpose->title }}"
                                 >
                              <i class="{{ $icons[$index] ?? 'bx bx-checkbox' }} fs-20"></i>
                              {{ $purpose->title }}
                              </button>
                              @endforeach
                           </div>
                           {{-- Tab Contents --}}
                           <div class="difference-two__tab-content">
                              @foreach($purposes as $index => $purpose)
                              <div
                                 class="difference-two__content-single"
                                 id="purpose-{{ $loop->index }}"
                                 style="{{ $loop->first ? '' : 'display:none;' }}"
                                 >
                                 <p>{{ $purpose->description }}</p>
                              </div>
                              @endforeach
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-12 col-lg-4 col-xxl-5 d-none d-lg-block">
               <div class="difference-two__thumb-wrapper">
                  <div class="difference-two__thumb">
                     <div class="thumb-lg aos-init aos-animate" data-aos="fade-right" data-aos-duration="1000">
                        <img src="assets/images/About-11.jpg" alt="Image">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>


{{-- Governing Body (Executive Committee) --}}
@if(!empty($governingBodys) && $governingBodys->isNotEmpty())
<section class="team ff-team" id="governingBodySection">
   <div class="container">
      <div class="section__header text-center">
         <span class="sub-title-main">Executive Committee</span>
         <h2 class="title-animation mt-0">Management <span>Body</span></h2>
      </div>
      <div class="row">
         @foreach ($governingBodys as $body)
            @php $delay = ($loop->index % 4) * 300; @endphp
            <div class="col-12 col-sm-6 col-xl-3">
               <div class="team-six-wrapper ribbon-box right" @if($delay) data-aos-delay="{{ $delay }}" @endif>
                  <div class="team__single van-tilt">
                     <div class="team__single-thumb">
                        <a href="javascript:void(0)">
                           <img src="{{ $body->image ? asset('storage/'.$body->image) : asset('frontend/assets/images/user.jpg') }}"
                                alt="{{ $body->name }}">
                        </a>
                     </div>
                     <div class="team__single-content">
                        <a href="#" class="member-title-lg" data-bs-toggle="modal" data-bs-target="#clientDetailsModal" title="View">
                           {{ $body->name }}
                        </a>
                        <span class="link-lg p-0 m-0">{{ $body->designation }}</span>
                     </div>
                  </div>
               </div>
            </div>
         @endforeach
      </div>
   </div>
</section>
@endif

{{-- Board of Directors --}}
@if(!empty($directors) && $directors->isNotEmpty())
<section class="team ff-team" id="directorsSection">
   <div class="container">
      <div class="section__header text-center">
         <span class="sub-title-main">Board of Directors</span>
         <h2 class="title-animation mt-0">Honorable <span>Directors</span></h2>
      </div>
      <div class="row">
         @foreach ($directors as $director)
            @php $delay = ($loop->index % 4) * 300; @endphp
            <div class="col-12 col-sm-6 col-xl-3">
               <div class="team-six-wrapper ribbon-box right" @if($delay) data-aos-delay="{{ $delay }}" @endif>
                  <div class="team__single van-tilt">
                     <div class="team__single-thumb">
                        <a href="javascript:void(0)">
                           <img src="{{ $director->image ? asset('storage/'.$director->image) : asset('frontend/assets/images/user.jpg') }}"
                                alt="{{ $director->name }}">
                        </a>
                     </div>
                     <div class="team__single-content">
                        <a href="#" class="member-title-lg" data-bs-toggle="modal" data-bs-target="#clientDetailsModal" title="View">
                           {{ $director->name }}
                        </a>
                        <span class="link-lg p-0 m-0">{{ $director->designation }}</span>
                     </div>
                  </div>
               </div>
            </div>
         @endforeach
      </div>
   </div>
</section>
@endif

{{-- Advisory Committee Members --}}
@if(!empty($commiteMembers) && $commiteMembers->isNotEmpty())
<section class="team ff-team" id="advisorySection">
   <div class="container">
      <div class="section__header text-center">
         <span class="sub-title-main">Advisory Committee</span>
         <h2 class="title-animation mt-0">Advisory <span>Members</span></h2>
      </div>
      <div class="row">
         @foreach ($commiteMembers as $member)
            @php $delay = ($loop->index % 4) * 300; @endphp
            <div class="col-12 col-sm-6 col-xl-3">
               <div class="team-six-wrapper ribbon-box right" @if($delay) data-aos-delay="{{ $delay }}" @endif>
                  <div class="team__single van-tilt">
                     <div class="team__single-thumb">
                        <a href="javascript:void(0)">
                           <img src="{{ $member->image ? asset('storage/'.$member->image) : asset('frontend/assets/images/user.jpg') }}"
                                alt="{{ $member->name }}">
                        </a>
                     </div>
                     <div class="team__single-content">
                        <a href="#" class="member-title-lg" data-bs-toggle="modal" data-bs-target="#clientDetailsModal" title="View">
                           {{ $member->name }}
                        </a>
                        <span class="link-lg p-0 m-0">{{ $member->designation }}</span>
                     </div>
                  </div>
               </div>
            </div>
         @endforeach
      </div>
   </div>
</section>
@endif

{{-- Core Team / Staff --}}
@if(!empty($stuffs) && $stuffs->isNotEmpty())
<section class="team ff-team" id="staffSection">
   <div class="container">
      <div class="section__header text-center">
         <span class="sub-title-main">Core Team</span>
         <h2 class="title-animation mt-0">Team <span>Members</span></h2>
      </div>
      <div class="row">
         @foreach ($stuffs as $stuff)
            @php $delay = ($loop->index % 4) * 300; @endphp
            <div class="col-12 col-sm-6 col-xl-3">
               <div class="team-six-wrapper ribbon-box right" @if($delay) data-aos-delay="{{ $delay }}" @endif>
                  <div class="team__single van-tilt">
                     <div class="team__single-thumb">
                        <a href="javascript:void(0)">
                           <img src="{{ $stuff->image ? asset('storage/'.$stuff->image) : asset('frontend/assets/images/user.jpg') }}"
                                alt="{{ $stuff->name }}">
                        </a>
                     </div>
                     <div class="team__single-content">
                        <a href="#" class="member-title-lg" data-bs-toggle="modal" data-bs-target="#clientDetailsModal" title="View">
                           {{ $stuff->name }}
                        </a>
                        <span class="link-lg p-0 m-0">{{ $stuff->designation }}</span>
                     </div>
                  </div>
               </div>
            </div>
         @endforeach
      </div>
   </div>
</section>
@endif

</div>
<!-- /.Main-content -->
@endif
@endsection
@push('script')
<script>
   // Make sure you have jQuery included on your page
   var aboutTabs = function () {
       $('.wg-tabs.style-5').each(function () {
           var $tabContainer = $(this);
           var $menuItems = $tabContainer.find('.menu-tab .item');
           var $contentPanes = $tabContainer.find('.widget-content-tab .widget-content-inner');
   
           $menuItems.on('click', function (e) {
               e.preventDefault();
               var $clickedTab = $(this);
               var tabIndex = $clickedTab.index();
   
               $clickedTab.addClass('active').siblings().removeClass('active');
   
               var $activePane = $contentPanes.eq(tabIndex);
               $activePane.siblings().hide();
               $activePane.addClass('active').fadeIn().siblings().removeClass('active');
           });
       });
   };
   
   $(document).ready(function() {
       aboutTabs();
   });
</script>
@endpush