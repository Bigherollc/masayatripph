@extends('layout')
@section('title', 'Create Hotel')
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
                                <li class="breadcrumb-item active">Create Hotel</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Create Hotel</h4>
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">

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

                            <h4 class="header-title mt-0">Create Hotel</h4>
                            <form autocomplete="off" action="/hotel/store" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="noOfContacts" id="noOfContacts" value="1">
                                @csrf
                                <div class="mb-3">
                                    <label for="hotelName" class="form-label">Hotel Name</label>
                                    <input type="text" name="hotelName" class="form-control" id="hotelName" value="{{ old('hotelName') }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="hotelContactNumber" class="form-label">Hotel Contact Number</label>
                                    <input type="text" name="hotelContactNumber" class="form-control" id="hotelContactNumber" value="{{ old('contactNumber') }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="hotelEmail" class="form-label">Hotel Email</label>
                                    <input type="email" name="hotelEmail" class="form-control" id="hotelEmail" value="{{ old('email') }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea name="address" class="form-control" id="address" cols="30" rows="3" required>{{ old('address') }}</textarea>
                                </div>
            
                                <div class="mb-3">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" name="city" class="form-control" id="city" value="{{ old('city') }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="country" class="form-label">Country</label>
                                    {{-- <input type="text" name="country" class="form-control" id="country" value="{{ old('country') }}" required> --}}
                                    <select name="country" id="country" class="form-control" required>
                                        @foreach ($countries['countries'] as $country)
                                            <option value="{{ $country['name'] }}" @if($country['name']== old('country')) {{ "selected" }} @endif>{{ $country['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
            
                                <div class="mb-3">
                                    <label for="starRating" class="form-label">Star Rating</label>
                                    <select name="starRating" id="starRating" class="form-control" required>
                                        @for ($i = 1; $i <= 5; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
            
                                <div class="mb-3">
                                    <label for="contractExpiration" class="form-label">Contract Expiration</label>
                                    <input type="date" name="contractExpiration" class="form-control" id="contractExpiration" value="{{ old('contractExpiration') }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="contract" class="form-label">Contract</label>
                                    <input type="file" name="contract" class="form-control" id="contract" value="{{ old('contract') }}" required>
                                </div>
            
                                {{-- CONTACT PERSON --}}
                                <div class="card">
                                    <div class="card-header">Hotel Contact Person Details</div>
                                    <div class="card-body" id="cardContactPerson">
                                        
                                        <div class="float-right">
                                            <a href="#" class="btn btn-primary px-4 mt-0 mb-3" id="add"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Entry</a>
                                        </div><br><br><br>
                                        
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <label for="contactPerson0" class="form-label">Contact Person</label>
                                                    <input type="text" name="contactPerson0" class="form-control" id="contactPerson0" value="{{ old('contactPerson0') }}" required>
                                                </div>
                            
                                                <div class="mb-3">
                                                    <label for="contactNumber0" class="form-label">Contact No.</label>
                                                    <input type="text" name="contactNumber0" class="form-control" id="contactNumber0" value="{{ old('contactNumber0') }}" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="email0" class="form-label">Email</label>
                                                    <input type="email" name="email0" class="form-control" id="email0" value="{{ old('email0') }}" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                
                                <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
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
        var ctr = 1;
        $('#add').on('click', function(){
            $('#cardContactPerson').append(`
                <div class="card card-contact-`+ctr+`">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="contactPerson`+ ctr +`" class="form-label">Contact Person</label>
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
            $('.card-contact-'+id).remove()
        }
    </script>
@endsection