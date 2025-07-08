@extends('layouts.guest')
@section('title', 'Register')

@push('styles')
<style>
#new-restaurant-form {
    border-left: 3px solid #007bff;
    padding-left: 15px;
    margin-top: 15px;
    background-color: #f8f9fa;
    border-radius: 5px;
    padding: 15px;
}

#new-restaurant-form .form-group:last-child {
    margin-bottom: 0;
}
</style>
@endpush

@section('content')

    <div class="container">
        <div class="row vh-100">
            <div class="col-12 align-self-center">
                <div class="auth-page">
                    <div class="card auth-cart shadow-lg">
                        <div class="card-body">
                            <div class="px-3">
                                <div class="auth-logo-box">
                                    <a href="/" class="logo logo-admin"><img
                                            src="{{ URL::asset('images/masaya-favicon.png') }}" height="55"
                                            alt="logo" class="auth-logo"></a>
                                </div>

                                <div class="text-center auth-logo-text">
                                    <h4>Register as Restaurant Manager</h4>
                                </div>
                                @if (session('success'))
                                    <div class="alert aler-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                @if (session('error'))
                                    <div class="alert alert-danger" role="alert">
                                        {{ session('error') }}
                                    </div>
                                @endif

                                <form class="form-horizontal auth-form my-4" method="POST"
                                    action="{{ route('partner.register.submit') }}">
                                    @csrf

                                    <div class="form-group">
                                        <label for="firstName">{{ __('Firstname') }}</label>

                                        <div class="input-group mb-3">
                                            <input id="firstName" type="text"
                                                class="form-control @error('firstName') is-invalid @enderror" name="firstName"
                                                value="{{ old('firstName') }}" required autocomplete="firstName" autofocus placeholder="Firstname">

                                            @error('firstName')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="lastName">{{ __('Lastname') }}</label>

                                        <div class="input-group mb-3">
                                            <input id="lastName" type="text"
                                                class="form-control @error('lastName') is-invalid @enderror" name="lastName"
                                                value="{{ old('lastName') }}" required autocomplete="lastName" autofocus placeholder="Lastname">

                                            @error('lastName')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="email">{{ __('E-Mail Address') }}</label>

                                        <div class="input-group mb-3">
                                            <input id="email" type="email"
                                                class="form-control @error('email') is-invalid @enderror" name="email"
                                                value="{{ old('email') }}" required autocomplete="email" placeholder="Email">

                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="password">{{ __('Password') }}</label>

                                        <div class="input-group mb-3">
                                            <input id="password" type="password"
                                                class="form-control @error('password') is-invalid @enderror" name="password"
                                                required autocomplete="new-password" placeholder="Password">

                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="password-confirm">{{ __('Confirm Password') }}</label>

                                        <div class="input-group mb-3">
                                            <input id="password-confirm" type="password" class="form-control"
                                                name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Password">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="restaurant_id">{{ __('Restaurant') }}</label>

                                        <div class="input-group mb-3">
                                            <select id="restaurant_id" class="form-control @error('restaurant_id') is-invalid @enderror" name="restaurant_id">
                                                @if(isset($restaurants) && $restaurants->count() > 0)
                                                    <option value="">Select your restaurant</option>
                                                    @foreach($restaurants as $restaurant)
                                                        <option value="{{ $restaurant->id }}" {{ old('restaurant_id') == $restaurant->id ? 'selected' : '' }}>
                                                            {{ $restaurant->name }}
                                                        </option>
                                                    @endforeach
                                                    <option value="new" {{ old('restaurant_id') == 'new' ? 'selected' : '' }}>My restaurant is not in the list</option>
                                                @else
                                                    <option value="new" selected>Create new restaurant (no existing restaurants found)</option>
                                                @endif
                                            </select>

                                            @error('restaurant_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- New Restaurant Form (hidden by default) -->
                                    <div id="new-restaurant-form" style="display: none;">
                                        <div class="form-group">
                                            <label for="restaurant_name">{{ __('Restaurant Name') }}</label>
                                            <div class="input-group mb-3">
                                                <input id="restaurant_name" type="text"
                                                    class="form-control @error('restaurant_name') is-invalid @enderror" 
                                                    name="restaurant_name"
                                                    value="{{ old('restaurant_name') }}" 
                                                    placeholder="Enter restaurant name">
                                                
                                                @error('restaurant_name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="restaurant_address_input">{{ __('Restaurant Address') }}</label>
                                            <div class="input-group mb-3">
                                                <input id="restaurant_address_input" type="text"
                                                    class="form-control @error('restaurant_address') is-invalid @enderror" 
                                                    placeholder="Start typing the restaurant address...">
                                                
                                                <!-- Hidden fields for restaurant data -->
                                                <input type="hidden" id="place_id" name="place_id" value="{{ old('place_id') }}">
                                                <input type="hidden" id="restaurant_address" name="restaurant_address" value="{{ old('restaurant_address') }}">
                                                <input type="hidden" id="restaurant_city" name="restaurant_city" value="{{ old('restaurant_city') }}">

                                                @error('restaurant_address')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary">
                                            {{ __('Register') }}
                                        </button>
                                    </div>
                                    <hr>
                                    <div class="text-center">
                                        <a href="{{ route('partner.loginForm') }}">Login</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Google Places API Script -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.api_key') }}&libraries=places&callback=initAutocomplete" async defer></script>
    
    <script>
        let autocomplete;
        
        function initAutocomplete() {
            const addressInput = document.getElementById('restaurant_address_input');
            const restaurantSelect = document.getElementById('restaurant_id');
            const newRestaurantForm = document.getElementById('new-restaurant-form');
            
            // Check if there are existing restaurants
            const hasExistingRestaurants = restaurantSelect.querySelector('option[value=""]') !== null;
            
            // Initialize Google Places Autocomplete for address input
            if (addressInput) {
                autocomplete = new google.maps.places.Autocomplete(addressInput, {
                    types: ['establishment', 'geocode'],
                    fields: ['place_id', 'name', 'formatted_address', 'address_components']
                });
                
                // Handle place selection from Google Places
                autocomplete.addListener('place_changed', function() {
                    const place = autocomplete.getPlace();
                    
                    if (place.place_id) {
                        document.getElementById('place_id').value = place.place_id;
                        document.getElementById('restaurant_address').value = place.formatted_address || '';
                        
                        // Extract city from address components
                        let city = '';
                        if (place.address_components) {
                            for (let component of place.address_components) {
                                if (component.types.includes('locality') || 
                                    component.types.includes('administrative_area_level_2') ||
                                    component.types.includes('administrative_area_level_1')) {
                                    city = component.long_name;
                                    break;
                                }
                            }
                        }
                        document.getElementById('restaurant_city').value = city;
                    }
                });
            }
            
            // Function to toggle new restaurant form
            function toggleNewRestaurantForm(show) {
                if (show) {
                    newRestaurantForm.style.display = 'block';
                    document.getElementById('restaurant_name').required = true;
                    document.getElementById('restaurant_address_input').required = true;
                    
                    // If there are existing restaurants, we need to clear validation requirement
                    if (hasExistingRestaurants) {
                        restaurantSelect.removeAttribute('required');
                    }
                } else {
                    newRestaurantForm.style.display = 'none';
                    document.getElementById('restaurant_name').required = false;
                    document.getElementById('restaurant_address_input').required = false;
                    
                    // Clear new restaurant form data
                    document.getElementById('restaurant_name').value = '';
                    document.getElementById('restaurant_address_input').value = '';
                    document.getElementById('place_id').value = '';
                    document.getElementById('restaurant_address').value = '';
                    document.getElementById('restaurant_city').value = '';
                    
                    // If there are existing restaurants, make selection required
                    if (hasExistingRestaurants) {
                        restaurantSelect.setAttribute('required', 'required');
                    }
                }
            }
            
            // Handle restaurant selection dropdown
            restaurantSelect.addEventListener('change', function() {
                const selectedValue = this.value;
                toggleNewRestaurantForm(selectedValue === 'new');
            });
            
            // Initialize form state on page load
            const initialValue = restaurantSelect.value || '{{ old("restaurant_id") }}';
            if (initialValue === 'new' || !hasExistingRestaurants) {
                // If "new" is selected or no existing restaurants, show the form
                toggleNewRestaurantForm(true);
                
                // Make sure "new" is selected if no existing restaurants
                if (!hasExistingRestaurants) {
                    restaurantSelect.value = 'new';
                }
            } else {
                // Hide the form for existing restaurant selection
                toggleNewRestaurantForm(false);
            }
        }
        
        // Initialize if Google Maps is already loaded
        if (typeof google !== 'undefined' && google.maps && google.maps.places) {
            initAutocomplete();
        }
        
        // Also initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof google !== 'undefined' && google.maps && google.maps.places) {
                initAutocomplete();
            }
        });
    </script>
@endsection
