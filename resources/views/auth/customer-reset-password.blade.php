<x-guest-layout>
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
                <p class="text-center mb-1" style="font-size:2rem;">Masaya Trip Admin</p>
                <div class="mb-4 text-sm text-gray-600">
                    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                </div>

                <x-auth-validation-errors class="mb-4" :errors="$errors" />


                <form method="POST" action="{{ route('customer.password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Email Address -->
                    <div class="form-group">
                        <x-label for="email" :value="__('Email')" />

                        <x-input id="email" class="form-control" type="email" name="email" :value="old('email', $request->email)" required autofocus />
                    </div>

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
                            {{ __('Reset Password') }}
                        </x-button>

                    </div>
                </form>
        </x-auth-card>
    </div>
</x-guest-layout>
