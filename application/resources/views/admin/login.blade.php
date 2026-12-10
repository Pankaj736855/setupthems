<head>
	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login - Admin Website Management</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Login - Admin Website Management">
    <meta name="keywords" content="Login - Admin Website Management">
	<meta name="author" content="Developer">
	<meta name="robots" content="index, follow">
	<!-- Favicon -->
	<link rel="shortcut icon" href="{{ asset('/basedir/webpanel'); }}/images/favicon.png">
	<!-- Apple Icon -->
	<link rel="apple-touch-icon" href="{{ asset('/basedir/webpanel'); }}/images/apple-icon.png">
	<!-- Bootstrap CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="{{ asset('/basedir/webpanel'); }}/css/tabler-icons.min.css">
	<!-- Main CSS -->
	<link rel="stylesheet" href="{{ asset('/basedir/webpanel'); }}/css/style.css" id="app-style">
</head>

<body class="account-page bg-white">

    <div class="main-wrapper">
       <div class="overflow-hidden p-3 acc-vh">
            <div class="row vh-100 w-100 g-0"> 
                <div class="col-lg-6 d-flex align-items-center overflow-y-auto overflow-x-hidden">
                    <div class="row w-100">

                        <div class="col-md-10 mx-auto">
                            <form action="{{ url(config('constants.admin_prefix').'/login-check') }}" method="POST" class="d-flex justify-content-between flex-column p-4 pb-0">
                                @csrf
                                <div class="mb-4 auth-logo">
                                    @if(isset($company->display_img))
                                    <img src="{{ asset('basedir/uploads/companysettings/'.$company->display_img) }}" style="max-width: 100px;" class="img-fluid" alt="Logo">
                                    @else
            						<h4 class="py-2">Dashboard</h4>
            						@endif
                                </div>
                                <div class="py-5">
                                    <div class="mb-3">
                                        <h3 class="mb-2">Sign In</h3>
                                        <p class="mb-0">Access the Admin panel using your email and passcode.</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Username / Email Address</label>
                                        <p>
                                            @error('email_username')
                                            <span class="text-danger">
                                                {{ $message }}
                                            </span>
                                            @enderror
                                        </p>
                                        <div class="input-group input-group-flat">
                                            <input type="text" id="email_username" name="email_username" value="{{ old('email_username') }}" class="form-control">
                                            <span class="input-group-text">
                                                <i class="ti ti-mail"></i>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        @error('password')
                                        <p>
                                            <span class="text-danger">
                                                {{ $message }}
                                            </span>
                                        </p>
                                        @enderror
                                        <div class="input-group input-group-flat pass-group">
                                            <input type="password" id="password" name="password" class="form-control pass-input">
                                            <span class="input-group-text toggle-password ">
                                                <i class="ti ti-eye-off"></i>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    
                                    @if(session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                    @endif

                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="form-check form-check-md d-flex align-items-center">
                                            <input class="form-check-input mt-0" type="checkbox" value="" id="remember_me" name="remember_me" checked="">
                                            <label class="form-check-label text-dark ms-1" for="checkebox-md">
                                                Remember Me
                                            </label>
                                        </div>
                                        <div class="text-end">
                                            <a href="javascript:void(0)" class="link-danger fw-medium link-hover">Forgot Password?</a>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary w-100">Sign In</button>
                                    </div>
                                    <div class="mb-3">
                                        <p class="mb-0">New on our platform?<a href="javascript:void(0)" class="link-indigo fw-bold link-hover"> Create an account</a></p>
                                    </div>
                                </div>
                                <div class="pb-4">
                                    <p class="text-dark mb-0">Copyright &copy; <script>document.write(new Date().getFullYear())</script> - Dashboard</p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <div class="col-lg-6 account-bg-01">
                <img src="{{ asset('basedir/image/login.webp') }}"alt="Account"class="img-fluid w-100 h-100 object-fit-cover">
            </div>
            </div>
        </div>
    </div>
    <!-- End Wrapper -->

    <!-- jQuery -->
	<script src="https://code.jquery.com/jquery-3.7.1.min.js"
		integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
	<!-- Main JS -->
	<script src="{{ asset('/basedir/webpanel'); }}/js/script.js"></script>

</body>

</html>