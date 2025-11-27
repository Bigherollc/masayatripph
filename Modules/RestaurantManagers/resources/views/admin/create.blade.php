@extends('layout')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @if ($errors->any())
        {{ implode('', $errors->all('<div>:message</div>')) }}
    @endif
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container">
                <h1>Assign Manager to Restaurant</h1>

                <form action="{{ route('admin.user-restaurant.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="firstName">{{ __('Firstname') }}</label>

                        <div class="input-group mb-3">
                            <input id="firstName" type="text"
                                class="form-control @error('firstName') is-invalid @enderror" name="firstName"
                                value="{{ old('firstName') }}" required autocomplete="firstName" autofocus
                                placeholder="Firstname">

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
                                value="{{ old('lastName') }}" required autocomplete="lastName" autofocus
                                placeholder="Lastname">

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
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required autocomplete="email"
                                placeholder="Email">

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
                                class="form-control @error('password') is-invalid @enderror" name="password" required
                                autocomplete="new-password" placeholder="Password">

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
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                                required autocomplete="new-password" placeholder="Confirm Password">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="">Role</label>
                        <select name="role" id="" class="form-control">
                            <option value="manager">Manager</option>
                            <option value="owner">Owner</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="franchise_id">Franchise</label>
                        <select name="" id="franchise_id" class="form-control" required>
                            <option value="">Select Franchise</option>
                            @foreach ($franchises as $franchise)
                                <option value="{{ $franchise->id }}">{{ $franchise->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="restaurant_id">Restaurant</label>
                        <select name="restaurant_id" id="restaurant_id" class="form-control" required></select>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">Assign Manager</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script>
        if (typeof $.fn.select2 !== 'function') {
            alert('Select2 did not load! Check your script order or network tab.');
        }
        $('#restaurant_id').select2({
            width: "100%",
            placeholder: "Search for a restaurant",
            allowClear: true,
            ajax: {
                url: '/admin/restaurant-search',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    return {
                        q: params.term,
                        page: params.page || 1,
                        franchise_id: $('#franchise_id').val()
                    };
                },
                processResults: function(data, params) {
                    return {
                        results: data.results,
                        pagination: {
                            more: data.pagination.more
                        }
                    };
                },
                cache: true
            }
        });

        $('#franchise_id').on('change', function() {
            $('#restaurant_id').val(null).trigger('change');
        });
    </script>
@endsection
