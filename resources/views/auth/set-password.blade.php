@extends('layouts.guest')
@section('title', 'Set Password')
@section('content')
{{-- <x-guest-layout> --}}
    <div class="mx-auto" style="max-width:350px;">
        <x-auth-card>
                <x-slot name="logo">
                    {{-- <div class="p-0 mx-auto text-center rounded-circle bg-light p-2" style="max-width:80px;">
                        <a href="/">
                            <img src="{{ asset('images/masaya-favicon.png') }}" class="img-fluid " />
                        </a>
                    </div> --}}
                </x-slot>

                <div class="p-0 mx-auto text-center rounded-circle bg-light p-2" style="max-width:80px;">
                    <a href="/">
                        <img src="{{ asset('images/masaya-favicon.png') }}" class="img-fluid " />
                    </a>
                </div>
                <p class="text-center mb-1" style="font-size:2rem;">VMS Admin</p>
                <div class="mb-4 text-center text-sm text-gray-600">
                    {{ __('Set your password.') }}
                </div>

                <x-auth-validation-errors class="mb-4" :errors="$errors" />

                @if($checkIfValidToken==1) 
                <form method="POST" action="{{ route('password.set') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                     <!-- Password -->
                     <div class="form-group">
                        <x-label for="password" :value="__('Password')" />

                        <x-input id="password" class="form-control" type="password" name="password" required />
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <x-label for="password_confirmation" :value="__('Confirm Password')" />

                        <x-input id="password_confirmation" class="form-control"
                                            type="password"
                                            name="password_confirmation" required />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-button class="btn btn-primary w-100 border-0">
                            {{ __('Set Password') }}
                        </x-button>

                    </div>
                </form>
                @else
                <div class="alert alert-danger" role="alert">
                        Invalid set password link.
                </div>
                @endif
        </x-auth-card>
    </div>
{{-- </x-guest-layout> --}}
