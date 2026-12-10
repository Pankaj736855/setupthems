@extends('admin.layouts.app')

@section('title', 'Admin - Social Links Website Management')
@section('meta_description', 'Admin Social Links page')
@section('meta_keywords', 'admin,sociallinks,management')

@section('content')
<link
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
    rel="stylesheet"
/>
<!-- Start Content -->
<div class="content">

	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-1">Manage Website Social Media Links</h4>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0 p-0">
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/dashboard') }}	">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Social Links</li>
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
						<a href="{{ url(config('constants.admin_prefix').'/company-settings') }}" class="nav-link p-2">
							<i class="ti ti-table me-2"></i>Company Details
						</a>
					</li>
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/social-links') }}" class="nav-link p-2 active">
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
							<h5 class="mb-0 fs-17">Manage Website Social Media Links</h5>
						</div>
						<div class="">
							<div class="row gy-2">
								<div class="col-xxl-4 col-md-4">
									<div>
										<label for="facebook" class="form-label"> Facebook</label>
										<input type="url" class="form-control" name="facebook" id="facebook" value="{{ (isset($editdata))?$editdata->facebook:''; }}" placeholder="https://example.com/">
									</div>
								</div>
								<div class="col-xxl-4 col-md-4">
									<div>
										<label for="instagram" class="form-label">Instagram </label>
										<input type="url" class="form-control" name="instagram" id="instagram" value="{{ (isset($editdata))?$editdata->instagram:''; }}" placeholder="https://example.com/">
									</div>
								</div>
								<div class="col-xxl-4 col-md-4">
									<div>
										<label for="twitter" class="form-label">Twitter </label>
										<input type="url" class="form-control" name="twitter" id="twitter" value="{{ (isset($editdata))?$editdata->twitter:''; }}" placeholder="https://example.com/">
									</div>
								</div>
								<div class="col-xxl-4 col-md-4">
									<div>
										<label for="youtube" class="form-label">youtube </label>
										<input type="url" class="form-control" name="youtube" id="youtube" value="{{ (isset($editdata))?$editdata->youtube:''; }}" placeholder="https://example.com/">
									</div>
								</div>
								<div class="col-xxl-4 col-md-4">
									<div>
										<label for="linkedin" class="form-label">Linkedin </label>
										<input type="url" class="form-control" name="linkedin" id="linkedin" value="{{ (isset($editdata))?$editdata->linkedin:''; }}" placeholder="https://example.com/">
									</div>
								</div>
								<div class="col-xxl-4 col-md-4">
									<div>
										<label for="pinterest" class="form-label">Pinterest </label>
										<input type="url" class="form-control" name="pinterest" id="pinterest" value="{{ (isset($editdata))?$editdata->pinterest:''; }}" placeholder="https://example.com/">
									</div>
								</div>
								<div class="col-xxl-4 col-md-4">
									<div>
										<label for="whatsapp" class="form-label">Whatsapp </label>
										<input type="url" class="form-control" name="whatsapp" id="whatsapp" value="{{ (isset($editdata))?$editdata->whatsapp:''; }}" placeholder="https://example.com/">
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
	@php
		if(isset($editdata)&&!empty($editdata)){
			$e_id=base64_encode($editdata->id);
		}else{
			$e_id="";
		}
	@endphp
	<script>
		$("#DataaddForm").submit(function(e){
			e.preventDefault();
			let formData = new FormData(this);
			// Append PHP Variables
			formData.append('e_id', "{{ $e_id }}");

			showLoader();
			$.ajax({
				url: "{{ url(config('constants.admin_prefix').'/social-links-submit') }}",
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
								"{{ url(config('constants.admin_prefix').'/social-links') }}";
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

@endpush
@endsection