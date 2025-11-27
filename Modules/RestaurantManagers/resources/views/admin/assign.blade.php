@extends('layout')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container">
                <h1>Assign Manager to Restaurant</h1>

                <form action="{{ route('admin.restaurant-managers.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="user_id">User</label>
                        <select name="user_id" id="user_id" class="form-control" required>
                            <option value="">Select User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->firstName }} {{ $user->lastName }}</option>
                            @endforeach
                        </select>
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
