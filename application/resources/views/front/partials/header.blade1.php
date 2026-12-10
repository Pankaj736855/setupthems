<!DOCTYPE html>
<html lang="en">
<head>

    <!-- Basic Meta -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Title -->
    <title>@yield('title', $company->company_name ?? 'Website')</title>

    <!-- SEO Meta -->
    <meta name="description" content="@yield('meta_description', $company->meta_desc ?? '')">
    <meta name="keywords" content="@yield('meta_keywords', $company->meta_keyword ?? '')">
    <meta name="author" content="{{ $company->company_name ?? '' }}">

    <!-- Robots -->
    <meta name="robots" content="noindex,nofollow,max-image-preview:large">

    <!-- Canonical -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Theme Color -->
    <meta name="theme-color" content="#ffffff">

    <!-- Format -->
    <meta name="format-detection" content="telephone=no">

    <!-- ===================== -->
    <!-- Open Graph (Facebook) -->
    <!-- ===================== -->

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $company->company_name ?? '' }}">
    <meta property="og:locale" content="en_IN">
    <meta property="og:title" content="@yield('title', $company->company_name ?? '')">
    <meta property="og:description" content="@yield('meta_description', $company->meta_desc ?? '')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ isset($company->display_img) ? asset('basedir/uploads/companysettings/'.$company->display_img) : '' }}">
    <meta property="og:image:alt" content="{{ $company->display_img_alt ?? $company->company_name }}">

    <!-- ===================== -->
    <!-- Twitter Cards -->
    <!-- ===================== -->

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $company->company_name ?? '')">
    <meta name="twitter:description" content="@yield('meta_description', $company->meta_desc ?? '')">
    <meta name="twitter:image" content="{{ isset($company->display_img) ? asset('basedir/uploads/companysettings/'.$company->display_img) : '' }}">
    <meta name="twitter:image:alt" content="{{ $company->display_img_alt ?? $company->company_name }}">

    <!-- ===================== -->
    <!-- FAVICONS -->
    <!-- ===================== -->

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="manifest" href="{{ asset('site.webmanifest') }}">


    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Old+Standard+TT:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Corinthia:wght@400;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Simple Line Icons Link -->
    <link rel="stylesheet" href="{{ asset('basedir/web'); }}/css/simple-line-icons.css">
    <!-- SlickNav Css -->
    <link href="{{ asset('basedir/web'); }}/css/slicknav.min.css" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="{{ asset('basedir/web'); }}/css/swiper-bundle.min.css">
    <!-- Font Awesome Icon Css-->
    <link href="{{ asset('basedir/web'); }}/css/all.css" rel="stylesheet" media="screen">
    <!-- Animated Css -->
    <link href="{{ asset('basedir/web'); }}/css/animate.css" rel="stylesheet">
    <!-- Audio Css File -->
    <link rel="stylesheet" href="{{ asset('basedir/web'); }}/css/plyr.css">
    <!-- Main Custom Css -->
    <link href="{{ asset('basedir/web'); }}/css/custom.css" rel="stylesheet" media="screen">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Story+Script&display=swap" rel="stylesheet">

    <!-- ===================== -->
    <!-- STACK -->
    <!-- ===================== -->

    @stack('headcode')

    <!-- ===================== -->
    <!-- SCHEMA -->
    <!-- ===================== -->

    @include('front.partials.schema.organization')
    @include('front.partials.schema.website')

</head>
<body>
    @stack('bodycode')
    <header id="sisf-page-header" class="home2 sisf-main-header sisf-standerd-header sisf--standerd-header">
      <div class="header-top sisf-skin--light">
         <div class="container">
            <div class="row">
               <div class="col-12">
                  <div class="header_col">
                     <div class="sisf-widget-holder sisf--left">
                        <div id="sis_core_icon_list_item-3"
                           class="widget widget_sis_core_icon_list_item sisf-top-bar-widget">
                           <div class="sisf-icon-list-item sisf-icon--icon-pack">
                              @php 
                                if(isset($company->mobiles)&&!empty($company->mobiles)){
                                    $arrmbs=explode(',',$company->mobiles);
                                }
                              @endphp
                              <a href="tel:{{ (isset($arrmbs[0]))?$arrmbs[0]:'+91-0000000000'; }}" class="text-white">
                                 <span class="sisf-e-title-inner">
                                    <span class="sisf-e-title-text"><span
                                          class="sisf-icon-simple-line-icons icon-call-out sisf-icon sisf-e"></span>
                                       Call us: {{ (isset($arrmbs[0]))?$arrmbs[0]:'+91-0000000000'; }}</span>
                                 </span>
                              </a>

                              @php 
                                 if(isset($company->emails)&&!empty($company->emails)){
                                    $arremails=explode(',',$company->emails);
                                 }
                              @endphp
                              <a href="mailto:{{ (isset($arremails[0]))?$arremails[0]:'example@gmail.com'; }}" class="text-white ms-3">
                                 <span class="sisf-e-title-inner">
                                    <span class="sisf-e-title-text"><span
                                          class="sisf-icon-simple-line-icons icon-envelope sisf-icon sisf-e"></span>
                                       Mail : {{ (isset($arremails[0]))?$arremails[0]:'example@gmail.com'; }}</span>
                                 </span>
                              </a>
                           </div>
                        </div>
                     </div>
                     <div class="sisf-widget-holder sisf--center">
                        <div class="sisf-top-bar-widget">
                           <div class="scroll-text text-white text-uppercase mb-0 d-flex align-items-center">
                              <span>Certified Natural Diamond Jewelry with <strong>Trust </strong> and Quality</span>
                           </div>
                        </div>
                     </div>
                     <div class="header-right-icons">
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
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div id="sisf-page-header-inner"
         class="sisf-skin--dark align-items-center d-flex justify-content-center position-relative">
         <div class="container">
            <div class="row">
               <div class="col-md-5">
                  <div class="sisf-divided-header-left-wrapper justify-content-between d-flex align-items-center">
                     <nav class="navbar navbar-expand-lg d-flex align-items-center">
                        <!-- Main Menu Start -->
                        <div class="collapse navbar-collapse main-menu home-2">
                           <div class="nav-menu-wrapper">
                              <ul class="navbar-nav" id="menu">
                                 <li class="nav-item submenu"><a class="nav-link" href="{{ url('/'); }}">Home</a></li>
                                 <li class="nav-item submenu"><a class="nav-link" href="{{ url('/about-us'); }}">About Us</a></li>

                                 <li class="nav-item submenu">
                                    <a class="nav-link" href="{{ url('/products'); }}">
                                       Products
                                    </a>
                                    <ul class="sub-menu">
                                       @include('front.partials.category-menu', [
                                             'categories' => $navCategories
                                       ])
                                    </ul>
                                 </li>

                                 @if(isset($pages) && count($pages) > 0)
                                    <li class="nav-item submenu">
                                       <a class="nav-link" href="#">
                                             Pages
                                             <i class="fas fa-chevron-down custom-toggle-icon ps-1"></i>
                                       </a>
                                       <ul class="sub-menu">
                                          @foreach($pages as $page)
                                             <li class="nav-item">
                                                <a class="nav-link" href="{{ url($page->slug) }}">
                                                      {{ $page->title }}
                                                </a>
                                             </li>
                                          @endforeach
                                       </ul>
                                    </li>
                                 @endif

                                 <li class="nav-item submenu"><a class="nav-link" href="{{ url('/blog'); }}">Blogs</a></li>
                                 <li class="nav-item submenu"><a class="nav-link" href="{{ url('/contact-us'); }}">Contact</a></li>
                              </ul>
                           </div>
                        </div>
                        <!-- Main Menu End -->
                     </nav>
                  </div>
               </div>
               <div class="col-md-2 col-4 d-flex align-items-center justify-content-center">
                  <a class="navbar-brand sisf-header-logo-link mobile-none" href="{{ url('/'); }}">
                     <img src="{{ asset('basedir/uploads/companysettings/'.$company->display_img) }}" alt="{{ $company->display_img_alt; }}">
                  </a>
               </div>
               <div class="col-md-5 col-8">
                  <div class="sisf-divided-header-right-wrapper d-flex justify-content-end align-items-center position-relative">
                     <div class="header-icon d-flex align-items-center">
                        
                        <div class="full-width-search-bar me-4">
                           <!-- 🔍 Search Icon -->
                           <div class="search-icon" id="openSearch">
                              <span><i class="fa-solid fa-magnifying-glass"></i></span>
                           </div>
                           <!-- 🔎 Fullscreen Search Overlay -->
                           <form id="search_form">
                           <div class="search-overlay" id="searchOverlay">
                              <input type="text" id="search_inp" placeholder="SEARCH HERE..." required="required" autocomplete="off" class="search-input">
                              <span class="close-btn" id="closeSearch">
                                 <i class="fa-solid fa-xmark"></i>
                              </span>
                           </div>
                           </form>
                        </div>
                        <div class="user-icon mx-4 contacthide">
                           <span class="sisf-shortcode sisf-m  sisf-icon-holder sisf-size--default sisf-layout--normal">
                              <a href="pop" data-bs-toggle="modal" data-bs-target="#newsletterModal">
                                 <span class="sisf-icon-dripicons dripicons-user sisf-icon sisf-e">
                                    <i class="fa-regular fa-sticky-note"></i>
                                 </span>
                              </a>
                           </span>
                        </div>
                        <a href="{{ url('/contact-us'); }}" class="btn-default sisf-hover-reveal">Get a Quote</a>

                     </div>
                  </div>
                  <div class="navbar-toggle"></div>
                  <div class="responsive-menu"></div>
               </div>
            </div>
         </div>
      </div>
   </header>