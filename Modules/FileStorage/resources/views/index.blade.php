@extends('layout')

@section('content')
    <h1>Hello World</h1>

    <p>Module: {!! config('filestorage.name') !!}</p>
@endsection
