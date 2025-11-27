@extends('layout')
@section('title', 'Update Hotel User Review')
@section('customPageCSS')

    <link rel='stylesheet' href={{ asset('plugins/bootstrap.min.css') }} type="text/css">
    <link rel='stylesheet' href={{ asset('plugins/bootstrap.css') }} type="text/css">
    <link rel='stylesheet' href={{ asset('iconpicker/css/bootstrap.min.css') }} type="text/css">
    <link rel='stylesheet' href={{ asset('iconpicker/css/all.css') }} type="text/css">
    <link rel='stylesheet' href={{ asset('iconpicker/css/fontawesome-iconpicker.min.css') }} type="text/css">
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
                                    <li class="breadcrumb-item active"><a href="javascript:void(0);">Update</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Update Hotel User Reviews</h4>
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
                        <form autocomplete="off" method="POST" action="/hotelUserReview/update/{{ Crypt::encryptString($hotelUserReviews['id']) }}">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Update Hotel User Review</h5>
                                    <small>Fill out all fields to update an hotel user review.</small>
                                </div>
                                <div class="card-body">
                                    @csrf
                                    <div class="row">
                                        <div class="p-1 col-md-6">
                                            <label for="icon" class="form-label">Hotel</label>
                                            <select name="hotelId" class="form-control" id="hotelId" required>
                                                @foreach ($hotels as $hotel)
                                                    @if ($hotel['id'] == $hotelUserReviews['hotelId'])
                                                        <option value="{{ $hotel['id'] }}" selected>{{ $hotel['hotelName'] }}</option>
                                                    @else
                                                        <option value="{{ $hotel['id'] }}">{{ $hotel['hotelName'] }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="p-1 col-md-6">
                                            <label for="userName" class="form-label">User</label>
                                            <select name="userId" id="userId" class="form-control">
                                                @foreach ($users as $user)
                                                    @if ($user['id'] == $hotelUserReviews['userId'])
                                                        <option value="{{ $user['id'] }}" selected>{{ $user['firstName'] . ' ' . $user['lastName'] }}</option>
                                                    @else
                                                        <option value="{{ $user['id'] }}">{{ $user['firstName'] . ' ' . $user['lastName'] }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="p-1 col-md-12">
                                            <label for="reviews">Review</label>
                                            <textarea name="reviews" id="reviews" class="form-control" rows="3">{{ $hotelUserReviews['review'] }}</textarea>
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
                                                    @for ($count = 1; $count <= 5; $count++)
                                                        @if (strval($count) == $hotelUserReviews['cleanliness'])
                                                            <div class="form-check form-check-inline col-md-1">
                                                                <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness" value="{{ $count }}" checked>
                                                            </div>
                                                        @else
                                                            <div class="form-check form-check-inline col-md-1">
                                                                <input class="form-check-input" type="radio" name="cleanliness" id="cleanliness" value="{{ $count }}">
                                                            </div>
                                                        @endif
                                                    @endfor

                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check form-check-inline col-md-2">
                                                        <label class="col-form-label">Facilities</label>
                                                    </div>
                                                    @for ($count = 1; $count <= 5; $count++)
                                                        @if (strval($count) == $hotelUserReviews['facilities'])
                                                            <div class="form-check form-check-inline col-md-1">
                                                                <input class="form-check-input" type="radio" name="facilities" id="facilities" value="{{ $count }}" checked>
                                                            </div>
                                                        @else
                                                            <div class="form-check form-check-inline col-md-1">
                                                                <input class="form-check-input" type="radio" name="facilities" id="facilities" value="{{ $count }}">
                                                            </div>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check form-check-inline col-md-2">
                                                        <label class="col-form-label">Value For Money</label>
                                                    </div>
                                                    @for ($count = 1; $count <= 5; $count++)
                                                        @if (strval($count) == $hotelUserReviews['valueForMoney'])
                                                            <div class="form-check form-check-inline col-md-1">
                                                                <input class="form-check-input" type="radio" name="valueForMoney" id="valueForMoney" value="{{ $count }}" checked>
                                                            </div>
                                                        @else
                                                            <div class="form-check form-check-inline col-md-1">
                                                                <input class="form-check-input" type="radio" name="valueForMoney" id="valueForMoney" value="{{ $count }}">
                                                            </div>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check form-check-inline col-md-2">
                                                        <label class="col-form-label">Service</label>
                                                    </div>
                                                    @for ($count = 1; $count <= 5; $count++)
                                                        @if (strval($count) == $hotelUserReviews['service'])
                                                            <div class="form-check form-check-inline col-md-1">
                                                                <input class="form-check-input" type="radio" name="service" id="service" value="{{ $count }}" checked>
                                                            </div>
                                                        @else
                                                            <div class="form-check form-check-inline col-md-1">
                                                                <input class="form-check-input" type="radio" name="service" id="service" value="{{ $count }}">
                                                            </div>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-check form-check-inline col-md-2">
                                                        <label class="col-form-label">Location</label>
                                                    </div>
                                                    @for ($count = 1; $count <= 5; $count++)
                                                        @if (strval($count) == $hotelUserReviews['location'])
                                                            <div class="form-check form-check-inline col-md-1">
                                                                <input class="form-check-input" type="radio" name="location" id="location" value="{{ $count }}" checked>
                                                            </div>
                                                        @else
                                                            <div class="form-check form-check-inline col-md-1">
                                                                <input class="form-check-input" type="radio" name="location" id="location" value="{{ $count }}">
                                                            </div>
                                                        @endif
                                                    @endfor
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
    <script>
        $(document).ready(function() {
            $('.icp-auto').iconpicker()
        });


        $('.icp-auto').on('click', function() {
            $('popover').show()
        })
    </script>
@endsection --}}
