@extends('layout')
@section('title', 'Edit Facility')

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Facilities</a></li>
                                    <li class="breadcrumb-item active"><a href="javascript:void(0);">Edit</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Facility</h4>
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
                        <form autocomplete="off" method="POST" action="/facilities/update/{{Crypt::encryptString($facility['id'])}}">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Edit Facility</h5>
                                    <small>Fill out all fields to update a facility.</small>
                                </div>
                                <div class="card-body">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <label for="categoryId" class="form-label">Category</label>
                                            <select name="categoryId" id="categoryId" class="form-control" required>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category['id'] }}" @if ($facility['categoryId'] == $category['id']) {{ "selected" }} @endif>{{ $category['category'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label for="facility" class="form-label">Facility</label>
                                            <input type="text" name="facility" class="form-control" id="facility" value="{{ $facility['facility'] }}" required>
                                        </div>
                                    </div>
                                </div><!--end card-body-->
                                <div class="card-footer">
                                    <div class=" mb-0 float-left">
                                        <a href="/facilities" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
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
