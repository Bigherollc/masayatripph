@extends('modulemanager::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('modulemanager.name') !!}</p>
@endsection
