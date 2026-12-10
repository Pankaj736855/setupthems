@extends('admin.layouts.app')

@section('title', 'Admin - Head And Body Codes Website Management')
@section('meta_description', 'Admin Head And Body Codes page')
@section('meta_keywords', 'admin,codes,management')

@section('content')
<link
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
    rel="stylesheet"
/>
<!-- Start Content -->
<div class="content">

	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-1">Manage Head And Body Codes</h4>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0 p-0">
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/dashboard') }}	">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Codes</li>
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
						<a href="{{ url(config('constants.admin_prefix').'/seo-page') }}" class="nav-link p-2">
							<i class="ti ti-table me-2"></i>SEO Page
						</a>
					</li>
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/common-codes') }}" class="nav-link p-2 active">
							<i class="ti ti-table me-2"></i>Common Codes
						</a>
					</li>
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/seo-files') }}" class="nav-link p-2">
							<i class="ti ti-table me-2"></i>SEO Files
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
			<div class="col-xl-6 col-lg-6">
				<div class="card">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">Head And Body Codes</h5>
						</div>
						<div class="">
							<div class="row gy-2">
								<div class="col-xxl-12 col-md-12">
									<div>
										<label for="head_codes" class="form-label">Head Codes</label>
										<textarea  class="form-control" name="head_codes" id="head_codes" placeholder="Type here </>">{{ (isset($editdata))?$editdata->head_codes:''; }}</textarea>
									</div>
								</div>
								<div class="col-xxl-12 col-md-12">
									<div>
										<label for="body_codes" class="form-label">Body Codes</label>
										<textarea  class="form-control" name="body_codes" id="body_codes" placeholder="Type here </>">{{ (isset($editdata))?$editdata->body_codes:''; }}</textarea>
									</div>
								</div>
								<div class="col-xxl-12 col-md-12">
									<div>
										<label for="copyright" class="form-label">Copyright</label>
										<textarea  class="form-control" name="copyright" id="copyright" placeholder="Copyright">{{ (isset($editdata))?$editdata->copyright:''; }}</textarea>
									</div>
								</div>
								<div class="col-xxl-12 col-md-12">
									<div>
										<label for="footer_tag_line" class="form-label">Footer Tag Line</label>
										<textarea  class="form-control" name="footer_tag_line" id="footer_tag_line" placeholder="Footer Tag Line">{{ (isset($editdata))?$editdata->footer_tag_line:''; }}</textarea>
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
				url: "{{ url(config('constants.admin_prefix').'/common-codes-submit') }}",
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
								"{{ url(config('constants.admin_prefix').'/common-codes') }}";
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