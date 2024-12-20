@extends('layout')
@section('title', 'Edit Travel Agency')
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
                                    <li class="breadcrumb-item"><a href="/travelAgency">Travel Packages</a></li>
                                    <li class="breadcrumb-item active">Edit Travel Agency</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Travel Agency</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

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

                                <h4 class="header-title mt-0">Edit Travel Agency</h4>
                                <form autocomplete="off" action="/travelAgency/update/{{ $travelAgency['id'] }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="travelAgency" class="form-label">Travel Agency</label>
                                        <input type="text" name="travelAgency" id="travelAgency" class="form-control" value="{{ $travelAgency['travelAgency'] }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactPerson" class="form-label">Contact Person</label>
                                        <input type="text" name="contactPerson" class="form-control" id="contactPerson" value="{{ $travelAgency['contactPerson'] }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="contactNumber" class="form-label">Contact Number</label>
                                        <input type="text" name="contactNumber" class="form-control" id="contactNumber" pattern="{11}[0-9]" minlength="11" maxlength="11" value="{{ $travelAgency['contactNumber'] }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" id="email" value="{{ $travelAgency['email'] }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="address" class="form-label">Address</label>
                                        <input type="text" name="address" class="form-control" id="address" value="{{ $travelAgency['address'] }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="city" class="form-label">City</label>
                                        <input type="text" name="city" class="form-control" id="city" value="{{ $travelAgency['city'] }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="country" class="form-label">Country</label>
                                        {{-- <input type="text" name="country" class="form-control" id="country" value="{{ $travelAgency['country'] }}" required> --}}
                                        <select name="country" id="country" class="form-control" required>
                                            @foreach ($countries['countries'] as $country)
                                                <option value="{{ $country['name'] }}" @if($country['name']==$travelAgency['country']) {{ "selected" }} @endif>{{ $country['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3 form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="status"
                                            @if ($travelAgency['status'] == 1) checked="" @endif>
                                        <label class="form-check-label" for="isEnabled">Enabled?</label>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <a href="/travelAgency" class="btn btn-primary w-100 mb-2" type="button">Back</a>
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

@section('customPageJS')
<script>
    $('#contractPrice, #markupPercentage').on('keyup', function(){
        var contractPrice = parseFloat($('#contractPrice').val())
        var markup = parseFloat($('#markupPercentage').val())
        // var sellingPrice = 0;

        if(contractPrice>0 && markup>0)
        {
            
            sellingPrice = contractPrice + (markup/100 * contractPrice)
        }
        else
        {
            sellingPrice = contractPrice
        }

        $('#sellingPrice').val(sellingPrice)
    })
</script>
@endsection
