@extends('front.layouts.app')
@section('title', $slugproduct->meta_title ?? 'Website')
@section('meta_description', $slugproduct->meta_desc ?? '')
@section('meta_keywords', $slugproduct->meta_keyword ?? '')
@section('content')
@push('headcode')
{!! $slugproduct->head_code ?? '' !!}
<style>
   .home2 #sisf-page-header-inner {
      border-bottom: 1px solid #eee;
   }
</style>
@endpush

@push('bodycode')
{!! $slugproduct->body_code ?? '' !!}
@include('front.partials.popform')
@endpush

<main>
   <div class="sisf-banner position-relative">
      <div class="banner-img"></div>
      <div class="sisf-page-title sisf-m sisf-title--standard sisf-alignment--center">
         <div class="sisf-m-inner">
            <div class="sisf-m-content sisf-content-grid ">
            </div>
         </div>
      </div>
   </div>

   <div class="sisf-page-section section">
      <div class="sisf-single">
         <div class="container">
            <div class="sisf-single-top">
             <div class="row sisf-single-top-row align-items-center">
                  <div class="col-md-4">
                     <div class="sisf-single-image">
                        <div class="product-gallery">
                           <div class="gallery--section position-relative product-main-gallery">
                              <div class="gallery-items page-gallery-box">
                                 <div class="product-gallery">
                                    <div class="wow fadeInUp">
                                       <figure>
                                             @if(!empty($slugproduct->display_img))
                                             <img src="{{ asset('basedir/uploads/products/'.$slugproduct->display_img); }}"
                                                class="img-fluid"
                                                alt="{{ (!empty($slugproduct->display_img_alt))?$slugproduct->display_img_alt_alt:$slugproduct->title; }}"
                                                loading="lazy">
                                             @else
                                             <img src="{{ asset('basedir/image/no-img.jpg'); }}" class="img-fluid"
                                                alt="{{ (!empty($slugproduct->display_img_alt))?$slugproduct->display_img_alt_alt:$slugproduct->title; }}"
                                                loading="lazy">
                                             @endif
                                       </figure>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-7">
                     <div class="single-product-summary">
                        <div class="sisf-product-title-box">
                           <h2 class="sisf-product-title">{{ $slugproduct->title; }}</h2>
                        </div>
                        <!-- <div class="sisf-product-price price mt-2">
                           @if(!empty($slugproduct['mrp']))
                           <span class="product-price-amount">₹{{ $slugproduct->mrp; }}</span>
                           @endif
                        </div> -->
                        <div class="product-details-short-description mt-3">
                           <p>@php echo $slugproduct->short_content; @endphp</p>
                        </div>
                        <div class="product_meta mt-4">
                           @if(!empty($slugproduct->packing_size))
                           <span class="sku_wrapper">
                              <span class="sisf-meta-label">Packing / Size:</span>
                              <span class="sku sisf-meta-value">{{ $slugproduct->packing_size; }}</span>
                           </span>
                           @endif
                           @if(!empty($slugproduct->type_case_lot))
                           <span class="posted_in">
                              <span class="sisf-meta-label">Type:</span>
                              <span class="sisf-meta-value">{{ $slugproduct->type_case_lot; }}</span>
                           </span>
                           @endif
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="product-tabs wc-tabs-wrapper">
               <div class="product-tab-nav wow fadeInUp" data-wow-delay="0.25s">
                  <ul class="nav nav-tabs" id="myTab" role="tablist">
                     <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#description"
                           type="button" role="tab" aria-selected="true">Description</button>
                     </li>
                  </ul>
               </div>
               <div class="product-tab-box tab-content" id="myTabContent">
                  <div class="our-vision-item tab-pane fade show active" id="description" role="tabpanel">
                     <div class="product-tab-content">
                        @php echo $slugproduct->long_content; @endphp
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</main>
@push('scripts')
@endpush
@endsection