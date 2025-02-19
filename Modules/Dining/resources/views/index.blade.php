@extends('masayapoints::layouts.master')
@section('title', 'Masaya Trip - Dining')
@section('customPageCSS')
    @vite(['resources/assets/sass/app.scss'], 'build-dining')
@endsection

@section('content')
    <div id="dining-app">
        <dining></dining>
    </div>
@endsection

@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-dining')
@endsection
