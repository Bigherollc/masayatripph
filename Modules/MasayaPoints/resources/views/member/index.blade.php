@extends('masayapoints::layouts.master')
@section('title', 'Masaya Points Purchase')
@section('customPageCSS')
    {{ module_vite('build-masaya-points', 'resources/assets/sass/app.scss') }}
@endsection
@section('content')
    <section class="pt-1">
        <div class="container"  id="app-masaya-points">
            <purchase :user="{{ json_encode(auth()->user()) }}"/>
        </div>
    </section>
@endsection
@section('customPageJS')
    {{ module_vite('build-masaya-points', 'resources/assets/js/app.js') }}
@endsection
