@extends('membership::layouts.master')
@section('title', 'Masaya Trip - Membership')
@section('content')
    <div class="container tw-py-16 tw-flex tw-flex-col tw-space-y-12">
        <div>
            <p class="tw-text-3xl">Sign up to Masaya</p>
        </div>

        <livewire:membership::membership-signup/>
    </div>
@endsection
