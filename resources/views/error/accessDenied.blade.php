@extends('layouts.guest')
@section('title', 'Login')
@section('content')
<div class="container">
    <div class="row vh-100 ">
        <div class="col-12 align-self-center">
            <div class="card shadow-lg">
                <div class="card-body">
                    <div class="px-3">
                        <div class="container-fluid py-6 my-6 d-flex flex-column align-items-center justify-content-center">
                            <img src="{{ asset('images/404.png') }}" style="width: 18rem;" alt="">
                            <div class="fs-1 text-uppercase text-dark" style="font-weight: bold; font-size: 20px">Access Denied</div>
                            <p class="text-center" style="max-width: 560px">Looks like you are logged in to a customer account. Please logout first your member account.</p>
                            <a href="/logout" class="btn btn-primary">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection