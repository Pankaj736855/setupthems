@extends('front.layouts.app')
@section('title', $seotags->meta_title ?? 'Website')
@section('meta_description', $seotags->meta_desc ?? '')
@section('meta_keywords', $seotags->meta_keyword ?? '')
@section('content')
    @push('headcode')
        {!! $seotags->head_code ?? '' !!}
        <style>
            .textslider .swiper-wrapper {
                transition-timing-function: linear !important;
            }
        </style>
    @endpush
    @push('bodycode')
        {!! $seotags->body_code ?? '' !!}
        @include('front.partials.popform')
    @endpush

    <main>
        @php
    // Banners hon to sab slides, warna ek static (default) slide
    $slides = (isset($banners) && $banners->count() > 0) ? $banners : collect([null]);
@endphp

<!-- Hero Section Start -->
<div class="hero bg-section dark-section parallaxie">
    <div class="container">

        <div class="swiper hero-banner-slider">
            <div class="swiper-wrapper">

                @foreach($slides as $banner)
                <div class="swiper-slide">
                    <div class="row align-items-end">
                        <div class="col-xl-6">
                            <!-- Hero Content Start -->
                            <div class="hero-content">
                                <!-- Section Title Start -->
                                <div class="section-title">
                                    <h3>Your Trusted Partner in Pet Wellness</h3>
                                    <h2 class="text-anime-style-3" data-cursor="-opaque">{{ $banner->title ?? 'Where every wag and purr matters' }}</h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">{{ $banner->sub_title ?? 'Discover trusted care, expert guidance, and quality pet essentials designed to keep your furry friends healthy, happy, and full of love every day.' }}</p>
                                </div>
                                <!-- Section Title End -->

                                <!-- Hero Content Body Start -->
                                <div class="hero-content-body">
                                    <!-- Hero Button Start -->
                                    <div class="hero-btn">
                                        <a href="{{ !empty($banner->link) ? $banner->link : url('book-appointment.html') }}" class="btn-default btn-highlighted">Book An Appointment</a>
                                    </div>
                                    <!-- Hero Button End -->

                                    <!-- Video Play Button Start -->
                                    <div class="video-play-button">
                                        <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video bg-effect"
                                            data-cursor-text="Play">
                                            <i class="fa-solid fa-play"></i>
                                        </a>
                                        <h3>Watch Our Video</h3>
                                    </div>
                                    <!-- Video Play Button End -->
                                </div>
                                <!-- Hero Content Body End -->

                                <!-- Hero Client Box Start -->
                                <div class="hero-client-box">
                                    <!-- Satisfy Client Images Start -->
                                    <div class="satisfy-client-images">
                                        <div class="satisfy-client-image">
                                            <figure class="image-anime">
                                                <img src="https://html.awaikenthemes.com/petona/images/author-1.jpg" alt="">
                                            </figure>
                                        </div>
                                        <div class="satisfy-client-image">
                                            <figure class="image-anime">
                                                <img src="https://html.awaikenthemes.com/petona/images/author-2.jpg" alt="">
                                            </figure>
                                        </div>
                                        <div class="satisfy-client-image">
                                            <figure class="image-anime">
                                                <img src="https://html.awaikenthemes.com/petona/images/author-3.jpg" alt="">
                                            </figure>
                                        </div>
                                        <div class="satisfy-client-image">
                                            <figure class="image-anime">
                                                <img src="https://html.awaikenthemes.com/petona/images/author-4.jpg" alt="">
                                            </figure>
                                        </div>
                                        <div class="satisfy-client-image">
                                            <figure class="image-anime">
                                                <img src="https://html.awaikenthemes.com/petona/images/author-5.jpg" alt="">
                                            </figure>
                                        </div>
                                    </div>
                                    <!-- Satisfy Client Images End -->

                                    <!-- Satisfy Client Content Start -->
                                    <div class="satisfy-client-content">
                                        <p class="wow fadeInUp" data-wow-delay="0.2s">We proudly serve pet owners who trust us to provide reliable care, quality products.</p>
                                    </div>
                                    <!-- Satisfy Client Content End -->
                                </div>
                                <!-- Hero Client Box End -->
                            </div>
                            <!-- Hero Content End -->
                        </div>

                        <div class="col-xl-6">
                            <!-- Hero Image Start -->
                            <div class="hero-image">
                                <figure>
                                    <img
                                        @if(!empty($banner->banner_img))
                                            src="{{ asset('basedir/uploads/banners/'.$banner->banner_img) }}"
                                        @else
                                            src="https://html.awaikenthemes.com/petona/images/hero-image.png"
                                        @endif
                                        alt="{{ $banner->banner_img_alt ?? $banner->title ?? 'Hero Image' }}">
                                </figure>
                            </div>
                            <!-- Hero Image End -->
                        </div>
                    </div>
                </div>
                @endforeach

            </div>

            @if($slides->count() > 1)
                <div class="swiper-pagination hero-banner-pagination"></div>
            @endif
        </div>

    </div>
</div>
<!-- Hero Section End -->




        <!-- About Us Section Start -->
        <div class="about-us">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <!-- About Us Image Box Start -->
                        <div class="about-us-image-box wow fadeInUp" data-wow-delay="0.2s">
                            <!-- About Us Image Start -->
                            <div class="about-us-image">
                                <figure class="image-anime">
                                    <img src="https://html.awaikenthemes.com/petona/images/about-us-image.jpg" alt="">
                                </figure>
                            </div>
                            <!-- About Us Image End -->

                            <!-- Happy Customer Box Start -->
                            <div class="happy-customer-box">
                                <!-- Happy Customer Box Content Start -->
                                <div class="happy-customer-box-content">
                                    <!-- Satisfy Client Images Start -->
                                    <div class="satisfy-client-images">
                                        <div class="satisfy-client-image">
                                            <figure class="image-anime">
                                                <img src="https://html.awaikenthemes.com/petona/images/author-1.jpg" alt="">
                                            </figure>
                                        </div>
                                        <div class="satisfy-client-image">
                                            <figure class="image-anime">
                                                <img src="https://html.awaikenthemes.com/petona/images/author-2.jpg" alt="">
                                            </figure>
                                        </div>
                                        <div class="satisfy-client-image">
                                            <figure class="image-anime">
                                                <img src="https://html.awaikenthemes.com/petona/images/author-3.jpg" alt="">
                                            </figure>
                                        </div>
                                        <div class="satisfy-client-image">
                                            <figure class="image-anime">
                                                <img src="https://html.awaikenthemes.com/petona/images/author-4.jpg" alt="">
                                            </figure>
                                        </div>
                                        <div class="satisfy-client-image">
                                            <figure class="image-anime">
                                                <img src="https://html.awaikenthemes.com/petona/images/author-5.jpg" alt="">
                                            </figure>
                                        </div>
                                    </div>
                                    <!-- Satisfy Client Images End -->

                                    <!-- Satisfy Client Content Start -->
                                    <div class="satisfy-client-content">
                                        <p>More Than 20k+ Happy Pet Owners</p>
                                    </div>
                                    <!-- Satisfy Client Content End -->
                                </div>
                                <!-- Happy Customer Box Content End -->
                            </div>
                            <!-- Happy Customer Box End -->

                            <!-- About Experience Box Start -->
                            <div class="about-experience-box">
                                <!-- About Experience Box Content Start -->
                                <div class="about-experience-box-content">
                                    <h2><span class="counter">25</span>+</h2>
                                    <p>Years Of Experience</p>
                                </div>
                                <!-- About Experience Box Content End -->
                            </div>
                            <!-- About Experience Box End -->
                        </div>
                        <!-- About Us Image Box End -->
                    </div>
                    <div class="col-xl-6">
                        <!-- About Us Content Start -->
                        <div class="about-us-content">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h3 class="wow fadeInUp">About Our Clinic</h3>
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Raising the standard of pet's health &
                                    wellness</h2>
                                <p class="wow fadeInUp" data-wow-delay="0.2s">We strive to deliver exceptional veterinary
                                    services using advanced diagnostics, proven treatment, and a caring approach that puts
                                    your pet's comfort first.</p>
                            </div>
                            <!-- Section Title End -->

                            <!-- About Body Item List Start -->
                            <div class="about-us-body wow fadeInUp" data-wow-delay="0.4s">
                                <!-- About Body List Start -->
                                <div class="about-us-body-list">
                                    <!-- About Body Item Start -->
                                    <div class="about-us-body-item">
                                        <div class="icon-box">
                                            <img src="https://html.awaikenthemes.com/petona/images/icon-about-body-item-1.svg"
                                                alt="">
                                        </div>
                                        <div class="about-us-body-item-content">
                                            <h3>Caring & Experienced Team</h3>
                                            <p>Our team consists of experienced veterinarians and caring staff who treat
                                                every pet with patience.</p>
                                        </div>
                                    </div>
                                    <!-- About Body Item End -->

                                    <!-- About Body Item Start -->
                                    <div class="about-us-body-item">
                                        <div class="icon-box">
                                            <img src="https://html.awaikenthemes.com/petona/images/icon-about-body-item-2.svg"
                                                alt="">
                                        </div>
                                        <div class="about-us-body-item-content">
                                            <h3>Modern & Well-Equipped Clinic</h3>
                                            <p>From advanced diagnostic tools to safe treatment areas, our clinic provides a
                                                modern space.</p>
                                        </div>
                                    </div>
                                    <!-- About Body Item End -->
                                </div>
                                <!-- About Body List End -->

                                <!-- Contact Us Circle Start -->
                                <div class="contact-us-circle">
                                    <a href="contact.html">
                                        <figure>
                                            <img src="https://html.awaikenthemes.com/petona/images/contact-us-circle.svg"
                                                alt="">
                                        </figure>
                                    </a>
                                </div>
                                <!-- Contact Us Circle End -->
                            </div>
                            <!-- About Body Item List End -->

                            <!-- About Us Button Start -->
                            <div class="about-us-btn wow fadeInUp" data-wow-delay="0.6s">
                                <a href="about.html" class="btn-default">More About Us</a>
                            </div>
                            <!-- About Us Button End -->
                        </div>
                        <!-- About Us Content End -->
                    </div>
                    <div class="col-lg-12">
                        <!-- About Us Footer Start -->
                        <div class="about-us-footer wow fadeInUp" data-wow-delay="0.4s">
                            <!-- About Us Footer List Start -->
                            <div class="about-us-footer-list">
                                <ul>
                                    <li>Veterinary Clinic</li>
                                    <li>Pet Wellness</li>
                                    <li>Pet Specialist</li>
                                    <li>Pet Nutrition</li>
                                    <li>Pet Essential</li>
                                </ul>
                            </div>
                            <!-- About Us Footer List End -->

                            <!-- Section Footer Text Start -->
                            <div class="section-footer-text section-footer-contact">
                                <p><span><img src="https://html.awaikenthemes.com/petona/images/icon-phone-white.svg"
                                            alt=""></span>Experience gentle, expert pet care designed for every stage of
                                    life - <a href="contact.html">Contact our team.</a></p>
                            </div>
                            <!-- Section Footer Text End -->
                        </div>
                        <!-- About Us Footer End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- About Us Section End -->

        <!-- Our Services Section Start -->
        <div class="our-services bg-section">
            <div class="container">
                <div class="row section-row">
                    <div class="col-lg-12">
                        <!-- Section Title Start -->
                        <div class="section-title section-title-center">
                            <h3 class="wow fadeInUp">Veterinary Services</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Quality veterinary solutions to keep your
                                pets healthy</h2>
                        </div>
                        <!-- Section Title End -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <!-- Service Item Start -->
                        <div class="service-item wow fadeInUp">
                            <!-- Service Item Header Start -->
                            <div class="service-item-header">
                                <!-- Service Item Title Start -->
                                <div class="service-item-title">
                                    <h3><a href="service-single.html">Pet Health Checkups</a></h3>
                                </div>
                                <!-- Service Item Title End -->

                                <!-- Service Item Btn Start -->
                                <div class="service-item-btn">
                                    <a href="service-single.html"><img
                                            src="https://html.awaikenthemes.com/petona/images/arrow-accent.svg" alt=""></a>
                                </div>
                                <!-- Service Item Btn End -->
                            </div>
                            <!-- Service Item Header End -->

                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-service-1.svg" alt="">
                            </div>
                            <!-- Icon Box End -->
                        </div>
                        <!-- Service Item End -->
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <!-- Service Item Start -->
                        <div class="service-item wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Service Item Header Start -->
                            <div class="service-item-header">
                                <!-- Service Item Title Start -->
                                <div class="service-item-title">
                                    <h3><a href="service-single.html">Grooming & Hygiene</a></h3>
                                </div>
                                <!-- Service Item Title End -->

                                <!-- Service Item Btn Start -->
                                <div class="service-item-btn">
                                    <a href="service-single.html"><img
                                            src="https://html.awaikenthemes.com/petona/images/arrow-accent.svg" alt=""></a>
                                </div>
                                <!-- Service Item Btn End -->
                            </div>
                            <!-- Service Item Header End -->

                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-service-2.svg" alt="">
                            </div>
                            <!-- Icon Box End -->
                        </div>
                        <!-- Service Item End -->
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <!-- Service Item Start -->
                        <div class="service-item wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Service Item Header Start -->
                            <div class="service-item-header">
                                <!-- Service Item Title Start -->
                                <div class="service-item-title">
                                    <h3><a href="service-single.html">Diagnostics & Lab Testing</a></h3>
                                </div>
                                <!-- Service Item Title End -->

                                <!-- Service Item Btn Start -->
                                <div class="service-item-btn">
                                    <a href="service-single.html"><img
                                            src="https://html.awaikenthemes.com/petona/images/arrow-accent.svg" alt=""></a>
                                </div>
                                <!-- Service Item Btn End -->
                            </div>
                            <!-- Service Item Header End -->

                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-service-3.svg" alt="">
                            </div>
                            <!-- Icon Box End -->
                        </div>
                        <!-- Service Item End -->
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <!-- Service Item Start -->
                        <div class="service-item wow fadeInUp" data-wow-delay="0.6s">
                            <!-- Service Item Header Start -->
                            <div class="service-item-header">
                                <!-- Service Item Title Start -->
                                <div class="service-item-title">
                                    <h3><a href="service-single.html">General Health Checkups</a></h3>
                                </div>
                                <!-- Service Item Title End -->

                                <!-- Service Item Btn Start -->
                                <div class="service-item-btn">
                                    <a href="service-single.html"><img
                                            src="https://html.awaikenthemes.com/petona/images/arrow-accent.svg" alt=""></a>
                                </div>
                                <!-- Service Item Btn End -->
                            </div>
                            <!-- Service Item Header End -->

                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-service-4.svg" alt="">
                            </div>
                            <!-- Icon Box End -->
                        </div>
                        <!-- Service Item End -->
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <!-- Service Item Start -->
                        <div class="service-item wow fadeInUp" data-wow-delay="0.8s">
                            <!-- Service Item Header Start -->
                            <div class="service-item-header">
                                <!-- Service Item Title Start -->
                                <div class="service-item-title">
                                    <h3><a href="service-single.html">Nutritional Guidance</a></h3>
                                </div>
                                <!-- Service Item Title End -->

                                <!-- Service Item Btn Start -->
                                <div class="service-item-btn">
                                    <a href="service-single.html"><img
                                            src="https://html.awaikenthemes.com/petona/images/arrow-accent.svg" alt=""></a>
                                </div>
                                <!-- Service Item Btn End -->
                            </div>
                            <!-- Service Item Header End -->

                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-service-5.svg" alt="">
                            </div>
                            <!-- Icon Box End -->
                        </div>
                        <!-- Service Item End -->
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <!-- Service Item Start -->
                        <div class="service-item wow fadeInUp" data-wow-delay="1s">
                            <!-- Service Item Header Start -->
                            <div class="service-item-header">
                                <!-- Service Item Title Start -->
                                <div class="service-item-title">
                                    <h3><a href="service-single.html">Puppy & Kitten Care</a></h3>
                                </div>
                                <!-- Service Item Title End -->

                                <!-- Service Item Btn Start -->
                                <div class="service-item-btn">
                                    <a href="service-single.html"><img
                                            src="https://html.awaikenthemes.com/petona/images/arrow-accent.svg" alt=""></a>
                                </div>
                                <!-- Service Item Btn End -->
                            </div>
                            <!-- Service Item Header End -->

                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-service-6.svg" alt="">
                            </div>
                            <!-- Icon Box End -->
                        </div>
                        <!-- Service Item End -->
                    </div>
                    <div class="col-xl-6">
                        <!-- Service Cta Box Start -->
                        <div class="service-cta-box service-item wow fadeInUp" data-wow-delay="1.2s">
                            <!-- Service Cta Info Start -->
                            <div class="service-cta-info">
                                <!-- Service Cta Content Strat -->
                                <div class="service-cta-content">
                                    <h3>Truste Pet Care Is Just Call Away</h3>
                                    <p>One call connects you to dedicated veterinarians to keeping your pets healthy, happy,
                                        and safe.</p>
                                    <ul>
                                        <li>Call Us At: <a href="tel:123456789">+(123) 456-789</a></li>
                                    </ul>
                                </div>
                                <!-- Service Cta Content End -->

                                <!-- Service Cta Btn Start -->
                                <div class="service-cta-btn">
                                    <a href="{{ url('contact-us'); }}" class="btn-default">Contact Us</a>
                                </div>
                                <!-- Service Cta Btn End -->
                            </div>
                            <!-- Service Cta Info End -->

                            <!-- Service Cta Image Start -->
                            <div class="service-cta-image">
                                <figure>
                                    <img src="https://html.awaikenthemes.com/petona/images/service-cta-image.png" alt="">
                                </figure>
                            </div>
                            <!-- Service Cta Image End -->
                        </div>
                        <!-- Service Cta Box End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Our Services Section End -->

        <!-- Why Choose Us Section Start -->
        <div class="why-choose-us">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <!-- Why Choose Us Image Box Start -->
                        <div class="why-choose-us-image-box wow fadeInUp">
                            <!-- Why Choose Us Image Box 1 Start -->
                            <div class="why-choose-us-image-box-1">
                                <!-- Why Choose Us Image 1 Start -->
                                <div class="why-choose-us-image">
                                    <figure class="image-anime">
                                        <img src="https://html.awaikenthemes.com/petona/images/why-choose-us-image-1.jpg"
                                            alt="">
                                    </figure>
                                </div>
                                <!-- Why Choose Us Image 1 End -->

                                <!-- Personalized Caring Box Start -->
                                <div class="personalized-caring-box">
                                    <div class="icon-box">
                                        <img src="https://html.awaikenthemes.com/petona/images/icon-personalized-caring.svg"
                                            alt="">
                                    </div>
                                    <div class="personalized-caring-box-content">
                                        <h2><span class="counter">98</span>%</h2>
                                        <p>Personalized Caring</p>
                                    </div>
                                </div>
                                <!-- Personalized Caring Box End -->
                            </div>
                            <!-- Why Choose Us Image Box 1 End -->

                            <!-- Why Choose Us Image Box 2 Start -->
                            <div class="why-choose-us-image-box-2">
                                <!-- Why Choose Us Image 2 Start -->
                                <div class="why-choose-us-image">
                                    <figure class="image-anime">
                                        <img src="https://html.awaikenthemes.com/petona/images/why-choose-us-image-2.jpg"
                                            alt="">
                                    </figure>
                                </div>
                                <!-- Why Choose Us Image 2 End -->

                                <!-- Contact Us Circle Start -->
                                <div class="contact-us-circle">
                                    <a href="contact.html">
                                        <img src="https://html.awaikenthemes.com/petona/images/contact-us-circle.svg"
                                            alt="">
                                    </a>
                                </div>
                                <!-- Contact Us Circle End -->
                            </div>
                            <!-- Why Choose Us Image Box 2 End -->
                        </div>
                        <!-- Why Choose Us Image Box End -->
                    </div>

                    <div class="col-xl-6">
                        <!-- Why Choose Us Content Start -->
                        <div class="why-choose-content">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h3 class="wow fadeInUp">Why Choose Us</h3>
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Caring support and quality service for
                                    every pet</h2>
                                <p class="wow fadeInUp" data-wow-delay="0.2s">We're committed to delivering reliable care,
                                    expert guidance, and high-quality services that support your pet's health, comfort, and
                                    happiness at every stage of their life.</p>
                            </div>
                            <!-- Section Title End -->

                            <!-- Why Choose Us Body Start -->
                            <div class="why-choose-body wow fadeInUp" data-wow-delay="0.4s">
                                <!-- Why Choose Us Item Start -->
                                <div class="why-choose-body-item">
                                    <div class="icon-box">
                                        <img src="https://html.awaikenthemes.com/petona/images/icon-why-choose-body-item-1.svg"
                                            alt="">
                                    </div>
                                    <div class="why-choose-body-item-content">
                                        <h3>Expert Veterinarians</h3>
                                        <p>Our team is dedicated to offering compassionate care and dependable services.</p>
                                    </div>
                                </div>
                                <!-- Why Choose Us Item End -->

                                <!-- Why Choose Us Item Start -->
                                <div class="why-choose-body-item">
                                    <div class="icon-box">
                                        <img src="https://html.awaikenthemes.com/petona/images/icon-why-choose-body-item-2.svg"
                                            alt="">
                                    </div>
                                    <div class="why-choose-body-item-content">
                                        <h3>Modern Treatments</h3>
                                        <p>Advanced tools & updated medical practices ensure safer, faster, & treatments.
                                        </p>
                                    </div>
                                </div>
                                <!-- Why Choose Us Item End -->
                            </div>
                            <!-- Why Choose Us Body End -->

                            <!-- Why Choose List Start -->
                            <div class="why-choose-list wow fadeInUp" data-wow-delay="0.6s">
                                <ul>
                                    <li>We focus on early detection, timely vaccinations, & routine wellness plan.</li>
                                    <li>State-of-the-art tools & technology designed deliver accurate diagnostic.</li>
                                    <li>Tailored health plans that address your pet's unique needs, lifestyle, age.</li>
                                </ul>
                            </div>
                            <!-- Why Choose List End -->

                            <!-- Why Choose Footer Start -->
                            <div class="why-choose-footer wow fadeInUp" data-wow-delay="0.8s">
                                <!-- Why Choose Button Start -->
                                <div class="why-choose-btn">
                                    <a href="contact.html" class="btn-default">Discover More</a>
                                </div>
                                <!-- Why Choose Button End -->

                                <!-- Contact Now Box Start -->
                                <div class="about-contact-box">
                                    <div class="icon-box">
                                        <img src="https://html.awaikenthemes.com/petona/images/icon-phone-white.svg" alt="">
                                    </div>
                                    <div class="about-contact-box-content">
                                        <h3><a href="tel:+123456789">+(123) 456-789</a></h3>
                                        <p>Call Us Anytime</p>
                                    </div>
                                </div>
                                <!-- Contact Now Box End -->
                            </div>
                            <!-- Why Choose Footer End -->
                        </div>
                        <!-- Why Choose Us Content End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Why Choose Us Section End -->

        <!-- Intro Video Section Start -->
        <div class="intro-video bg-section">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Intro Video Box Start -->
                        <div class="intro-video-box wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Intro Video Image Start -->
                            <div class="intro-video-image">
                                <figure>
                                    <img src="https://html.awaikenthemes.com/petona/images/intro-video-image.jpg" alt="">
                                </figure>
                            </div>
                            <!-- Intro Video Image End -->

                            <!-- Intro Video Circle Start -->
                            <div class="intro-video-circle">
                                <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video"
                                    data-cursor-text="Play">
                                    <img src="https://html.awaikenthemes.com/petona/images/watch-video-circle.svg" alt="">
                                </a>
                            </div>
                            <!-- Intro Video Circle End -->
                        </div>
                        <!-- Intro Video Box End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Intro Video Section End -->

        <!-- Our Features Section Start -->
        <div class="our-features">
            <div class="container">
                <div class="row section-row">
                    <div class="col-lg-12">
                        <!-- Section Title Start -->
                        <div class="section-title section-title-center">
                            <h3 class="wow fadeInUp">Our Core Features</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Designed to support your pet's health at
                                every stage of life</h2>
                        </div>
                        <!-- Section Title End -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-md-6">
                        <!-- Feature Item Start -->
                        <div class="feature-item wow fadeInUp">
                            <!-- Feature Item Header Start -->
                            <div class="feature-item-header">
                                <div class="icon-box">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-feature-1.svg" alt="">
                                </div>
                                <div class="feature-item-content">
                                    <h3>Nutrition Guidance</h3>
                                    <p>Tailored diet plans and feeding tips to support your pet's growth, health, and
                                        overall wellness.</p>
                                    <ul>
                                        <li>Guidance on balanced diets, quality ingredients.</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Feature Item Header End -->

                            <!-- Feature Item Image Start -->
                            <div class="feature-item-image">
                                <figure>
                                    <img src="https://html.awaikenthemes.com/petona/images/feature-item-image-1.png" alt="">
                                </figure>
                            </div>
                            <!-- Feature Item Image End -->
                        </div>
                        <!-- Feature Item End -->
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <!-- Feature Item Start -->
                        <div class="feature-item wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Feature Item Header Start -->
                            <div class="feature-item-header">
                                <div class="icon-box">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-feature-2.svg" alt="">
                                </div>
                                <div class="feature-item-content">
                                    <h3>Pets Caring</h3>
                                    <p>Our dedicated team focuses on the well-being of each pet, offering compassionate
                                        attention, etc.</p>
                                    <ul>
                                        <li>Each pet receives care tailored to their needs</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Feature Item Header End -->

                            <!-- Feature Item Image Start -->
                            <div class="feature-item-image">
                                <figure>
                                    <img src="https://html.awaikenthemes.com/petona/images/feature-item-image-2.png" alt="">
                                </figure>
                            </div>
                            <!-- Feature Item Image End -->
                        </div>
                        <!-- Feature Item End -->
                    </div>
                    <div class="col-xl-4 col-md-6">
                        <!-- Feature Item  Start -->
                        <div class="feature-item wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Feature Item Header Start -->
                            <div class="feature-item-header">
                                <div class="icon-box">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-feature-3.svg" alt="">
                                </div>
                                <div class="feature-item-content">
                                    <h3>Treats & Supplies</h3>
                                    <p>Shop quality treats, toys, & care product designed to support your pet's health and
                                        happiness.</p>
                                    <ul>
                                        <li>Wide selection of nutritious treat,toys & products</li>
                                    </ul>
                                </div>
                            </div>
                            <!-- Feature Item Header End -->

                            <!-- Feature Item Image Start -->
                            <div class="feature-item-image">
                                <figure>
                                    <img src="https://html.awaikenthemes.com/petona/images/feature-item-image-3.png" alt="">
                                </figure>
                            </div>
                            <!-- Feature Item Image End -->
                        </div>
                        <!-- Feature Item End -->
                    </div>

                    <div class="col-lg-12">
                        <!-- Section Footer Text Start -->
                        <div class="section-footer-text section-satisfy-img wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Satisfy Client Images Start -->
                            <div class="satisfy-client-images">
                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="https://html.awaikenthemes.com/petona/images/author-4.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="satisfy-client-image add-more">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-phone-white.svg" alt="">
                                </div>
                            </div>
                            <!-- Satisfy Client Images End -->
                            <p>From playful pups to aging companions - <a href="contact.html">expert support at every life
                                    stage.</a> </p>
                            <ul>
                                <li><span class="counter">4.9</span></li>
                                <li>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </li>
                                <li>Over 2000 Reviews</li>
                            </ul>
                        </div>
                        <!-- Section Footer Text End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Our Features Section end -->

        <!-- Our Product Section Start -->
        <div class="our-product bg-section">
            <div class="container">
                <!-- Section Header -->
                <div class="row section-row">
                    <div class="col-lg-12">
                        <div class="section-title section-title-center">
                            <h3 class="wow fadeInUp">Popular Product</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">
                                Popular Products Chosen By Car Owners Worldwide
                            </h2>
                        </div>
                    </div>
                </div>
                <!-- Product Slider -->
                <div class="swiper popular-product-slider">
                    <div class="swiper-wrapper">
                        @foreach($categories as $category)
                            <div class="swiper-slide">
                                <div class="product-item wow fadeInUp">
                                    <!-- Product Image -->
                                    <div class="product-item-img">
                                        <a href="{{ url('products/' . $category->slug) }}">
                                            <figure>
                                                @if(!empty($category->display_img))
                                                    <img src="{{ asset('basedir/uploads/category/' . $category->display_img) }}"
                                                        loading="lazy" alt="{{ $category->display_img_alt ?? $category->title }}">
                                                @else
                                                    <img src="{{ asset('basedir/image/no-img.jpg') }}" loading="lazy"
                                                        alt="{{ $category->display_img_alt ?? $category->title }}">
                                                @endif
                                            </figure>
                                        </a>
                                    </div>
                                    <!-- Product Content -->
                                    <div class="product-item-content">
                                        <h3>
                                            <a href="{{ url('products/' . $category->slug) }}">
                                                {{ $category->title }}
                                            </a>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>+
                    <!-- Pagination -->
                    <div class="swiper-pagination"></div>
                </div>
                <!-- Footer -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-footer-text wow fadeInUp" data-wow-delay="0.4s">
                            <p>
                                <span>Free</span>
                                Let's make something great work together.
                                <a href="{{ url('contact') }}">Get Free Quote</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Our Product Section End -->

        <!-- Our Pricing Section Start -->
        <div class="our-pricing">
            <div class="container">
                <div class="row section-row align-items-center">
                    <div class="col-xl-6">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Our Pricing Plans</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Affordable care packages for every pet's
                                needs</h2>
                        </div>
                        <!-- Section Title End -->
                    </div>

                    <div class="col-xl-6">
                        <!-- Section Content Button Start -->
                        <div class="section-content-btn">
                            <!-- Section Title Content Start -->
                            <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                                <p>Choose from our flexible, transparent pricing plans designed to provide high-quality
                                    veterinary care without compromising your budget.</p>
                            </div>
                            <!-- Section Title Content End -->

                            <!-- Section Button Start -->
                            <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                                <a href="contact.html" class="btn-default">Contact Us</a>
                            </div>
                            <!-- Section Button End -->
                        </div>
                        <!-- Section Content Button End -->
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-4 col-md-6">
                        <!-- Pricing Item Start -->
                        <div class="pricing-item wow fadeInUp">
                            <!-- Pricing Item Header Start -->
                            <div class="pricing-item-header">
                                <!-- Icon Box Start -->
                                <div class="icon-box">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-pricing-item-1.svg" alt="">
                                </div>
                                <!-- Icon Box End -->

                                <!-- Pricing Item Content Start -->
                                <div class="pricing-item-content">
                                    <h3>Basic Plan</h3>
                                    <p>Perfect for routine pet care, this plan includes basic checkups and preventive
                                        services.</p>
                                    <h2>$199.00<sub>/Monthly</sub></h2>
                                </div>
                                <!-- Pricing Item Content End -->
                            </div>
                            <!-- Pricing Item Header End -->

                            <!-- Pricing Item Body Start -->
                            <div class="pricing-item-Body">
                                <!-- Pricing Item Button Start -->
                                <div class="pricing-item-btn">
                                    <a href="contact.html" class="btn-default">Get Started With Plan</a>
                                </div>
                                <!-- Pricing Item Button End -->

                                <!-- Pricing Item List Start -->
                                <div class="pricing-item-list">
                                    <h3>What's Included:</h3>
                                    <ul>
                                        <li>Priority appointment booking</li>
                                        <li>Specialized treatments & follow-ups</li>
                                        <li>Advanced diagnostic (X-Ray / Ultrasound)</li>
                                    </ul>
                                </div>
                                <!-- Pricing Item List End -->
                            </div>
                            <!-- Pricing Item Body End -->
                        </div>
                        <!-- Pricing Item End -->
                    </div>

                    <div class="col-xl-4 col-md-6">
                        <!-- Pricing Item Start -->
                        <div class="pricing-item highlighted-box wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Pricing Item Header Start -->
                            <div class="pricing-item-header">
                                <!-- Icon Box Start -->
                                <div class="icon-box">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-pricing-item-2.svg" alt="">
                                </div>
                                <!-- Icon Box End -->

                                <!-- Pricing Item Content Start -->
                                <div class="pricing-item-content">
                                    <h3>Standard Plan</h3>
                                    <p>Perfect for routine pet care, this plan includes basic checkups and preventive
                                        services.</p>
                                    <h2>$299.00<sub>/Monthly</sub></h2>
                                </div>
                                <!-- Pricing Item Content End -->
                            </div>
                            <!-- Pricing Item Header End -->

                            <!-- Pricing Item Body Start -->
                            <div class="pricing-item-Body">
                                <!-- Pricing Item Button Start -->
                                <div class="pricing-item-btn">
                                    <a href="contact.html" class="btn-default">Get Started With Plan</a>
                                </div>
                                <!-- Pricing Item Button End -->

                                <!-- Pricing Item List Start -->
                                <div class="pricing-item-list">
                                    <h3>What's Included:</h3>
                                    <ul>
                                        <li>Priority appointment booking</li>
                                        <li>Specialized treatments & follow-ups</li>
                                        <li>Advanced diagnostic (X-Ray / Ultrasound)</li>
                                    </ul>
                                </div>
                                <!-- Pricing Item List End -->
                            </div>
                            <!-- Pricing Item Body End -->
                        </div>
                        <!-- Pricing Item End -->
                    </div>

                    <div class="col-xl-4 col-md-6">
                        <!-- Pricing Item Start -->
                        <div class="pricing-item wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Pricing Item Header Start -->
                            <div class="pricing-item-header">
                                <!-- Icon Box Start -->
                                <div class="icon-box">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-pricing-item-3.svg" alt="">
                                </div>
                                <!-- Icon Box End -->

                                <!-- Pricing Item Content Start -->
                                <div class="pricing-item-content">
                                    <h3>Premium Plan</h3>
                                    <p>Perfect for routine pet care, this plan includes basic checkups and preventive
                                        services.</p>
                                    <h2>$399.00<sub>/Monthly</sub></h2>
                                </div>
                                <!-- Pricing Item Content End -->
                            </div>
                            <!-- Pricing Item Header End -->

                            <!-- Pricing Item Body Start -->
                            <div class="pricing-item-Body">
                                <!-- Pricing Item Button Start -->
                                <div class="pricing-item-btn">
                                    <a href="contact.html" class="btn-default">Get Started With Plan</a>
                                </div>
                                <!-- Pricing Item Button End -->

                                <!-- Pricing Item List Start -->
                                <div class="pricing-item-list">
                                    <h3>What's Included:</h3>
                                    <ul>
                                        <li>Priority appointment booking</li>
                                        <li>Specialized treatments & follow-ups</li>
                                        <li>Advanced diagnostic (X-Ray / Ultrasound)</li>
                                    </ul>
                                </div>
                                <!-- Pricing Item List End -->
                            </div>
                            <!-- Pricing Item Body End -->
                        </div>
                        <!-- Pricing Item End -->
                    </div>

                    <div class="col-lg-12">
                        <!-- Pricing Benefits List Start -->
                        <div class="pricing-benefit-list wow fadeInUp" data-wow-delay="0.4s">
                            <ul>
                                <li><img src="https://html.awaikenthemes.com/petona/images/icon-pricing-benefit-1.svg"
                                        alt="">Get 30 day free trial</li>
                                <li><img src="https://html.awaikenthemes.com/petona/images/icon-pricing-benefit-2.svg"
                                        alt="">No any hidden fees pay</li>
                                <li><img src="https://html.awaikenthemes.com/petona/images/icon-pricing-benefit-3.svg"
                                        alt="">You can cancel anytime </li>
                            </ul>
                        </div>
                        <!-- Pricing Benefits List End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Our Pricing Section End -->

        <!-- CTA Section Start -->
        <div class="cta-box bg-section dark-section parallaxie">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <!-- Cta Box Content Start -->
                        <div class="cta-box-content">
                            <!-- Section Title Start -->
                            <div class="section-title section-title-center">
                                <h3 class="wow fadeInUp">Contact Us Today!</h3>
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Reach out for compassionate and
                                    reliable pet care</h2>
                                <p class="wow fadeInUp" data-wow-delay="0.2s">Our friendly veterinary team is always here to
                                    answer your questions, schedule appointments, and provide the support your pet needs.
                                </p>
                            </div>
                            <!-- Section Title End -->

                            <!-- Cta Box Button Start -->
                            <div class="cta-box-btn wow fadeInUp" data-wow-delay="0.4s">
                            @php
                                $arr_ph = !empty($company->mobiles)
                                    ? explode(',', $company->mobiles)
                                    : [];
                            @endphp
                           
                            @foreach($arr_ph as $ph)
                                @php
                                    $ph = trim($ph);
                                    $nnb = str_replace('-', '', $ph);
                                @endphp

                                @if(!empty($ph))
                                    <a href="tel:{{ $nnb }}" class="btn-default btn-highlighted">
                                        Call Us: {{ $ph }}
                                    </a>
                                @endif
                            @endforeach 
                        </div>
                            <!-- Cta Box Button End -->
                        </div>
                        <!-- Cta Box Content End -->
                    </div>

                    <div class="col-lg-12">
                        <!-- Cta Box Image Start -->
                        <div class="cta-box-image">
                            <figure>
                                <img src="https://html.awaikenthemes.com/petona/images/cta-box-image.png" alt="">
                            </figure>
                        </div>
                        <!-- Cta Box Image End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- CTA Section End -->

        <!-- Our Faqs Section Start -->
        <div class="our-faqs">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5">
                        <!-- Faqs Content Start -->
                        <div class="faqs-content">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h3 class="wow fadeInUp">Frequently Asked Questions</h3>
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Clear answer to most common pet care
                                </h2>
                                <p class="wow fadeInUp" data-wow-delay="0.2s">We've gathered the most frequently asked
                                    questions to give you simple, accurate guidance on everything from wellness care to
                                    daily pet needs.</p>
                            </div>
                            <!-- Section Title End -->

                            <!-- Faqs Button Start -->
                            <div class="faqs-btn wow fadeInUp" data-wow-delay="0.4s">
                                <a href="faqs.html" class="btn-default">View all FAQ's</a>
                            </div>
                            <!-- Faqs Button End -->
                        </div>
                        <!-- Faqs Content End -->
                    </div>

                    <div class="col-xl-7">
                        <!-- FAQ Accordion Start -->
                        <div class="faq-accordion" id="accordion">
                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp">
                                <h2 class="accordion-header" id="heading1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                        Q1. How often should my pet have a wellness checkup?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse show" role="region"
                                    aria-labelledby="heading1" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Your pet should ideally visit the vet at least once a year for a complete
                                            wellness examination. These routine checkups help us monitor their overall
                                            health, catch early signs of illness, update vaccinations, and ensure they're
                                            growing and aging properly.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                <h2 class="accordion-header" id="heading2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                        Q2. What types of pets do you treat at your clinic?
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" role="region"
                                    aria-labelledby="heading2" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Your pet should ideally visit the vet at least once a year for a complete
                                            wellness examination. These routine checkups help us monitor their overall
                                            health, catch early signs of illness, update vaccinations, and ensure they're
                                            growing and aging properly.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                                <h2 class="accordion-header" id="heading3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                        Q3. Do I need to book an appointment in advance?
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" role="region"
                                    aria-labelledby="heading3" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Your pet should ideally visit the vet at least once a year for a complete
                                            wellness examination. These routine checkups help us monitor their overall
                                            health, catch early signs of illness, update vaccinations, and ensure they're
                                            growing and aging properly.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                                <h2 class="accordion-header" id="heading4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                        Q4. What should I bring for my pet's first visit?
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" role="region"
                                    aria-labelledby="heading4" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Your pet should ideally visit the vet at least once a year for a complete
                                            wellness examination. These routine checkups help us monitor their overall
                                            health, catch early signs of illness, update vaccinations, and ensure they're
                                            growing and aging properly.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                                <h2 class="accordion-header" id="heading5">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                        Q5. Do you offer grooming and preventive care services?
                                    </button>
                                </h2>
                                <div id="collapse5" class="accordion-collapse collapse" role="region"
                                    aria-labelledby="heading5" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Your pet should ideally visit the vet at least once a year for a complete
                                            wellness examination. These routine checkups help us monitor their overall
                                            health, catch early signs of illness, update vaccinations, and ensure they're
                                            growing and aging properly.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->
                        </div>
                        <!-- FAQ Accordion End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Our Faqs Section End -->

        <!-- Our Testimonial Section Start -->
        <div class="our-testimonial bg-section">
            <div class="container">
                <div class="row section-row">
                    <div class="col-lg-12">
                        <!-- Section Title Start -->
                        <div class="section-title section-title-center">
                            <h3 class="wow fadeInUp">Our Testimonials</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Heartfelt experiences shared by our happy
                                clients</h2>
                        </div>
                        <!-- Section Title End -->
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-3">
                        <!-- Testimonial Rating Box Start -->
                        <div class="testimonial-rating-box wow fadeInUp">
                            <!-- Satisfy Client Images Start -->
                            <div class="satisfy-client-images">
                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="https://html.awaikenthemes.com/petona/images/author-1.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="https://html.awaikenthemes.com/petona/images/author-2.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="https://html.awaikenthemes.com/petona/images/author-3.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="https://html.awaikenthemes.com/petona/images/author-4.jpg" alt="">
                                    </figure>
                                </div>
                                <div class="satisfy-client-image">
                                    <figure class="image-anime">
                                        <img src="https://html.awaikenthemes.com/petona/images/author-5.jpg" alt="">
                                    </figure>
                                </div>
                            </div>
                            <!-- Satisfy Client Images End -->

                            <!-- Testimonial Rating Counter Start -->
                            <div class="testimonial-rating-counter">
                                <h2><span class="counter">4.9</span><sub>/5.0</sub></h2>
                                <span class="testimonial-rating-star">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </span>
                                <h3>(4200 Reviews)</h3>
                            </div>
                            <!-- Testimonial Rating Counter End -->

                            <!-- Testimonial rating Counter Content Start -->
                            <div class="testimonial-rating-counter-content">
                                <h3>Calming Your Pet During Vet Visits Proven to Reduce Stress and Anxiety</h3>
                            </div>
                            <!-- Testimonial rating Counter Content End -->
                        </div>
                        <!-- Testimonial Rating Box End -->
                    </div>
                    <div class="col-xl-9">
                        <!-- Testimonial Slider Start -->
                        <div class="testimonial-slider wow fadeInUp" data-wow-delay="0.2s">
                            <div class="swiper">
                                <div class="swiper-wrapper" data-cursor-text="Drag">
                                    @foreach($testimonials as $testimonialrc)
                                        <!-- Testimonial Slide Start -->
                                        <div class="swiper-slide">
                                            <div class="testimonial-item">
                                                <!-- Testimonial Item Header Start -->
                                                <div class="testimonial-item-header">
                                                    @if(!empty($testimonialrc->image))
                                                        <div class="testimonial-item-quote">
                                                            <img src="{{ asset('basedir/uploads/testimonials/' . $testimonialrc->image) }}"
                                                                alt="{{ $testimonialrc->display_img_alt }}">
                                                        </div>
                                                    @endif
                                                    <div class="testimonial-item-rating">
                                                        @for($i = 1; $i <= $testimonialrc->rating; $i++)
                                                            <i class="fa fa-solid fa-star"></i>
                                                        @endfor
                                                    </div>
                                                </div>
                                                <!-- Testimonial Item Header End -->
                                                <!-- Testimonial Item Body Start -->
                                                <div class="testimonial-item-body">
                                                    <div class="testimonial-item-content">
                                                        <p>{!! $testimonialrc->review !!}</p>
                                                    </div>
                                                    <div class="testimonials-author-content">
                                                        <h3>{{ $testimonialrc->title }}</h3>
                                                        <p>{!! $testimonialrc->designation !!}</p>
                                                    </div>
                                                </div>
                                                <!-- Testimonial Item Body End -->
                                            </div>
                                        </div>
                                        <!-- Testimonial Slide End -->
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <!-- Testimonial Slider End -->
                    </div>
                </div>
                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text section-footer-contact wow fadeInUp" data-wow-delay="0.4s">
                        <p><span><img src="https://html.awaikenthemes.com/petona/images/icon-phone-white.svg" alt=""></span>
                            Dedicated to providing comfort, safety, and expert care for pets at every stage of life.</p>
                    </div>
                    <!-- Section Footer Text End -->
                </div>
            </div>
        </div>
        <!-- Our Testimonial Section End -->

        <!-- Our Blog Section Start -->
        <div class="our-blog">
            <div class="container">
                <div class="row section-row align-items-center">
                    <div class="col-xl-6">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Latest Blogs</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Helpful pet care tips, news & expert advice
                            </h2>
                        </div>
                        <!-- Section Title End -->
                    </div>
                    <div class="col-xl-6">
                        <!-- Section Content Button Start -->
                        <div class="section-content-btn">
                            <!-- Section Title Content Start -->
                            <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                                <p>Stay informed with our latest articles covering health tips, training guidance, nutrition
                                    insights, and everything your pet needs for a happy life.</p>
                            </div>
                            <!-- Section Title Content End -->

                            <!-- Section Button Start -->
                            <div class="section-btn wow fadeInUp" data-wow-delay="0.4s">
                                <a href="blog.html" class="btn-default">View All Blogs</a>
                            </div>
                            <!-- Section Button End -->
                        </div>
                        <!-- Section Content Button End -->
                    </div>
                </div>
                <div class="row">
                    @foreach($latestblog as $blog)
                        <div class="col-xl-4 col-md-6">
                            <div class="post-item wow fadeInUp">
                                <!-- Post Featured Image Start -->
                                <div class="post-featured-image">
                                    <a href="{{ url('/blog/' . $blog->slug) }}" data-cursor-text="View">
                                        <figure class="image-anime">
                                            @if(!empty($blog->display_img))
                                                <img src="{{ asset('basedir/uploads/blogs/' . $blog->display_img) }}" loading="lazy"
                                                    class="w-100" alt="{{ $blog->display_img_alt }}">
                                            @else
                                                <img src="{{ asset('basedir/image/no-img.jpg') }}" loading="lazy" class="w-100"
                                                    alt="No Image">
                                            @endif
                                        </figure>
                                    </a>
                                    <div class="post-item-tags">

                                        <a href="{{ url('/blog/' . $blog->slug) }}">
                                            {{ date("d M, Y", strtotime($blog->created_at)) }}
                                            
                                        </a>
                                    </div>
                                </div>
                                <!-- Post Featured Image End -->

                                <!-- Post Item Body Start -->
                                <div class="post-item-body">
                                    <div class="post-item-content">
                                        <h2>
                                            {!! $blog->short_content !!}
                                        </h2>
                                    </div>
                                    <div class="post-item-btn">
                                        <a href="{{ url('/blog/' . $blog->slug) }}" class="readmore-btn">Read More</a>
                                    </div>
                                </div>
                                <!-- Post Item Body End -->
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Our Blog Section End -->
    </main>
    @push('scripts')
        <script>
            $(document).ready(function () {
                // Category Slider
                var categorySwiper = new Swiper('.categoryslider', {
                    loop: true,
                    slidesPerView: 2,
                    spaceBetween: 20,
                    speed: 1000, // transition speed
                    autoplay: {
                        delay: 2500, // 2.5 sec baad slide change
                        disableOnInteraction: false,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    breakpoints: {
                        1920: {
                            slidesPerView: 4,
                            spaceBetween: 30
                        },
                        1028: {
                            slidesPerView: 4,
                            spaceBetween: 30
                        },
                        480: {
                            slidesPerView: 1,
                            spaceBetween: 10
                        }
                    }
                });
                // Text slide
                var textSwiper = new Swiper('.textslider', {
                    loop: true,
                    slidesPerView: 'auto',
                    spaceBetween: 10,
                    speed: 9000,
                    autoplay: {
                        delay: 0,
                        disableOnInteraction: false,
                    },
                    freeMode: true,
                    freeModeMomentum: false,
                    breakpoints: {
                        480: {
                            slidesPerView: 2,
                            spaceBetween: 10
                        }
                    }
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                new Swiper(".popular-product-slider", {
                    slidesPerView: 4,
                    spaceBetween: 25,
                    loop: true,
                    speed: 800,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },
                    pagination: {
                        el: ".popular-product-slider .swiper-pagination",
                        clickable: true,
                    },
                    navigation: {
                        nextEl: ".popular-product-slider .swiper-button-next",
                        prevEl: ".popular-product-slider .swiper-button-prev",
                    },
                    breakpoints: {
                        0: {
                            slidesPerView: 1,
                            spaceBetween: 15
                        },
                        576: {
                            slidesPerView: 2,
                            spaceBetween: 20
                        },
                        768: {
                            slidesPerView: 3,
                            spaceBetween: 20
                        },
                        1200: {
                            slidesPerView: 4,
                            spaceBetween: 25
                        }
                    }
                });
            });
        </script>



<script>
    window.addEventListener('load', function () {
        if (typeof Swiper === 'undefined') return;
        var total = {{ $slides->count() }};
        new Swiper('.hero-banner-slider', {
            slidesPerView: 1,
            loop: total > 1,
            speed: 800,
            autoplay: total > 1 ? { delay: 4000, disableOnInteraction: false } : false,
            pagination: { el: '.hero-banner-pagination', clickable: true }
        });
    });
</script>

    @endpush
@endsection