@extends('customer.components.layout')

@section('title', 'Community Blog')

@section('customPageCSS')
<link rel="stylesheet" href="{{ asset('customer/css/community.css') }}">
@endsection

@section('content')
    <livewire:community::community-blog/>
@endsection


@section('customPageJS')
<script src="https://cdn.tiny.cloud/1/hvvv2mtmnqxowef9qd9wtof7y2pakpckzv6jrthi7m74t45x/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
@endsection
