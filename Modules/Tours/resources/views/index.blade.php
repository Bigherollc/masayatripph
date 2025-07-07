@extends('tours::layouts.master')
@section('title', 'Masaya Trip - Tours')
@section('customPageCSS')
    @vite(['resources/css/app.css', 'resources/js/app.js'], 'build-tours')
<style>
.headerBg {
    position: relative;
    /* background-image: url({{ asset('images/header/header2.png') }}); */
    background-color: white;
    background-repeat: no-repeat;
    background-position: center;
    background-size: cover;
    min-height: 20rem;
}

.headerBg::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    /* background-color: rgba(0, 0, 0, 0.3); */
    z-index: 1;
}
</style>
{{ module_vite('build-tours', 'resources/assets/sass/app.scss') }}
@endsection
@section('content')
<div id="app-tours">
    <tours/>
</div>
@endsection
@section('customPageJS')
{{ module_vite('build-tours', 'resources/assets/js/app.js') }}
@endsection
