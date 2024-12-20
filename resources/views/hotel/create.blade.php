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
                    <form autocomplete="off" action="/hotel/store" method="POST" enctype="multipart/form-data">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title mt-0">Create Hotel</h4>
                                <input type="hidden" name="noOfContacts" id="noOfContacts" value="1">
                                @csrf
                                
                                <div class="mb-3 mt-5"><h5 style="color: #7e96f5">General Information</h5></div>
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
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" cols="30" rows="10" class="form-control"></textarea>
                                </div>

                                <div class="mb-3">
                                    <table class="table table-bordered" id="tablePreviews" width="50%">
                                        <tr>
                                            <th width="10%">Primary</th>
                                            <th width="50%">Image</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2" id="note">Preview Images will load here</td>
                                        </tr>
                                    </table>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="image" class="form-label">Upload Image</label>
                                    <input type="file" name="image[]" id="image" class="form-control" multiple accept="image/*" onchange="showPreview(event)">
                                </div>
                                
                                <div class="mb-3 mt-5"><h5 style="color: #7e96f5">Demographic Information</h5></div>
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
            
                                <div class="mb-3 mt-5"><h5 style="color: #7e96f5">Other Information</h5></div>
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

                                <div class="mb-3 mt-5"><h5 style="color: #7e96f5">Hotel Contact Person</h5></div>
            
                                {{-- CONTACT PERSON --}}
                                <div class="card">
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
                            </div><!--end card-body--> 
                            <div class="card-footer">
                                <div class="btn-toolbar form-group mb-0 float-left">
                                    <a href="/hotel" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                </div>
                                <div class="btn-toolbar form-group mb-0 float-right">
                                    <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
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

<script src={{asset('plugins/dropify/js/dropify.min.js')}}></script>
<script>
function showPreview(event){
   
    $('#tablePreviews>tr').remove();
    var noOfImages = event.target.files.length;
        for(i=0; i<noOfImages ; i++) {
        $('#tablePreviews').append(`
        <tr>
            <td class="text-center">
                <input type="radio" value="`+i+`" name="primaryImage">
            </td>
            <td>
                <div class="form-input col-md-4">
                    <div class="preview">
                        <img id="imagePreview`+i+`" style="width:50%; height: 50%">
                    </div>    
                </div>
            </td>
        </tr>
        `)
        $('#note').html("Tick radio button if you want to set an image as primary image.")
        var preview = document.getElementById("imagePreview"+i);
        preview.style.display = "none";
        }
        for(i=0; i<event.target.files.length ; i++) {
            var idCtr = i;
            var src = URL.createObjectURL(event.target.files[i]);
            var preview = document.getElementById("imagePreview"+idCtr);
            preview.src = src;
            preview.style.display = "block";
        }
    }
</script>
@endsection