@extends('admin.layouts.app')

@section('title', 'Admin - Profile Settings Website Management')
@section('meta_description', 'Admin Profile Settings page')
@section('meta_keywords', 'admin,Profilesettings,management')

@section('content')
<link
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
    rel="stylesheet"
/>
<!-- Start Content -->
<div class="content">

	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-1">Manage Profile</h4>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0 p-0">
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/dashboard') }}	">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Profile</li>
				</ol>
			</nav>
		</div>
		<div class="gap-2 d-flex align-items-center flex-wrap">
			<a href="javascript:void(0);" class="btn btn-icon btn-outline-light shadow" data-bs-toggle="tooltip"
				data-bs-placement="top" aria-label="Refresh" data-bs-original-title="Refresh"><i
					class="ti ti-refresh"></i></a>
			<a href="javascript:void(0);" class="btn btn-icon btn-outline-light shadow" data-bs-toggle="tooltip"
				data-bs-placement="top" aria-label="Collapse" data-bs-original-title="Collapse" id="collapse-header"><i
					class="ti ti-transition-top"></i></a>
		</div>
	</div>

	<form id="DataaddForm" enctype="multipart/form-data">
		@csrf
		<div class="card border-0">
			<div class="card-body pb-0 pt-0 px-2">
				<ul class="nav nav-tabs nav-bordered nav-bordered-primary">
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/profile-settings') }}" class="nav-link p-2 active">
							<i class="ti ti-table me-2"></i>Profile
						</a>
					</li>
					<li class="nav-item ms-auto d-flex align-items-center">
						<a href="{{ url(config('constants.admin_prefix').'/profile-settings') }}" class="btn btn-sm btn-danger text-white me-1">Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary animatebtn">Submit Form</button>
					</li>
				</ul>
			</div>
		</div>

		<div class="row">
			<div class="col-xl-12 col-lg-12">
				<div class="card">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">Profile</h5>
						</div>
							<div class="">
								<div class="row gy-2">
									<div class="col-xxl-12 col-md-12 col-sm-12">
										<div class="mb-3">
											<h6 class="mb-1">Admin Information</h6>
											<p class="mb-0">Provide the information below</p>
										</div>
										<div class="mb-3">
											<div class="profile-upload d-flex align-items-center">
												<div class="profile-upload-img avatar avatar-xxl border border-dashed rounded position-relative flex-shrink-0">
													@if(isset($editdata)&&!empty($editdata->display_img))
													<span class="ti ti-trash singleimgdelbtn"
													data-display_img="{{ (isset($editdata))?$editdata->display_img:''; }}"
													data-pid="{{ (isset($editdata))?$editdata->id:''; }}"
													></span>
													@endif
													<img 
													@if(isset($editdata)&&!empty($editdata->display_img))
														src="{{ url('basedir/uploads/profilesettings/'.$editdata->display_img); }}"
													@else
														src="{{ url('basedir/webpanel/img/no-img.png'); }}"
													@endif
														class="img-fluid rounded"
														id="display_img_preview"
														alt="Preview Image">
												</div>
												<div class="profile-upload-content ms-3">
													<label class="d-inline-flex align-items-center position-relative btn btn-primary btn-sm mb-2">
														<i class="ti ti-file-broken me-1"></i>
														Upload Profile Image
														<input type="file"
															name="display_img"
															id="display_img"
															accept="image/*"
															class="position-absolute w-100 h-100 opacity-0 top-0 start-0 filecbtn">
													</label>
													<p class="mb-0 small">
														JPG, GIF or PNG. Max size of 800K
													</p>
												</div>
											</div>
										</div>
									</div>

									<div class="col-xxl-12 col-md-12">
										<div>
											<label for="name" class="form-label">Name <span class="text-danger">*</span></label>
											<input type="text" class="form-control" name="name" id="name" value="{{ (isset($editdata))?$editdata->name:''; }}" placeholder="Your Name">
										</div>
									</div>
									<div class="col-xxl-12 col-md-12">
										<div>
											<label for="username" class="form-label">Username </label>
											<input type="text" class="form-control" name="username" id="username" value="{{ (isset($editdata))?$editdata->username:''; }}" placeholder="Username">
										</div>
									</div>
									<div class="col-xxl-12 col-md-12">
										<label for="email" class="form-label">Email</label>
										<div class="input-group">
											<input type="text" name="email" id="email" value="{{ (isset($editdata))?$editdata->email:''; }}" class="form-control" placeholder="example@gmail.com">
										</div>
									</div>
									<div class="col-xxl-12 col-md-12">
										<label for="password" class="form-label">Change Password</label>
										<div class="input-group">
											<input type="text" name="password" id="password" class="form-control" placeholder="●●●●●●●●●●●">
										</div>
									</div>
								</div>
							</div>
							
					</div>
				</div>
			</div>
		</div>
	</form>
</div>

@push('scripts')
	<script>
		$(document).ready(function(){
			$("#display_img").change(function(e){
				let file = e.target.files[0];
				if(file){
					let reader = new FileReader();
					reader.onload = function(event){
						$("#display_img_preview").attr(
							"src",
							event.target.result
						);
					}
					reader.readAsDataURL(file);
				}
			});
		});
	</script>

	@php
		if(isset($editdata)&&!empty($editdata)){
			$e_id=base64_encode($editdata->id);
			$e_display_img=$editdata->display_img;
		}else{
			$e_id="";
			$e_display_img="";
		}
	@endphp
	<script>
		$("#DataaddForm").submit(function(e){
			e.preventDefault();
			let formData = new FormData(this);
			// Append PHP Variables
			formData.append('e_id', "{{ $e_id }}");

			formData.append(
				'e_display_img',
				"{{ $e_display_img }}"
			);
			
			showLoader();
			$.ajax({
				url: "{{ url(config('constants.admin_prefix').'/profile-settings-submit') }}",
				type: "POST",
				data: formData,
				contentType: false,
				processData: false,
				success:function(response)
				{
					hideLoader();
					Alert.success(response.message,'Success!',{displayDuration: 5000, pos: 'top'});
					if(response.is_edit == true)
					{
						
					}else{
						setTimeout(function(){
							window.location.href =
								"{{ url(config('constants.admin_prefix').'/profile-settings') }}";
						}, 1500);
					}
				},

				error:function(xhr)
				{
					hideLoader();
					let errors = xhr.responseJSON.errors;
					// Remove previous errors first
					$('.error-text').remove();
					$.each(errors,function(key,value){
						Alert.warning(value[0],'Warning!',{displayDuration: 5000, pos: 'top'});
						$('#' + key).after(
							'<p class="mb-0 errormsginput"><b><small class="text-danger error-text">'+value[0]+'</small></b></p>'
						);
					});
				}
			});
		});
	</script>

	<script>
		$(document).on('click', '.singleimgdelbtn', function () {
			if(!confirm('Delete this image?'))
			{
				return false;
			}
			showLoader();
			let btn = $(this);
			let pid = btn.data('pid');
			// DISPLAY IMAGE DELETE
			if(btn.data('display_img')){

				$.ajax({
					url: "{{ url(config('constants.admin_prefix').'/profile-settings/delete-image') }}",
					type: "POST",
					data: {
						_token: "{{ csrf_token() }}",
						pid: pid,
						type: 'display_img'
					},
					success: function () {
						hideLoader();
						$('#display_img').val('');
						$('#display_img_preview').attr(
							'src',
							"{{ url('basedir/webpanel/img/no-img.png') }}"
						);
					}
				});
			}
		});
	</script>

@endpush
@endsection