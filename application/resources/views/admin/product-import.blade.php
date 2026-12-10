@extends('admin.layouts.app')

@section('title', 'Admin - Category Website Management')
@section('meta_description', 'Admin Category page')
@section('meta_keywords', 'admin,category,management')

@section('content')
<!-- Start Content -->
<div class="content">

    <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
        <div>
            <h4 class="mb-1">Products Import</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a
                            href="{{ url(config('constants.admin_prefix').'/dashboard') }}	">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products Import</li>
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

    <div class="card">
        <div class="card-body">

            <div class="border-bottom mb-3 pb-3">
                <h5 class="mb-0 fs-17">Import Products</h5>
                <small class="text-muted">
                    Upload your exported Excel file to add multiple products at once.
                </small>
            </div>

            <form action="{{ url(config('constants.admin_prefix').'/products-import') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">
                        Select Excel File
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="file"
                        name="file"
                        class="form-control"
                        accept=".xlsx,.xls,.csv"
                        
                    >

                    @if ($errors->any())
                        <div class="p-3 mt-2" style="background-color: #f8d7da;">
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="p-3 mt-2" style="background-color: #d1e7dd;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <small class="text-muted">
                        Supported formats:
                        <b>.xlsx</b>,
                        <b>.xls</b>,
                        <b>.csv</b>
                    </small>
                </div>

                <div class="p-3 mb-3" style="background-color: #fff3cd;">
                    <h6 class="mb-2">
                        <i class="ti ti-alert-triangle"></i>
                        Import Instructions
                    </h6>

                    <ul class="mb-0 ps-3">
                        <li>Upload only the file generated from <b>Product Export</b>.</li>
                        <li>Do not remove or rename the Excel column headings.</li>
                        <li>Keep the same column order for best results.</li>
                        <li>Image fields should contain only image names (Example: <b>product-image.jpg</b>).</li>
                        <li>Supported file types: XLSX, XLS and CSV.</li>
                        <li>Maximum recommended file size: 10 MB.</li>
                        <li>Take a backup by exporting existing products before importing new data.</li>
                    </ul>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        <i class="ti ti-upload me-1"></i>
                        Import Products
                    </button>
                    <a href="{{ url(config('constants.admin_prefix').'/product-export') }}"
                        class="btn btn-success">
                        <i class="ti ti-download me-1"></i>
                        Download Sample File
                    </a>

                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelector('input[name="file"]').addEventListener('change', function () {

    let file = this.files[0];

    if (!file) return;

    let allowed = [
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-excel',
        'text/csv'
    ];

    if (!allowed.includes(file.type)) {
        alert('Only Excel (.xlsx, .xls) or CSV (.csv) files are allowed.');
        this.value = '';
    }
});
</script>
@endpush
@endsection