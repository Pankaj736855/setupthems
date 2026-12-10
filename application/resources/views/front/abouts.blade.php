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
   
      <div class="sisf-banner position-relative">
         <div class="banner-img">
            <figure>
               <img src="{{ url('basedir/image/breadcrumb-aboutus.webp'); }}" alt="About Us">
            </figure>
         </div>
         <div class="sisf-page-title sisf-m sisf-title--standard sisf-alignment--center">
            <div class="sisf-m-inner">
               <div class="sisf-m-content sisf-content-grid ">
                  <h1 class="sisf-m-title entry-title">About Us</h1>
               </div>
            </div>
         </div>
      </div>
      
      <div class="discover-signature-piece section">
         <div class="container">
            <div class="row">
            <div class="col-12">
                  <div class="sisf-sis-section-title text-center section-title wow zoomIn">
                     <h3 class="sisf-m-subtitle">Since 2021</h3>
                     <h2 class="sisf-m-title">A Heritage of Diamond Expertise</h2>
                  </div>
            </div>
            </div>
            <div class="row align-items-center">
               <div class="col-md-4">
                  <div class="sisf-sis-section-title mb-0 section-title wow fadeInLeft">
                     <h2 class="sisf-m-title text-capitalize">Founded by Rahul Karwal,</h2>
                     <div class="sisf-m-text">
                           <p>
                           <b>Joaillerie</b> specializes in <b>natural diamond jewelry</b> certified by internationally recognized
                           institutions, including the Gemological Institute of America and the International Gemological
                           Institute. Our vision is to provide a premium luxury brand that offers <b>certified natural
                           diamond jewelry</b> directly to our customers with absolute elegance and exceptional quality.
                           </p>
                     </div>
                     <div class="sisf-m-button mt-4">
                           <a href="{{ url('contact-us'); }}" class="btn-default sisf-hover-reveal">Enquire Now</a>
                     </div>
                  </div>
               </div>
               <div class="col-md-5">
                  <div class="discover-img wow zoomIn">
                     <figure>
                           <img src="{{ url('basedir/image/A-Heritage-of-Diamond-Expertise.webp'); }}" alt="A Heritage of Diamond Expertise">
                     </figure>
                  </div>
               </div>
               <div class="col-md-3 position-relative mb-hide">
                  <div class="sisf-single-slider wow fadeInRight">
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
                                          <img src="{{ asset('basedir/image/no-img.jpg'); }}" class="image-fluid" alt="{{ $product->display_img_alt; }}">
                                          @endif
                                       </figure>
                                       </a>
                                       <!-- <div class="sisf-m-button text-center">
                                       <a href="{{ url('/product/'.$product->slug); }}" class="product_type_simple btn-default sisf-layout-filled">
                                          <span>Add to cart</span>
                                       </a>
                                       </div> -->
                                 </div>
                                 <div class="sisf-e-product-content text-center">
                                       <div class="sisf-product-categories sisf-e-info mt-3 mb-1">
                                       <a href="">{{ $product->category_name; }}</a>
                                       </div>
                                       <h3 class="sisf-e-product-title sisf-e-title entry-title text-center">
                                       <a class="sisf-e-product-title-link shop-product" href="{{ url('/product/'.$product->slug); }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $product->title; }}">{{ $product->title; }}</a>
                                       </h3>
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

      <!-- About Section Start -->
      <div class="our-story section">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-md-6">
                  <!-- Section-title Start -->
                  <div class="sisf-sis-section-title section-title mb-0 wow fadeInLeft">
                     <h3 class="sisf-m-subtitle">About Joaillerie</h3>
                     <h2 class="sisf-m-title mb-0">Redefining<br> the Standard of Natural Diamonds.</h2>
                     <div class="sisf-m-text pb-4">
                        <p>Where deep-rooted trade expertise meets modern luxury.</p>
                        <p>
                            Joaillerie was established in 2021 based on the single purpose of removing the
                            ambiguity in the diamond trade by Rahul Karwal. Trust being the only real currency
                            of an industry, we have noticed the necessity of a brand that values absolute
                            transparency, ethical sourcing and uncompromising quality.
                        </p>
                        <p>
                            We do not simply sell jewelry, we offer the guarantee that every stone in our hand is
                            a masterpiece of a 100% Earth-mined gem, as rated by the world-most reputable
                            gemological experts.
                        </p>
                     </div>
                  </div>
                  <!-- Section-title End -->
               </div>
               <div class="col-md-3 col-6">
                  <div class="your-destination-image wow fadeInRight">
                     <figure>
                        <img src="{{ url('basedir/image/Redefining-the-Standard-1.webp'); }}" class="animate-hover" alt="About Joaillerie">
                     </figure>
                  </div>
               </div>
               <div class="col-md-3 col-6">
                  <div class="your-destination-image wow fadeInRight">
                     <figure>
                        <img src="{{ url('basedir/image/Redefining-the-Standard-2.webp'); }}" class="animate-hover" alt="About Joaillerie 2">
                     </figure>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Section End -->
      
      <div class="our-commitment-section section pb-0" style="background-image: url('{{ url('basedir/image/Behind-the-Craft-bg.webp'); }}');background-size:cover;">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-md-8">
                  <!-- Section-Title Start -->
                  <div class="sisf-sis-section-title section-title mb-0 wow fadeInLeft">
                     <h3 class="sisf-m-subtitle text-white">The Leadership</h3>
                     <h2 class="sisf-m-title text-white">Behind the Craft: <br>Rahul Karwal</h2>
                     <div class="sisf-m-text">
                        <p class="text-white">
                            Having spent years of his life in the midst of the diamond trade, Rahul Karwal brings
                            his Trade-First viewpoint to Joaillerie. His knowledge of diamond sourcing, grading
                            and market dynamics allows Joaillerie to provide jewelry lovers with an elite level of
                            quality and transparency that is truly rare in the luxury market.
                        </p>
                     </div>
                  </div>
                  <!-- Section-Title End -->
               </div>
               <div class="col-md-4">
                  <!-- Video Play Button Start -->
                  <div class="video-play-button wow fadeInRight">
                     <div class="sisf-popup-item">
                        <figure>
                           <img src="{{ url('basedir/image/Behind-the-Craft.webp'); }}" class="w-100 top-rounded" alt="The Leadership">
                        </figure>
                     </div>
                  </div>
                  <!-- Video Play Button End --> 
               </div>
            </div>
         </div>
      </div>

      <!-- Values Section Start -->
      <div class="our-founders section our-priority-section" style="background-image: url('{{ url('basedir/image/OurCoreValuesbg.webp'); }}');background-size:cover;">
         <div class="container">
            <div class="row">
               <div class="col-12">
                  <!-- Section Title Start -->
                  <div class="sisf-sis-section-title sisf-title-center section-title text-center animated fadeInDown">
                     <h2 class="sisf-m-title">Our Core Values</h2>
                  </div>
                  <!-- Section Title End -->
               </div>
            </div>
            <div class="row">
               <div class="col-lg-4 col-md-6">
                  <div class="sis-team-member sisf-layout--top sisf-link-overlay wow fadeInLeft">
                     <div class="team-members-img position-relative">
                        <figure>
                           <img src="{{ url('basedir/image/Complete-Authenticity.webp'); }}" class="w-100" alt="Complete Authenticity">
                        </figure>
                     </div>
                     <div class="team-member-content mt-4">
                        <h4 class="sisf-m-title mb-2">Complete Authenticity</h4>
                        <p class="sisf-m-role mb-0">Absolute zero tolerance towards lab-grown or treated stones. Our brand is anchored on our promise of 100% natural diamonds.</p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6">
                  <div class="sis-team-member sisf-layout--top sisf-link-overlay wow zoomIn">
                     <div class="team-members-img position-relative">
                        <figure>
                           <img src="{{ url('basedir/image/Global-Standards.webp'); }}" class="w-100" alt="Global Standards">
                        </figure>
                     </div>
                     <div class="team-member-content mt-4">
                        <h4 class="sisf-m-title mb-2">Global Standards</h4>
                        <p class="sisf-m-role mb-0">We have partnered with GIA and IGI to give every jewelry a worldwide recognized birth certificate, which assures its value forever.</p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4 col-md-6">
                  <div class="sis-team-member sisf-layout--top sisf-link-overlay wow fadeInRight">
                     <div class="team-members-img position-relative">
                        <figure>
                           <img src="{{ url('basedir/image/Partner-Success.webp'); }}" class="w-100" alt="Partner Success">
                        </figure>
                     </div>
                     <div class="team-member-content mt-4">
                        <h4 class="sisf-m-title mb-2">Customer Excellence</h4>
                        <p class="sisf-m-role mb-0">We define our success by your satisfaction. We invest in your
                        experience, providing direct-source value and expert guidance to help you find the
                        perfect piece.</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Section End -->

      <!-- Section Start -->
      <section style="background-image: url('{{ url('basedir/image/BehindtheCraftbg.webp'); }}');background-size:cover;">
      <div class="partners-logo-section-ban section">
         <div class="container">
            <div class="row">
               <div class="col-12 col-md-10 ms-auto me-auto">
                  <!-- Section Title Start -->
                  <div class="sisf-sis-section-title sisf-title-center section-title text-center wow zoomIn">
                     <h2 class="sisf-m-title text-white">The Craftsmanship</h2>
                     <h3 class="sisf-m-subtitle text-white">From Earth to Elegance</h3>
                     <div class="sisf-m-text text-white">
                        <p>
                            We have a strict process of selection of every piece in our collection. We acquire our
                            diamonds directly through the most respected cutters in the industry, so that only the 1% of
                            the stones get into a Joaillerie setting. Our artisans then combine the old technique of
                            handcrafting with the modern accuracy in order to produce jewelry that is durable and
                            beautiful at the same time.
                        </p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Section End -->

      <!-- Section Start -->
      <div class="jewellery-collection-ban section pt-0">
         <div class="container">
            <div class="row row-cols-2 row-cols-lg-5 g-2 g-lg-5">
               <div class="col">
                  <div class="sisf-shortcode sisf-m  sisf-sis-info-cards sisf-layout--top sisf-link-overlay wow fadeInLeft">
                     <div class="sisf-e-main-image">
                        <figure>
                           <img src="{{ url('basedir/image/Sourcing.webp'); }}" alt="Sourcing">
                        </figure>
                     </div>
                     <div class="sisf-m-content my-4">
                        <h3 class="sisf-m-title text-center text-white">
                           Sourcing
                        </h3>
                     </div>
                  </div>
               </div>
               <div class="col">
                  <div class="sisf-shortcode sisf-m  sisf-sis-info-cards sisf-layout--top sisf-link-overlay wow zoomIn">
                     <div class="sisf-e-main-image">
                        <figure>
                           <img src="{{ url('basedir/image/Grading.webp'); }}" alt="Grading">
                        </figure>
                     </div>
                     <div class="sisf-m-content my-4">
                        <h3 class="sisf-m-title text-center text-white">
                           Grading
                        </h3>
                     </div>
                  </div>
               </div>
               <div class="col">
                  <div class="sisf-shortcode sisf-m  sisf-sis-info-cards sisf-layout--top sisf-link-overlay wow zoomIn">
                     <div class="sisf-e-main-image">
                        <figure>
                           <img src="{{ url('basedir/image/Designing.webp'); }}" alt="Designing">
                        </figure>
                     </div>
                     <div class="sisf-m-content my-4">
                        <h3 class="sisf-m-title text-center text-white">
                           Designing
                        </h3>
                     </div>
                  </div>
               </div>
               <div class="col">
                  <div class="sisf-shortcode sisf-m  sisf-sis-info-cards sisf-layout--top sisf-link-overlay wow fadeInRight">
                     <div class="sisf-e-main-image">
                        <figure>
                           <img src="{{ url('basedir/image/Setting.webp'); }}" alt="Setting">
                        </figure>
                     </div>
                     <div class="sisf-m-content my-4">
                        <h3 class="sisf-m-title text-center text-white">
                           Setting
                        </h3>
                     </div>
                  </div>
               </div>
               <div class="col">
                  <div class="sisf-shortcode sisf-m  sisf-sis-info-cards sisf-layout--top sisf-link-overlay wow fadeInRight">
                     <div class="sisf-e-main-image">
                        <figure>
                           <img src="{{ url('basedir/image/Certification.webp'); }}" alt="Certification">
                        </figure>
                     </div>
                     <div class="sisf-m-content my-4">
                        <h3 class="sisf-m-title text-center text-white">
                           Certification
                        </h3>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Section End -->
      </section>

      <div class="our-story section">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-md-6">
                  <div class="sisf-sis-section-title section-title mb-0 wow fadeInLeft">
                     <h2 class="sisf-m-title mb-0">The Infrastructure</h2>
                     <h3 class="sisf-m-subtitle">Pan-India Excellence</h3>
                     <div class="sisf-m-text pb-4">
                        <p>With a vision of covering the whole of the Indian subcontinent, the strong logistics system we
                        have provides that luxury, be it a metro city or a developing town, it is delivered to your
                        doorsteps, fully insured and tracked in real time.</p>
                     </div>
                  </div>
               </div>
               <div class="col-md-3 col-6">
                  <div class="your-destination-image wow fadeInRight">
                     <figure>
                        <img src="{{ url('basedir/image/The-Infrastructure-2.webp'); }}" class="animate-hover" alt="The Infrastructure">
                     </figure>
                  </div>
               </div>
               <div class="col-md-3 col-6">
                  <div class="your-destination-image wow fadeInRight">
                     <figure>
                        <img src="{{ url('basedir/image/The-Infrastructure-1.webp'); }}" class="animate-hover" alt="Pan-India Excellence">
                     </figure>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <div class="our-story section py-0">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-md-3 col-6">
                  <div class="your-destination-image wow fadeInRight">
                     <figure>
                        <img src="{{ url('basedir/image/The-Trust-Map-1.webp'); }}" class="animate-hover" alt="The Trust Map">
                     </figure>
                  </div>
               </div>
               <div class="col-md-3 col-6">
                  <div class="your-destination-image wow fadeInRight">
                     <figure>
                        <img src="{{ url('basedir/image/The-Trust-Map-2.webp'); }}" class="animate-hover" alt="The Trust Map 2">
                     </figure>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="sisf-sis-section-title section-title mb-0 wow fadeInLeft">
                     <h2 class="sisf-m-title mb-0">The Trust Map</h2>
                     <h3 class="sisf-m-subtitle">From Surat to Srinagar: A Network of Trust.</h3>
                     <div class="sisf-m-text pb-4">
                        <p>Serving over 1,000+ retail partners with a 99% on-time delivery rate across all Indian pin codes.</p>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <div class="our-story section">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-md-6">
                  <div class="sisf-sis-section-title section-title mb-0 wow fadeInLeft">
                     <h2 class="sisf-m-title mb-0">Our Commitment to the Future</h2>
                     <h3 class="sisf-m-subtitle">Preserving the Legacy of Natural Diamonds</h3>
                     <div class="sisf-m-text pb-4">
                        <p>
                            In an era of synthetic stones, Joaillerie stands as a guardian of <b>Natural Heritage.</b>
                            We feel like a diamond is a treasure, a memory and a legacy. We are determined to
                            make sure that each of our customers bearing the Joaillerie name bears a fragment
                            of the actual history of the earth-rare, natural, immortal.
                        </p>
                     </div>
                  </div>
               </div>
               <div class="col-md-3 col-6">
                  <div class="your-destination-image wow fadeInRight">
                     <figure>
                        <img src="{{ url('basedir/image/Our-Commitment-to2.webp'); }}" class="animate-hover" alt="Our Commitment to the Future">
                     </figure>
                  </div>
               </div>
               <div class="col-md-3 col-6">
                  <div class="your-destination-image wow fadeInRight">
                     <figure>
                        <img src="{{ url('basedir/image/Our-Commitment-to1.webp'); }}" class="animate-hover" alt="Our Commitment to the Future 2">
                     </figure>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <div id="sisf-page-footer-top-area-inner" class="footer-top-area-inner footer-top--area-inner sisf-content-full-width" style="background-image: url('{{ url('basedir/image/Let-Buildbg.webp'); }}');background-size:cover !important;">
        <div class="container">
            <div class="row">
                <div class="col-md-6 ms-auto me-auto">
                    <h5 class="text-center mb-4">Let’s Create Your Sparkle Together!</h5>
                    <div class="subscription-container text-center mt-4 border-bottom-0">
                        <a href="{{ url('products'); }}" class="btn-default sisf-hover-reveal">Browse the Collection</a>
                    </div>
                </div>
            </div>
        </div>
        </div>
</main>

@push('scripts')

@endpush

@endsection