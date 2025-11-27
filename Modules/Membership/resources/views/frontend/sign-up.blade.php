@extends('customer.components.layout')
@section('title', 'Masaya Trip - Membership')
@section('content')
    <div class="container tw-py-16 tw-flex tw-flex-col tw-space-y-12">
        <div>
            <p class="tw-text-3xl">Sign up to Masaya - {{ $plan->name }}</p>
        </div>
        <livewire:membership::membership-signup :plan="$plan"/>
    </div>
@endsection
