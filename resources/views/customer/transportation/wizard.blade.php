@extends('customer.components.layout')

@section('title', 'Masaya Trip - Book Transport')

@section('customPageCSS')
<style>
    /* Tailwind prefix reset to avoid conflicts with Bootstrap */
    .transport-wizard-container {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    
    /* Hide header and footer for full wizard experience */
    .wizard-fullscreen .header-nav,
    .wizard-fullscreen footer {
        display: none;
    }
    
    /* Custom scrollbar */
    .transport-wizard-container::-webkit-scrollbar {
        width: 6px;
    }
    
    .transport-wizard-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    .transport-wizard-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }
    
    .transport-wizard-container::-webkit-scrollbar-thumb:hover {
        background: #a1a1a1;
    }
</style>
@endsection

@section('content')
<div id="transport-wizard-root" 
     class="transport-wizard-container"
     data-auth="{{ auth()->check() ? 'true' : 'false' }}"
     data-user="{{ auth()->check() ? json_encode(['id' => auth()->id(), 'name' => auth()->user()->firstName . ' ' . auth()->user()->lastName, 'email' => auth()->user()->email, 'phone' => auth()->user()->mobileNo ?? '']) : 'null' }}"
></div>
@endsection

@section('customPageJS')
@viteReactRefresh
@vite(['resources/js/React/TransportWizard/index.jsx'], 'build-root')
@endsection
