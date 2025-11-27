@extends('layout')
@section('title', 'Edit Amenity')
@section('customPageCSS')
    <link rel='stylesheet' href={{ asset('plugins/bootstrap.min.css') }}>
    <link rel='stylesheet' href={{ asset('plugins/bootstrap.css') }}>
    <link rel='stylesheet' href={{ asset('iconpicker/css/bootstrap.min.css') }}>
    <link rel='stylesheet' href={{ asset('iconpicker/css/all.css') }}>
    <link rel='stylesheet' href={{ asset('iconpicker/css/fontawesome-iconpicker.min.css') }}>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Amenities</a></li>
                                    <li class="breadcrumb-item active"><a href="javascript:void(0);">Edit</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Amenity</h4>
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
                        <form autocomplete="off" method="POST" action="/amenities/update/{{Crypt::encryptString($amenity['id'])}}">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Edit Amenity</h5>
                                    <small>Fill out all fields to update an amenity.</small>
                                </div>
                                <div class="card-body">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6" style="padding-bottom: 300px">
                                            <label for="icon" class="form-label">Icon</label>
                                            <input type="text" name="icon" class="form-control icp icp-auto" id="icon" value="{{ $amenity['icon'] }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="amenity" class="form-label">Facility</label>
                                            <input type="text" name="amenity" class="form-control" id="amenity" value="{{ $amenity['amenity'] }}" required>
                                        </div>
                                    </div>
                                </div><!--end card-body-->
                                <div class="card-footer">
                                    <div class=" mb-0 float-left">
                                        <a href="/amenities" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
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

@section('customPageJS')
    {{-- Required datatable js --}}
{{--    <script src={{ asset('iconpicker/js/jquery-2.2.1.min.js') }}></script>--}}
{{--    <script src={{ asset('iconpicker/js/bootstrap.min.js') }}></script>--}}
{{--    <script src={{ asset('iconpicker/js/fontawesome-iconpicker.js') }}></script>--}}
{{--    <script>--}}
{{--        $(document).ready(function() {--}}
{{--            $('.icp-auto').iconpicker()--}}
{{--        });--}}


{{--        $('.icp-auto').on('click', function() {--}}
{{--            $('popover').show()--}}
{{--        })--}}
{{--    </script>--}}
@endsection
