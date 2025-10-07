@extends('customer.components.layout')

@section('title', 'Community Blog')

@section('customPageCSS')
<link rel="stylesheet" href="{{ asset('customer/css/community.css') }}">
@endsection

@section('content')
    <livewire:community::community-blog/>
@endsection

