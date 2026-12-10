@extends('admin.layouts.app')

@section('title', 'Admin - Links / Brochure Management')
@section('meta_description', 'Admin Links Brochure page')
@section('meta_keywords', 'admin,links,brochure,management')

@section('content')
<link
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
    rel="stylesheet"
/>
<style>
	.title-cut {
		display: inline-block;
		max-width: 250px;
		white-space: nowrap;
		overflow: hidden;
		text-overflow: ellipsis;
		vertical-align: middle;
	}
</style>

<!-- Start Content -->
<div class="content">

	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-1">Manage Links / Brochure</h4>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0 p-0">
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/dashboard') }}">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Links / Brochure</li>
				</ol>
			</nav>
		</div>
		<div class="gap-2 d-flex align-items-center flex-wrap">
			<a href="{{ url(config('constants.admin_prefix').'/links-brochure') }}" class="btn btn-icon btn-outline-light shadow" data-bs-toggle="tooltip"
				data-bs-placement="top" aria-label="Refresh" data-bs-original-title="Refresh"><i class="ti ti-refresh"></i></a>
		</div>
	</div>

	<div class="row">
		<!-- LEFT: FORM -->
		<div class="col-xl-8 col-lg-12">
			<div class="card">
				<div class="card-body">
					<div class="border-bottom mb-3 pb-3">
						<h5 class="mb-0 fs-17">{{ isset($editdata) ? 'Edit Link / Brochure' : 'Links / Brochure' }}</h5>
					</div>

					<form id="DataaddForm" enctype="multipart/form-data">
						@csrf

						<div class="row mb-3 align-items-center">
							<label class="col-md-3 form-label mb-md-0">Title (optional)</label>
							<div class="col-md-9">
								<input type="text" name="title" id="title"
									value="{{ isset($editdata) ? $editdata->title : '' }}"
									placeholder="Enter here title" class="form-control">
							</div>
						</div>

						<div class="row mb-3 align-items-center">
							<label class="col-md-3 form-label mb-md-0">Link</label>
							<div class="col-md-9">
								<input type="text" name="link" id="link"
									value="{{ isset($editdata) ? $editdata->link : '' }}"
									placeholder="Youtube Link" class="form-control">
							</div>
						</div>

						<div class="row mb-3">
							<label class="col-md-3 form-label">Brochure</label>
							<div class="col-md-9">
								<input type="file" name="brochure" id="brochure"
									accept=".pdf,.doc,.docx,image/*" class="form-control">
								<small class="d-block mt-1">PDF, DOC, DOCX, JPG, PNG or WEBP. Max size 10MB.</small>

								@if(isset($editdata) && !empty($editdata->brochure))
								<div class="mt-2" id="currentBrochure">
									<a href="{{ url('basedir/uploads/brochures/'.$editdata->brochure) }}" target="_blank" class="me-2">
										<i class="ti ti-file-text"></i> View current brochure
									</a>
									<a href="javascript:void(0);" class="text-danger brochuredelbtn" data-pid="{{ $editdata->id }}">
										<i class="ti ti-trash"></i> Remove
									</a>
								</div>
								@else
								<div class="mt-2"><span class="badge bg-light text-dark border">No brochure</span></div>
								@endif
							</div>
						</div>

						<div class="row mb-3 align-items-center">
							<label class="col-md-3 form-label mb-md-0">Category <span class="text-danger">*</span></label>
							<div class="col-md-9">
								<div class="d-flex gap-2">
									<select name="category_id" id="category_id" class="form-control">
										<option value="">Select</option>
									</select>
									<button type="button" class="btn btn-dark text-nowrap" id="addCategoryBtn">Add category</button>
								</div>
							</div>
						</div>

						<div class="d-flex gap-2">
							<button type="submit" class="btn btn-dark animatebtn">Submit</button>
							@if(isset($editdata))
								<a href="{{ url(config('constants.admin_prefix').'/links-brochure') }}" class="btn btn-danger text-white">Cancel</a>
							@endif
						</div>
					</form>
				</div>
			</div>
		</div>

		<!-- RIGHT: CATEGORIES -->
		<div class="col-xl-4 col-lg-12">
			<div class="card">
				<div class="card-body">
					<div class="border-bottom mb-3 pb-3">
						<h5 class="mb-0 fs-17">Categories</h5>
					</div>
					<table class="table table-sm mb-0">
						<thead>
							<tr>
								<th>Title</th>
								<th width="110">Action</th>
							</tr>
						</thead>
						<tbody id="catTableBody">
							<tr><td colspan="2" class="text-muted">Loading...</td></tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<!-- LISTING -->
	<div class="row">
		<div class="col-12">
			<div class="card mb-0">
				<div class="card-body">
					<div class="border-bottom mb-3 pb-3">
						<h5 class="mb-0 fs-17">Listing Links / Brochure</h5>
					</div>
					<div class="table-responsive custom-table">
						<table class="table data-table">
							<thead class="text-muted table-light">
								<tr>
									<th>Sr</th>
									<th>Title</th>
									<th>Category</th>
									<th>Link</th>
									<th>Brochure</th>
									<th width="130">Action</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="categoryModalTitle">Add Category</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<input type="hidden" id="cat_id" value="">
				<label class="form-label">Category Title <span class="text-danger">*</span></label>
				<input type="text" id="cat_title" class="form-control" placeholder="e.g. Our Videos">
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-dark" id="saveCategoryBtn">Save</button>
			</div>
		</div>
	</div>
</div>

@push('scripts')
	@php
		$e_id = (isset($editdata) && !empty($editdata)) ? base64_encode($editdata->id) : '';
		$selectedCat = (isset($editdata) && !empty($editdata)) ? $editdata->category_id : '';
	@endphp

	<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

	<script>
		$.ajaxSetup({
			headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
		});

		const ADMIN = "{{ url(config('constants.admin_prefix')) }}";
		let selectedCat = "{{ $selectedCat }}";

		function esc(s){ return $('<div>').text(s == null ? '' : s).html(); }

		/* ---------- Categories ---------- */
		function loadCategories(selectId){
			$.get(ADMIN + '/link-categories-list', function(list){
				let keep = selectId || $('#category_id').val() || selectedCat;
				let opts = '<option value="">Select</option>';
				let rows = '';

				$.each(list, function(i, c){
					opts += '<option value="'+c.id+'">'+esc(c.title)+'</option>';
					rows += '<tr>' +
						'<td>'+esc(c.title)+'</td>' +
						'<td>' +
							'<a href="javascript:void(0);" class="btn btn-sm btn-secondary editcat" data-id="'+c.id+'" data-title="'+esc(c.title)+'"><i class="ti ti-edit"></i></a> ' +
							'<a href="javascript:void(0);" class="btn btn-sm btn-danger deletecat" data-id="'+c.id+'"><i class="ti ti-trash"></i></a>' +
						'</td></tr>';
				});

				if(!rows){ rows = '<tr><td colspan="2" class="text-muted">No categories yet</td></tr>'; }

				$('#category_id').html(opts).val(keep);
				$('#catTableBody').html(rows);
			});
		}

		function catModal(){
			return bootstrap.Modal.getOrCreateInstance(document.getElementById('categoryModal'));
		}

		$('#addCategoryBtn').on('click', function(){
			$('#cat_id').val('');
			$('#cat_title').val('');
			$('#categoryModalTitle').text('Add Category');
			catModal().show();
		});

		$(document).on('click', '.editcat', function(){
			$('#cat_id').val($(this).data('id'));
			$('#cat_title').val($(this).data('title'));
			$('#categoryModalTitle').text('Edit Category');
			catModal().show();
		});

		$('#saveCategoryBtn').on('click', function(){
			showLoader();
			$.ajax({
				url: ADMIN + '/link-category-submit',
				type: 'POST',
				data: { id: $('#cat_id').val(), title: $('#cat_title').val() },
				success: function(res){
					hideLoader();
					catModal().hide();
					Alert.success(res.message,'Success!',{displayDuration: 3000, pos: 'top'});
					loadCategories(res.id);
					$('.data-table').DataTable().ajax.reload(null,false);
				},
				error: function(xhr){
					hideLoader();
					let errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
					let msg = (errors && errors.title) ? errors.title[0] : 'Something went wrong.';
					Alert.warning(msg,'Warning!',{displayDuration: 5000, pos: 'top'});
				}
			});
		});

		$(document).on('click', '.deletecat', function(){
			if(!confirm('Delete this category?')) return;
			let id = $(this).data('id');
			showLoader();
			$.ajax({
				url: ADMIN + '/link-category/delete/' + id,
				type: 'DELETE',
				success: function(res){
					hideLoader();
					if(res.status){
						Alert.trash(res.message,'Deleted!',{displayDuration: 3000, pos: 'top'});
						loadCategories();
					}else{
						Alert.warning(res.message,'Warning!',{displayDuration: 5000, pos: 'top'});
					}
				},
				error: function(){ hideLoader(); }
			});
		});

		loadCategories(selectedCat);

		/* ---------- Form submit ---------- */
		$("#DataaddForm").submit(function(e){
			e.preventDefault();
			let formData = new FormData(this);
			formData.append('e_id', "{{ $e_id }}");

			showLoader();
			$.ajax({
				url: ADMIN + '/links-brochure-submit',
				type: "POST",
				data: formData,
				contentType: false,
				processData: false,
				success: function(response){
					hideLoader();
					Alert.success(response.message,'Success!',{displayDuration: 5000, pos: 'top'});
					$('.error-text').remove();

					if(response.is_edit == true){
						setTimeout(function(){
							window.location.href = ADMIN + '/links-brochure';
						}, 1500);
					}else{
						$("#DataaddForm")[0].reset();
						$('#category_id').val('');
						$('.data-table').DataTable().ajax.reload(null,false);
					}
				},
				error: function(xhr){
					hideLoader();
					$('.error-text').remove();
					let errors = xhr.responseJSON ? xhr.responseJSON.errors : null;
					if(errors){
						$.each(errors, function(key, value){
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

		/* ---------- Remove current brochure (edit mode) ---------- */
		$(document).on('click', '.brochuredelbtn', function(){
			if(!confirm('Remove this brochure?')) return;
			let pid = $(this).data('pid');
			showLoader();
			$.ajax({
				url: ADMIN + '/links-brochure/delete-file',
				type: 'POST',
				data: { pid: pid },
				success: function(){
					hideLoader();
					$('#brochure').val('');
					$('#currentBrochure').html('<span class="badge bg-light text-dark border">No brochure</span>');
					$('.data-table').DataTable().ajax.reload(null,false);
				},
				error: function(){ hideLoader(); }
			});
		});

		/* ---------- DataTable ---------- */
		$.fn.dataTable.ext.errMode = 'none';

		$(function () {
			$('.data-table').on('error.dt', function (e, settings, techNote, message) {
				console.log('DataTables error:', message);
			});

			$('.data-table').DataTable({
				processing: true,
				serverSide: true,
				pageLength: 10,
				order: [],
				ajax: ADMIN + '/links-brochure-data',
				columns: [
					{ data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
					{
						data: 'title',
						name: 'link_brochures.title',
						render: function (data) {
							if (!data) return '-';
							var safe = esc(data);
							return '<span class="title-cut" title="'+safe+'">'+safe+'</span>';
						}
					},
					{ data: 'category_title', name: 'link_categories.title' },
					{ data: 'link', name: 'link_brochures.link', orderable: false, searchable: false },
					{ data: 'brochure', name: 'link_brochures.brochure', orderable: false, searchable: false },
					{ data: 'action', name: 'action', orderable: false, searchable: false }
				]
			});
		});

		$(document).ajaxError(function (event, xhr) {
			if (xhr.status === 401 || xhr.status === 419) {
				window.location.href = ADMIN + '/login';
			}
		});

		/* ---------- Delete row ---------- */
		$(document).on('click', '.deletelink', function(){
			if(!confirm('Are you sure you want to delete?')) return;
			let id = $(this).data('id');
			showLoader();
			$.ajax({
				url: ADMIN + '/links-brochure/delete/' + id,
				type: 'DELETE',
				success: function(response){
					hideLoader();
					Alert.trash(response.message,'Deleted!',{displayDuration: 5000, pos: 'top'});
					if(response.status == true){
						$('.data-table').DataTable().ajax.reload(null,false);
					}
				},
				error: function(){ hideLoader(); }
			});
		});
	</script>
@endpush
@endsection