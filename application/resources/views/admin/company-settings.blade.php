@extends('admin.layouts.app')

@section('title', 'Admin - Company Settings Website Management')
@section('meta_description', 'Admin Company Settings page')
@section('meta_keywords', 'admin,companysettings,management')

@section('content')
<link
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
    rel="stylesheet"
/>
<!-- Start Content -->
<div class="content">

	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-1">Manage website Company Details</h4>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0 p-0">
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/dashboard') }}	">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Company Details</li>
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
						<a href="{{ url(config('constants.admin_prefix').'/company-settings') }}" class="nav-link p-2 active">
							<i class="ti ti-table me-2"></i>Company Details
						</a>
					</li>
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/social-links') }}" class="nav-link p-2">
							<i class="ti ti-table me-2"></i>Social Links
						</a>
					</li>
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/email-settings') }}" class="nav-link p-2">
							<i class="ti ti-table me-2"></i>Email Settings
						</a>
					</li>
					<li class="nav-item ms-auto d-flex align-items-center">
						<a href="{{ url(config('constants.admin_prefix').'/company-settings') }}" class="btn btn-sm btn-danger text-white me-1">Cancel</a>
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
							<h5 class="mb-0 fs-17">Add Company Details</h5>
						</div>
							<div class="">
								<div class="row gy-2">
									<div class="col-xxl-4 col-md-4">
										<div>
											<label for="company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
											<input type="text" class="form-control" name="company_name" id="company_name" value="{{ (isset($editdata))?$editdata->company_name:''; }}" placeholder="Company Name">
										</div>
									</div>
									<div class="col-xxl-4 col-md-4">
										<div>
											<label for="mobiles" class="form-label">Mobile Numbers </label>
											<input type="text" class="form-control" name="mobiles" id="mobiles" value="{{ (isset($editdata))?$editdata->mobiles:''; }}" placeholder="+91-**********, +91-**********">
										</div>
									</div>
									<div class="col-xxl-4 col-md-4">
										<div>
											<label for="whatsapp_nb" class="form-label">Whatsapp Number </label>
											<input type="text" class="form-control" name="whatsapp_nb" id="whatsapp_nb"  value="{{ (isset($editdata))?$editdata->whatsapp_nb:''; }}" placeholder="91**********">
										</div>
									</div>
									<div class="col-xxl-12 col-md-12">
										<label for="emails" class="form-label">Emails <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Hint : Multiple email Saperated by comma(,)" aria-label="Hint : Multiple email Saperated by comma(,)"></span></label>
										<div class="input-group">
											<input type="text" name="emails" id="emails" value="{{ (isset($editdata))?$editdata->emails:''; }}" class="form-control" placeholder="example@gmail.com, example-2@gmail.com">
										</div>
									</div>
									<div class="col-xxl-4 col-md-4">
										<label for="address_1" class="form-label">Address 1</label>
										<div class="input-group">
											<textarea name="address_1" id="address_1" class="form-control" placeholder="Company / Office / Branch Address 1">{{ (isset($editdata))?$editdata->address_1:''; }}</textarea>
										</div>
										<div class="input-group mt-2">
												<textarea name="address_1_iframe" id="address_1_iframe" class="form-control" placeholder="Paste embed map">{{ (isset($editdata))?$editdata->address_1_iframe:''; }}</textarea>
											</div>
											<div class="input-group mt-2">
												<input type="text" name="address_1_map_link" id="address_1_map_link" value="{{ (isset($editdata))?$editdata->address_1_map_link:''; }}" class="form-control" placeholder="Google map link">
											</div>
										<div class="input-group mt-2">
											<textarea class="form-control" name="address_1_time" id="address_1_time" placeholder="Opening Time">{{ (isset($editdata))?$editdata->address_1_time:''; }}</textarea>
										</div>
									</div>
									<div class="col-xxl-4 col-md-4">
										<label for="address_2" class="form-label">Address 2</label>
										<div class="input-group">
											<textarea name="address_2" id="address_2" class="form-control" placeholder="Company / Office / Branch Address 2">{{ (isset($editdata))?$editdata->address_2:''; }}</textarea>
											<div class="input-group mt-2">
												<textarea name="address_2_iframe" id="address_2_iframe" class="form-control" placeholder="Paste embed map">{{ (isset($editdata))?$editdata->address_2_iframe:''; }}</textarea>
											</div>
											<div class="input-group mt-2">
												<input type="text" name="address_2_map_link" id="address_2_map_link" value="{{ (isset($editdata))?$editdata->address_2_map_link:''; }}" class="form-control" placeholder="Google map link">
											</div>
											<div class="input-group mt-2">
												<textarea class="form-control" name="address_2_time" id="address_2_time" placeholder="Opening Time">{{ (isset($editdata))?$editdata->address_2_time:''; }}</textarea>
											</div>
										</div>
									</div>
									<div class="col-xxl-4 col-md-4">
										<label for="address_3" class="form-label">Address 3</label>
										<div class="input-group">
											<textarea name="address_3" id="address_3" class="form-control" placeholder="Company / Office / Branch Address 3">{{ (isset($editdata))?$editdata->address_3:''; }}</textarea>
											<div class="input-group mt-2">
												<textarea name="address_3_iframe" id="address_3_iframe" class="form-control" placeholder="Paste embed map">{{ (isset($editdata))?$editdata->address_3_iframe:''; }}</textarea>
											</div>
											<div class="input-group mt-2">
												<input type="text" name="address_3_map_link" id="address_3_map_link" value="{{ (isset($editdata))?$editdata->address_3_map_link:''; }}" class="form-control" placeholder="Google map link">
											</div>
											<div class="input-group mt-2">
												<textarea class="form-control" name="address_3_time" id="address_3_time" placeholder="Opening Time">{{ (isset($editdata))?$editdata->address_3_time:''; }}</textarea>
											</div>
										</div>
									</div>

									<div class="col-xxl-4 col-md-4 col-sm-6">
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
														src="{{ url('basedir/uploads/companysettings/'.$editdata->display_img); }}"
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
														Logo Upload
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
											<input type="text" value="{{ (isset($editdata))?$editdata->display_img_alt:''; }}"
												name="display_img_alt"
												id="display_img_alt"
												class="form-control form-control-sm mt-2"
												placeholder="Alt">
											<small>
												Alt Text is a brief text description of an image.
											</small>
										</div>
									</div>
									<div class="col-xxl-4 col-md-4 col-sm-6">
										<div class="mb-3">
											<div class="profile-upload d-flex align-items-center">
												<div class="profile-upload-img avatar avatar-xxl border border-dashed rounded position-relative flex-shrink-0">
													@if(isset($editdata)&&!empty($editdata->bc_img))
													<span class="ti ti-trash singleimgdelbtn"
													data-bc_img="{{ (isset($editdata))?$editdata->bc_img:''; }}"
													data-pid="{{ (isset($editdata))?$editdata->id:''; }}"
													></span>
													@endif
													<img 
													@if(isset($editdata)&&!empty($editdata->bc_img))
														src="{{ url('basedir/uploads/companysettings/'.$editdata->bc_img); }}"
													@else
														src="{{ url('basedir/webpanel/img/no-img.png'); }}"
													@endif
														class="img-fluid rounded"
														id="bc_img_preview"
														alt="Preview Image">
												</div>
												<div class="profile-upload-content ms-3">
													<label class="d-inline-flex align-items-center position-relative btn btn-primary btn-sm mb-2">
														<i class="ti ti-file-broken me-1"></i>
														Footer Logo Upload
														<input type="file"
															name="bc_img"
															id="bc_img"
															accept="image/*"
															class="position-absolute w-100 h-100 opacity-0 top-0 start-0 filecbtn">
													</label>
													<p class="mb-0 small">
														JPG, GIF or PNG. Max size of 800K
													</p>
												</div>
											</div>
											<input type="text" value="{{ (isset($editdata))?$editdata->bc_img_alt:''; }}"
												name="bc_img_alt"
												id="bc_img_alt"
												class="form-control form-control-sm mt-2"
												placeholder="Alt">
											<small>
												Alt Text is a brief text description of an image.
											</small>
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

		$(document).ready(function(){
			$("#bc_img").change(function(e){
				let file = e.target.files[0];
				if(file){
					let reader = new FileReader();
					reader.onload = function(event){
						$("#bc_img_preview").attr(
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
			$e_bc_img=$editdata->bc_img;
		}else{
			$e_id="";
			$e_display_img="";
			$e_bc_img="";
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
			
			formData.append(
				'e_bc_img',
				"{{ $e_bc_img }}"
			);

			showLoader();
			$.ajax({
				url: "{{ url(config('constants.admin_prefix').'/company-settings-submit') }}",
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
								"{{ url(config('constants.admin_prefix').'/company-settings') }}";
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
					url: "{{ url(config('constants.admin_prefix').'/company-settings/delete-image') }}",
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
			// BANNER IMAGE DELETE
			if(btn.data('bc_img')){
				$.ajax({
					url: "{{ url(config('constants.admin_prefix').'/company-settings/delete-image') }}",
					type: "POST",
					data: {
						_token: "{{ csrf_token() }}",
						pid: pid,
						type: 'bc_img'
					},
					success: function () {
						hideLoader();
						$('#bc_img').val('');
						$('#bc_img_preview').attr(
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