@extends('emailtemplates::layouts.master')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('emailtemplates.name') !!}</p>
@endsection
