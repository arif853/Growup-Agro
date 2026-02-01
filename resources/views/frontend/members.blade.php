@extends('layouts.frontend-2')
@section('title','Our Team')
@push('style')
<link rel="stylesheet" href="{{ asset('frontend') }}/assets/css/member.css">
@endpush
@section('content')
<style>
    .s-our-history .content-section .heading-section p{
        color: #fff;
    }
    .heading-section.style-3 .sub-title {
        color: var(--Secondary) !important;
    }
</style>
<!-- Hero (Team) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
         $teamCover = ($allCoverImages ?? collect())
            ->where('name', 'team')->where('status', 1)->first()
            ?? ($allCoverImages ?? collect())->where('name', 'teams')->where('status', 1)->first();
      @endphp

      @if($teamCover && $teamCover->cover_image)
         <img src="{{ asset('storage/' . $teamCover->cover_image) }}" alt="GrowUp Team">
      @else
         <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="GrowUp Team">
      @endif
   </div>

   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">Meet our most dedicated and most experienced team</span>
         <h1 class="page-header__title">GrowUp Team</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('team.page') }}">Team</a></li>
            <li class="breadcrumb-item active" aria-current="page">Meet Our Team</li>
         </ol>
      </nav>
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
@endsection
