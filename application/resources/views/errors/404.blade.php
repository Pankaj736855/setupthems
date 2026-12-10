@extends('front.layouts.app')

@section('title', '404 - Page Not Found')
@section('meta_description', 'The page you are looking for could not be found.')
@section('meta_keywords', '404,page not found')

@section('content')

<section class="py-5 text-center">

    <div class="container">

        <h1 class="display-1 fw-bold">
            404
        </h1>

        <h2 class="mb-3">
            Page Not Found
        </h2>

        <p class="mb-4">
            Sorry, the page you are looking for does not exist or has been moved.
        </p>

        <a href="{{ url('/') }}" class="btn btn-primary">
            Back To Home
        </a>

    </div>

</section>

@endsection