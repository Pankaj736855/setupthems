@extends('front.layouts.app')
@section('title', $seotags->meta_title ?? 'Website')
@section('meta_description', $seotags->meta_desc ?? '')
@section('meta_keywords', $seotags->meta_keyword ?? '')
@section('content')
@push('headcode')
    {!! $seotags->head_code ?? '' !!}
@endpush
@push('bodycode')
    {!! $seotags->body_code ?? '' !!}
    @include('front.partials.popform')
@endpush

<main>
 <!-- Page Header Section Start -->
    <div class="page-header bg-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">About us</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="./">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">about us</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Section End -->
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
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Raising the standard of pet's health & wellness</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">We strive to deliver exceptional veterinary services using advanced diagnostics, proven treatment, and a caring approach that puts your pet's comfort first.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Body Item List Start -->
                        <div class="about-us-body wow fadeInUp" data-wow-delay="0.4s">
                            <!-- About Body List Start -->
                            <div class="about-us-body-list">
                                <!-- About Body Item Start -->
                                <div class="about-us-body-item">
                                    <div class="icon-box">
                                        <img src="https://html.awaikenthemes.com/petona/images/icon-about-body-item-1.svg" alt="">
                                    </div>
                                    <div class="about-us-body-item-content">
                                        <h3>Caring & Experienced Team</h3>
                                        <p>Our team consists of experienced veterinarians and caring staff who treat every pet with patience.</p>
                                    </div>
                                </div>
                                <!-- About Body Item End -->

                                <!-- About Body Item Start -->
                                <div class="about-us-body-item">
                                    <div class="icon-box">
                                        <img src="https://html.awaikenthemes.com/petona/images/icon-about-body-item-2.svg" alt="">
                                    </div>
                                    <div class="about-us-body-item-content">
                                        <h3>Modern & Well-Equipped Clinic</h3>
                                        <p>From advanced diagnostic tools to safe treatment areas, our clinic provides a modern space.</p>
                                    </div>
                                </div>
                                <!-- About Body Item End -->
                            </div>
                            <!-- About Body List End -->

                            <!-- Contact Us Circle Start -->
                            <div class="contact-us-circle">
                                <a href="contact.html">
                                    <figure>
                                        <img src="https://html.awaikenthemes.com/petona/images/contact-us-circle.svg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <!-- Contact Us Circle End -->
                        </div>
                        <!-- About Body Item List End -->

                        <!-- About Us Button Start -->
                        <div class="about-us-btn wow fadeInUp" data-wow-delay="0.6s">
                            <a href="book-appointment.html" class="btn-default">Book appointment now</a>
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
                            <p><span><img src="https://html.awaikenthemes.com/petona/images/icon-phone-white.svg" alt=""></span>Experience gentle, expert pet care designed for every stage of life - <a href="contact.html">Contact our team.</a></p>
                        </div>
                        <!-- Section Footer Text End -->
                    </div>
                    <!-- About Us Footer End -->
                </div>
            </div>
        </div>
    </div>
    <!-- About Us Section End -->

    <!-- Our Approach Section Start -->
    <div class="our-approach bg-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Our approach</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Our approach to compassionate pet care excellence</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <!-- approach Item Start -->
                    <div class="approach-item wow fadeInUp">
                        <!-- approach image Start -->
                        <div class="approach-image">
                            <figure>
                                <img src="https://html.awaikenthemes.com/petona/images/approach-image-1.jpg" alt="">
                            </figure>
                        </div>
                        <!-- approach image End -->

                        <!-- approach Item Body Start -->
                        <div class="approach-item-body">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-approach-1.svg" alt="">
                            </div>
                            <!-- Icon Box End -->

                            <!-- approach Item Content Start -->
                            <div class="approach-item-content">
                                <h3>Our Mission</h3>
                                <p>Our mission is to provide exceptional meaningful value through every service we offer.</p>
                            </div>
                            <!-- approach Item Content End -->
                        </div> 
                        <!-- approach Item Body End -->                       
                    </div>
                    <!-- approach Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- approach Item Start -->
                    <div class="approach-item wow fadeInUp" data-wow-delay="0.2s">
                        <!-- approach image Start -->
                        <div class="approach-image">
                            <figure>
                                <img src="https://html.awaikenthemes.com/petona/images/approach-image-2.jpg" alt="">
                            </figure>
                        </div>
                        <!-- approach image End -->

                        <!-- approach Item Body Start -->
                        <div class="approach-item-body">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-approach-2.svg" alt="">
                            </div>
                            <!-- Icon Box End -->

                            <!-- approach Item Content Start -->
                            <div class="approach-item-content">
                                <h3>Our Vision</h3>
                                <p>Our mission is to provide exceptional meaningful value through every service we offer.</p>
                            </div>
                            <!-- approach Item Content End -->
                        </div> 
                        <!-- approach Item Body End -->                       
                    </div>
                    <!-- approach Item End -->
                </div>

                <div class="col-xl-4 col-md-6">
                    <!-- approach Item Start -->
                    <div class="approach-item wow fadeInUp" data-wow-delay="0.4s">
                        <!-- approach image Start -->
                        <div class="approach-image">
                            <figure>
                                <img src="https://html.awaikenthemes.com/petona/images/approach-image-3.jpg" alt="">
                            </figure>
                        </div>
                        <!-- approach image End -->

                        <!-- approach Item Body Start -->
                        <div class="approach-item-body">
                            <!-- Icon Box Start -->
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-approach-3.svg" alt="">
                            </div>
                            <!-- Icon Box End -->

                            <!-- approach Item Content Start -->
                            <div class="approach-item-content">
                                <h3>Our Value</h3>
                                <p>Our mission is to provide exceptional meaningful value through every service we offer.</p>
                            </div>
                            <!-- approach Item Content End -->
                        </div> 
                        <!-- approach Item Body End -->                       
                    </div>
                    <!-- approach Item End -->
                </div>

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text section-satisfy-img wow fadeInUp" data-wow-delay="0.4s">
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
                        <p>From playful pups to aging companions - <a href="">expert support at every life stage.</a> </p>                            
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
    <!-- Our approachs Section End -->

    <!-- Our Experties Section Start -->
    <div class="our-experties">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6">
                    <!-- Our Experties Content Start -->
                    <div class="our-experties-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Our expertise</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Our expertise driving growth, success, and excellence</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">With years of proven experience, we bring a unique blend of skill, innovation, and strategic insight to every project. Our expertise is built on a foundation of quality, precision.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Experties Body Content Start -->
                        <div class="experties-body-content">
                            <!-- Experties Sills List Start -->
                            <div class="experties-skills-list">
                                <!-- Skills Progress Bar Start -->
                                <div class="skills-progress-bar">
                                    <!-- Skill Item Start -->
                                    <div class="skillbar" data-percent="91%">
                                        <div class="skill-data">
                                            <div class="skill-title">Diagnostics</div>
                                            <div class="skill-no">91%</div>
                                        </div>
                                        <div class="skill-progress">
                                            <div class="count-bar"></div>
                                        </div>
                                    </div>
                                    <!-- Skill Item End -->
                                </div>
                                <!-- Skills Progress Bar End -->

                                <!-- Skills Progress Bar Start -->
                                <div class="skills-progress-bar">
                                    <!-- Skill Item Start -->
                                    <div class="skillbar" data-percent="87%">
                                        <div class="skill-data">
                                            <div class="skill-title">Parasite care</div>
                                            <div class="skill-no">87%</div>
                                        </div>
                                        <div class="skill-progress">
                                            <div class="count-bar"></div>
                                        </div>
                                    </div>
                                    <!-- Skill Item End -->
                                </div>
                                <!-- Skills Progress Bar End -->
                            </div>
                            <!-- Eperties Sills List End -->

                            <!-- Contact Us Circle Start -->
                            <div class="contact-us-circle">
                                <a href="contact.html">
                                    <figure>
                                        <img src="https://html.awaikenthemes.com/petona/images/contact-us-circle.svg" alt="">
                                    </figure>
                                </a>
                            </div>
                            <!-- Contact Us Circle End -->
                        </div>
                        <!-- Experties Body Content End -->

                        <!-- Experties Btn Start -->
                        <div class="experties-btn wow fadeInUp" data-wow-delay="0.2s">
                            <a href="book-appointment.html" class="btn-default">Book an Appointment</a>
                        </div>
                        <!-- Experties Btn End -->
                    </div>
                    <!-- Our Experties Content End -->
                </div>

                <div class="col-xl-6">
                    <!-- Our Experties Image Box Start -->
                    <div class="our-experties-image-box wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Our Experties Image Start -->
                        <div class="our-experties-image">
                            <figure>
                                <img src="https://html.awaikenthemes.com/petona/images/experties-image.png" alt="">
                            </figure>
                        </div>
                        <!-- Our Experties Image End -->

                        <!-- Experties Customer Box Start -->
                        <div class="experties-customer-box">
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
                        <!-- Experties Customer Box End -->
                    </div>
                    <!-- Our Experties Image Box end -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Experties Section End -->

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
                            <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video" data-cursor-text="Play">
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

    <!-- Our Team Section Start -->
    <div class="our-team">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Our Team</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Meet our dedicated veterinary care professionals</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>
            
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp">
                        <!-- team Item Content Start -->
                        <div class="team-item-content">
                            <h3><a href="team-single.html">Dr. Leslie Alexander</a></h3>
                            <p>Chief Veterinarian</p>
                        </div>
                        <!-- team Item Content End -->
                        
                        <!-- team Item Image Start -->
                        <div class="team-item-image">
                            <figure>
                                <img src="https://html.awaikenthemes.com/petona/images/team-1.png" alt="">
                            </figure>
                        </div>
                        <!-- team Item Image End -->

                        <!-- Team Social List Start -->
                        <div class="team-social-list">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                        <!-- Team Social List End -->
                    </div>
                    <!-- Team Item End -->
                </div>
                
                <div class="col-xl-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.2s">
                        <!-- team Item Content Start -->
                        <div class="team-item-content">
                            <h3><a href="team-single.html">Dr. Rowan Whitfield,</a></h3>
                            <p>Veterinary Assistants</p>
                        </div>
                        <!-- team Item Content End -->

                        <!-- team Item Image Start -->
                        <div class="team-item-image">
                            <figure>
                                <img src="https://html.awaikenthemes.com/petona/images/team-2.png" alt="">
                            </figure>
                        </div>
                        <!-- team Item Image End -->

                        <!-- Team Social List Start -->
                        <div class="team-social-list">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                        <!-- Team Social List End -->
                    </div>
                    <!-- Team Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.4s">
                        <!-- team Item Content Start -->
                        <div class="team-item-content">
                            <h3><a href="team-single.html">Dr. Ethan Brookshire</a></h3>
                            <p>Vet Dental Technician</p>
                        </div>
                        <!-- team Item Content End -->

                        <!-- team Item Image Start -->
                        <div class="team-item-image">
                            <figure>
                                <img src="https://html.awaikenthemes.com/petona/images/team-3.png" alt="">
                            </figure>
                        </div>
                        <!-- team Item Image End -->

                        <!-- Team Social List Start -->
                        <div class="team-social-list">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                        <!-- Team Social List End -->
                    </div>
                    <!-- Team Item End -->
                </div>

                <div class="col-xl-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.6s">
                        <!-- team Item Content Start -->
                        <div class="team-item-content">
                            <h3><a href="team-single.html">Dr. Olivia Renford</a></h3>
                            <p>Senior Vet Tech</p>
                        </div>
                        <!-- team Item Content End -->

                        <!-- team Item Image Start -->
                        <div class="team-item-image">
                            <figure>
                                <img src="https://html.awaikenthemes.com/petona/images/team-4.png" alt="">
                            </figure>
                        </div>
                        <!-- team Item Image End -->

                        <!-- Team Social List Start -->
                        <div class="team-social-list">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                        <!-- Team Social List End -->
                    </div>
                    <!-- Team Item End -->
                </div>

                <div class="col-lg-12">
                    <!-- Section Footer Text Start -->
                    <div class="section-footer-text section-satisfy-img wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Satisfy Client Images Start -->
                        <div class="satisfy-client-images">
                            <div class="satisfy-client-image">
                                <figure class="image-anime">
                                    <img src="https://html.awaikenthemes.com/petona/images/author-1.jpg" alt="">
                                </figure>
                            </div>
                            <div class="satisfy-client-image add-more">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-phone-white.svg" alt="">
                            </div>
                        </div>
                        <!-- Satisfy Client Images End -->
                        <p>From playful pups to aging companions - <a href="contact.html">expert support at every life stage.</a></p>
                        <ul>
                            <li><span class="counter">4.9</span>/5</li>
                            <li>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </li>
                            <li>Over 2000 Review</li>
                        </ul>
                    </div>
                    <!-- Section Footer Text End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Team Section End -->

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
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Reach out for compassionate and reliable pet care</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Our friendly veterinary team is always here to answer your questions, schedule appointments, and provide the support your pet needs.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Cta Box Button Start -->
                        <div class="cta-box-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="tel:123456789" class="btn-default btn-highlighted">Call Us: +(123) 456-789</a>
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

    <!-- What We Do Section Start -->
    <div class="what-we-do">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-6">
                    <!-- What We Do Content Start -->
                    <div class="what-we-do-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">What We do</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Explore what we do to create meaningful client impact</h2>
                        </div>
                        <!-- Section Title End -->

                        <!-- What We Do Body Start -->
                        <div class="what-we-do-body wow fadeInUp" data-wow-delay="0.2s">
                            <!-- What We Do List Start -->
                            <div class="what-we-do-list">
                                <ul>
                                    <li>Comprehensive Solutions Tailored to You</li>
                                    <li>Quality Service With Reliable Support</li>
                                    <li>Innovation That Drives Better Results</li>
                                </ul>
                            </div>
                            <!-- What We Do List End -->

                            <!-- Contact Us Circle Start -->
                            <div class="contact-us-circle">
                                <a href="contact.html">
                                    <img src="https://html.awaikenthemes.com/petona/images/contact-us-circle.svg" alt="">
                                </a>
                            </div>
                            <!-- Contact Us Circle End -->
                        </div>
                        <!-- What We Do Body End -->

                        <!-- What We Do Btn Start -->
                        <div class="what-we-do-btn wow fadeInUp" data-wow-delay="0.4s">
                            <a href="book-appointment.html" class="btn-default">Book appointment</a>
                        </div>
                        <!-- What We Do Btn End -->
                    </div>
                    <!-- What We Do Content End -->
                </div>

                <div class="col-xl-6">
                    <!-- What We Item List Start -->
                    <div class="what-we-item-list">
                        <!-- What We Item Start -->
                        <div class="what-we-item wow fadeInUp">
                            <!-- What We Item Header Start -->
                            <div class="what-we-item-header">
                                <div class="icon-box">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-what-we-item-1.svg" alt="">
                                </div>
                                <div class="what-we-item-content">
                                    <h3>Fast Reliable Service</h3>
                                    <p>Our team is dedicated to offering compassionate care.</p>
                                </div>
                            </div>
                            <!-- What We Item Header End -->

                            <!-- What We Item List Start -->
                            <div class="what-we-item-list">
                                <ul>
                                    <li>Wellness</li>
                                    <li>Pets</li>
                                </ul>
                            </div>
                            <!-- What We Item List End -->
                        </div>
                        <!-- What We Item End -->

                        <!-- What We Item Start -->
                        <div class="what-we-item wow fadeInUp" data-wow-delay="0.2s">
                            <!-- What We Item Header Start -->
                            <div class="what-we-item-header">
                                <div class="icon-box">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-what-we-item-2.svg" alt="">
                                </div>
                                <div class="what-we-item-content">
                                    <h3>Expert Care Always</h3>
                                    <p>Our team is dedicated to offering compassionate care.</p>
                                </div>
                            </div>
                            <!-- What We Item Header End -->

                            <!-- What We Item List Start -->
                            <div class="what-we-item-list">
                                <ul>
                                    <li>Support</li>
                                    <li>Safety</li>
                                </ul>
                            </div>
                            <!-- What We Item List End -->
                        </div>
                        <!-- What We Item End -->

                        <!-- What We Item Start -->
                        <div class="what-we-item wow fadeInUp" data-wow-delay="0.4s">
                            <!-- What We Item Header Start -->
                            <div class="what-we-item-header">
                                <div class="icon-box">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-what-we-item-3.svg" alt="">
                                </div>
                                <div class="what-we-item-content">
                                    <h3>Pet Care Clinic</h3>
                                    <p>Our team is dedicated to offering compassionate care.</p>
                                </div>
                            </div>
                            <!-- What We Item Header End -->

                            <!-- What We Item List Start -->
                            <div class="what-we-item-list">
                                <ul>
                                    <li>Trusted</li>
                                    <li>Quality</li>
                                </ul>
                            </div>
                            <!-- What We Item List End -->
                        </div>
                        <!-- What We Item End -->

                        <!-- What We Item Start -->
                        <div class="what-we-item wow fadeInUp" data-wow-delay="0.6s">
                            <!-- What We Item Header Start -->
                            <div class="what-we-item-header">
                                <div class="icon-box">
                                    <img src="https://html.awaikenthemes.com/petona/images/icon-what-we-item-4.svg" alt="">
                                </div>
                                <div class="what-we-item-content">
                                    <h3>Advanced Pet Care</h3>
                                    <p>Our team is dedicated to offering compassionate care.</p>
                                </div>
                            </div>
                            <!-- What We Item Header End -->

                            <!-- What We Item List Start -->
                            <div class="what-we-item-list">
                                <ul>
                                    <li>Comfort</li>
                                    <li>Clinic</li>
                                </ul>
                            </div>
                            <!-- What We Item List End -->
                        </div>
                        <!-- What We Item End -->
                    </div>
                    <!-- What We Item List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- What We Do Section End -->

    <!-- Our Testimonial Section Start -->
    <div class="our-testimonial bg-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Our Testimonials</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Heartfelt experiences shared by our happy clients</h2>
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
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="testimonial-item">
                                        <!-- Testimonial Item Header Start -->
                                        <div class="testimonial-item-header">
                                            <div class="testimonial-item-quote">
                                                <img src="https://html.awaikenthemes.com/petona/images/testimonial-quote.svg" alt="">
                                            </div>
                                            <div class="testimonial-item-rating">
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                            </div>
                                        </div> 
                                        <!-- Testimonial Item Header End -->

                                        <!-- Testimonial Item Body Start -->
                                        <div class="testimonial-item-body">
                                            <div class="testimonial-item-content">
                                                <p>“We rushed in with an emergency, and the staff acted quickly and expertly. Their quick diagnosis and care helped save our puppy's life. We are forever grateful for their dedication.”</p>
                                            </div>
                                            <div class="testimonials-author-content">
                                                <h3>Arlene McCoy</h3>
                                                <p>Pet Owner</p>
                                            </div>
                                        </div>
                                        <!-- Testimonial Item Body end -->
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->

                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="testimonial-item">
                                        <!-- Testimonial Item Header Start -->
                                        <div class="testimonial-item-header">
                                            <div class="testimonial-item-quote">
                                                <img src="https://html.awaikenthemes.com/petona/images/testimonial-quote.svg" alt="">
                                            </div>
                                            <div class="testimonial-item-rating">
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                            </div>
                                        </div> 
                                        <!-- Testimonial Item Header End -->

                                        <!-- Testimonial Item Body Start -->
                                        <div class="testimonial-item-body">
                                            <div class="testimonial-item-content">
                                                <p>“We rushed in with an emergency, and the staff acted quickly and expertly. Their quick diagnosis and care helped save our puppy's life. We are forever grateful for their dedication.”</p>
                                            </div>
                                            <div class="testimonials-author-content">
                                                <h3>Jenny Wilson</h3>
                                                <p>Pet Owner</p>
                                            </div>
                                        </div>
                                        <!-- Testimonial Item Body end -->
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->

                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="testimonial-item">
                                        <!-- Testimonial Item Header Start -->
                                        <div class="testimonial-item-header">
                                            <div class="testimonial-item-quote">
                                                <img src="https://html.awaikenthemes.com/petona/images/testimonial-quote.svg" alt="">
                                            </div>
                                            <div class="testimonial-item-rating">
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                                <i class="fa fa-solid fa-star"></i>
                                            </div>
                                        </div> 
                                        <!-- Testimonial Item Header End -->

                                        <!-- Testimonial Item Body Start -->
                                        <div class="testimonial-item-body">
                                            <div class="testimonial-item-content">
                                                <p>“We rushed in with an emergency, and the staff acted quickly and expertly. Their quick diagnosis and care helped save our puppy's life. We are forever grateful for their dedication.”</p>
                                            </div>
                                            <div class="testimonials-author-content">
                                                <h3>Arlene McCoy</h3>
                                                <p>Pet Owner</p>
                                            </div>
                                        </div>
                                        <!-- Testimonial Item Body end -->
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial Slider End -->
                </div>
            </div>

            <div class="col-lg-12">
                <!-- Section Footer Text Start -->
                <div class="section-footer-text section-footer-contact wow fadeInUp" data-wow-delay="0.4s">
                    <p><span><img src="https://html.awaikenthemes.com/petona/images/icon-phone-white.svg" alt=""></span> Dedicated to providing comfort, safety, and expert care for pets at every stage of life.</p>
                </div>
                <!-- Section Footer Text End -->
            </div>
        </div>
    </div>
    <!-- Our Testimonial Section End -->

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
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Clear answer to most common pet care</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">We've gathered the most frequently asked questions to give you simple, accurate guidance on everything from wellness care to daily pet needs.</p>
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
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                    Q1. How often should my pet have a wellness checkup?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" role="region" aria-labelledby="heading1" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Your pet should ideally visit the vet at least once a year for a complete wellness examination. These routine checkups help us monitor their overall health, catch early signs of illness, update vaccinations, and ensure they're growing and aging properly.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                    Q2. What types of pets do you treat at your clinic?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" role="region" aria-labelledby="heading2" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Your pet should ideally visit the vet at least once a year for a complete wellness examination. These routine checkups help us monitor their overall health, catch early signs of illness, update vaccinations, and ensure they're growing and aging properly.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                            <h2 class="accordion-header" id="heading3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                    Q3. Do I need to book an appointment in advance?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" role="region" aria-labelledby="heading3" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Your pet should ideally visit the vet at least once a year for a complete wellness examination. These routine checkups help us monitor their overall health, catch early signs of illness, update vaccinations, and ensure they're growing and aging properly.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                            <h2 class="accordion-header" id="heading4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                    Q4. What should I bring for my pet's first visit?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" role="region" aria-labelledby="heading4" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Your pet should ideally visit the vet at least once a year for a complete wellness examination. These routine checkups help us monitor their overall health, catch early signs of illness, update vaccinations, and ensure they're growing and aging properly.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->

                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.8s">
                            <h2 class="accordion-header" id="heading5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                    Q5. Do you offer grooming and preventive care services?
                                </button>
                            </h2>
                            <div id="collapse5" class="accordion-collapse collapse" role="region" aria-labelledby="heading5" data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Your pet should ideally visit the vet at least once a year for a complete wellness examination. These routine checkups help us monitor their overall health, catch early signs of illness, update vaccinations, and ensure they're growing and aging properly.</p>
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

    </main>

@push('scripts')

@endpush

@endsection