@extends('layout')
@section('title', 'Create Hotel User Review')
@section('customPageCSS')

    <link rel='stylesheet' href={{ asset('plugins/bootstrap.min.css') }} type="text/css">
    <link rel='stylesheet' href={{ asset('plugins/bootstrap.css') }} type="text/css">
    <link rel='stylesheet' href={{ asset('iconpicker/css/bootstrap.min.css') }} type="text/css">
    <link rel='stylesheet' href={{ asset('iconpicker/css/all.css') }} type="text/css">
    <link rel='stylesheet' href={{ asset('iconpicker/css/fontawesome-iconpicker.min.css') }} type="text/css">
    <link href={{ asset('plugins/selectize/css/selectize.default.css') }} rel="stylesheet" type="text/css" />
    <style>
        .fade:not(.show) {
            opacity: 100;
        }

        .card-body {
            height: 500px
        }

        /* .iconpicker{
            height: 100px;
        } */
    </style>
@endsection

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel User Reviews</a></li>
                                    <li class="breadcrumb-item active"><a href="javascript:void(0);">Add</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create Hotel User Reviews</h4>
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
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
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
                        <form autocomplete="off" method="POST" action="/hotelUserReview/store">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Create Hotel User Review</h5>
                                    <small>Fill out all fields to create an Hotel User Review.</small>
                                </div>
                                <div class="card-body">
                                    @csrf
                                    <div class="row">
                                        <div class="p-1 col-md-6">
                                            <label for="icon" class="form-label">Hotel</label>
                                            <select name="hotelId" class="form-control" id="hotelId" required>
                                                @foreach ($hotels as $hotel)
                                                    <option value="{{ $hotel['id'] }}">{{ $hotel['hotelName'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="p-1 col-md-6">
                                            <label for="userName" class="form-label">User</label>
                                            <select name="userId" id="userId" class="form-control">
                                                @foreach ($users as $user)
                                                    <option value="{{ $user['id'] }}">{{ $user['firstName'] . ' ' . $user['lastName'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="p-1 col-md-12">
                                            <label for="reviews">Review</label>
                                            <textarea name="reviews" id="reviews" class="form-control" rows="3"></textarea>
                                        </div>
                                        <div class="p-1 col-md-12">
                                            <label class="form-label">Ratings</label>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-check form-check-inline col-md-2">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1 px-1">
                                                        <label class="form-check-label" for="inlineRadio1">1</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1 px-1">
                                                        <label class="form-check-label" for="inlineRadio1">2</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1 px-1">
                                                        <label class="form-check-label" for="inlineRadio1">3</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1 px-1">
                                                        <label class="form-check-label" for="inlineRadio1">4</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1 px-1">
                                                        <label class="form-check-label" for="inlineRadio1">5</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check form-check-inline col-md-2">
                                                        <label class="col-form-label">Cleanliness</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness" value="1">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness" value="2">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness" value="3">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness" value="4">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness" value="5">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check form-check-inline col-md-2">
                                                        <label class="col-form-label">Facilities</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="facilities" id="facilities" value="1">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="facilities" id="facilities" value="2">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="facilities" id="facilities" value="3">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="facilities" id="facilities" value="4">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="facilities" id="facilities" value="5">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check form-check-inline col-md-2">
                                                        <label class="col-form-label">Value For Money</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="valueForMoney" id="valueForMoney" value="1">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="valueForMoney" id="valueForMoney" value="2">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="valueForMoney" id="valueForMoney" value="3">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="valueForMoney" id="valueForMoney" value="4">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="valueForMoney" id="valueForMoney" value="5">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check form-check-inline col-md-2">
                                                        <label class="col-form-label">Service</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="service" id="service" value="1">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="service" id="service" value="2">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="service" id="service" value="3">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="service" id="service" value="4">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="service" id="service" value="5">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check form-check-inline col-md-2">
                                                        <label class="col-form-label">Location</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="location" id="location" value="1">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="location" id="location" value="2">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="location" id="location" value="3">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="location" id="location" value="4">
                                                    </div>
                                                    <div class="form-check form-check-inline col-md-1">
                                                        <input class="form-check-input" type="radio" name="location" id="location" value="5">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><!--end card-body-->
                                <div class="card-footer">
                                    <div class=" mb-0 float-left">
                                        <a href="/hotelUserReview" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    </div>
                                    <div class="mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div><!--end card-->
                        </form>
                    </div>
                </div> <!--end col-->
            </div><!--end row-->
        </div>
    </div>
    </div>
@endsection

{{-- @section('customPageJS')
    <script src={{ asset('iconpicker/js/jquery-2.2.1.min.js') }}></script>
    <script src={{ asset('iconpicker/js/bootstrap.min.js') }}></script>
    <script src={{ asset('iconpicker/js/fontawesome-iconpicker.js') }}></script>
    <script src={{asset('plugins/selectize/js/standalone/selectize.min.js')}}></script> 

    <script>
        $(document).ready(function() {
            $('.icp-auto').iconpicker()
        });


        $('.icp-auto').on('click', function() {
            $('popover').show()
        })
    </script>
@endsection --}}
