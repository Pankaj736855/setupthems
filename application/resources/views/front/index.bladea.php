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
   <!-- Banner Start -->
   <div class="hero hero-slider home2 position-relative">
      <div class="hero-slider-layout" style="background-image: url('{{ asset('basedir/image/bannerbg.webp'); }}')">
         <div class="swiper">
            <div class="swiper-wrapper">

               <div class="swiper-slide">

                  <div class="hero-slides">
                     <div class="container-fluid">
                        <div class="row align-items-center">
                           <div class="col-md-6 col-12">
                              <div class="hero-content">
                                 <div class="section-title wow fadeInLeft">
                                    <h3 class="sisf-m-subtitle text-start mb-3">Timeless Elegance</h3>
                                    <h1 class="text-anime-style-2  text-start text-heading" data-cursor="-opaque">Expert
                                       Craftsmanship</h1>
                                    <p class="text-start">Premium natural diamond jewelry, certified by GIA and IGI.</p>
                                 </div>
                                 <div class="sisf-m-button hero-content-body text-start wow fadeInUp">
                                    <a href="{{ url('rings'); }}" class="btn-slider"><span>View Collections</span>
                                    </a>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-6 col-12">
                              <div class="header-image wow fadeInRight">
                                 <figure>
                                    <img src="{{ asset('basedir/image/banner-2.png'); }}" alt="Timeless Elegance">
                                 </figure>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="swiper-slide">
                  <div class="hero-slides">
                     <div class="container-fluid">
                        <div class="row align-items-center">
                           <div class="col-md-6 col-12">
                              <div class="hero-content">
                                 <div class="section-title wow fadeInLeft">
                                    <h3 class="sisf-m-subtitle text-start mb-3">Your Trusted</h3>
                                    <h1 class="text-anime-style-2  text-start text-heading" data-cursor="-opaque">Source
                                       for Diamond Jewelry</h1>
                                    <p class="text-start">Extensive experience in diamond sourcing and quality selection
                                       for your personal collection.</p>
                                 </div>
                                 <div class="sisf-m-button hero-content-body text-start wow fadeInUp">
                                    <a href="#" class="btn-slider"><span>Inquire for B2B</span>
                                    </a>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-6 col-12">
                              <div class="header-image wow fadeInRight">
                                 <figure>
                                    <img src="{{ asset('basedir/image/PARTNER-IN-DIAMOND.webp'); }}" alt="Your Trusted">
                                 </figure>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

            </div>
            <!--<div class="hero-pagination swiper-pagination d-flex justify-content-center"></div>-->
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
         </div>
      </div>
   </div>
   <!-- Banner End -->

   <!-- Text Slider Section Start -->
   <div class="text-slider-section comman-bg section pb-4 d-none">
      <div class="container-fluid">
         <div class="row">
            <div class="textslider text-slider">
               <div class="swiper-wrapper">
                  <div class="swiper-slide">
                     <div class="sisf-e-inner d-flex align-items-center justify-content-center">
                        <h2 class="sisf-e-title" style="display: block ruby;">Certified Natural Diamonds</h2>
                        <div class="icon-holder">
                           <span><i class="fas fa-star"></i></span>
                        </div>
                     </div>
                  </div>
                  <div class="swiper-slide">
                     <div class="sisf-e-inner d-flex align-items-center justify-content-center">
                        <h2 class="sisf-e-title" style="display: block ruby;">Lifetime Exchange Policy</h2>
                        <div class="icon-holder">
                           <span><i class="fas fa-star"></i></span>
                        </div>
                     </div>
                  </div>
                  <div class="swiper-slide">
                     <div class="sisf-e-inner d-flex align-items-center justify-content-center">
                        <h2 class="sisf-e-title" style="display: block ruby;">Premium Craftsmanship</h2>
                        <div class="icon-holder">
                           <span><i class="fas fa-star"></i></span>
                        </div>
                     </div>
                  </div>
                  <div class="swiper-slide">
                     <div class="sisf-e-inner d-flex align-items-center justify-content-center">
                        <h2 class="sisf-e-title" style="display: block ruby;">Secure Delivery Across India</h2>
                        <div class="icon-holder">
                           <span><i class="fas fa-star"></i></span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Text Slider Section End -->

   <!-- Categories Section Start -->
   <div class="jewellery-collection section">
      <div class="container">
         <div class="row">
            <div class="col-12">
               <div class="sisf-sis-section-title text-center section-title wow zoomIn">
                  <h3 class="sisf-m-subtitle">Categories Section</h3>
                  <h2 class="sisf-m-title">Our Signature Collections</h2>
               </div>
            </div>
         </div>
         <div class="categoryslider" style="overflow: hidden;">
            <div class="swiper-wrapper">
               @php $ci = 1; foreach($categories as $category){ @endphp
               <div class="swiper-slide">
                  <div class="sisf-shortcode sisf-m  sisf-sis-info-cards sisf-layout--top sisf-link-overlay wow fadeInLeft {{ ($ci % 2 != 0) ? 'mt-5' : ''; }}">
                     <div class="sisf-e-main-image">
                        <a href="{{ url('products/'.$category->slug); }}">
                        <figure>
                           @if(!empty($category->display_img))
                              <img src="{{ asset('basedir/uploads/category/'.$category->display_img); }}" loading="lazy" alt="{{ $category->display_img_alt; }}">
                           @else
                              <img src="{{ asset('basedir/image/no-img.jpg'); }}" loading="lazy" alt="{{ $category->display_img_alt; }}">
                           @endif
                        </figure>   
                        </a>
                     </div>
                     <div class="sisf-m-content my-2">
                        <h3 class="sisf-m-title">
                           <a href="{{ url('products/'.$category->slug); }}">
                              {{ $category->title; }}
                           </a>
                        </h3>
                     </div>
                     <div class="sisf-m-button sisf-sis-clear mt-0">
                        <a class="sisf-shortcode sisf-text-underline sisf-underline--left" href="{{ url('products/'.$category->slug); }}">
                           <span class="sisf-m-text">View Products</span>
                        </a>
                     </div>
                  </div>
               </div>
               @php $ci++; } @endphp
            </div>
         </div>
      </div>
   </div>
   <!-- Section End -->

   <!-- Year Experience Section Start -->
   <div class="year-experience section sisf-extended-grid sisf-extended-grid--left-ban pt-0 pb-0"
      style="background: #fdf7f0;">
      <div class="container">
         <div class="row align-items-center">
            <div class="col-md-12 pe-0">
               <div class="sisf-experience-counter-part mt-0">
                  <div class="row">
                     <div class="col-lg-3 col-md-6">
                        <div class="counter-box animated rotateInDownLeft">
                           <div class="counter-item">
                              <div class="counter-title me-3">
                                 <h2 class="d-flex align-items-center"><span class="counter">500</span>+</h2>
                              </div>
                              <div class="counter-content">
                                 <h3>Curated<br> Designs</h3>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6">
                        <div class="counter-box animated rotateInDownLeft">
                           <div class="counter-item">
                              <div class="counter-title me-3">
                                 <h2 class="d-flex align-items-center"><span class="counter">100</span>%</h2>
                              </div>
                              <div class="counter-content">
                                 <h3>Natural &<br> Certified</h3>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6">
                        <div class="counter-box animated rotateInDownLeft">
                           <div class="counter-item">
                              <div class="counter-title me-3">
                                 <h2 class="d-flex align-items-center"><span class="counter">1</span>k+</h2>
                              </div>
                              <div class="counter-content">
                                 <h3>Clients <br> Served</h3>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6">
                        <div class="counter-box border-0 animated rotateInDownLeft">
                           <div class="counter-item">
                              <div class="counter-title me-3">
                                 <h2 class="d-flex align-items-center"><span class="counter">12</span>k+</h2>
                              </div>
                              <div class="counter-content">
                                 <h3>Orders <br> Fulfilled</h3>
                              </div>
                           </div>
                        </div>
                     </div>

                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Year Experience Section End -->

   <!-- Featured Product Section Start -->
   <div class="featured-product-section section">
      <div class="container">
         <div class="row">
            <div class="col-12">
               <!-- Section-Title Start -->
               <div class="sisf-sis-section-title section-title wow zoomIn">
                  <h3 class="sisf-m-subtitle">GET READY TO SPARKLE</h3>
                  <h2 class="sisf-m-title">FEATURED PRODUCTS</h2>
               </div>
               <!-- Section-Title End -->
            </div>
         </div>
         <div class="row">
            <div class="comman-swiper-slider wow fadeInRight">
               <div class="swiper">
                  <div class="swiper-wrapper">

                     @foreach($featuredProducts as $product)
                     <div class="swiper-slide">
                        <div class="product-category-list-item">
                           <div class="sisf-product-inner sisf-e-inner">
                              <div class="sisf-product-image">
                                 <a href="{{ url('/product/'.$product->slug); }}">
                                    <figure>
                                       @if(!empty($product->display_img))
                                        <img src="{{ asset('basedir/uploads/products/'.$product->display_img); }}" class="image-fluid" alt="{{ $product->display_img_alt; }}">
                                        @else
                                        <img src="{{ asset('basedir/image/no-img.jpg'); }}" class="image-fluid" alt="{{ $product->alt; }}">
                                        @endif
                                    </figure>
                                 </a>
                              </div>
                              <div class="sisf-e-product-content text-center">
                                <div class="sisf-product-categories sisf-e-info mt-3 mb-1">
                                <a href="">{{ $product->category_name; }}</a>
                                </div>
                                <h3 class="sisf-e-product-title sisf-e-title entry-title text-center">
                                <a class="sisf-e-product-title-link shop-product" href="{{ url('/product/'.$product->slug); }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $product->title; }}">{{ $product->title; }}</a>
                                </h3>
                                <div class="sisf-product-price price mt-2 text-center">
                                @if(!empty($product['mrp']))
                                <span class="product-price-amount">₹{{ $product->mrp; }}</span>
                                @endif
                                </div>
                            </div>
                           </div>
                        </div>
                     </div>
                     @endforeach

                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Featured Product Section End -->

   <!-- Sparkle And Shine Sale Section Start -->
   <div class="sparkle-and-shine position-relative"
      style="background-image: url('{{url('basedir/image/Becomebg.webp'); }}')">
      <div class="certificate-background-overlay"></div>
      <div class="container">
         <div class="row">
            <div class="col-12">
               <!-- Section-Title Start -->
               <div class="sisf-sis-section-title section-title mb-0 wow fadeInLeft position-relative">
                  <h2 class="sisf-m-title text-white">Join the Joaillerie Circle</h2>
                  <div class="sisf-m-text text-white">
                     Get exclusive access to our latest product launches, and private collection previews.
                  </div>
                  <div class="sisf-m-button mt-4">
                     <a href="{{ url('/contact-us') }}" class="btn-default sisf-hover-reveal">Get in Touch Today</a>
                  </div>
               </div>
               <!-- Section-Title End -->
            </div>
         </div>
      </div>
   </div>
   <!-- Sparkle And Shine Sale Section End -->

   <!-- Newly Added Section Start -->
   <div class="newly-added-section section sisf-extended-grid sisf-extended-grid--left">
      <div class="container ps-0">
         <div class="row align-items-center">
            <div class="col-md-4 mb-hide">
               <div class="new-added-image">
                  <figure>
                     <img src="{{ asset('basedir/image/NEWLY-ADDED.webp'); }}" alt="NEWLY ADDED">
                  </figure>
               </div>
            </div>
            <div class="col-md-8">
               <!-- Section-Title Start -->
               <div class="sisf-sis-section-title section-title wow fadeInDown">
                  <h2 class="sisf-m-title">NEWLY ADDED</h2>
               </div>
               <!-- Section-Title End -->
               <div class="sisf-sis-slider wow fadeInRight">
                  <div class="swiper">
                     <div class="swiper-wrapper">
                        
                     @foreach($newarrivalsProducts as $newproduct)
                     <div class="swiper-slide">
                        <div class="product-category-list-item">
                           <div class="sisf-product-inner sisf-e-inner">
                              <div class="sisf-product-image">
                                 <a href="{{ url('/product/'.$newproduct->slug); }}">
                                    <figure>
                                       @if(!empty($newproduct->display_img))
                                        <img src="{{ asset('basedir/uploads/products/'.$newproduct->display_img); }}" class="image-fluid" alt="{{ $newproduct->display_img_alt; }}">
                                        @else
                                        <img src="{{ asset('basedir/image/no-img.jpg'); }}" class="image-fluid" alt="{{ $newproduct->display_img_alt; }}">
                                        @endif
                                    </figure>
                                 </a>
                              </div>
                              <div class="sisf-e-product-content text-center">
                                 <div class="sisf-product-categories sisf-e-info mt-3 mb-1">
                                    {{ $newproduct->category_name; }}
                                 </div>
                                 <h3 class="sisf-e-product-title sisf-e-title entry-title text-center">
                                    <a class="sisf-e-product-title-link shop-product" href="{{ url('/product/'.$newproduct->slug); }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $newproduct->title; }}">{{ $newproduct->title; }}</a>
                                 </h3>
                                 <div class="sisf-product-price price mt-2 text-center">
                                    <!-- <span class="product-price-amount">₹00</span> -->
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     @endforeach


                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Newly Added Section End -->

   <!-- Our Story Section Start -->
   <div class="our-story section">
      <div class="container">
         <div class="row align-items-center">
            <div class="col-md-6">
               <!-- Section-title Start -->
               <div class="sisf-sis-section-title section-title mb-0 wow fadeInLeft">

                  <h2 class="sisf-m-title mb-0">Why Choose Joaillerie?</h2>
                  <h3 class="sisf-m-subtitle">Expert Sourcing | Better Diamonds | Complete Transparency</h3>
                  <div class="sisf-m-text pb-4">
                     <p>
                        <b>Direct Source Value</b>
                        We source diamonds directly from the trade to give you the best rates.
                     </p>
                     <p>
                        <b>100% Certified Inventory</b>
                        All the stones are natural diamonds, which are twice checked and certified by <b>GIA or IGI.</b>
                     </p>
                     <p>
                        <b>High-Speed Fulfillment</b>
                        We deliver our ready stock within 48 hours by fully insured Pan-India delivery.
                     </p>
                     <p>
                        <b>Expert Assistance</b>
                        Our 360° video and professional photography of each piece will assist you in
                        choosing your diamond with complete confidence.
                     </p>
                  </div>
               </div>
               <!-- Section-title End -->
            </div>
            <div class="col-md-3 col-6">
               <div class="your-destination-image wow fadeInRight">
                  <figure>
                     <img src="{{ asset('basedir/image/Why-Partner-2.webp'); }}" class="animate-hover"
                        alt="Why Partner With Joaillerie">
                  </figure>
               </div>
            </div>
            <div class="col-md-3 col-6">
               <div class="your-destination-image wow fadeInRight">
                  <figure>
                     <img src="{{ asset('basedir/image/Why-Partner-1.webp'); }}" class="animate-hover"
                        alt="Why Partner With Joaillerie 2">
                  </figure>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Our Story Section End -->

   <!-- Ready To Sparkle Section Start -->
   <div class="ready-to-sparkle section"
      style="background-image: url('{{ asset('basedir/image/Have-a-design-bg.webp'); }}');">
      <div class="container">
         <div class="row">
            <div class="col-12">
               <!-- Section-Title Start -->
               <div class="sisf-sis-section-title section-title wow zoomIn">
                  <h3 class="sisf-m-subtitle">Custom Jewelry</h3>
                  <h2 class="sisf-m-title">Have a design? <br> We’ll make it for you!</h2>
               </div>
               <!-- Section-Title End -->
            </div>
         </div>
         <div class="row">
            <div class="col-md-6">
               <div class="crafting-image wow fadeInLeft">
                  <figure>
                     <img src="{{ asset('basedir/image/Have-a-design-1.webp'); }}" class="w-100 animate-wobble"
                        alt="Custom Jewelry">
                  </figure>
               </div>
            </div>
            <div class="col-md-6">
               <div class="crafting-content-with-image">
                  <!-- Section-Title Start -->
                  <div class="sisf-sis-section-title section-title wow fadeInRight">
                     <div class="sisf-m-text">
                        <p class="mt-0">
                           Our professionals assist you in choosing the correct natural diamonds and metal, assisting
                           you with the very beginning of drawing the sketch until the final polish. Each one of the
                           custom pieces is exclusive, approved, and designed to exactly what you imagined.
                        </p>
                     </div>
                  </div>
                  <!-- Section-Title End -->
                  <div class="crafting-image wow fadeInRight">
                     <figure>
                        <img src="{{ asset('basedir/image/Have-a-design-2.webp'); }}" class="w-100 animate-wobble"
                           alt="Custom Jewelry 2">
                     </figure>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Ready To Sparkle Section End -->

   <style>
      .partners-logo-section.section .swiper-wrapper {
         justify-content: center;
      }
   </style>
   <!-- Partners Logo Section Start -->
   <div class="partners-logo-section section">
      <div class="container">
         <div class="row">
            <div class="col-10 ms-auto me-auto">
               <!-- Section Title Start -->
               <div class="sisf-sis-section-title sisf-title-center section-title text-center wow zoomIn">
                  <h2 class="sisf-m-title">The Hallmark of Quality</h2>
                  <div class="sisf-m-text">
                     <p>International certification on all the stones, guaranteeing a lifetime worth.</p>
                  </div>
               </div>
               <!-- Section Title End -->
            </div>
         </div>
         <div class="row">
            <div class="logo-slider comman--swiper-slider wow fadeInDown">
               <div class="swiper">
                  <div class="swiper-wrapper">

                     @foreach($certificateslogo as $certificate)
                     <div class="swiper-slide">
                        <div class="sisf-images mb-2">
                           <figure>
                              <img src="{{ asset('basedir/uploads/media-library/'.$certificate->display_img); }}" alt="{{ $certificate->display_img_alt; }}">
                           </figure>
                        </div>
                     </div>
                     @endforeach

                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- Partners Logo Section End -->

   <!-- Testimonial-Section Start -->
   <div class="testimonial-section section"
      style="background-image: url('{{ asset('basedir/image/Success-Stories-bg.webp'); }}');">
      <div class="container">
         <div class="row">
            <div class="col-12">
               <div class="sisf-sis-section-title text-center section-title wow zoomIn">
                  <h2 class="sisf-m-title">Success Stories from Our Customers</h2>
                  <div class="sisf-m-text">
                     <p>Join over 1,000+ happy clients and celebrate life's milestones with us.</p>
                  </div>
               </div>
            </div>
         </div>
         <div class="row">
            <div id="testimonial" class="carousel slide" data-bs-ride="carousel">
               <div class="carousel-inner">

                  @php $tcr=0; foreach($testimonials as $testimonialrc){ $tcr++; @endphp
                  <div class="carousel-item {{ ($tcr==1)?'active':''; }} text-center">
                     @if(!empty($testimonialrc->image))
                     <div class="sisf-e-media-image mb-4">
                        <img src="{{ asset('basedir/uploads/testimonials/'.$client->display_img); }}" alt="{{ $testimonialrc->display_img_alt; }}">
                     </div>
                     @endif
                     <div class="sisf-e-author mb-4">
                        <h4 class="sisf-e-author-name mb-4">{{ $testimonialrc->title; }}</h4>
                        <div class="sisf-m-star sisf--initial">
                           @for($i = 1; $i <= $testimonialrc->rating; $i++)
                              <i class="fa-solid fa-star"></i>
                           @endfor
                        </div>
                     </div>
                     <div class="sisf-e-text">@php echo $testimonialrc->review; @endphp</div>
                  </div>
                  @php } @endphp

               </div>
               <!-- Left and right controls -->
               <button class="carousel-control-prev" type="button" data-bs-target="#testimonial" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
               </button>
               <button class="carousel-control-next" type="button" data-bs-target="#testimonial   "
                  data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
               </button>
               <!-- Pagination Start -->
               <div class="carousel-indicators">
                  <button type="button" data-bs-target="#testimonial" data-bs-slide-to="0" class="active"
                     aria-current="true" aria-label="Slide 1"></button>
                  <button type="button" data-bs-target="#testimonial" data-bs-slide-to="1"
                     aria-label="Slide 2"></button>
                  <button type="button" data-bs-target="#testimonial" data-bs-slide-to="2"
                     aria-label="Slide 3"></button>
               </div>
               <!-- Pagination End -->
            </div>
         </div>
      </div>
   </div>
   <!-- Testimonial-Section End -->

   <!-- Blog Section Start -->
   <div class="our-letest-blog section position-relative">
      <div class="container">
         <div class="row">
            <div class="col-12">
               <!-- Section Title Start -->
               <div class="sisf-sis-section-title sisf-title-center text-center section-title wow zoomIn">
                  <h3 class="sisf-m-subtitle">LATEST BLOG</h3>
                  <h2 class="sisf-m-title">Selected From Our<br> Journal</h2>
               </div>
               <!-- Section Title End -->
            </div>
         </div>
         <div class="row animated swing">

            @php $bi=1; foreach($latestblog as $blog){ @endphp
            <div class="col-lg-4 col-md-6">
               <div class="letest-blog-item sisf-blogs {{ ($bi % 2 != 0) ? 'blog--top' : ''; }}">
                  <div class="sisf-e-inner">
                     <div class="sisf-e-media-holder">
                        <div class="sisf-e-media">
                           <div class="sisf-e-media-image media-image">
                              <a href="{{ url('/blog/'.$blog->slug); }}">
                                 @if(!empty($blog->display_img))
                                 <img src="{{ asset('basedir/uploads/blogs/'.$blog->display_img); }}" loading="lazy" class="w-100" alt="{{ $blog->display_img_alt; }}">
                                 @else
                                 <img src="{{ asset('basedir/image/no-img.jpg'); }}" loading="lazy" class="w-100" alt="{{ $blog->display_img_alt; }}">
                                 @endif
                              </a>
                           </div>
                        </div>
                     </div>
                     <div class="sisf-e-content p-0">
                        <div class="sisf-e-info sisf-info--top">
                           <div class="sisf-e-info-item sisf-e-info-date entry-date published updated mt-4">
                              <a href="{{ url('/blog/'.$blog->slug); }}">
                                 {{ date("d M, Y", strtotime($blog->created_at)); }}
                              </a>
                           </div>
                        </div>
                        <div class="sisf-e-text">
                           <div class="sisf-e-title-wraper mt-3 border-0 mb-0 pb-0">
                              <h5 class="sisf-e-title entry-title blog-title">
                                 <a class="sisf-e-title-link blog-title-link" href="{{ url('/blog/'.$blog->slug); }}>">
                                    {{ $blog->title; }}
                                 </a>
                              </h5>
                              <div class="text">
                                @php echo $blog->short_content; @endphp
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            @php $bi++; } @endphp

         </div>
      </div>
   </div>
   <!-- Blog Section End -->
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

@endpush

@endsection
