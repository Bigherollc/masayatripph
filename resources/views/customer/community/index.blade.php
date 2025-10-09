@extends('customer.components.layout')

@section('title', 'Community Blog')

@section('customPageCSS')
<link rel="stylesheet" href="{{ asset('customer/css/community.css') }}">
<style>
    .modal-backdrop {
        position: relative;
    }
</style>
@endsection

@section('content')
    <livewire:community::community-blog/>
@endsection

