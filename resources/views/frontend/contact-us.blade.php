@extends('layouts.frontend-2')
@section('title','Contact Us')
@section('content')

<!--Contact Section-->
<section class="contact-main volunteer">
   <div class="container">
      <div class="row gutter-40">
         <div class="col-md-7">
            <div class="contact__content" data-aos="fade-up" data-aos-duration="1000">
               <div class="section__content">
                  <span class="sub-title"><i class="fa-solid fa-headset"></i> Get In Touch</span>
                  <h2 class="title-animation">Contact Information</h2>
                  <p>We are available to assist you. Feel free to reach out through any of the channels below.</p>
               </div>

               @php
                  $phone   = $setting->contact_no ?? $setting->phone ?? null;
                  $email   = $setting->email ?? null;
                  $address = $setting->address ?? null;

                  $facebook  = $setting->facebook ?? 'javascript:void(0)';
                  $instagram = $setting->instagram ?? 'javascript:void(0)';
                  $twitter   = $setting->twitter ?? 'javascript:void(0)';
                  $linkedin  = $setting->linkedin ?? 'javascript:void(0)';
                  $mapLink   = $setting->map_link ?? '#';
               @endphp

               <div class="row">
                  @if($phone)
                  <div class="col-lg-6 col-md-6">
                     <div class="feature-six-wrapper contact-card">
                        <div class="feature-six-icon">
                           <span><i class="fa-solid fa-phone"></i></span>
                        </div>
                        <div class="feature-six-content">
                           <h4>Call Us</h4>
                           <p><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></p>
                        </div>
                     </div>
                  </div>
                  @endif

                  @if($email)
                  <div class="col-lg-6 col-md-6">
                     <div class="feature-six-wrapper contact-card">
                        <div class="feature-six-icon">
                           <span><i class="fa-solid fa-envelope-open-text"></i></span>
                        </div>
                        <div class="feature-six-content">
                           <h4>Email Us</h4>
                           <p><a href="mailto:{{ $email }}">{{ $email }}</a></p>
                        </div>
                     </div>
                  </div>
                  @endif

                  @if($address)
                  <div class="col-lg-6 col-md-6 mt-4">
                     <div class="feature-six-wrapper contact-card">
                        <div class="feature-six-icon">
                           <span><i class="fa-solid fa-location-dot"></i></span>
                        </div>
                        <div class="feature-six-content">
                           <h4>Our Location</h4>
                           <p><a href="{{ $mapLink }}" target="_blank">{{ $address }}</a></p>
                        </div>
                     </div>
                  </div>
                  @endif

                  <div class="col-lg-6 col-md-6 mt-4">
                     <div class="feature-six-wrapper contact-card">
                        <div class="feature-six-content">
                           <h4>Connect With Us</h4>
                           <div class="social mt-2">
                              <a href="{{ $facebook }}" target="_blank" aria-label="facebook"><i class="fa-brands fa-facebook-f"></i></a>
                              <a href="{{ $instagram }}" target="_blank" aria-label="instagram"><i class="fa-brands fa-instagram"></i></a>
                              <a href="{{ $twitter }}" target="_blank" aria-label="twitter"><i class="fa-brands fa-twitter"></i></a>
                              <a href="{{ $linkedin }}" target="_blank" aria-label="linkedin"><i class="fa-brands fa-linkedin-in"></i></a>
                           </div>
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </div>

         <div class="col-md-5">
            <div class="contact__form volunteer__form checkout__form" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
               <div class="volunteer__form-content">
                  <p class="title-lg fs-18 lh-sm text-center mt-0 mb-1">How can we help you? Please write down your query</p>
                  <p class="sub-title-lg fs-15 lh-sm text-center mt-0 mb-3">Your email address will not be published. Required fields are marked *</p>
               </div>

               <form action="{{ route('contactmessage.submit') }}" method="post" class="cta">
                  @csrf
                  <div class="input-single">
                     <input type="text" name="name" id="fullName" placeholder="Enter Name" required>
                     <i class="fa-solid fa-user"></i>
                  </div>
                  <div class="input-single">
                     <input type="email" name="email" id="cEmail" placeholder="Enter Email" required>
                     <i class="fa-solid fa-envelope"></i>
                  </div>
                  <div class="input-single">
                     <input type="text" name="phone" id="phoneNumber" placeholder="Phone Number" required>
                     <i class="fa-solid fa-phone"></i>
                  </div>
                  <div class="input-single alter-input">
                     <textarea name="message" id="contactMessage" placeholder="Your Message..." rows="4" required></textarea>
                     <i class="fa-solid fa-comments"></i>
                  </div>
                  <div class="form-cta">
                     <button type="submit" aria-label="submit message" title="submit message" class="apece-primary-button">
                        Submit Message <i class="fa-solid fa-arrow-right"></i>
                     </button>
                  </div>
               </form>
            </div>
         </div>

      </div>
   </div>
</section>
<!--/Contact Section-->

@if(!empty($contacts) && $contacts->isNotEmpty())

<section class="s-our-agriculture">
    <div class="tf-container w-1290">
        <div class="row">
            @foreach ($contacts as $contact)
            <div class="col-md-4">
                <div class="wrap">
                    <div class="box-event style-2 ic-hover wow fadeInUp" data-wow-delay="0.1s">
                        <div class="content hover-icon-2">
                            <div class="icon">
                                <i class='bx bxs-business'></i>
                            </div>
                            <p class="sub font-snowfall mt-3">{{$contact->branch}}:</p>
                            <ul class="contact-ul">
                                @if ($contact->email)
                                <li class=" align-items-center justify-content-center mb-3 ">
                                    <i class='bx bx-mail-send'></i>
                                    <a href="mailto:{{ $contact->email }}" class="contact-link">{{ $contact->email }}</a>
                                </li>
                                @endif
                                @if ($contact->phone)
                                <li class="align-items-center justify-content-space-betwen mb-3">
                                    <div class="me-5">
                                        <i class='bx bxs-phone'></i>
                                        <a href="tel:{{ $contact->phone }}" class="contact-link">{{ $contact->phone }}</a>
                                    </div>
                                     @if ($contact->whatsapp)
                                    <div class="">
                                        <i class='bx bxl-whatsapp'></i>
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->whatsapp) }}" class="contact-link" target="_blank">{{ $contact->whatsapp }}</a>
                                    </div>
                                    @endif
                                </li>
                                @endif
                                @if ($contact->address)
                                <li class="  justify-content-center mb-0">
                                    <div>
                                        <i class='bx bxs-map'></i>
                                        <a href="#" class="contact-link">{{$contact->address}}</a>
                                    </div>
                                </li>
                                @endif



                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>
@endif
<section class="s-contact-us has-img-item">
    <div class="section-wrap">
        <div class="tf-container w-1290">
            <div class="row">
                <div class="col-lg-9 m-auto">
                    <div class="content-section">
                        <div class="heading-section mb-50 style-3 has-text text-center">
                            <p class="sub-title">Let's Cooperate Together</p>
                            <p class="title tf-animate-1 transition-1s active-animate">
                                Contact Us Today!
                            </p>
                            <p class="text">
                                We will reply you within 24 hours via email, thank you for contacting
                            </p>
                            <div class="img-item">
                                <img class="tf-animate-1 active-animate"
                                    src="{{ asset('frontend') }}/assets/images/item/rice-plant-2.png" alt="">
                            </div>
                        </div>
                        <form method="post" action="{{route('contactmessage.submit')}}" class="form-send-message">
                            @csrf
                            <div class="cols style-2 mb-15">
                                <fieldset>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Name*"
                                        aria-required="true" required="">
                                </fieldset>
                                <fieldset>
                                    <input type="email" class="form-control email" id="mail" name="mail"
                                        placeholder="Email*" required="">
                                </fieldset>
                            </div>
                            <div class="cols style-2 mb-15">
                                <fieldset>
                                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone*"
                                        aria-required="true" required="">
                                </fieldset>

                                <fieldset class="dropdown">
                                    <select name="support_topic" id="Support">
                                        <option selected disabled>You need support?</option>
                                        <option value="Technical Support">Technical Support</option>
                                        <option value="Billing Inquiry">Billing Inquiry</option>
                                        <option value="General Question">General Question</option>
                                        <option value="Feedback">Feedback</option>
                                    </select>
                                </fieldset>
                            </div>
                            <div class="cols mb-30">
                                <fieldset>
                                    <textarea name="message" id="message" placeholder="Message..."></textarea>
                                </fieldset>
                            </div>
                            <div class="checkbox-item send-wrap">
                                <label class="mb-0">
                                    <span class="text font-nunito">Agree to our terms and conditions</span>
                                    <input type="checkbox" class="checkbox-item" name="agree" checked required>
                                    <span class="btn-checkbox"></span>
                                </label>
                                <button type="submit" class="tf-btn gap-30">
                                    <span class="text-style cl-primary text-dark">
                                        Send Message
                                    </span>
                                    <span class="icon">
                                        <i class="icon-arrow_right"></i>
                                    </span>
                                </button>
                            </div>
                        </form>
                        <div class="img-item item-1 up-down-move">
                            <img src="{{ asset('frontend') }}/assets/images/item/corn-3.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Section map -->
@php
$firstContact = $contacts->first();
$firstMapUrl = $firstContact?->map;
@endphp

@if ($firstMapUrl)
<div class="box-map">
    <div id="map" class="map">
        {!! $firstMapUrl !!}
    </div>
</div>
@endif

<!-- Section map -->
@endsection
