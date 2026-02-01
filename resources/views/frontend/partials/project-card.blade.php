{{-- PART 2: Single project card partial for theme (resources/views/frontend/partials/project-card-theme6.blade.php) --}}
@php
   use Carbon\Carbon;
   $start = $project->project_start_date ? Carbon::parse($project->project_start_date) : null;
   $end   = $project->project_end_date ? Carbon::parse($project->project_end_date) : null;

   $raised   = (float) ($project?->projectInvestment?->sum('amount') ?? 0);
   $goal     = (float) ($project?->investment_goal ?? 0);
   $waiting  = max($goal - $raised, 0);

   $minInv   = (float) ($project?->min_investment_amount ?? 0);
   $roi      = (float) ($project?->annual_roi ?? 0);

   $statusTxt = ((int)$project->status === 1) ? 'Running' : 'Closed';
@endphp

<div class="property-single-boxarea p-0" data-aos="fade-up" data-aos-duration="5000">
   <div class="property-list-img-area position-relative owl-carousel">
      <a href="{{ route('project.details', $project->slug) }}">
         <div class="img1 image-anime">
            <img
               src="{{ asset('storage/' . $project->image) }}"
               data-src="{{ asset('storage/' . $project->image) }}"
               alt="{{ $project->project_name }}">
         </div>
      </a>
   </div>

   <div class="property-single-content">
      <h4 class="title-animation">
         <a href="{{ route('project.details', $project->slug) }}">{{ $project->project_name }}</a>
      </h4>
   </div>

   <div class="property-details">
      <div class="subtotal row border-bottom pb-1 text-center">
         <div class="col-4">
            <p class="text-main-2 mb-0">Business type</p>
         </div>
         <div class="col-8">
            <p class="total text-main-2 mb-0">{{ $project?->businessType?->name ?? 'N/A' }}</p>
         </div>
      </div>

      <ul class="d-flex align-items-center">
         <li class="w-50 mb-0 d-block">
            <span class="fs-14 fw-500 lh-sm qb-text-dark pt-1">Investment Time:</span>
            <p class="fs-14 fw-600 lh-sm mb-0 remaining-days qb-text-purple pb-1"
               data-start-date="{{ $project->project_start_date }}"
               data-opportunity-days="{{ $project->investment_opportunity_days ?? '0' }}">
               Calculating...
            </p>
         </li>
         <li class="w-50 mb-0 d-block">
            <span class="fs-14 fw-500 lh-sm qb-text-dark">Project Duration:</span>
            <p class="fs-14 fw-700 lh-sm mb-0">
               {{ $project?->project_duration_viewer ? $project->project_duration_viewer : 'N/A' }}
            </p>
         </li>
      </ul>

      <ul class="d-flex align-items-center border-top">
         <li class="w-50 mb-0 d-block">
            <span class="fs-14 fw-500 lh-sm qb-text-dark pt-1">Start Date:</span>
            <p class="fs-14 fw-700 lh-sm mb-0 pb-1">
               {{ $start ? $start->format('d M, Y') : '' }}
            </p>
         </li>
         <li class="w-50 mb-0 d-block">
            <span class="fs-14 fw-500 lh-sm qb-text-dark">Mature Date:</span>
            <p class="fs-14 fw-700 lh-sm mb-0">
               {{ $end ? $end->format('d M, Y') : '' }}
            </p>
         </li>
      </ul>

      <ul class="d-flex align-items-center border-top">
         <li class="w-50 mb-0 d-block">
            <span class="fs-14 fw-500 lh-sm qb-text-dark pt-1">Investment goal:</span>
            <p class="fs-14 fw-700 lh-sm mb-0 pb-1">{{ number_format($goal, 2) }}/=</p>
         </li>
         <li class="w-50 mb-0 d-block">
            <span class="fs-14 fw-500 lh-sm qb-text-dark">Min. Investment:</span>
            <p class="fs-14 fw-700 lh-sm mb-0">{{ number_format($minInv, 2) }}/=</p>
         </li>
      </ul>

      <ul class="d-flex align-items-center border-top">
         <li class="w-50 mb-0 d-block">
            <span class="fs-14 fw-500 lh-sm qb-text-dark pt-1">Raised:</span>
            <p class="fs-14 fw-700 lh-sm mb-0 pb-1">{{ number_format($raised, 2) }}/=</p>
         </li>
         <li class="w-50 mb-0 d-block">
            <span class="fs-14 fw-500 lh-sm qb-text-dark">In waiting:</span>
            <p class="fs-14 fw-700 lh-sm mb-0">{{ number_format($waiting, 2) }}/=</p>
         </li>
      </ul>

      <ul class="d-flex align-items-center border-top">
         <li class="w-50 mb-0 d-block">
            <span class="fs-14 fw-500 lh-sm qb-text-dark pt-1">ROI:</span>
            <p class="fs-14 fw-700 lh-sm mb-0 pb-1">Annually {{ rtrim(rtrim(number_format($roi, 2), '0'), '.') }}%</p>
         </li>
         <li class="w-50 mb-0 d-block">
            <span class="fs-14 fw-500 lh-sm qb-text-dark">Project status:</span>
            <p class="fs-14 fw-700 lh-sm mb-0">
               @if ((int)$project->status === 1)
                  Running
               @else
                  <span class="text-danger">Closed</span>
               @endif
            </p>
         </li>
      </ul>
   </div>

   <div class="mt-0 pt-0 btn-area1 text-center d-flex align-items-center justify-content-between px-3">
      <a href="{{ route('project.details', $project->slug) }}"
         class="action-btn-success p-3 h-30px w-45 rounded-3">
         <i class="bx bx-show fs-15 me-1"></i> Project Details
      </a>

      @if ($start && $start->isFuture())
         @auth('investor')
            <a href="{{ route('investor.project-details', $project->slug) }}" class="btn--primary p-1 w-50">
               <i class="bx bxs-wallet fs-15 me-1"></i> Invest Now
            </a>
         @else
            <a href="#" data-bs-toggle="modal" data-bs-target="#investor-login"
               data-project-slug="{{ $project->slug }}" class="btn--primary p-1 w-50">
               <i class="bx bxs-wallet fs-15 me-1"></i> Invest Now
            </a>
         @endauth
      @endif
   </div>
</div>

