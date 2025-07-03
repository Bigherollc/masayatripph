@extends('layout')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container">
                <h1>Edit Manager Assignment</h1>

                <form action="{{ route('admin.restaurant-managers.update', $restaurantManager) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="user_id">User</label>
                        <input type="text" class="form-control" value="{{ $restaurantManager->user->name }}" readonly>
                    </div>

                    <div class="form-group">
                        <label for="">Role</label>
                        <select name="role" id="" class="form-control">
                            <option value="manager" @selected($restaurantManager->role === 'manager')>Manager</option>
                            <option value="owner" @selected($restaurantManager->role === 'owner')>Owner</option>
                            <option value="staff" @selected($restaurantManager->role === 'staff')>Staff</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="franchise_id">Franchise</label>
                        <select name="franchise_id" id="franchise_id" class="form-control" required>
                            @foreach ($franchises as $franchise)
                                <option value="{{ $franchise->id }}"
                                    {{ $selectedFranchise == $franchise->id ? 'selected' : '' }}>
                                    {{ $franchise->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="restaurant_id">Restaurant</label>
                        <select name="restaurant_id" id="restaurant_id" class="form-control" required>
                            <option value="{{ $restaurantManager->restaurant->id }}" selected>
                                {{ $restaurantManager->restaurant->name }}
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Update Assignment</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
                processResults: function(data) {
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
