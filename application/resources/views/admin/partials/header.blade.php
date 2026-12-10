<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title')</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="@yield('meta_description')">
    <meta name="keywords" content="@yield('meta_keywords')">
	<meta name="author" content="Developer">
	<meta name="robots" content="index, follow">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<!-- Favicon -->
	<link rel="shortcut icon" href="{{ asset('/image'); }}/favicon.png">
	<!-- Apple Icon -->
	<link rel="apple-touch-icon" href="{{ asset('/image'); }}/favicon.png">
	<!-- Theme Config Js -->
	<script src="{{ asset('/basedir/webpanel'); }}/js/theme-script.js"></script>
	<!-- Bootstrap CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="{{ asset('/basedir/webpanel'); }}/css/tabler-icons.min.css">
	<!-- Simplebar CSS -->
	<link rel="stylesheet" href="{{ asset('/basedir/webpanel'); }}/css/simplebar.min.css">
	<!-- Main CSS -->
	<link rel="stylesheet" href="{{ asset('/basedir/webpanel'); }}/css/style.css" id="app-style">

	
</head>

<body>

<div id="preloader">
  <div id="loader"></div>
</div>

	<!-- Begin Wrapper -->
	<div class="main-wrapper">

		<!-- Topbar Start -->
		<header class="navbar-header">
			<div class="page-container topbar-menu">
				<div class="d-flex align-items-center gap-2">

					<!-- Logo -->
					<a href="{{ url(config('constants.admin_prefix').'/dashboard') }}" class="logo">

						<!-- Logo Normal -->
						<span class="logo-light">
							<span class="logo-lg"><img src="{{ asset('/basedir/webpanel'); }}/images/logo.svg" alt="logo"></span>
							<span class="logo-sm"><img src="{{ asset('/basedir/webpanel'); }}/images/logo-small.svg" alt="small logo"></span>
						</span>

						<!-- Logo Dark -->
						<span class="logo-dark">
							<span class="logo-lg"><img src="{{ asset('/basedir/webpanel'); }}/images/logo-white.svg" alt="dark logo"></span>
						</span>
					</a>

					<!-- Sidebar Mobile Button -->
					<a id="mobile_btn" class="mobile-btn" href="#sidebar">
						<i class="ti ti-menu-deep fs-24"></i>
					</a>

					<button class="sidenav-toggle-btn btn border-0 p-0" id="toggle_btn2">
						<i class="ti ti-arrow-bar-to-right"></i>
					</button>

					<!-- Search -->
					<!-- <div class="me-auto d-flex align-items-center header-search d-lg-flex d-none">
						<div class="input-icon position-relative me-2">
							<input type="text" class="form-control" placeholder="Search Keyword">
							<span class="input-icon-addon d-inline-flex p-0 header-search-icon"><i
									class="ti ti-command"></i></span>
						</div>
					</div> -->

				</div>

				<div class="d-flex align-items-center">

					<!-- Search for Mobile -->
					<div class="header-item d-flex d-lg-none me-2">
						<button class="topbar-link btn" data-bs-toggle="modal" data-bs-target="#searchModal"
							type="button">
							<i class="ti ti-search fs-16"></i>
						</button>
					</div>


					<!-- Minimize -->
					<div class="header-item">
						<div class="dropdown me-2">
							<a href="javascript:void(0);" class="btn topbar-link btnFullscreen"><i
									class="ti ti-maximize"></i></a>
						</div>
					</div>
					<!-- Minimize -->

					<!-- Light/Dark Mode Button -->
					<div class="header-item d-none d-sm-flex me-2">
						<button class="topbar-link btn topbar-link" id="light-dark-mode" type="button">
							<i class="ti ti-moon fs-16"></i>
						</button>
					</div>

					<!-- pages -->
					<div class="header-item d-none d-sm-flex">
						<div class="dropdown me-2">
							<a href="{{ url('/'); }}" target="blank" class="btn topbar-link topbar-teal-link"
								data-bs-toggle="">
								<i class="ti ti-world"></i>
							</a>
						</div>
					</div>

					<!-- <div class="header-line"></div> -->

					<!-- Notification Dropdown -->
					<div class="header-item">
						<div class="dropdown me-2">

							<button class="topbar-link btn topbar-link dropdown-toggle drop-arrow-none"
								data-bs-toggle="dropdown" data-bs-offset="0,24" type="button" aria-haspopup="false"
								aria-expanded="false">
								<i class="ti ti-bell-check fs-18 animate-ring"></i>
								<span class="badge rounded-pill"> </span>
							</button>

							<div class="dropdown-menu p-0 dropdown-menu-end dropdown-menu-lg"
								style="min-height: 300px;">

								<div class="p-2 border-bottom">
									<div class="row align-items-center">
										<div class="col">
											<h6 class="m-0 fs-16 fw-semibold"> Notifications</h6>
										</div>
									</div>
								</div>

								<!-- Notification Body -->
								<div class="notification-body position-relative z-2 rounded-0" data-simplebar="">

									<!-- Item-->
									<div class="dropdown-item notification-item py-3 text-wrap border-bottom"
										id="notification-1">
										<div class="d-flex">
											<div class="me-2 position-relative flex-shrink-0">
												<img src="{{ asset('/basedir/webpanel'); }}/images/user-01.jpg" class="avatar-md rounded-circle"
													alt="Img">
											</div>
											<div class="flex-grow-1">
												<p class="mb-0 fw-medium text-dark">John Doe</p>
												<p class="mb-1 text-wrap">
													left 6 comments on <span class="fw-medium text-dark">Isla Nublar
														SOC2 compliance report</span>
												</p>
												<div class="d-flex justify-content-between align-items-center">
													<span class="fs-12"><i class="ti ti-clock me-1"></i>4 min ago</span>
													<div
														class="notification-action d-flex align-items-center float-end gap-2">
														<a href="javascript:void(0);"
															class="notification-read rounded-circle bg-danger"
															data-bs-toggle="tooltip" title=""
															data-bs-original-title="Make as Read"
															aria-label="Make as Read"></a>
														<button class="btn rounded-circle p-0"
															data-dismissible="#notification-1">
															<i class="ti ti-x"></i>
														</button>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>

								<!-- View All-->
								<div class="p-2 rounded-bottom border-top text-center">
									<a href="notifications.html"
										class="text-center text-decoration-underline fs-14 mb-0">
										View All Notifications
									</a>
								</div>
							</div>
						</div>
					</div>

					<!-- User Dropdown -->
					<div class="dropdown profile-dropdown d-flex align-items-center justify-content-center">
						<a href="javascript:void(0);"
							class="topbar-link dropdown-toggle drop-arrow-none position-relative"
							data-bs-toggle="dropdown" data-bs-offset="0,22" aria-haspopup="false" aria-expanded="false">
							<img 
							@if(!empty($usersdetails->display_img))
							src="{{ asset('/basedir/uploads/profilesettings/'.$usersdetails->display_img); }}"
							@else
							src="{{ asset('/image/no-user.png'); }}"
							@endif
							width="38" class="rounded-1 d-flex" alt="user-image">
							<span class="online text-success"><i
									class="ti ti-circle-filled d-flex bg-white rounded-circle border border-1 border-white"></i></span>
						</a>
						<div class="dropdown-menu dropdown-menu-end dropdown-menu-md p-2">

							<div class="d-flex align-items-center bg-light rounded-3 p-2 mb-2">
								<img 
								@if(!empty($usersdetails->display_img))
								src="{{ asset('/basedir/uploads/profilesettings/'.$usersdetails->display_img); }}"
								@else
								src="{{ asset('/image/no-user.png'); }}"
								@endif
								class="rounded-circle" width="42" height="42" alt="Img">
								<div class="ms-2">
									<p class="fw-medium text-dark mb-0">{{ $usersdetails->name ?? '' }}</p>
									<span class="d-block fs-13">Admin</span>
								</div>
							</div>

							<!-- Item-->
							 <a href="{{ url(config('constants.admin_prefix').'/profile-settings') }}" class="dropdown-item">
								<i class="ti ti-user-circle me-1 align-middle"></i>
								<span class="align-middle">Profile Settings</span>
							</a>
							<div class="pt-2 mt-2 border-top">
                                <a href="{{ url(config('constants.admin_prefix').'/logout') }}" class="dropdown-item text-danger">
                                    <i class="ti ti-logout me-1 fs-17 align-middle"></i>
                                    <span class="align-middle">Sign Out</span>
                                </a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>
		<!-- Topbar End -->

		<!-- Sidenav Menu Start -->
		<div class="sidebar" id="sidebar">
			<!-- Start Logo -->
			<div class="sidebar-logo">
				<div>
					<!-- Logo Normal -->
					<a href="{{ url(config('constants.admin_prefix').'/dashboard') }}" class="logo logo-normal">
						@if(isset($company->display_img))
						<img src="{{ asset('basedir/uploads/companysettings/'.$company->display_img) }}" alt="{{ $company->display_img_alt; }}">
						@else
						<h4 class="py-2">Dashboard</h4>
						@endif
					</a>
					<!-- Logo Small -->
					<a href="{{ url(config('constants.admin_prefix').'/dashboard') }}" class="logo-small">
						<img src="{{ asset('/basedir/webpanel'); }}/images/logo-small.svg" alt="Logo">
					</a>
					<!-- Logo Dark -->
					<a href="{{ url(config('constants.admin_prefix').'/dashboard') }}" class="dark-logo">
						<img src="{{ asset('/basedir/webpanel'); }}/images/logo-white.svg" alt="Logo">
					</a>
				</div>
				<button class="sidenav-toggle-btn btn border-0 p-0 active" id="toggle_btn">
					<i class="ti ti-arrow-bar-to-left"></i>
				</button>
				<!-- Sidebar Menu Close -->
				<button class="sidebar-close">
					<i class="ti ti-x align-middle"></i>
				</button>
			</div>
			<!-- End Logo -->

			<!-- Sidenav Menu -->
			<div class="sidebar-inner" data-simplebar="">
				<div id="sidebar-menu" class="sidebar-menu">
					<ul>
						<li class="menu-title"><span>Main Menu</span></li>
						<li>
							<ul>
								<li class="{{ request()->is(
										config('constants.admin_prefix').'/dashboard'
									) ? 'active' : '' }}">
									<a href="{{ url(config('constants.admin_prefix').'/dashboard') }}" class="">
										<i class="ti ti-dashboard"></i><span>Dashboard</span>
									</a>
								</li>
								<li class="submenu">
									<a class="{{ request()->is(
										config('constants.admin_prefix').'/category'
									) ? 'subdrop' : '' }}" href="javascript:void(0);"><i
											class="ti ti-brand-airtable"></i><span>Categories</span><span
											class="menu-arrow"></span></a>
									     <ul style="{{ request()->is(
										config('constants.admin_prefix').'/category'
									) ? 'display: block;' : '' }}">
										<li><a href="{{ url(config('constants.admin_prefix').'/category') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/category'
									) ? 'active' : '' }}">Add New Category</a></li>
										<li><a href="{{ url(config('constants.admin_prefix').'/categories') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/categories'
									) ? 'active' : '' }}">Manage Categories</a></li>
									</ul>
								</li>
								
								<li class="submenu">
									<a href="#" class="{{ request()->is(
										config('constants.admin_prefix').'/product'
									) ? 'subdrop' : '' }}">
										<i class="ti ti-box"></i><span>Products</span>
										<span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->is(
										config('constants.admin_prefix').'/product'
									) ? 'display: block;' : '' }}">
										<li><a href="{{ url(config('constants.admin_prefix').'/product') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/product'
									) ? 'active' : '' }}">Add New Product</a></li>
										<li><a href="{{ url(config('constants.admin_prefix').'/products') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/products'
									) ? 'active' : '' }}">Manage Products</a></li>
									</ul>
								</li>

								<li class="{{ request()->is(
										config('constants.admin_prefix').'/testimonial'
									) ? 'active' : '' }}"><a href="{{ url(config('constants.admin_prefix').'/testimonial') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/testimonial'
									) ? 'active' : '' }}"><i class="ti ti-users"></i><span>Testimonials</span></a></li>

								<li class="{{ request()->is(config('constants.admin_prefix').'/banners') ? 'active' : '' }}">
									<a href="{{ url(config('constants.admin_prefix').'/banners') }}" class="{{ request()->is(config('constants.admin_prefix').'/banners') ? 'active' : '' }}">
										<i class="ti ti-photo"></i><span>Banners</span>
									</a>
								</li>


							<li class="{{ request()->is(config('constants.admin_prefix').'/links-brochure*') ? 'active' : '' }}">
									<a href="{{ url(config('constants.admin_prefix').'/links-brochure') }}" class="{{ request()->is(config('constants.admin_prefix').'/links-brochure*') ? 'active' : '' }}">
										<i class="ti ti-link"></i><span>Links / Brochure</span>
									</a>
								</li>



								<li class="{{ request()->is(
										config('constants.admin_prefix').'/media-library'
									) ? 'active' : '' }} {{ request()->is(
										config('constants.admin_prefix').'/media-gallery'
									) ? 'active' : '' }}"><a href="{{ url(config('constants.admin_prefix').'/media-library') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/media-library'
									) ? 'active' : '' }}"><i class="ti ti-folder"></i><span>Media Library</span></a></li>

								<li class="menu-title"><span>SEO Manage</span></li>

								<li class="submenu">
									<a href="#" class="{{ request()->is(
										config('constants.admin_prefix').'/blog'
									) ? 'subdrop' : '' }}">
										<i class="ti ti-brand-blogger"></i><span>Blogs / Pages</span>
										<span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->is(
										config('constants.admin_prefix').'/blog'
									) ? 'display: block;' : '' }}">
										<li><a href="{{ url(config('constants.admin_prefix').'/blog') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/blog'
									) ? 'active' : '' }}">Add New</a></li>
										<li><a href="{{ url(config('constants.admin_prefix').'/blogs') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/blogs'
									) ? 'active' : '' }}">Manage Blogs</a></li>
									<li><a href="{{ url(config('constants.admin_prefix').'/pages') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/pages'
									) ? 'active' : '' }}">Manage Pages</a></li>

									

									<!-- <li><a href="{{ url(config('constants.admin_prefix').'/blog-category') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/blog-category'
									) ? 'active' : '' }}">Blog Categories</a></li> -->
									</ul>
								</li>

								<li class="{{ request()->is(
										config('constants.admin_prefix').'/seo-page'
									) ? 'active' : '' }} {{ request()->is(
										config('constants.admin_prefix').'/common-codes'
									) ? 'active' : '' }}"><a href="{{ url(config('constants.admin_prefix').'/seo-page') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/common-codes'
									) ? 'active' : '' }}"><i class="ti ti-seo"></i><span>SEO Page</span></a></li>

								<li class="menu-title"><span>Settings</span></li>

								<li class="submenu">
									<a href="#" class="{{ request()->is(
										config('constants.admin_prefix').'/company-settings'
									) ? 'subdrop' : '' }}">
										<i class="ti ti-world-cog"></i><span>Website Settings</span>
										<span class="menu-arrow"></span>
									</a>
									<ul style="{{ request()->is(
										config('constants.admin_prefix').'/company-settings'
									) ? 'display: block;' : '' }}">
										<li><a href="{{ url(config('constants.admin_prefix').'/company-settings') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/company-settings'
									) ? 'active' : '' }}">Company Settings</a></li>
										<li><a href="{{ url(config('constants.admin_prefix').'/social-links') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/social-links'
									) ? 'active' : '' }}">Social Links</a></li>
									<li><a href="{{ url(config('constants.admin_prefix').'/email-settings') }}" class="{{ request()->is(
										config('constants.admin_prefix').'/email-settings'
									) ? 'active' : '' }}">Email Settings</a></li>
									</ul>
								</li>

							</ul>
						</li>
						<!-- <li class="menu-title"><span>CRM</span></li> -->
	
					</ul>
				</div>
			</div>

		</div>
		<!-- Sidenav Menu End -->

		<!-- ========================
			Start Page Content
		========================= -->

		<div class="page-wrapper">

			<!-- Start Content -->
			