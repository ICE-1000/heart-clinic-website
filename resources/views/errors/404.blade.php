@extends('layouts.site', ['title' => 'Page not found'])

@section('content')
    @include('partials.page-hero', ['heading' => 'Page not found', 'crumb' => '404'])
    <div class="nh-content-page" style="text-align:center">
        <p>Sorry, the page you were looking for doesn’t exist or has moved.</p>
        <p><a class="nh-button-solid" href="{{ url('/') }}">Back to the home page</a></p>
    </div>
@endsection
