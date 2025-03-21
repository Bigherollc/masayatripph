@extends('layout')

@section('title', 'Hotel - Room')

@section('customPageCSS')
@vite(['resources/assets/sass/app.scss'], 'build-room')
@endsection

@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-room')
@endsection
@section('content')

    <div class="page-wrapper"  id="room-app">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <room-rate-layout :hotel="{{json_encode($hotel)}}">

                </room-rate-layout>
                <!-- Page-Title -->
            </div>
        </div>
    </div>
@endsection
