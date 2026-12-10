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
    <!-- Page Title -->
    <title>Petona - Veterinary & Pet Care Clinic HTML Template</title>
	<!-- Favicon Icon -->
	<link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
	<!-- Google Fonts Css-->
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&display=swap" rel="stylesheet">
	<!-- Bootstrap Css -->
	<link href="{{ asset('basedir/web'); }}/css/bootstrap.min.css" rel="stylesheet" media="screen">
	<!-- SlickNav Css -->
	<link href="{{ asset('basedir/web'); }}/css/slicknav.min.css" rel="stylesheet">
	<!-- Swiper Css -->
	<link rel="stylesheet" href="{{ asset('basedir/web'); }}/css/swiper-bundle.min.css">
	<!-- Font Awesome Icon Css-->
	<link href="{{ asset('basedir/web'); }}/css/all.min.css" rel="stylesheet" media="screen">
	<!-- Animated Css -->
	<link href="{{ asset('basedir/web'); }}/css/animate.css" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
	<link rel="stylesheet" href="{{ asset('basedir/web'); }}/css/magnific-popup.css">
	<!-- Mouse Cursor Css File -->
	<link rel="stylesheet" href="{{ asset('basedir/web'); }}/css/mousecursor.css">
	<!-- Main Custom Css -->
	<link href="{{ asset('basedir/web'); }}/css/custom.css" rel="stylesheet" media="screen">
    @stack('headcode')
</head>
<body>

<!-- Preloader Start -->
	<!-- <div class="preloader">
		<div class="loading-container">
			<div class="loading"></div>
			<div id="loading-icon"><img src="images/loader.svg" alt=""></div>
		</div>
	</div> -->
	<!-- Preloader End -->

    <!-- Header Start -->
	<header class="main-header">
		<div class="header-sticky bg-section">
			<nav class="navbar navbar-expand-lg">
				<div class="container">
					<!-- Logo Start -->
					<a class="navbar-brand" href="{{ url('/') }}">
                      <img src="{{ asset('basedir/uploads/companysettings/'.$company->display_img) }}"alt="{{ $company->display_img_alt }}"style="width: 150px;">
                   </a>
					<!-- Logo End -->

                    <!-- Main Menu Start -->
                    <div class="collapse navbar-collapse main-menu">
                         <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item"><a class="nav-link" href="{{ url('/'); }}">Home</a>   
                                </li>
                                <li class="nav-item"><a class="nav-link" href="{{ url('/about-us'); }}">About Us</a>
                                <li class="nav-item submenu"><a class="nav-link" href="{{ url('/products'); }}">Products</a>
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
                                </li>
                                <li class="nav-item"><a class="nav-link" href="{{ url('/blog'); }}">Blog</a></li>
                              </li><li class="nav-item"><a class="nav-link" href="{{ url('/contact-us'); }}">Contact</a></li>
                            </ul>
                        </div>
                        <!-- Header Btn Start -->
                        <div class="header-btn">
                            <a href="{{ url('/contact-us'); }}" class="btn-default btn-highlighted">Book Appointment</a>
                        </div>
                        <!-- Header Btn End -->
                    </div>
					<!-- Main Menu End -->
					<div class="navbar-toggle"></div>
				</div>
			</nav>
			<div class="responsive-menu"></div>
		</div>
	</header>
	<!-- Header End -->