@extends('front.layouts.app')

@section('title', $seotags->meta_title ?? 'Website')
@section('meta_description', $seotags->meta_desc ?? '')
@section('meta_keywords', $seotags->meta_keyword ?? '')
@section('content')
@push('headcode')
    {!! $seotags->head_code ?? '' !!}
    <style>
    .contacthide{
        display: none;
    }
    </style>
@endpush

@push('bodycode')
    {!! $seotags->body_code ?? '' !!}
@endpush

    <!-- Page Header Section Start -->
    <div class="page-header bg-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Page Header Box Start -->
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Contact us</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="./">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Contact us</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- Page Header Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Header Section End -->

    <!-- Page Contact Us Start -->
    <div class="page-contact-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Contact Info List Start -->
                    <div class="contact-info-list">
                        <!-- Contact Info Item Start  -->
                        <div class="contact-info-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-phone-white.svg" alt="">
                            </div>
                            <div class="contact-info-item-content">
                                <h3>Contact Us</h3>
                                @php
                                if(!empty($company->mobiles)){
                                $arr_ph=explode(',',$company->mobiles);
                                }else{
                                    $arr_ph=array();
                                }
                                @endphp
                                @foreach($arr_ph as $ph)
                                @php $nnb=implode('',explode('-',$ph)); @endphp
                                <p><a href="tel:{{ $ph; }}">{{ $ph; }}</a></p>
                                 @endforeach
                               
                            </div>
                        </div>
                        <!-- Contact Info Item End  -->

                        <!-- Contact Info Item Start  -->
                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-mail-white.svg" alt="">
                            </div>
                            <div class="contact-info-item-content">
                                <h3>Email Address</h3>
                                 @php
                                if(!empty($company->emails)){
                                $arr_em=explode(',',$company->emails);
                                }else{
                                    $arr_em=array();
                                }
                                @endphp
                                @foreach($arr_em as $em)
                                <p><a href="mailto:{{ $em; }}">{{ $em; }}</a></p>
                                 @endforeach
                            </div>
                        </div>
                        <!-- Contact Info Item End  -->

                        <!-- Contact Info Item Start  -->
                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-location-white.svg" alt="">
                            </div>
                            <div class="contact-info-item-content">
                                <h3>Our Locations</h3>
                                <p>{{ $company->address_1; }} <a href="{{ $company->address_1_map_link; }}" target="blank"></a></p>
                            </div>
                        </div>
                        <!-- Contact Info Item End  -->

                        <!-- Contact Info Item Start  -->
                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="icon-box">
                                <img src="https://html.awaikenthemes.com/petona/images/icon-clock-white.svg" alt="">
                            </div>
                            <div class="contact-info-item-content">
                                <h3>Working Hours</h3>
                                <p>Mon-Sat: 9:00 AM - 8:00 PM</p>
                                <p>Sunday: Closed</p>
                            </div>
                        </div>
                        <!-- Contact Info Item End  -->
                    </div>
                    <!-- Contact Info List End -->
                </div>

                <div class="col-lg-12">
                    <!-- Contact Form Box Start -->
                    <div class="contact-form-box">
                        <!-- Contact Us Form Start -->
                        <div class="contact-us-form">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h3 class="wow fadeInUp">Contact Us</h3>
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Get in touch for quality veterinary pet care</h2>
                            </div>
                            <!-- Section Title End -->

                            <!-- Contact Form Start -->
                            <div class="contact-form">
                                <form id="contactForm" action="#" method="POST" data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.2s">
                                    <div class="row">                                
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="fname" class="form-control" id="fname" placeholder="First name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="lname" class="form-control" id="lname" placeholder="Last name" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-6 mb-4">
                                            <input type="email" name ="email" class="form-control" id="email" placeholder="E-mail" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="phone" class="form-control" id="phone" placeholder="Phone" required>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="form-group col-md-12 mb-5">
                                            <textarea name="message" class="form-control" id="message" rows="4" placeholder="message..."></textarea>
                                            <div class="help-block with-errors"></div>
                                        </div>

                                        <div class="col-md-12">
                                            <button type="submit" class="btn-default">submit message</button>
                                            <div id="msgSubmit" class="h3 hidden"></div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- Contact Form End -->
                        </div>
                        <!-- Contact Us Form End --> 
                        
                        <!-- Google Map Start -->
                        <div class="google-map-iframe">
                             @php echo $company->address_1_iframe; @endphp
                        </div>
                        <!-- Google Map End -->
                    </div>
                    <!-- Contact Form Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Page Contact Us End -->

    @push('scripts')

@endpush

@endsection