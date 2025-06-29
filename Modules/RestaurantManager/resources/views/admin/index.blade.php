@extends('layout')

@section('title', config('app.name') . ' - Admin')
@section('content')
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <h1>Restaurant Managers</h1>
                <a href="{{ route('admin.restaurant-manager.create') }}" class="btn btn-primary mb-3">Assign New Manager</a>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Restaurant</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th>Primary</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($managers as $manager)
                            <tr>
                                <td>{{ $manager->user->name }}</td>
                                <td>{{ $manager->restaurant->name }}</td>
                                <td>{{ ucfirst($manager->role) }}</td>
                                <td>{{ $manager->joined_date->format('F j, Y ') }}</td>
                                <td>{{ $manager->is_primary ? 'Yes' : 'No' }}</td>
                                <td>
                                    <a href="{{ route('admin.restaurant-manager.edit', $manager) }}"
                                        class="btn btn-sm btn-info">Edit</a>
                                    <form action="{{ route('admin.restaurant-manager.destroy', $manager) }}" method="POST"
                                        style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
