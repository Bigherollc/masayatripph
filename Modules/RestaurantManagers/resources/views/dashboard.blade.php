@extends('restaurantmanagers::layouts.master')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    {{ __('Restaurant Manager Dashboard') }}
                    <span class="float-right">
                        <a href="{{ route('restaurant-manager.logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>
                        <form id="logout-form" action="{{ route('restaurant-manager.logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </span>
                </div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h4>Welcome, {{ auth()->user()->name }}</h4>
                    <p>Role: {{ ucfirst($manager->role) }}</p>
                    <p>Restaurant: {{ $manager->restaurant->name }}</p>
                    <p>Joined Date: {{ $manager->joined_date->format('M d, Y') }}</p>

                    <hr>

                    <h5>Your Permissions:</h5>
                    <ul>
                        @if($manager->permissions)
                            @foreach($manager->permissions as $permission => $value)
                                <li>{{ ucfirst(str_replace('_', ' ', $permission)) }}: {{ $value ? 'Yes' : 'No' }}</li>
                            @endforeach
                        @else
                            <li>No specific permissions set</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
