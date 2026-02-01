@extends('layouts.frontend-2')
@section('title','Project Details')
@section('content')
<style>
   .progress, .progress-stacked {
   --bs-progress-height: 1rem;
   --bs-progress-font-size: 0.75rem;
   --bs-progress-bg: var(--bs-secondary-bg);
   --bs-progress-border-radius: var(--bs-border-radius);
   --bs-progress-box-shadow: var(--bs-box-shadow-inset);
   --bs-progress-bar-color: #fff;
   --bs-progress-bar-bg: #0d6efd;
   --bs-progress-bar-transition: width 0.6s ease;
   display: flex;
   height: var(--bs-progress-height);
   overflow: hidden;
   font-size: var(--bs-progress-font-size);
   background-color: var(--bs-progress-bg);
   border-radius: var(--bs-progress-border-radius);
   }
</style>
<style>
   /* pill */
   .status-toggle .button.r{
   position:relative; display:inline-block; width:130px; height:36px; border-radius:18px;
   background:#fdecec; padding:4px; user-select:none;
   }
   .status-toggle .button.r.is-readonly{cursor:not-allowed; opacity:.95;}
   .status-toggle .button.r .checkbox{position:absolute; inset:0; opacity:0;}
   .status-toggle .button.r .checkbox[disabled]{pointer-events:none;}
   .status-toggle .button.r .knobs{position:absolute; inset:4px;}
   .status-toggle .button.r .knobs::before{
    content: "Close";
    position: absolute;
    left: 2px;
    top: 0;
    height: 28px;
    width: 86px;
    border-radius: 14px;
    background: var(--qbit-danger-100);
    color: var(--qbit-white);
    display: flex;
    align-items: center;
    justify-content: center;
    font: 700 13px / 1.2 system-ui;
    letter-spacing: .2px;
    transition: all .25s 
ease;
    box-shadow: 0 2px 6px rgba(0, 0, 0, .06);
   }
   /* checked => Running (green) */
   .status-toggle .button.r .checkbox:checked + .knobs::before{
    content: "Running";
    left: calc(100% - 90px);
    background: var(--qbit-success-100);
    color: var(--qbit-white);
   }
   .status-toggle .button.r .layer{display:none;}
</style>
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
      <div class="hero-page-title text-start">
         <span class="hero-sub-title text-start ps-5">See Outstanding Projects We Have Implemented</span>
         <h1 class="title-animation text-start ps-5 text-white">Project <span>Detail</span></h1>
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
<section class="donation-future properties2-details" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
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
            {{-- Replace the whole .content block with this design-matched version --}}
            <div class="cm-details__content">
               <div class="cm-details__poster" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
                  <img src="{{ $project->image ? asset('storage/'.$project->image) : asset('frontend/assets/images/project-fallback.jpg') }}"
                     alt="{{ $project->project_name }}">
               </div>
               <div class="cm-group cta">
                  <h3 class="title-animation">Overview</h3>
                  <p class="text-justify">{!! $project?->projectDetail?->project_overview !!}</p>
               </div>
               @if(!empty($project->keyPoints) && $project->keyPoints->count())
               <div class="cm-group cta">
                  <h3 class="title-animation">Key Points</h3>
                  <div class="cm-details__list">
                     <ul>
                        @foreach ($project->keyPoints as $kp)
                        <li><i class="icon-circle-check"></i>{{ $kp->title }}@if($kp->description) — {{ $kp->description }}@endif</li>
                        @endforeach
                     </ul>
                  </div>
               </div>
               @endif
            </div>
         </div>
         {{-- RIGHT --}}
         <div class="col-12 col-lg-6 col-xl-5">
            {{-- donation-style summary card + quick facts --}}
            <div class="donation-future__thumb"
               data-aos="fade-up" data-aos-duration="1000" data-aos-delay="500">
               <h2 class="title-animation text-center">{{ $project->project_name }}</h2>
               {{-- progress --}}
               <div class="progress mb-0" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                  <div class="progress-bar qb-bg-success progress-bar-striped progress-bar-animated" style="width: 75%">75%</div>
               </div>
               {{-- raised / goal --}}
               <div class="cause-progress__goal">
                  <p>Raised: <span class="raised">{{ number_format($raised,2) }}/=</span></p>
                  <p>Goal: <span class="goal">{{ number_format($goal,2) }}/=</span></p>
               </div>
               {{-- quick facts (info cards) --}}
               <div class="eligibility-right-panel">
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bxs-time-five"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Investment Time & Min. Investment</h6>
                        <div class="d-flex align-items-center justify-content-between">
                           <p>{{ $investTimeText }}</p>
                           <p>{{ number_format(($project->min_investment_amount ?? 0),2) }}/=</p>
                        </div>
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
                     <div class="info-card-content w-75">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Proect Start & Mature Date</h6>
                        <div class="d-flex align-items-center justify-content-between">
                           <p>{{ $startFmt }}</p>
                           <p>{{ $matureFmt }}</p>
                        </div>
                     </div>
                  </div>
                  <div class="info-card">
                     <div class="info-card-icon h-45px w-45px me-2"><i class="bx bx-target-lock"></i></div>
                     <div class="info-card-content">
                        <h6 class="title-lg fs-18 fw-600 lh-sm">Investment Goal / Waiting</h6>
                        <div class="d-flex align-items-center justify-content-between">
                           <p>{{ number_format($goal,2) }}/=</p>
                           <p>{{ number_format($waiting,2) }}/=</p>
                        </div>
                     </div>
                  </div>
                  <div class="d-flex align-items-center justify-content-between w-100">
                     <div class="info-card w-48 m-0">
                        <div class="info-card-icon h-45px w-45px me-2"><i class="bx bx-trending-up"></i></div>
                        <div class="info-card-content">
                           <h6 class="title-lg fs-18 fw-600 lh-sm">ROI</h6>
                           <p>Annually {{ $project->annual_roi }}%</p>
                        </div>
                     </div>
                     @if(!empty($investors))
                     <div class="info-card w-48">
                        <div class="info-card-icon h-45px w-45px me-2"><i class="bx bxs-user-check"></i></div>
                        <div class="info-card-content">
                           <h6 class="title-lg fs-18 fw-600 lh-sm">Invested By</h6>
                           <p><strong>{{ $investors }}</strong> Investors</p>
                        </div>
                     </div>
                  </div>
                  <div class="d-flex align-items-center justify-content-between mt-3">
                     <div class="status-toggle d-inline-block" title="Status">
                        <label class="button r mb-0 is-readonly">
                           <input
                           type="checkbox"
                           class="checkbox"
                           disabled aria-disabled="true"
                           {{ $project->status == 1 ? 'checked' : '' }}
                           >
                           <div class="knobs"></div>
                           <div class="layer"></div>
                        </label>
                     </div>
                     <a href="#" class="btn--primary p-2 px-5 w-60" data-bs-toggle="modal" data-bs-target="#investor-login">
                     <i class="fa-regular fa-circle-user me-2"></i>Invest Now
                     </a>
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
            <div class="donation-future__thumb"
               data-background="{{ asset('frontend/assets/images/donation/thumb-bg.png') }}"
               data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
               <h2 class="title-animation"><span>Security</span></h2>
               @if(!empty($project?->projectDetail?->securityInformation) && $project->projectDetail->securityInformation->count())
               <div class="about-six-wrapper" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                  <div class="about-six-list-wrap">
                     <div class="about-six-list">
                        <ul>
                           @foreach ($project->projectDetail->securityInformation as $s)
                           <li>
                              <span>
                              <img src="{{ asset('frontend/assets/images/icon/about-six-checkmark.svg') }}" alt="checkmark">
                              </span>
                              {{ $s->name }}
                           </li>
                           @endforeach
                        </ul>
                     </div>
                  </div>
               </div>
               @else
               <p class="mb-0 text-muted">No security information available.</p>
               @endif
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