@extends('admin.layouts.app')

@section('title', 'Admin - Banner Management')
@section('meta_description', 'Admin Banner page')
@section('meta_keywords', 'admin,banner,management')

@section('content')
<link
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
    rel="stylesheet"
/>
<!-- Start Content -->
<div class="content">

	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-1">Manage Website Banners</h4>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0 p-0">
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/dashboard') }}">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Banners</li>
				</ol>
			</nav>
		</div>
		<div class="gap-2 d-flex align-items-center flex-wrap">
			<a href="{{ url(config('constants.admin_prefix').'/banners') }}" class="btn btn-icon btn-outline-light shadow" data-bs-toggle="tooltip"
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
						<a href="{{ url(config('constants.admin_prefix').'/banners') }}" class="nav-link p-2 active">
							<i class="ti ti-photo me-2"></i>Banners
						</a>
					</li>
					<li class="nav-item ms-auto d-flex align-items-center">
						<a href="{{ url(config('constants.admin_prefix').'/banners') }}" class="btn btn-sm btn-danger text-white me-1">Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary animatebtn">Submit Form</button>
					</li>
				</ul>
			</div>
		</div>

		<div class="row">
			<!-- LEFT: ADD / EDIT FORM -->
			<div class="col-xl-5 col-lg-12">
				<div class="card">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">{{ isset($editdata) ? 'Edit Banner' : 'Add New Banner' }}</h5>
						</div>

						<div class="row">
							<div class="col-md-12">
								<div class="mb-3">
									<label class="form-label">Title <span class="text-danger">*</span></label>
									<input type="text" name="title" id="title"
										value="{{ isset($editdata) ? $editdata->title : '' }}"
										placeholder="Banner Title" class="form-control">
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label class="form-label">Sub Title</label>
									<input type="text" name="sub_title" id="sub_title"
										value="{{ isset($editdata) ? $editdata->sub_title : '' }}"
										placeholder="Banner Sub Title (optional)" class="form-control">
								</div>
							</div>

							<div class="col-md-12">
								<div class="mb-3">
									<label class="form-label">Banner Link (URL)</label>
									<input type="text" name="link" id="link"
										value="{{ isset($editdata) ? $editdata->link : '' }}"
										placeholder="https://example.com/page (optional)" class="form-control">
								</div>
							</div>
						</div>

						<!-- BANNER IMAGE -->
						<div class="mb-3">
							<label class="form-label">Banner Image <span class="text-danger">*</span></label>
							<div class="border border-dashed rounded p-2 position-relative mb-2 text-center">
								@if(isset($editdata) && !empty($editdata->banner_img))
									<span class="ti ti-trash singleimgdelbtn"
										data-banner_img="{{ $editdata->banner_img }}"
										data-pid="{{ $editdata->id }}"
										style="position:absolute;top:6px;right:6px;cursor:pointer;background:#fff;color:#dc3545;padding:4px;border-radius:4px;z-index:2;"></span>
								@endif
								<img
									@if(isset($editdata) && !empty($editdata->banner_img))
										src="{{ url('basedir/uploads/banners/'.$editdata->banner_img) }}"
									@else
										src="{{ url('basedir/webpanel/img/no-img.png') }}"
									@endif
									class="img-fluid rounded"
									style="max-height:180px;width:100%;object-fit:cover;"
									id="banner_img_preview"
									alt="Banner Preview">
							</div>

							<label class="d-inline-flex align-items-center position-relative btn btn-primary btn-sm mb-2">
								<i class="ti ti-upload me-1"></i>
								Upload Banner
								<input type="file"
									name="banner_img"
									id="banner_img"
									accept="image/png, image/jpeg, image/webp, image/gif"
									class="position-absolute w-100 h-100 opacity-0 top-0 start-0 filecbtn">
							</label>
							<p class="mb-2 small">JPG, PNG, WEBP or GIF. Max size 2MB. Recommended size: 1920 x 600 px.</p>

							<input type="text"
								value="{{ isset($editdata) ? $editdata->banner_img_alt : '' }}"
								name="banner_img_alt"
								id="banner_img_alt"
								class="form-control form-control-sm"
								placeholder="Alt">
							<small>Alt Text is a brief text description of an image.</small>
						</div>

						<div class="row">
							<div class="col-md-6">
								<div class="mb-3">
									<label class="form-label">Sort Order</label>
									<input type="number" min="0" name="sort_order" id="sort_order"
										value="{{ isset($editdata) ? $editdata->sort_order : 0 }}"
										class="form-control">
								</div>
							</div>

							<div class="col-md-6">
								<div class="mb-3">
									<label class="form-label">Status (Hide / Show)</label>
									<select name="status" id="status" class="form-control">
										<option value="1" {{ (isset($editdata) && $editdata->status == 1) ? 'selected' : '' }}>Publish</option>
										<option value="2" {{ (isset($editdata) && $editdata->status == 2) ? 'selected' : '' }}>Unpublish</option>
									</select>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- RIGHT: LISTING -->
			<div class="col-xl-7 col-lg-12">
				<div class="card mb-0">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">Manage Banners</h5>
						</div>
						<div class="table-responsive custom-table">
							<table class="table data-table">
								<thead class="text-muted table-light">
									<tr>
										<th>#</th>
										<th>Title</th>
										<th>Banner</th>
										<th>Order</th>
										<th>Added On</th>
										<th>Status</th>
										<th width="150">Action</th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</form>
</div>


<style>
	.title-cut {
		display: inline-block;
		max-width: 200px;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
		vertical-align: middle;
	}
</style>

@push('scripts')
	<!-- Image preview + size check -->
	<script>
		$(document).ready(function(){
			$("#banner_img").change(function(e){
				let file = e.target.files[0];
				if(file){
					if(file.size > 2 * 1024 * 1024){
						Alert.warning('Image size must be less than 2MB','Warning!',{displayDuration: 5000, pos: 'top'});
						$(this).val('');
						return;
					}
					let reader = new FileReader();
					reader.onload = function(event){
						$("#banner_img_preview").attr("src", event.target.result);
					}
					reader.readAsDataURL(file);
				}
			});
		});
	</script>

	@php
		if(isset($editdata) && !empty($editdata)){
			$e_id = base64_encode($editdata->id);
			$e_banner_img = $editdata->banner_img;
		}else{
			$e_id = "";
			$e_banner_img = "";
		}
	@endphp

	<!-- Form submit -->
	<script>
		$("#DataaddForm").submit(function(e){
			e.preventDefault();
			let formData = new FormData(this);

			// Append PHP variables
			formData.append('e_id', "{{ $e_id }}");
			formData.append('e_banner_img', "{{ $e_banner_img }}");

			showLoader();
			$.ajax({
				url: "{{ url(config('constants.admin_prefix').'/banners-submit') }}",
				type: "POST",
				data: formData,
				contentType: false,
				processData: false,
				success:function(response)
				{
					hideLoader();
					Alert.success(response.message,'Success!',{displayDuration: 5000, pos: 'top'});

					// Remove old errors
					$('.error-text').remove();
					$('.is-invalid').removeClass('is-invalid');

					if(response.is_edit == true)
					{
						setTimeout(function(){
							window.location.href = "{{ url(config('constants.admin_prefix').'/banners') }}";
						}, 1500);
					}else{
						// Reset form
						$("#DataaddForm")[0].reset();

						$('.data-table').DataTable().ajax.reload(null,false);

						// Reset image preview
						$("#banner_img_preview").attr("src", "{{ url('basedir/webpanel/img/no-img.png') }}");
					}
				},

				error:function(xhr)
				{
					hideLoader();
					$('.error-text').remove();
					let errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
					if(errors){
						$.each(errors,function(key,value){
							Alert.warning(value[0],'Warning!',{displayDuration: 5000, pos: 'top'});
							$('#' + key).after(
								'<p class="mb-0 errormsginput"><b><small class="text-danger error-text">'+value[0]+'</small></b></p>'
							);
						});
					}else{
						Alert.warning('Something went wrong. Please try again.','Warning!',{displayDuration: 5000, pos: 'top'});
					}
				}
			});
		});
	</script>

	<!-- Delete banner image (edit mode) -->
	<script>
		$(document).on('click', '.singleimgdelbtn', function () {
			if(!confirm('Delete this image?'))
			{
				return false;
			}
			showLoader();
			let btn = $(this);
			let pid = btn.data('pid');

			if(btn.data('banner_img')){
				$.ajax({
					url: "{{ url(config('constants.admin_prefix').'/banners/delete-image') }}",
					type: "POST",
					data: {
						_token: "{{ csrf_token() }}",
						pid: pid,
						type: 'banner_img'
					},
					success: function () {
						hideLoader();
						$('#banner_img').val('');
						$('#banner_img_preview').attr('src', "{{ url('basedir/webpanel/img/no-img.png') }}");
						btn.remove();
					},
					error: function () {
						hideLoader();
					}
				});
			}
		});
	</script>

		<!-- DataTable -->
	<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
	<script>
		// DataTables ka default error popup band karo
		$.fn.dataTable.ext.errMode = 'none';

		$(function () {
			$('.data-table').on('error.dt', function (e, settings, techNote, message) {
				console.log('DataTables error:', message);
			});

			$('.data-table').DataTable({
				processing: true,
				serverSide: true,
				pageLength: 25,
				ajax: "{{ url(config('constants.admin_prefix').'/banners-data') }}",
				columns: [
					{ data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
					{
						data: 'title',
						name: 'title',
						render: function (data) {
							if (!data) return '';
							var safe = $('<div>').text(data).html();
							return '<span class="title-cut" title="' + safe + '">' + safe + '</span>';
						}
					},
					{ data: 'image', name: 'image', orderable: false, searchable: false },
					{ data: 'sort_order', name: 'sort_order' },
					{ data: 'created_at', name: 'created_at' },
					{ data: 'status', name: 'status', orderable: false, searchable: false },
					{ data: 'action', name: 'action', orderable: false, searchable: false }
				]
			});
		});

		// Session expire ho to login page pe bhej do
		$(document).ajaxError(function (event, xhr) {
			if (xhr.status === 401 || xhr.status === 419) {
				window.location.href = "{{ url(config('constants.admin_prefix').'/login') }}";
			}
		});
	</script>

	<!-- Delete banner row -->
	<script>
		$(document).on('click', '.deletebanner', function ()
		{
			let id = $(this).data('id');
			if(confirm('Are you sure you want to delete?'))
			{
				showLoader();
				$.ajax({
					url: "{{ url(config('constants.admin_prefix').'/banners/delete') }}/"+id,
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
							$('.data-table').DataTable().ajax.reload(null,false);
						}
					},
					error:function()
					{
						hideLoader();
					}
				});
			}
		});
	</script>

@endpush
@endsection