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

<main>
   <div class="sisf-banner position-relative">
    <div class="banner-img">
        <figure>
            <img src="{{ url('basedir/image/contact-breadcrumb.webp'); }}" alt="Contact Us">
        </figure>
    </div>
    <div class="sisf-page-title sisf-m sisf-title--standard sisf-alignment--center">
        <div class="sisf-m-inner">
            <div class="sisf-m-content sisf-content-grid ">
                <h1 class="sisf-m-title entry-title">Contact Us</h1>
            </div>
        </div>
    </div>
</div>

<div class="creativity-section section">
    <div class="container">
    <div class="row">
        <div class="col-8 ms-auto me-auto">
            <!-- Section-Title Start -->
            <div class="sisf-sis-section-title section-title text-center wow fadeInDown" style="visibility: visible; animation-name: fadeInDown;">
                <h3 class="sisf-m-subtitle text-capitalize">Let’s Design Your Next Masterpiece</h3>
                <h2 class="sisf-m-title">Contact Us</h2>
                <div class="sisf-m-text">
                <p>
                    Whether you’re looking for a bespoke bridal set or a personal consultation to find the perfect stone, our experts are here to assist you.
                </p>
                </div>
            </div>
            <!-- Section-Title End -->
        </div>
    </div>
    <div class="row align-items-center">
        <div class="col-md-5 pe-0">
            <div class="address-image wow fadeInLeft">
                <figure>
                <img src="{{ url('basedir/image/contactus.webp'); }}" class="w-100" alt="contact">
                </figure>
            </div>
        </div>
        <div class="col-md-7 ps-0">
            <div class="our-address">
                <div class="row">
                <div class="col-md-6">
                    <div class="sisf-m-content animated rotateInDownLeft">
                        <h4 class="sisf-m-title">
                            <span class="sisf-m-title-text">Phone</span>
                        </h4>
                        <div class="sisf-m-text mt-4">
                            @php
                            if(!empty($company->mobiles)){
                            $arr_ph=explode(',',$company->mobiles);
                            }else{
                                $arr_ph=array();
                            }
                            @endphp
                            @foreach($arr_ph as $ph)
                            @php $nnb=implode('',explode('-',$ph)); @endphp
                            <a href="tel:{{ $ph; }}"><p class="mb-0 pt-0">{{ $ph; }}</p></a>
                            @endforeach

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="sisf-m-content animated rotateInDownRight">
                        <h4 class="sisf-m-title">
                            <span class="sisf-m-title-text">Email</span>
                        </h4>
                        <div class="sisf-m-text mt-4">
                            @php
                            if(!empty($company->emails)){
                            $arr_em=explode(',',$company->emails);
                            }else{
                            $arr_em=array();
                            }
                            @endphp
                            @foreach($arr_em as $em)
                            <a href="mailto:{{ $em; }}"><p class="pt-0">{{ $em; }}</p></a>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="sisf-m-content animated rotateInDownRight">
                        <h4 class="sisf-m-title">
                            <span class="sisf-m-title-text">Address</span>
                        </h4>
                        <div class="sisf-m-text mt-4">
                            <a href="{{ $company->address_1_map_link; }}" target="blank"><p>{{ $company->address_1; }}</p></a>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

<div class="we-are-here section">
    <div class="container">
    <div class="row align-items-center">
        <div class="col-md-6">
            <div class="contact-map">
                @php echo $company->address_1_iframe; @endphp
            </div>
        </div>
        <div class="col-md-6">
            <!-- Section Title Start -->
            <div class="sisf-sis-section-title section-title animated fadeInRight">
                <h2 class="sisf-m-title text-capitalize mb-0">We’re Here For You</h2>
                <div class="sisf-m-text">
                <p>
                    Our team reviews every inquiry with attention to your requirements. Share your interest,
                    and we will respond with certified diamond options, transparent pricing, and secure delivery
                    timelines tailored just for you.
                </p>
                </div>
            </div>
            <!-- Section Title End -->
            <!-- Contact Information Start -->
            <div class="contact-social-icons animated fadeInRight">
                @if(isset($sociallinks)&&!empty($sociallinks->facebook))
                    <a href="{{ $sociallinks->facebook; }}" aria-label="Read more about Joaillerie on facebook." target="_blank"><i class="fa-brands fa-facebook"></i></a>
                @endif
                @if(isset($sociallinks)&&!empty($sociallinks->instagram))
                    <a href="{{ $sociallinks->instagram; }}" aria-label="Read more about Joaillerie on instagram." target="_blank"><i class="fa-brands fa-instagram"></i></a>
                @endif
                @if(isset($sociallinks)&&!empty($sociallinks->linkedin))
                    <a href="{{ $sociallinks->linkedin; }}" aria-label="Read more about Joaillerie on linkedin." target="_blank"><i class="fa-brands fa-linkedin"></i></a>
                @endif
                @if(isset($sociallinks)&&!empty($sociallinks->twitter))
                    <a href="{{ $sociallinks->twitter; }}" aria-label="Read more about Joaillerie on twitter." target="_blank" ><i class="fa-brands fa-x-twitter"></i></a>
                @endif
                @if(isset($sociallinks)&&!empty($sociallinks->youtube))
                    <a href="{{ $sociallinks->youtube; }}" aria-label="Read more about Joaillerie on youtube." target="_blank" class=""><i class="fa-brands fa-youtube"></i></a>
                @endif
                @if(isset($sociallinks)&&!empty($sociallinks->pinterest))
                    <a href="{{ $sociallinks->pinterest; }}" aria-label="Read more about Joaillerie on pinterest." target="_blank" ><i class="fa-brands fa-pinterest"></i></a>
                @endif
                @if(isset($sociallinks)&&!empty($sociallinks->whatsapp))
                    <a href="{{ $sociallinks->whatsapp; }}" aria-label="Read more about Joaillerie on whatsapp." target="_blank" class="me-0"><i class="fa-brands fa-whatsapp"></i></a>
                @endif
            </div>
            <!-- Contact Information End -->
            <!-- Contact Form Start -->
            <div class="contact-here-form">
                <form id="contact_form">
                    @csrf
                <div class="row">
                    <div class="form form-group col-md-12">
                        <div class="help-block with-errors"></div>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Name" required>
                    </div>
                    <div class="form form-group col-md-12">
                        <div class="help-block with-errors"></div>
                        <input type="email" class="form-control" name ="email" id="email" placeholder="Email">
                    </div>
                    <div class="form form-group col-md-12">
                        <div class="help-block with-errors"></div>
                        <input type="tel" class="form-control" name ="phone" id="phone" placeholder="Phone" required>
                    </div>
                    <div class="form form-group col-md-12">
                        <div class="help-block with-errors"></div>
                        <textarea class="form-control" rows="2" name="message" id="message" placeholder="Your message" required></textarea>
                    </div>
                    <div class="col-lg-12">
                        <div class="loadmsg"></div>
                    </div>
                    <div class="sisf-m-button wow fadeInUp">
                        <button type="submit" class="btn-default border-0 subbtn"><span class="sisf-m-text">Submit</span></button>
                        <button type="button" class="btn-default border-0 waitbtn" style="display: none;"><span class="sisf-m-text">Please wait..</span></button>
                    </div>
                </div>
                </form>
            </div>
            <!-- Contact Form End -->
        </div>
    </div>
    </div>
</div>
</main>

@push('scripts')

@endpush

@endsection