@extends('layout')

@section('title', config('app.name') . ' - Admin')
@section('content')
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <h1>Restaurant Managers</h1>
                    <div>
                        <a href="{{ route('admin.restaurant-personnel') }}" class="btn btn-success mb-3">
                            <i class="fas fa-users"></i> Unified Personnel Manager
                        </a>
                        <a href="{{ route('admin.restaurant-managers.livewire') }}" class="btn btn-info mb-3">
                            <i class="fas fa-bolt"></i> Livewire Version
                        </a>
                    </div>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.restaurant-managers.create') }}" class="btn btn-primary mb-3">Assign New Manager</a>
                    <a href="{{ route('admin.user-restaurant.create') }}" class="btn btn-secondary mb-3">Create New Manager</a>
                </div>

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
                                <td>{{ $manager->user->firstName }} {{ $manager->user->lastName }}</td>
                                <td>{{ $manager->restaurant->name ?? 'N/A' }}</td>
                                <td>{{ ucfirst($manager->role) }}</td>
                                <td>{{ $manager->joined_date->format('F j, Y ') }}</td>
                                <td>{{ $manager->is_primary ? 'Yes' : 'No' }}</td>
                                <td>
                                    <a href="{{ route('admin.restaurant-managers.edit', $manager) }}"
                                        class="btn btn-sm btn-info">Edit</a>
                                    <form action="{{ route('admin.restaurant-managers.destroy', $manager) }}" method="POST"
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
