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
    <style>
    .image-anime.reveal {
        max-height: 400px;
    }
    </style>
@endpush

<main>
    <div class="sisf-banner position-relative">
    <div class="banner-img">
    <figure>
        @if(!empty($blog->bc_img))
        <img src="{{ asset('basedir/uploads/blogs/'.$blog->bc_img); }}" alt="{{ $blog->bc_img_alt }}">
        @else
        <img src="{{ asset('basedir/image/breadcrumb-blog.webp'); }}" alt="{{ $blog->bc_img_alt }}">
        @endif
    </figure>
    </div>
    <div class="sisf-page-title sisf-m sisf-title--standard sisf-alignment--center">
    <div class="sisf-m-inner">
        <div class="sisf-m-content sisf-content-grid ">
            <h1 class="sisf-m-title entry-title">{{ $blog->title }}</h1>
        </div>
    </div>
    </div>
</div>

<!-- Page Section Start -->
<div class="sisf-page-section section">
    <div class="sisf-grid sisf-layout--template">
    <div class="sisf-grid-inner container">
        <div class="row">
            <div class="col-lg-9">
                <div class="sisf-blog sisf-blog-single">
                <div class="sisf-blog-item">
                    <div class="sisf-e-inner">
                        <div class="sisf-e-media">
                            <div class="sisf-e-media-image">
                                <figure class="image-anime reveal"> 
                                    @if(!empty($blog->display_img))
                                    <img src="{{ asset('basedir/uploads/blogs/'.$blog->display_img); }}" class="img-fluid" alt="{{ $blog->display_img_alt; }}">
                                    @else
                                    <img src="{{ asset('basedir/image/no-img.jpg'); }}" class="img-fluid" alt="{{ $blog->display_img_alt; }}">
                                    @endif

                                </figure>
                            </div>
                        </div>
                        <div class="sisf-e-content">
                            <div class="sisf-e-info sisf-info--top mb-3">
                            <div class="sisf-e-info-date text-dark">
                                {{ date("d M, Y", strtotime($blog->created_at)); }}
                            </div>
                            <!-- <span class="sisf-e-info-divider">.</span>
                            <div class="sisf-e-info-category text-dark">
                                joaillerie
                            </div> -->
                            </div>
                            <div class="sisf-e-text">
                            @php echo $blog->description; @endphp
                      
                            </div>
                        
                        </div>
                    </div>
                </div>
           
                </div>
            </div>
            <!-- Blog Sidebar Start -->   
            <div class="col-lg-3">
                <div class="sisf-page-sidebar">
     
                <div class="sidebar-widget widget_popular_blog">
                    <h3 class="sidebar-title">Latest Blogs</h3>
                    <div class="sidebar_content-list">
                        <ul class="content_list_widget">

                            @foreach($latestblog as $blog)  
                            <li>
                            <div class="sisf-image">
                                <a href="{{ url('/blog/'.$blog->slug); }}"><img src="{{ asset('basedir/uploads/blogs/'.$blog->display_img); }}" class="image-fluid" alt="{{ $blog->display_img_alt; }}"></a>
                            </div>
                            <div class="sisf-blog-content">
                                <h5 class="sisf-blog-title"><a href="{{ url('/blog/'.$blog->slug); }}">{{ $blog->title; }}</a></h5>
                                <div class="sisf-date">
                                    <span class="publish-date">{{ date("d M, Y", strtotime($blog->created_at)); }}</span>
                                </div>
                            </div>
                            </li>
                            @endforeach
                            
                        </ul>
                    </div>
                </div>

                </div>
            </div>
        </div>
    </div>
    </div>
</div>
</main>

@push('scripts')

@endpush

@endsection