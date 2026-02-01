@extends('layouts.frontend-2')
@section('title','Project Details')
@section('content')
<!-- Hero (Project detail) -->
<section class="hero" data-aos="fade">
   <div class="hero-bg">
      @php
      $projectsCover = ($allCoverImages ?? collect())
      ->where('name', 'grow_up_projects')
      ->where('status', 1)
      ->first();
      @endphp
      @if ($projectsCover && $projectsCover->cover_image)
      <img src="{{ asset('storage/' . $projectsCover->cover_image) }}" alt="Project detail">
      @else
      <img src="{{ asset('frontend') }}/assets/images/page-bg.jpg" alt="Project detail">
      @endif
   </div>
   <div class="bg-content container">
      <div class="hero-page-title">
         <span class="hero-sub-title">See Outstanding Projects We Have Implemented</span>
         <h1 class="page-header__title">Project detail</h1>
      </div>
      <nav aria-label="breadcrumb">
         <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Grow Up Projects</li>
         </ol>
      </nav>
   </div>
</section>
{{-- ===== Project Details (new design) ===== --}}
<section class="donation-future properties2-details">
   @php
   use Carbon\Carbon;
   $goal     = (float)($project->investment_goal ?? 0);
   $raised   = (float)($project?->projectInvestment?->sum('amount') ?? 0);
   $percent  = $goal > 0 ? min(100, round(($raised / $goal) * 100)) : 0;
   $start    = $project->project_start_date ? Carbon::parse($project->project_start_date) : null;
   $oppDays  = (int)($project->investment_opportunity_days ?? 0);
   $deadline = $start ? $start->copy()->addDays($oppDays) : null;
   $daysLeft = $deadline ? Carbon::now()->diffInDays($deadline, false) : null;
   $investTimeText = $daysLeft === null ? 'N/A' : ($daysLeft > 0 ? $daysLeft.' days' : 'Closed');
   $startFmt  = $project?->project_start_date ? Carbon::parse($project->project_start_date)->format('d M, Y') : '';
   $matureFmt = $project?->project_end_date   ? Carbon::parse($project->project_end_date)->format('d M, Y') : '';
   $waiting   = max(0, $goal - $raised);
   @endphp
   <div class="container">
      <div class="row gutter-40">
         {{-- LEFT --}}
         <div class="col-12 col-lg-6 col-xl-7">
            {{-- hero/slider --}}
            {{-- Gallery (replacing the swiper) --}}
            @php
            use Illuminate\Support\Str;
            $images = collect();
            // primary image
            if (!empty($project->image)) {
            $images->push(asset('storage/'.$project->image));
            }
            // optional relations/arrays: images, galleryImages, gallery
            foreach (['images','galleryImages','gallery'] as $prop) {
            if (!empty($project->{$prop})) {
            foreach ($project->{$prop} as $item) {
            $path = is_string($item) ? $item : ($item['image'] ?? ($item->image ?? null));
            if ($path) {
            $images->push(Str::startsWith($path, ['http://','https://','/'])
            ? $path
            : asset('storage/'.$path));
            }
            }
            }
            }
            $images = $images->filter()->unique()->values();
            @endphp
            <div class="col-md-12">
               <div class="all-galler-images2" data-aos="fade-left" data-aos-duration="1000">
                  @forelse($images as $src)
                  <div class="big-img">
                     <img src="{{ $src }}" alt="{{ $project->project_name }}">
                  </div>
                  @empty
                  <div class="big-img">
                     <img src="{{ asset('frontend/assets/images/placeholder.jpg') }}" alt="{{ $project->project_name }}">
                  </div>
                  @endforelse
               </div>
               <div class="bottom-galler-images2" data-aos="fade-right" data-aos-duration="1100">
                  @foreach($images->take(4) as $src)
                  <div class="small-img">
                     <img src="{{ $src }}" alt="{{ $project->project_name }}">
                  </div>
                  @endforeach
               </div>
            </div>
            <div class="donation-future__content">
               <div class="section__content" data-aos="fade-up" data-aos-duration="1000">
                  <span class="sub-title"><i class="icon-donation"></i>{{ $project?->businessType?->name }}</span>
                  <h2 class="title-animation">{{ $project->project_name }}</h2>
               </div>
            </div>
            {{-- overview --}}
            <div class="cm-group cta">
               <h3 class="title-animation">Overview</h3>
               <p class="text-justify">{!! $project?->projectDetail?->project_overview !!}</p>
            </div>
            {{-- key points (as sections) --}}
            @if ($project->keyPoints && $project->keyPoints->isNotEmpty())
            @foreach ($project->keyPoints as $kp)
            <div class="events-six-wrapper" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
               <div class="events-six-content">
                  <div class="events-six-content-top">
                     <h4>{{ $kp->title }}</h4>
                     <p>{{ $kp->description }}</p>
                  </div>
               </div>
            </div>
            @endforeach
            @endif
            {{-- Projected ROI --}}
            @if(!empty($project->annual_roi))
            <div class="events-six-wrapper" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
               <div class="events-six-content">
                  <div class="events-six-content-top">
                     <h4>Projected ROI (Return on Investment)</h4>
                     <p>Annually <strong>{{ $project->annual_roi }}%</strong>.</p>
                  </div>
               </div>
            </div>
            @endif
         </div>
         {{-- RIGHT --}}
         <div class="col-12 col-lg-6 col-xl-5">
            {{-- donation-style summary card + quick facts --}}
            <div class="donation-future__thumb"
               data-background="{{ asset('frontend/assets/images/donation/thumb-bg.png') }}"
               data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
               <h4 class="mb-3">Project Summary</h4>
               {{-- progress --}}
               <div class="cause__progress progress-bar-single">
                  <div class="cause-progress__bar">
                     <div class="progress-bar-wrapper" data-percent="{{ $percent }}%">
                        <div class="progress-bar">
                           <div class="progress-bar-percent" style="width: {{ $percent }}%;">
                              <span class="percent-value">{{ $percent }}%</span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               {{-- raised / goal --}}
               <div class="cause-progress__goal">
                  <p>Raised: <span class="raised">{{ number_format($raised,2) }}/=</span></p>
                  <p>Goal: <span class="goal">{{ number_format($goal,2) }}/=</span></p>
               </div>
               <hr>
               {{-- quick facts (info cards) --}}
               <div class="eligibility-right-panel">
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bxs-buildings"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Business Type</h6>
                        <p>{{ $project?->businessType?->name }}</p>
                     </div>
                  </div>
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bxs-time-five"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Investment Time</h6>
                        <p>{{ $investTimeText }}</p>
                     </div>
                  </div>
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bxs-calendar-event"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Project Duration</h6>
                        <p>{{ $project->project_duration_viewer }}</p>
                     </div>
                  </div>
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bxs-calendar"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Start / Mature</h6>
                        <p>{{ $startFmt }} — {{ $matureFmt }}</p>
                     </div>
                  </div>
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bx-target-lock"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Investment Goal / Waiting</h6>
                        <p>{{ number_format($goal,2) }}/= &nbsp; / &nbsp; {{ number_format($waiting,2) }}/=</p>
                     </div>
                  </div>
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bxs-wallet"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Min. Investment</h6>
                        <p>{{ number_format(($project->min_investment_amount ?? 0),2) }}/=</p>
                     </div>
                  </div>
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bx-trending-up"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">ROI</h6>
                        <p>Annually {{ $project->annual_roi }}%</p>
                     </div>
                  </div>
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bxs-badge-check"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Status</h6>
                        <p class="{{ $project->status == 1 ? 'text-success' : 'text-danger' }}">
                           {{ $project->status == 1 ? 'Running' : 'Close' }}
                        </p>
                     </div>
                  </div>
                  @if(!empty($investors))
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bxs-user-check"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Invested By</h6>
                        <p><strong>{{ $investors }}</strong> Investors</p>
                     </div>
                  </div>
                  @endif
               </div>
               {{-- CTA(s) --}}
               @if ($amountStatus)
               <a href="{{ url('/dashboard/wallet/deposit') }}" target="_blank" class="project-button-full bg-danger mt-3">Insufficient Balance, Please Deposit</a>
               @endif
               @if ($investmentbtn)
               @auth('investor')
               <a href="{{ route('investor.project-details', $project->slug) }}" class="project-button-full mt-2">Invest Now</a>
               @else
               <a href="#" data-bs-toggle="modal" data-bs-target="#investor-login" data-project-slug="{{ $project->slug }}" class="project-button-full invest-now-button mt-2">Invest Now</a>
               @endauth
               @endif
            </div>
            {{-- Security --}}
            <div class="cm-sidebar-widget mt-4" data-aos="fade-up" data-aos-duration="1000">
               <div class="intro">
                  <h5>Security</h5>
               </div>
               <div class="cm-details__list">
                  <ul>
                     @if ($project?->projectDetail?->securityInformation)
                     @foreach ($project->projectDetail->securityInformation as $s)
                     <li><i class="icon-circle-check"></i>{{ $s->name }}</li>
                     @endforeach
                     @endif
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </div>
   {{-- decorative bg (optional) --}}
</section>
@endsection
@push('script')
<script>
   $(document).ready(function() {
       $('.remaining-days').each(function() {
           const startDate = new Date($(this).data('start-date'));
           const opportunityDays = parseInt($(this).data('opportunity-days'));
           const today = new Date();
   
           // Normalize dates
           startDate.setHours(0, 0, 0, 0);
           today.setHours(0, 0, 0, 0);
   
           // Calculate end date (start date + opportunity days)
           const endDate = new Date(startDate);
           endDate.setDate(startDate.getDate() + opportunityDays);
   
           let remainingDays = 0;
   
           if (today < startDate) {
               const daysUntilStart = Math.ceil((startDate - today) / (1000 * 60 * 60 * 24));
               remainingDays = daysUntilStart + opportunityDays;
           } else if (today >= endDate) {
               remainingDays = 0; // Investment period ended
           } else {
               remainingDays = Math.ceil((endDate - today) / (1000 * 60 * 60 * 24));
           }
   
           $(this).text(remainingDays + ' days');
       });
   });
       
</script>
@endpush