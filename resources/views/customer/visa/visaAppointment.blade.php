@extends('customer.components.layout')

@section('title', 'Masaya Trip - Destinations')
@section('content')

    <body class="bg-gray-100">
        @viteReactRefresh
        @vite('resources/js/React/Visa/index.jsx')
        <div id="app">
        </div>
   
    </body>
@endsection

