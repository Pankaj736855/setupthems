@extends('front.layouts.app')
@section('title', $seotags->meta_title ?? 'Website')
@section('meta_description', $seotags->meta_desc ?? '')
@section('meta_keywords', $seotags->meta_keyword ?? '')
@section('content')
@push('headcode')
    {!! $seotags->head_code ?? '' !!}
@endpush
@push('bodycode')
    {!! $seotags->body_code ?? '' !!}
    @include('front.partials.popform')
@endpush

<main>
<div class="sisf-banner position-relative">
    <div class="banner-img">
    <figure>
        <img src="{{ asset('basedir/image/breadcrumb-blog.webp'); }}" alt="Blogs">
    </figure>
    </div>
    <div class="sisf-page-title sisf-m sisf-title--standard sisf-alignment--center">
    <div class="sisf-m-inner">
        <div class="sisf-m-content sisf-content-grid ">
            <h1 class="sisf-m-title entry-title">Blogs</h1>
        </div>
    </div>
    </div>
</div>


<!-- Page Section Start -->
<div class="sisf-page-section section">
    <div class="sisf-grid sisf-layout--template">
    <div class="sisf-grid-inner container">
        <div class="row">
            <div class="col-lg-12">
                <div class="sisf-blog position-relative">
                    <div class="row">
                        
                     @php foreach($blogs as $blog){ @endphp
                    <div class="col-lg-4 col-md-6">
                    <div class="letest-blog-item sisf-blogs">
                        <div class="sisf-e-inner">
                            <div class="sisf-e-media-holder">
                                <div class="sisf-e-media">
                                <div class="sisf-e-media-image media-image">
                                    <a href="{{ url('/blog/'.$blog->slug); }}">
                                        @if(!empty($blog->display_img))
                                        <img src="{{ asset('basedir/uploads/blogs/'.$blog->display_img); }}" loading="lazy" class="w-100" alt="{{ $blog->display_img_alt; }}">
                                        @else
                                        <img src="{{ asset('assets/image/no-img.jpg'); }}" loading="lazy" class="w-100" alt="{{ $blog->display_img_alt; }}">
                                        @endif
                                    </a>
                                </div>
                                </div>
                            </div>
                            <div class="sisf-e-content p-0">
                                <div class="sisf-e-info sisf-info--top">
                                <div class="sisf-e-info-item sisf-e-info-date entry-date published updated mt-4">
                                    <a href="{{ url('/blog/'.$blog->slug); }}">
                                        {{ date("d M, Y", strtotime($blog->created_at)); }}
                                    </a>
                                </div>
                                </div>
                                <div class="sisf-e-text">
                                <div class="sisf-e-title-wraper mt-3 border-0 mb-0 pb-0">
                                    <h5 class="sisf-e-title entry-title blog-title">
                                        <a class="sisf-e-title-link blog-title-link" href="{{ url('/blog/'.$blog->slug); }}">
                                            {{ $blog->title; }}
                                        </a>
                                    </h5>
                                    <div class="text">
                                        @php echo $blog->short_content; @endphp
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    @php } @endphp

                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
<!-- Page Section End -->

</main>

@push('scripts')

@endpush
@endsection