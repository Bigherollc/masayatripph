@extends('layout')
@section('title', 'Edit Hotel')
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
                                <li class="breadcrumb-item"><a href="/hotel">Hotel Management</a></li>
                                <li class="breadcrumb-item active">Edit Hotel</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Edit Hotel</h4>
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div>

            {{-- RESPONSE MESSAGE STARTS HERE --}}
            @if(session('response')!== NULL )
                @if(session('response')['message']!="Error")
                    <div class="alert alert-success mb-5" role="alert">
                        <i data-feather="info" class="align-self-center menu-icon "></i> {{ session('response')['message'] }}
                    </div>
                @else
                    <div class="alert alert-danger" role="alert">
                        <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                        <ul>
                            @foreach(session('response')['errors'] as $error)
                                <li> {{ $error[0] }}</li>
                            @endforeach
                        </ul>    
                    </div>
                @endif
            @endif
            {{-- ENDS HERE --}}

            <div class="row">
                <div class="col-12">
                    <form autocomplete="off" action="/hotel/update/{{ $hotel['id'] }}" method="POST" enctype="multipart/form-data">
                        <div class="card">
                            <div class="card-header">
                                <h5>Edit Hotel Details</h5>
                                <small>Fill out all fields to update hotel details.</small><br>
                                <small>If you wish to update contract, upload new file. Otherwise, leave it blank.</small>
                            </div>
                            <div class="card-body">
                                <input type="hidden" name="noOfContacts" id="noOfContacts" value="{{ count($hotel['contact_person']) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="hotelName" class="form-label">Hotel Name</label>
                                    <input type="text" name="hotelName" class="form-control" id="hotelName" value="{{ $hotel['hotelName'] }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="hotelContactNumber" class="form-label">Contact Number</label>
                                    <input type="text" name="hotelContactNumber" class="form-control" id="hotelContactNumber" value="{{ $hotel['contactNumber'] }}" required>
                                </div>

                                <div class="mb-3">
                                    <label for="hotelEmail" class="form-label">Email</label>
                                    <input type="email" name="hotelEmail" class="form-control" id="hotelEmail" value="{{ $hotel['email'] }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea name="address" class="form-control" id="address" cols="30" rows="3" required>{{ $hotel['address'] }}</textarea>
                                </div>
            
                                <div class="mb-3">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" name="city" class="form-control" id="city" value="{{ $hotel['city'] }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="country" class="form-label">Country</label>
                                    <select name="country" id="country" class="form-control" required>
                                        @foreach ($countries['countries'] as $country)
                                            <option value="{{ $country['name'] }}" @if($country['name']==$hotel['country']) {{ "selected" }} @endif>{{ $country['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="starRating" class="form-label">Star Rating</label>
                                    <select name="starRating" id="starRating" class="form-control" required>
                                        @for ($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}" @if($hotel['starRating'] == $i) {{ "selected" }} @endif>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
            
                                <div class="mb-3">
                                    <label for="contractExpiration" class="form-label">Contract Expiration</label>
                                    <input type="date" name="contractExpiration" class="form-control" id="contractExpiration" value="{{ $hotel['contractExpiration'] }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="contract" class="form-label">Contract</label>
                                    <input type="file" name="contract" class="form-control" id="contract" value="{{ old('contract') }}">
                                </div>

                                <div class="mb-3">
                                    <input type="hidden" name="oldContract" class="form-control" id="oldContract" value="{{ $hotel['contract'] }}">
                                </div>

                                <div class="card">
                                    <div class="card-header">Hotel Contact Person Details</div>
                                    <div class="card-body" id="cardContactPerson">
                                        
                                        <div class="float-right">
                                            <a href="#" class="btn btn-primary px-4 mt-0 mb-3" id="add"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Entry</a>
                                        </div><br><br><br>
                                        
                                        @for ($x = 0; $x < count($hotel['contact_person']); $x++)
                                            <div class="card card-contact-{{$x}}">
                                                <div class="card-body">
                                                    <div class="mb-3">
                                                        <label for="contactPerson{{ $x }}" class="form-label">Contact Person</label>
                                                        <input type="hidden" name="contactPersonId{{ $x }}" id="contactPersonId{{ $x }}" value="{{ $hotel['contact_person'][$x]['id'] }}">
                                                        <input type="text" name="contactPerson{{ $x }}" class="form-control" id="contactPerson{{ $x }}" value="{{ $hotel['contact_person'][$x]['name'] }}" required>
                                                    </div>
                                
                                                    <div class="mb-3">
                                                        <label for="contactNumber{{ $x }}" class="form-label">Contact No.</label>
                                                        <input type="text" name="contactNumber{{ $x }}" class="form-control" id="contactNumber{{ $x }}" value="{{ $hotel['contact_person'][$x]['contactNumber'] }}" required>
                                                    </div>
                                                    
                                                    <div class="mb-3">
                                                        <label for="email{{ $x }}" class="form-label">Email</label>
                                                        <input type="email" name="email{{ $x }}" class="form-control" id="email{{ $x }}" value="{{ $hotel['contact_person'][$x]['email'] }}" required>
                                                    </div>
                                                    @if($x>0)
                                                    <div class="float-right">
                                                        <a href="#" class="btn btn-danger px-4 mt-0 mb-3" id="add" onclick="deleteContact({{$x}})"><i class="fa fa-trash mr-2"></i>Delete</a>
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                </div>

                                <div class="mb-3 form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="status" @if($hotel['status']==1) checked="" @endif disabled>
                                    <label class="form-check-label" for="isEnabled">Enabled?</label>
                                </div>
                            </div><!--end card-body--> 
                            <div class="card-footer">
                                <div class="col-12">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="/myHotel" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    </div>
                                    <div class="btn-toolbar form-group mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div><!--end card--> 
                    </form>
                </div> <!--end col-->                               
            </div><!--end row--> 
        </div>
    </div>
</div>
@endsection

@section('customPageJS')
    <script>
        var ctr = {{ count($hotel['contact_person']) }};
        $('#add').on('click', function(){
            $('#cardContactPerson').append(`
                <div class="card card-contact-`+ctr+`">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="contactPerson`+ ctr +`" class="form-label">Contact Person</label>
                            <input type="hidden" name="contactPersonId`+ctr+`" name="contactPersonId`+ctr+`" value="">
                            <input type="text" name="contactPerson`+ ctr +`" class="form-control" id="contactPerson`+ ctr +`" value="{{ old('contactPerson`+ ctr +`') }}" required>
                        </div>
    
                        <div class="mb-3">
                            <label for="contactNumber`+ ctr +`" class="form-label">Contact No.</label>
                            <input type="text" name="contactNumber`+ ctr +`" class="form-control" id="contactNumber`+ ctr +`" value="{{ old('contactNumber`+ ctr +`') }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email`+ ctr +`" class="form-label">Email</label>
                            <input type="email" name="email`+ ctr +`" class="form-control" id="email`+ ctr +`" value="{{ old('email`+ ctr +`') }}" required>
                        </div>
                        <div class="float-right">
                            <a href="#" class="btn btn-danger px-4 mt-0 mb-3" id="add" onclick="deleteContact(`+ctr+`)"><i class="fa fa-trash mr-2"></i>Delete</a>
                        </div>
                    </div>
                </div>
            `)
            ctr++;
            $('#noOfContacts').val(ctr)
        });

        function deleteContact(id)
        {
            if($('#contactPersonId'+id).val() >= 1)
            {
                $.ajax({
                    type: 'GET',
                    url: '/hotel/contactPerson/delete',
                    data: {
                        id: $('#contactPersonId'+id).val()
                    },
                    success: function(data) {
                        $('.card-contact-'+id).remove()
                        console.log(data);
                    }
                    });
            }
            else
            {
                $('.card-contact-'+id).remove()
            }
        }
    </script>
@endsection
