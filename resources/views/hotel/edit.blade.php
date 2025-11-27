@extends('layout')
@section('title', 'Edit Hotel')

@section('customPageCSS')
    <style>
        
        #newImages
        {
            display:none;
        }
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
                    <div class="card">
                        <div class="card-body">

                            <h4 class="header-title mt-0">Edit Hotel</h4>
                            <form autocomplete="off" action="/hotel/update/{{ $hotel['id'] }}" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="noOfContacts" id="noOfContacts" value="{{ count($hotel['contact_person']) }}">
                                @csrf
                                <div class="mb-3 mt-5"><h5 style="color: #7e96f5">General Information</h5></div>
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
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" id="description" cols="30" rows="10" class="form-control">{{ $hotel['description'] }}</textarea>
                                </div>

                                <div class="mb-3" id="imagesSaved">
                                    <table class="table table-bordered" width="50%">
                                        <tr>
                                            <th width="10%" class="text-center">Primary</th>
                                            <th width="50%" class="text-center">Image</td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Tick radio button if you want to set an image as primary image.</td>
                                        </tr>
                                        @for ($i = 0; $i < count($hotel['hotel_image']); $i++)
                                        <tr class="form-input col-md-4">
                                            <td class="text-center"><input type="radio" name="primaryImage" id="primaryImage" value="{{ $i }}" @if($hotel['hotel_image'][$i]['isPrimary'] == 1) {{ "checked" }} @endif></td>
                                            <td class="preview">
                                                <img src="{{ Storage::url($hotel['hotel_image'][$i]['imagePath']) }}" style="width: 25%; height: 25%">
                                                <input type="hidden" name="imagePath[]" value="{{ $hotel['hotel_image'][$i]['imagePath'] }}">
                                            </td>
                                        </tr>
                                        @endfor
                                    </table>
                                </div>

                                <div class="mb-3" id="newImages">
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
                                    <textarea name="address" class="form-control" id="address" cols="30" rows="3" required>{{ $hotel['address'] }}</textarea>
                                </div>
            
                                <div class="mb-3">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" name="city" class="form-control" id="city" value="{{ $hotel['city'] }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="country" class="form-label">Country</label>
                                    {{-- <input type="text" name="country" class="form-control" id="country" value="{{ $hotel['country'] }}" required> --}}
                                    <select name="country" id="country" class="form-control" required>
                                        @foreach ($countries['countries'] as $country)
                                            <option value="{{ $country['name'] }}" @if($country['name']==$hotel['country']) {{ "selected" }} @endif>{{ $country['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="mb-3 mt-5"><h5 style="color: #7e96f5">Other Information</h5></div>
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

                                
                                <div class="mb-3 mt-5"><h5 style="color: #7e96f5">Hotel Contact Person</h5></div>
                                <div class="card">
                                    {{-- <div class="card-header">Hotel Contact Person Details</div> --}}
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
                                    <input class="form-check-input" type="checkbox" name="status" @if($hotel['status']==1) checked="" @endif>
                                    <label class="form-check-label" for="isEnabled">Enabled?</label>
                                </div>
            
                                <div class="row">
                                    <div class="col-md-3">
                                        <a href="/hotel" class="btn btn-primary w-100 mb-2" type="button">Back</a>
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
    
    <script>
        function showPreview(event){
            $('#tablePreviews>tr').remove();
            var noOfImages = event.target.files.length;
            document.getElementById("newImages").style.display = "block"
            document.getElementById("imagesSaved").style.display = "none"
                for(i=0; i<noOfImages ; i++) {
                
                $('#tablePreviews').append(`
                    <tr class="form-input col-md-4">
                        <td class="text-center">
                            <input type="radio" value="`+i+`" name="newPrimaryImage">
                        </td>
                        <td>
                            <div class="preview">
                                <img id="imagePreview`+i+`" style="width:25%; height: 25%">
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
