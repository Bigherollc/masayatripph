@extends('layout')
@section('title', 'Edit Property Type')
@section('content')
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Settings</a></li>
                                    <li class="breadcrumb-item"><a href="/propertyType">Property Type</a></li>
                                    <li class="breadcrumb-item active">Edit</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Property Type</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                {{-- RESPONSE MESSAGE STARTS HERE --}}
                @if (session('response') !== null)
                    @if (session('response')['message'] != 'Error')
                        <div class="alert alert-success mb-5" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            {{ session('response')['message'] }}
                        </div>
                    @else
                        <div class="alert alert-danger" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li> {{ $error[0] }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif
                {{-- ENDS HERE --}}

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Edit Property Type</h5>
                                <small>Fill out all fields to update property type.</small>
                            </div>
                            <div class="card-body">
                                <form autocomplete="off" action="/propertyType/update/{{ $propertyType['id'] }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="propertyType" class="form-label">Property Type</label>
                                        <input type="text" name="propertyType" class="form-control" id="propertyType" value="{{ $propertyType['propertyType'] }}" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-3">
                                            <a href="/propertyType" class="btn btn-primary w-100 mb-2" type="button">Back</a>
                                        </div>
                                        <div class="col-md-3 offset-md-6">
                                            <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection
