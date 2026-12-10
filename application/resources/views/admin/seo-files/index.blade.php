@extends('admin.layouts.app')

@section('title', 'Admin - SEO Verification Files Management')
@section('meta_description', 'Admin SEO Verification Files')
@section('meta_keywords', 'admin,seo,management')

@section('content')
<!-- Start Content -->
<div class="content">

    <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
        <div>
            <h4 class="mb-1">Upload SEO Verification Files</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a
                            href="{{ url(config('constants.admin_prefix').'/dashboard') }}	">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">SEO Files</li>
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
                    <a href="{{ url(config('constants.admin_prefix').'/seo-page') }}" class="nav-link p-2">
                        <i class="ti ti-table me-2"></i>SEO Page
                    </a>
                </li>
                <li class="nav-item me-3">
                    <a href="{{ url(config('constants.admin_prefix').'/common-codes') }}" class="nav-link p-2">
                        <i class="ti ti-table me-2"></i>Common Codes
                    </a>
                </li>
                <li class="nav-item me-3">
                    <a href="{{ url(config('constants.admin_prefix').'/seo-files') }}" class="nav-link p-2 active">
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
    
    <div class="card">
        <div class="card-body">

            <div class="border-bottom mb-3 pb-3">
                <h5 class="mb-0 fs-17">SEO & Verification Files Management</h5>
                <small class="text-muted">
                    Upload, update, or replace essential SEO and AI crawler files to improve search engine indexing and website verification.
                </small>
            </div>

            <form id="SeoFileForm" enctype="multipart/form-data"> 
                @csrf 
                <div class="mb-3">
                    <label class="form-label">Select SEO File </label>
                    <input type="file" name="seo_file" id="seo_file" class="form-control" accept=".txt">
                    <small class="text-muted"> <strong>Note: </strong> Allowed Files : robots.txt, llms.txt, ads.txt, security.txt, humans.txt </small>
                </div>
                <button class="btn btn-primary" type="submit"> Upload File </button>
            </form>

            <div class="p-3 mt-3" style="background-color: #fff3cd;">
                <p class="mb-2"><i class="ti ti-alert-triangle"></i> <strong>Important Notice:</strong> Uploaded SEO files are publicly accessible and may affect search engine indexing, AI crawlers, and website verification.</p>
                <ul class="mb-0 ps-3">
                    <li>Only upload valid and verified files.</li>
                    <li>Uploading a file with the same name will automatically replace the existing file.</li>
                    <li>Deleting a file will immediately remove it from the website.</li>
                    <li>Incorrect changes to <b>robots.txt</b> or <b>llms.txt</b> may impact SEO and AI crawler access.</li>
                </ul>
            </div>

            <table class="table table-striped mt-4">
                <thead>
                    <tr>
                        <th>File</th>
                        <th>Status</th>
                        <th width="100"> Action </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allowedFiles as $file)
                    <tr>
                        <td> {{ $file }} </td>
                        <td>
                            @if( file_exists( public_path($file) ) ) <span class="badge bg-success"> Uploaded </span>
                                @else <span class="badge bg-danger"> Missing </span>
                            @endif
                        </td>
                        <td>
                            @if( file_exists( public_path($file) ) ) <button
                                class="btn btn-danger btn-sm deleteSeoFile" data-file="{{ $file }}"> <span class="ti ti-trash"></span> </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
    <script>
    $("#SeoFileForm").submit(function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
        url: "{{ url(config('constants.admin_prefix').'/seo-files-upload') }}",
        type: "POST",
        data: formData,
        processData: false, 
        contentType: false,
        success: function (res) {
            $("#SeoFileForm")[0].reset();
            Alert.success(res.message, 'Success!', { displayDuration: 5000, pos: 'top' });
            setTimeout(function () {
                location.reload(); }, 1000);
            },
            error: function (xhr) {
                let msg = xhr.responseJSON.message; Alert.warning(msg, 'Warning!', { displayDuration: 5000, pos: 'top' }); 
            }
        });
    });
    $(document).on('click', '.deleteSeoFile', function () {
        if (!confirm("Delete this file ?")) {
            return;
        } 
        let fileName = $(this).data('file'); 
        $.ajax({
            url: "{{ url(config('constants.admin_prefix').'/seo-files-delete') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}",
            file_name: fileName },
            success: function (res) {
                Alert.success(res.message, 'Success!', { displayDuration: 5000, pos: 'top' }); 
                setTimeout(function () {
                    location.reload(); 
                }, 1000); }, 
            error: function (xhr) { Alert.warning(xhr.responseJSON.message, 'Warning!', { displayDuration: 5000, pos: 'top' }); } }); });
    </script>
@endpush
@endsection