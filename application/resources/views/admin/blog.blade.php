@extends('admin.layouts.app')

@section('title', 'Admin - Blog Website Management')
@section('meta_description', 'Admin Blog page')
@section('meta_keywords', 'admin,blog,management')

@section('content')
<!-- Start Content -->
<div class="content">

	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-1">Manage website blogs / pages</h4>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0 p-0">
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/dashboard') }}	">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">SEO Data</li>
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
						<a href="{{ url(config('constants.admin_prefix').'/blog') }}" class="nav-link p-2 active">
							<i class="ti ti-note me-2"></i>Add New data
						</a>
					</li>
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/blogs') }}" class="nav-link p-2">
							<i class="ti ti-table me-2"></i>View All data
						</a>
					</li>
					<li class="nav-item me-3">
						<a href="{{ url(config('constants.admin_prefix').'/pages') }}" class="nav-link p-2">
							<i class="ti ti-table me-2"></i>View All Pages
						</a>
					</li>
					<li class="nav-item ms-auto d-flex align-items-center">
						<a href="{{ url(config('constants.admin_prefix').'/blogs') }}" class="btn btn-sm btn-danger text-white me-1">Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary animatebtn">Submit Form</button>
					</li>
				</ul>
			</div>
		</div>

		<div class="row">
			<div class="col-xl-6 col-lg-12">
				<div class="card">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">Add data</h5>
						</div>
							<div class="border-bottom mb-3">
								<div class="row">

									<div class="col-md-12">
										<div class="mb-3">
											<label class="form-label">
												Assign
											</label>
											<select name="assign_data" id="assign_data" class="form-control">
												<option value="1" {{ (isset($editdata)&&$editdata->assign_data==1)?'selected':''; }}>Blog</option>
												<option value="2" {{ (isset($editdata)&&$editdata->assign_data==2)?'selected':''; }}>Page</option>
											</select>
										</div>
									</div>

									<div class="col-md-12">
										<div class="mb-3">
											<label class="form-label">
												Title <span class="text-danger">*</span>
											</label>
											<input type="text" name="title" id="title" value="{{ (isset($editdata))?$editdata->title:''; }}" placeholder="Title" class="form-control">
											<small>The name is how it appears on your site.</small>
										</div>
									</div> <!-- end col -->

									<div class="col-md-12 mb-3">
										<label class="form-label">
											Slug <span class="ti ti-help-circle" data-bs-toggle="tooltip" data-bs-placement="top" title=""></span> <span class="text-danger">*</span>
										</label>
										<div class="input-group">
											<span class="input-group-text sluggenbtn" id="basic-addon1"><small>Generate</small></span>
											<input type="text" name="slug" id="slug" value="{{ (isset($editdata))?$editdata->slug:''; }}" class="form-control" placeholder="Slug">
										</div>
										<small>The part of a URL that identifies a particular page on a website in an easy-to-read form.</small>
									</div> <!-- end col -->

									<div class="col-md-12 d-none">
										<div class="mb-3">
											<label class="form-label">
												Parent Blog
											</label>
											<select name="parent_id" id="parent_id" class="form-control" disabled readonly>
											<option value="">Select Parent Category</option>
											@foreach($categories as $category)

												@include('admin.category.child-category', [
													'category' => $category,
													'level' => 0
												])
											@endforeach
										</select>
											<small>Assign a parent term to create a hierarchy. The term Jazz, for example, would be the parent of Bebop and Big Band.</small>
										</div>
									</div> <!-- end col -->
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
											src="{{ url('basedir/uploads/blogs/'.$editdata->display_img); }}"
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
											src="{{ url('basedir/uploads/blogs/'.$editdata->bc_img); }}"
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
											Banner Upload File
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

				<div class="card">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">Manage Other Options</h5>
						</div>
						<div class="">
							<div class="row">
								<div class="col-xxl-6 col-md-6">
									<div class="mb-3">
										<label for="tag_line" class="form-label">Date <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Set your post publishing date"></span></label>
										<input type="date" class="form-control" name="date" id="date" value="{{ (isset($editdata))?$editdata['date']:date('Y-m-d'); }}" />
									</div>
								</div>
								<div class="col-xxl-6 col-md-6">
									<div class="mb-3">
										<label for="tag_line" class="form-label">Time <span class="mdi mdi-progress-question" data-bs-toggle="tooltip" data-bs-placement="top" title="Set your post publishing time"></span></label>
										<input type="time" class="form-control" name="time" id="time" value="{{ (isset($editdata))?$editdata['time']:date('H:i'); }}" />
									</div>
								</div>

								<div class="col-md-6">
									<div class="mb-3">
										<label class="form-label">
											Status (Hide / Show)
										</label>
										<select name="cat_status" id="cat_status" class="form-control">
											<option value="1" {{ (isset($editdata)&&$editdata->cat_status==1)?'selected':''; }}>Publish</option>
											<option value="2" {{ (isset($editdata)&&$editdata->cat_status==2)?'selected':''; }}>Unpublish</option>
										</select>
									</div>
								</div>
								<div class="col-md-6">
									<div class="mb-3">
										<label class="form-label">
											Add Other Status Tag
										</label>
										@php
										if(isset($editdata)){
											$statusTags = explode(',', $editdata->status_tags);
										}else{
											$statusTags=array();
										}
										@endphp

										<select class="js-example-basic-multiple" 
												name="status_tags[]" 
												id="status_tags" 
												multiple="multiple">

											<!-- <option value="1" {{ in_array('1', $statusTags) ? 'selected' : '' }}>
												Featured
											</option> -->

											<option value="2" {{ in_array('2', $statusTags) ? 'selected' : '' }}>
												New Blog
											</option>

											<!-- <option value="3" {{ in_array('3', $statusTags) ? 'selected' : '' }}>
												Best Selling
											</option> -->

										</select>
									</div>
								</div>
								<div class="col-md-3">
									<div class="mb-3">
										<label class="form-label">
											Short Order
										</label>
										<input type="number" class="form-control" value="{{ (isset($editdata))?$editdata->short_order:''; }}" name="short_order" id="short_order" />
									</div>
								</div>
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
											Short Content
										</label>
										<textarea name="short_content" id="short_content" placeholder="Short content" class="form-control">{{ (isset($editdata))?$editdata->short_content:''; }}</textarea>
									</div>
								</div>

								<div class="col-md-12">
									<div class="mb-3">
										<label class="form-label">
											Long Content
										</label>
										<textarea name="long_content" id="long_content" placeholder="Long content" class="form-control">{{ (isset($editdata))?$editdata->long_content:''; }}</textarea>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-6 col-lg-12">
				<div class="card mb-0">
					<div class="card-body">
						<div class="border-bottom mb-3 pb-3">
							<h5 class="mb-0 fs-17">SEO Management</h5>
						</div>
						<div class="">
							<div class="row">

								<div class="col-md-12">
									<div class="mb-3">
										<label class="form-label">
											Meta Title
										</label>
										<input type="text" name="meta_title" id="meta_title" value="{{ (isset($editdata))?$editdata->meta_title:''; }}" placeholder="Meta title" class="form-control">
										<small>The text that is displayed on search engine result pages and browser tabs to indicate the topic of a webpage.</small>
									</div>
								</div>

								<div class="col-md-12">
									<div class="mb-3">
										<label class="form-label">
											Meta keyword
										</label>
										<textarea name="meta_keyword" id="meta_keyword" placeholder="Meta keyword" class="form-control">{{ (isset($editdata))?$editdata->meta_keyword:''; }}</textarea>
										<small>Meta keywords are a specific type of meta tags that appear in the HTML code of a web page and help tell search engines what the topic of the page is.</small>
									</div>
								</div>

								<div class="col-md-12">
									<div class="mb-3">
										<label class="form-label">
											Meta Description
										</label>
										<textarea name="meta_desc" id="meta_desc" placeholder="Meta description" class="form-control">{{ (isset($editdata))?$editdata->meta_desc:''; }}</textarea>
										<small>Generally informs and interests users with a short, relevant summary of what a particular page is about.</small>
									</div>
								</div>

								<div class="col-md-12">
									<div class="mb-3">
										<label class="form-label">
											Head Codes
										</label>
										<textarea name="head_codes" id="head_codes" placeholder="Head codes" class="form-control">{{ (isset($editdata))?$editdata->head_codes:''; }}</textarea>
										<small>If you want to add another head code for this blog then write the code here.</small>
									</div>
								</div>
								
								<div class="col-md-12">
									<div class="mb-3">
										<label class="form-label">
											Body Codes
										</label>
										<textarea name="body_codes" id="body_codes" placeholder="Body codes" class="form-control">{{ (isset($editdata))?$editdata->body_codes:''; }}</textarea>
										<small>If you want to add another body code for this blog then write the code here.</small>
									</div>
								</div>

								<div class="col-md-6">
									<div class="mb-3">
										<label class="form-label">
											Redirect URL
										</label>

										<input type="text" value="{{ (isset($editdata))?$editdata->redirect_url:''; }}"
											name="redirect_url"
											id="redirect_url"
											placeholder="/new-page-url"
											class="form-control">

										<small>
											Example:
											/new-slug
											OR
											https://example.com/new-page
										</small>
									</div>
								</div>

								<div class="col-md-6">
									<div class="mb-3">
										<label class="form-label">
											Redirect Type
										</label>

										<select name="redirect_type" class="form-control">
											<option value="">Select Redirect</option>
											<option value="301" {{ (isset($editdata)&&$editdata->redirect_type==301)?'selected':''; }}>301 Permanent</option>
											<option value="302" {{ (isset($editdata)&&$editdata->redirect_type==302)?'selected':''; }}>302 Temporary</option>
										</select>

										<small>
											301 is best for SEO permanent redirects.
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
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script>
	$(document).ready(function() {
		$('.js-example-basic-multiple').select2();
	});
	</script>
	<!-- summernote -->
	<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
	<!-- end Summernote -->
	 <script>
		$(document).ready(function () {
			$('#short_content').summernote({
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
						'table',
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

			$('#long_content').summernote({
				height: 150,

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
						'picture',
						'video',
						'table',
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
				url: "{{ url(config('constants.admin_prefix').'/blog-submit') }}",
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
						// setTimeout(function(){
						// 	window.location.href =
						// 		"{{ url(config('constants.admin_prefix').'/blogs') }}";
						// }, 1500);
					}else{
						// Remove old errors
						$('.error-text').remove();
						$('.is-invalid').removeClass('is-invalid');

						// Reset Summernote
						$('#short_content').summernote('empty');
						$('#long_content').summernote('empty');

						// Reset Select2
						$('#status_tags').val([]).trigger('change');

						// Reset Form
						$("#DataaddForm")[0].reset();

						// Reset Image Preview
						$("#display_img_preview").attr(
							"src",
							"https://localhost/laravel/lvproject/basedir/webpanel/img/no-img.png"
						);

						$("#bc_img_preview").attr(
							"src",
							"https://localhost/laravel/lvproject/basedir/webpanel/img/no-img.png"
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
					url: "{{ url(config('constants.admin_prefix').'/blog/delete-image') }}",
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
					url: "{{ url(config('constants.admin_prefix').'/blog/delete-image') }}",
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

	<script>
		$(document).ready(function() {
			$('.sluggenbtn').click(function() {
				var title = $('#title').val();
				var slug = generateSlug(title);
				$('#slug').val(slug);
			});
			$('#title').keyup(function(){
				var title = $('#title').val();
				var slug = generateSlug(title);
				$('#slug').val(slug);
			});
		});

		function generateSlug(text) {
			return text
			.trim() // Remove leading and trailing spaces
			.toLowerCase() // Convert to lowercase
			.replace(/[^a-z0-9\s-]/g, '') // Remove special characters
			.replace(/\s+/g, '-') // Replace spaces with hyphens
			.replace(/-+/g, '-') // Replace multiple hyphens with a single hyphen
			.substring(0, 100); // Optional: limit the length of the slug
		}
	</script>

@endpush
@endsection