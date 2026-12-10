@extends('admin.layouts.app')

@section('title', 'Admin - SEO Page Website Management')
@section('meta_description', 'Admin SEO Page page')
@section('meta_keywords', 'admin,seopage,management')

@section('content')
<link
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
    rel="stylesheet"
/>
<!-- Start Content -->
<div class="content">

	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-1">Manage website SEO Page</h4>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0 p-0">
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/dashboard') }}	">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">SEO Page</li>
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
						<a href="{{ url(config('constants.admin_prefix').'/seo-page') }}" class="nav-link p-2 active">
							<i class="ti ti-note me-2"></i>SEO Page
						</a>
					</li>
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/common-codes') }}" class="nav-link p-2">
							<i class="ti ti-table me-2"></i>Common Codes
						</a>
					</li>
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/seo-files') }}" class="nav-link p-2">
							<i class="ti ti-table me-2"></i>SEO Files
						</a>
					</li>
					<li class="nav-item ms-auto d-flex align-items-center">
						<a href="{{ url(config('constants.admin_prefix').'/seo-page') }}" class="btn btn-sm btn-danger text-white me-1">Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary animatebtn">Submit Form</button>
					</li>
				</ul>
			</div>
		</div>

		<div class="row">
			<div class="col-xl-5 col-lg-12">
				<div class="card">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">Add SEO Page</h5>
						</div>
						<div class="">
							<div class="row">

								<div class="col-md-12">
									<div class="mb-2">
										<label class="form-label">
											Name <span class="text-danger">*</span>
										</label>
										<input type="text" name="title" id="title" value="{{ (isset($editdata))?$editdata->title:''; }}" placeholder="Name" class="form-control">
									</div>
								</div>

								<div class="col-md-12">
									<div class="mb-2">
										<label class="form-label">
											Slug <span class="text-danger">*</span>
										</label>
										<input type="text" name="slug" id="slug" value="{{ (isset($editdata))?$editdata->slug:''; }}" placeholder="Slug" class="form-control">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="card">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">SEO Tags</h5>
						</div>
						<div class="">
							<div class="row gy-4">
								<div class="col-xxl-12 col-md-12 mb-0">
									<div>
										<label for="meta_title" class="form-label">Meta title</label>
										<input type="text" class="form-control" name="meta_title" id="meta_title" value="{{ (isset($editdata))?$editdata->meta_title:''; }}">
									</div>
								</div>
								<div class="col-xxl-12 col-md-12 mb-0 mt-2">
									<div>
										<label for="meta_keyword" class="form-label">Meta keyword</label>
										<input type="text" class="form-control" value="{{ (isset($editdata))?$editdata->meta_keyword:''; }}" name="meta_keyword" id="meta_keyword">
									</div>
								</div>
								<div class="col-xxl-12 col-md-12 mb-0 mt-2">
									<div>
										<label for="meta_desc" class="form-label">Meta desc</label>
										<textarea class="form-control" name="meta_desc" id="meta_desc">{{ (isset($editdata))?$editdata->meta_desc:''; }}</textarea>
									</div>
								</div>
								<div class="col-xxl-12 col-md-12 mb-0 mt-2">
									<div>
										<label for="head_code" class="form-label">Head Codes</label>
										<textarea class="form-control" rows="6" name="head_code" id="head_code" placeholder="Type here &lt;/&gt;">{{ (isset($editdata))?$editdata->head_code:''; }}</textarea>
									</div>
									<small class="text-muted">
										Add custom code that should be loaded inside the &lt;head&gt; tag.
										Examples:
										Google Analytics, Google Tag Manager, Meta Pixel,
										Google Search Console verification, Schema Markup,
										Custom CSS, Custom JavaScript, Meta Tags, etc.
									</small>
								</div>
								<div class="col-xxl-12 col-md-12 mb-0 mt-2">
									<div>
										<label for="body_code" class="form-label">Body Codes</label>
										<textarea class="form-control" rows="6" name="body_code" id="body_code" placeholder="Type here &lt;/&gt;">{{ (isset($editdata))?$editdata->body_code:''; }}</textarea>
									</div>
									<small class="text-muted">
										Add custom code that should be loaded inside the &lt;body&gt; tag.
										Examples: Google Tag Manager (noscript), Live Chat Widget,
										WhatsApp Widget, Facebook Customer Chat, Heatmap Tools,
										Tracking Scripts, Popup Scripts, Custom HTML/JS, etc.
									</small>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-7 col-lg-12">
				<div class="card mb-0">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">Manage SEO Page</h5>
						</div>
						<div class="">
							<div class="table-responsive custom-table">
								<table class="table data-table">
									<thead class="text-muted table-light">
										<tr>
											<th>#</th>
											<th>PageName</th>
											<th>Slug</th>
											<th>Meta Title</th>
											<th>Added On</th>
											<th width="150">Action</th>
										</tr>
									</thead>
								</table>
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
				url: "{{ url(config('constants.admin_prefix').'/seopage-submit') }}",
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
						setTimeout(function(){
							window.location.href =
								"{{ url(config('constants.admin_prefix').'/seo-page') }}";
						}, 1500);
					}else{
						// Remove old errors
						$('.error-text').remove();
						$('.is-invalid').removeClass('is-invalid');

						// Reset Form
						$("#DataaddForm")[0].reset();

						$('.data-table')
								.DataTable()
								.ajax
								.reload(null,false);
				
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

	<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
	<script>
		$(function () {
			$('.data-table').DataTable({
				processing: true,
				serverSide: true,
				pageLength: 25,
				ajax: "{{ url(config('constants.admin_prefix').'/seo-pages-data') }}",
				columns: [
					{
						data: 'DT_RowIndex',
						name: 'DT_RowIndex',
						orderable: false,
						searchable: false
					},

					{
						data: 'title',
						name: 'title'
					},

					{
						data: 'slug',
						name: 'slug'
					},

					{
						data: 'meta_title',
						name: 'meta_title'
					},

					{
						data: 'created_at',
						name: 'created_at'
					},

					{
						data: 'action',
						name: 'action',
						orderable: false,
						searchable: false
					}
				]
			});
		});
	</script>

	<script>
		$(document).on(
		'click',
		'.deleteSeoPage',
		function ()
		{
			let id = $(this).data('id');
			if(confirm('Are you sure you want to delete?'))
			{
				showLoader();
				$.ajax({
					url: "{{ url(config('constants.admin_prefix').'/seo-page/delete') }}/"+id,
					type: "DELETE",
					data: {
						_token: $('meta[name="csrf-token"]').attr('content')
					},

					success:function(response)
					{
						hideLoader();
						Alert.trash(response.message,'Deleted!',{displayDuration: 5000, pos: 'top'});
						if(response.status == true)
						{
							$('.data-table')
								.DataTable()
								.ajax
								.reload(null,false);
						}
					}
				});
			}
		});
	</script>

@endpush
@endsection