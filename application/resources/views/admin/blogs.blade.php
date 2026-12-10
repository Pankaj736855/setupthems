@extends('admin.layouts.app')

@section('title', 'Admin - Blog Website Management')
@section('meta_description', 'Admin Blog page')
@section('meta_keywords', 'admin,blog,management')

@section('content')
<link
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"
    rel="stylesheet"
/>
<!-- Start Content -->
<div class="content">

	<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
		<div>
			<h4 class="mb-1">Manage website blogs / pages</h4>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb mb-0 p-0">
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/dashboard') }}">Home</a></li>
					<li class="breadcrumb-item"><a href="{{ url(config('constants.admin_prefix').'/blog') }}">SEO Data</a></li>
					<li class="breadcrumb-item active" aria-current="page">Blogs</li>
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

	<div class="card border-0">
		<div class="card-body pb-0 pt-0 px-2">
			<ul class="nav nav-tabs nav-bordered nav-bordered-primary">
				<li class="nav-item me-3">
					<a href="{{ url(config('constants.admin_prefix').'/blog') }}" class="nav-link p-2">
						<i class="ti ti-note me-2"></i>Add New Data
					</a>
				</li>
				<li class="nav-item me-3">
					<a href="{{ url(config('constants.admin_prefix').'/blogs') }}" class="nav-link p-2 {{ (request()->segment(2) == 'blogs')?'active':''; }}">
						<i class="ti ti-table me-2"></i>View All Blogs
					</a>
				</li>
				<li class="nav-item me-3">
					<a href="{{ url(config('constants.admin_prefix').'/pages') }}" class="nav-link p-2 {{ (request()->segment(2) == 'pages')?'active':''; }}">
						<i class="ti ti-note me-2"></i>View All Pages
					</a>
				</li>
				<li class="nav-item ms-auto d-flex align-items-center">
					<a href="{{ url(config('constants.admin_prefix').'/blog') }}" class="btn btn-sm btn-primary text-white">Back</a>
				</li>
			</ul>
		</div>
	</div>

	<div class="row">
		<div class="col-xl-12 col-lg-12">
			<div class="card border-0 rounded-0">
				<div class="card-body">
					<div class="table-responsive custom-table">
						<table class="table data-table">
							<thead class="text-muted table-light">
								<tr>
									<th>#</th>
									<th>Name</th>
									<th>Image</th>
									<th>StatusTags</th>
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

@push('scripts')

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
@if(request()->segment(2) == 'blogs')
    @php $type = 1; @endphp
@else if(request()->segment(2) == 'pages')
    @php $type = 2; @endphp
@endif
<script>
	$(function () {
		$('.data-table').DataTable({
			processing: true,
			serverSide: true,
			pageLength: 25,
			ajax: "{{ url(config('constants.admin_prefix').'/blogs-data/'.$type) }}",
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
					data: 'image',
					name: 'image',
					orderable: false,
					searchable: false
				},

				{
					data: 'status_tags',
					name: 'status_tags',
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
    '.deleteBlog',
    function ()
	{
		let id = $(this).data('id');
		if(confirm('Are you sure you want to delete?'))
		{
			showLoader();
			$.ajax({
				url: "{{ url(config('constants.admin_prefix').'/blog/delete') }}/"+id,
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
				url: "{{ url(config('constants.admin_prefix').'/blog/update-short-order') }}",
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