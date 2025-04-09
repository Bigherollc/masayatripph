@extends('superadmins::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('superadmins.name') !!}</p>
@endsection
