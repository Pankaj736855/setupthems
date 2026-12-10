@extends('admin.layouts.app')

@section('title', 'Admin - Media Library Website Management')
@section('meta_description', 'Admin Media Library page')
@section('meta_keywords', 'admin,medialibrary,management')

@section('content')
<link
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
    rel="stylesheet"
/>
<!-- Start Content -->
<div class="content">

	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-1">Manage website Media Library</h4>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0 p-0">
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/dashboard') }}	">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Media Library</li>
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
						<a href="{{ url(config('constants.admin_prefix').'/media-library') }}" class="nav-link p-2 active">
							<i class="ti ti-note me-2"></i>Media Library
						</a>
					</li>
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/media-gallery') }}" class="nav-link p-2">
							<i class="ti ti-note me-2"></i>Media Gallery
						</a>
					</li>
					<li class="nav-item ms-auto d-flex align-items-center">
						<a href="{{ url(config('constants.admin_prefix').'/media-library') }}" class="btn btn-sm btn-danger text-white me-1">Cancel</a>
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
							<h5 class="mb-0 fs-17">Add New Media Library</h5>
						</div>
							<div class="border-bottom mb-3">
								<div class="row">

									<div class="col-xxl-12 col-md-12">
										<div class="mb-3">
											<label for="alt" class="form-label">Assign Category <span class="text-danger">*</span></label>
											<select class="form-control" name="category_id" id="category_id" >
												<option value=""></option>
													<option value="1" {{ (isset($editdata)&&$editdata->category_id==1)?'selected':''; }}> Gallery </option>
													<option value="2" {{ (isset($editdata)&&$editdata->category_id==2)?'selected':''; }}> Clients </option>
													<option value="3" {{ (isset($editdata)&&$editdata->category_id==3)?'selected':''; }}> Certificates Logos </option>
													<option value="3" {{ (isset($editdata)&&$editdata->category_id==4)?'selected':''; }}> Certificates </option>
													<option value="4" {{ (isset($editdata)&&$editdata->category_id==5)?'selected':''; }}> Brands </option>
											</select>
										</div>
									</div>

									<div class="col-md-12">
										<div class="mb-3">
											<label class="form-label">
												Title <span class="text-danger">*</span>
											</label>
											<input type="text" name="title" id="title" value="{{ (isset($editdata))?$editdata->title:''; }}" placeholder="Title" class="form-control">
										</div>
									</div>
								</div>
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
											src="{{ url('basedir/uploads/media-library/'.$editdata->display_img); }}"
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
											Image Upload File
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

							<div class="col-md-12">
								<div class="mb-3">
									<label class="form-label">
										Status (Hide / Show)
									</label>
									<select name="status" id="status" class="form-control">
										<option value="1" {{ (isset($editdata)&&$editdata->status==1)?'selected':''; }}>Publish</option>
										<option value="2" {{ (isset($editdata)&&$editdata->status==2)?'selected':''; }}>Unpublish</option>
									</select>
								</div>
							</div>
					</div>
				</div>

				<div class="card">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">Content Management</h5>
						</div>
						<div class="">
							<div class="row">
								<div class="col-md-12">
									<div class="mb-3">
										<label class="form-label">
											Content (Optional)
										</label>
										<textarea name="content" id="content" placeholder="Content" class="form-control">{{ (isset($editdata))?$editdata->content:''; }}</textarea>
									</div>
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
							<h5 class="mb-0 fs-17">Manage Media Library</h5>
						</div>
						<div class="">
							<div class="table-responsive custom-table">
								<table class="table data-table">
									<thead class="text-muted table-light">
										<tr>
											<th>#</th>
											<th>Assign For</th>
											<th>Name</th>
											<th>Image</th>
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
		</div>
	</form>
</div>

@push('scripts')
	<!-- summernote -->
	<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
	<!-- end Summernote -->
	 <script>
		$(document).ready(function () {
			$('#content').summernote({
				height: 100,

				toolbar: [
					['style', ['style']],
					
					['font', [
						'bold',
						'italic',
						'underline',
						'strikethrough',
						'clear'
					]],

					['fontname', ['fontname']],      // Font Family
					['fontsize', ['fontsize']],      // Font Size
					['color', ['color']],

					['para', [
						'ul',
						'ol',
						'paragraph',
						'height'
					]],

					['insert', [
						'link',
						// 'picture',
						// 'video',
						// 'table',
						'hr'
					]],

					['view', [
						'fullscreen',
						'codeview',
						'help'
					]]
				],

				fontNames: [
					'Arial',
					'Arial Black',
					'Comic Sans MS',
					'Courier New',
					'Merriweather',
					'Times New Roman',
					'Verdana',
					'Roboto',
					'Poppins'
				],

				fontSizes: [
					'8', '9', '10', '11', '12',
					'14', '16', '18', '20',
					'24', '28', '32', '36',
					'48', '64', '82'
				]
			});
		});
	</script>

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
				url: "{{ url(config('constants.admin_prefix').'/media-library-submit') }}",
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
								"{{ url(config('constants.admin_prefix').'/media-library') }}";
						}, 1500);
					}else{
						// Remove old errors
						$('.error-text').remove();
						$('.is-invalid').removeClass('is-invalid');

						// Reset Summernote
						$('#content').summernote('empty');

						// Reset Form
						$("#DataaddForm")[0].reset();

						$('.data-table')
								.DataTable()
								.ajax
								.reload(null,false);

						// Reset Image Preview
						$("#display_img_preview").attr(
							"src",
							"../basedir/webpanel/img/no-img.png"
						);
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
					url: "{{ url(config('constants.admin_prefix').'/media-library/delete-image') }}",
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


	<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
	<script>
		$(function () {
			$('.data-table').DataTable({
				processing: true,
				serverSide: true,
				pageLength: 25,
				ajax: "{{ url(config('constants.admin_prefix').'/media-library-data') }}",
				columns: [
					{
						data: 'DT_RowIndex',
						name: 'DT_RowIndex',
						orderable: false,
						searchable: false
					},

					{
						data: 'assign_for',
						name: 'assign_for',
						orderable: false,
						searchable: false
					},

					{
						data: 'title',
						name: 'title'
					},

					{
						data: 'image',
						name: 'image',
						orderable: false,
						searchable: false
					},

					{
						data: 'created_at',
						name: 'created_at'
					},

					{
						data: 'status',
						name: 'status',
						orderable: false,
						searchable: false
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
		'.deletemedialibrary',
		function ()
		{
			let id = $(this).data('id');
			if(confirm('Are you sure you want to delete?'))
			{
				showLoader();
				$.ajax({
					url: "{{ url(config('constants.admin_prefix').'/media-library/delete') }}/"+id,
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

	<script>
		let shortOrderTimer;
		$(document).on(
			'keyup',
			'.listingshort_order',
			function()
		{
			let input = $(this);
			let short_order = input.val();
			let id = input.data('item_id');
			// Clear Previous Timer
			clearTimeout(shortOrderTimer);
			// Wait 800ms After Typing Stops
			shortOrderTimer = setTimeout(function(){
				showLoader();
				$.ajax({
					url: "{{ url(config('constants.admin_prefix').'/media-library/update-short-order') }}",
					type: "POST",
					data: {
						_token: $('meta[name="csrf-token"]').attr('content'),
						id: id,
						short_order: short_order
					},
					success:function(response)
					{
						hideLoader();
						if(response.status == true)
						{
							Alert.success(response.message,'Success!',{displayDuration: 3000, pos: 'top'});
							return false;
						}else if(response.status == false)
						{
							Alert.warning(response.message,'Warning!',{displayDuration: 3000, pos: 'top'});
							input.val('');
							return false;
						}
					}
				});
			}, 800);
		});
	</script>

@endpush
@endsection