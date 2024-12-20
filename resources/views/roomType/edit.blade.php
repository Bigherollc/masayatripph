@extends('layout')
@section('title', 'Edit Room Type')
@section('content')
@section('customPageCSS')
    {{-- Upload File Plugin CSS --}}
    <link href={{asset('plugins/dropify/css/dropify.min.css')}} rel="stylesheet">
    {{-- Video Player CSS --}}
    <link rel="stylesheet" type="text/css" href={{asset('assets/css/plyr.css')}}>

    {{-- Video Player JS --}}
    <script src={{asset('assets/js/plyr.js')}}></script>
    <style>
          table {
            width: 60%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        input[type="number"] {
            width: 40%;
            box-sizing: border-box;
        }
        .description-box {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            padding: 10px;
            border: 1px solid #dddddd;
            border-radius: 5px;
            box-sizing: border-box;
          
        }
        .description-box textarea {
            width: 100%;
            height: 150px;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            box-sizing: border-box;
            resize: vertical;
        }
        .center {
            height:20%;
            display:flex;
            align-items:center;
            justify-content:center;

        }
        .form-input {
            width:350px;
            padding:10px;
            /* background:#fff;
            box-shadow: -3px -3px 7px rgba(94, 104, 121, 0.377),
                        3px 3px 7px rgba(94, 104, 121, 0.377); */
            }
        .form-input img {
            width:20%;
            /* height: 20%; */
            display:block;
            margin-bottom:10px;
        }
        
        /* #newImages
        {
            display:none;
        } */
        </style>
@endsection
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('hotel.room', ['hotelId' => Crypt::encryptString($hotel['id'])]) }}"></a>{{ $hotel['hotelName'] }}</li>
                                    <li class="breadcrumb-item active">Edit Room Type</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Room Type</h4>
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
                    <div class="col-sm-12 col-md-10 offset-md-1 offset-lg-1">
                        <form autocomplete="off" action="/hotel/roomType/update/{{ $roomType['id'] }}" method="POST" enctype="multipart/form-data">
                        <div class="card">
                            <div class="card-header">
                                <h5>Edit Room Type</h5>
                                <small>Please fill in the fields below and press submit to update room type</small>
                                <small>Items with (<span style="color:red">*</span>) are required.</small>
                            </div>
                            <div class="card-body">
                                @csrf
                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label for="type" class="form-label">Room Type <span style="color:red">*</span></label>
                                            <input type="text" name="type" class="form-control" id="type" value="{{ $roomType['type'] }}" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group mb-6">
                                            <label for="hotelId">Bed Type <span style="color:red">*</span></label>
                                                <input type="text" name="bedConfiguration" id="bedConfiguration" class="form-control" value="{{ $roomType['bedConfiguration'] }}" required>
                                                {{-- <select name="bedConfiguration" id="bedConfiguration" class="form-control" required>
                                                <option value="Single" @if($roomType['bedConfiguration']=='Single'){{ "selected" }}@endif>Single</option>
                                                <option value="Double" @if($roomType['bedConfiguration']=='Double'){{ "selected" }}@endif>Double</option>
                                                <option value="Single & Double" @if($roomType['bedConfiguration']=='Single & Double'){{ "selected" }}@endif>Single & Double</option>
                                                <option value="Queen" @if($roomType['bedConfiguration']=='Queen'){{ "selected" }}@endif>Queen Size</option>
                                                <option value="King" @if($roomType['bedConfiguration']=='King'){{ "selected" }}@endif> King Size</option>
                                            </select> --}}
                                        </div><!--end form-group-->
                                    </div>
                                    <div class="col-12">
                                        <label for="name">Occupancy</label>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Occupant</th>
                                                    <th class="text-center">Max <span style="color:red">*</span></th>
                                                    <th class="text-center">Min</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr >
                                                    <td>Adult</td>
                                                    <td class="text-center"><input type="number" name="adultMax" value="{{$roomType['adultMax']}}" style="width: 100%" class="form-control"></td>
                                                    <td class="text-center"><input type="number" name="adultMin" value="{{$roomType['adultMin']}}" style="width: 100%" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <td>Child</td>
                                                    <td class="text-center"><input type="number" name="childMax" value="{{$roomType['childMax']}}"  style="width: 100%" class="form-control"></td>
                                                    <td class="text-center"><input type="number" name="childMin" value="{{$roomType['childMin']}}"  style="width: 100%" class="form-control"></td>
                                                </tr>
                                                <tr>
                                                    <td>Maximum Occupant</td>
                                                    <td class="text-center"><input type="number" name="maximumOccupants" value="{{$roomType['maximumOccupants']}}"  style="width: 100%" class="form-control"></td>
                                                    <td class="text-center"><input type="number" name="minimumOccupants" value="{{$roomType['minimumOccupants']}}"  style="width: 100%" class="form-control"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div></br>
                                    <div class="col-12">
                                        <div class="form-group mb-6">
                                            <label for="description">Description <span style="color:red">*</span></label>
                                            <textarea name="description" placeholder="Enter description here..." value="{{old('description')}}" rows="7" class="form-control">{{ $roomType['description'] }}</textarea>
                                        </div>
                                    </div>
                
                                    <div class="col-12">
                                        <label for="formFile" class="form-control-label">Room Image</label>

                                        {{-- <div class="mb-3" id="imagesSaved">
                                            <table class="table table-bordered" width="50%">
                                                <tr>
                                                    <th width="10%" class="text-center">Primary</th>
                                                    <th width="50%" class="text-center">Image</td>
                                                </tr>
                                                <tr>
                                                    <td colspan="2">Tick radio button if you want to set an image as primary image.</td>
                                                </tr>
                                                @for ($i = 0; $i < count($roomType['room_image']); $i++)
                                                <tr class="form-input col-md-4">
                                                    <td class="text-center"><input type="radio" name="primaryImage" id="primaryImage" value="{{ $i }}" @if($roomType['room_image'][$i]['isPrimary'] == 1) {{ "checked" }} @endif></td>
                                                    <td class="preview">
                                                        <img src="{{ Storage::url($roomType['room_image'][$i]['imagePath']) }}">
                                                        <input type="hidden" name="imagePath[]" value="{{ $roomType['room_image'][$i]['imagePath'] }}">
                                                    </td>
                                                </tr>
                                                @endfor
                                            </table>
                                        </div> --}}

                                        <div class="mb-3" id="newImages">
                                            <table class="table table-bordered" id="tablePreviews" width="50%">
                                                <tr>
                                                    <th width="10%">Primary</th>
                                                    <th width="50%">Image</th>
                                                    <th width="10%">Action</th>
                                                </tr> 
                                                @for ($i = 0; $i < count($roomType['room_image']); $i++)
                                                <tr class="form-input col-md-4" id="row{{$i}}">
                                                    <td class="text-center"><input type="radio" name="primaryImage" id="primaryImage" value="{{ $i }}" @if($roomType['room_image'][$i]['isPrimary'] == 1) {{ "checked" }} @endif class="primary-image"></td>
                                                    <td class="preview">
                                                        <img src="{{ Storage::url($roomType['room_image'][$i]['imagePath']) }}">
                                                        <input type="hidden" name="imagePath[]" value="{{ $roomType['room_image'][$i]['imagePath'] }}">
                                                    </td>
                                                    <td class="action">
                                                        <a href="#newImages" class="btn btn-danger" id="deleteImage{{$i}}" onclick="deleteRow({{$i}})"><i class="fa fa-trash"></i> Delete</a>
                                                        {{-- <a href="#newImages" class="btn btn-danger" id="deleteImage{{$i}}" onclick="deleteRow({{$i}}, {{$hotel['hotel_image'][$i]['id']}})"><i class="fa fa-trash"></i> Delete</a> --}}
                                                    </td>
                                                </tr>
                                                <input type="hidden" name="toDelete[]" id="toDelete{{$i}}" value="0">
                                                @endfor
                                            </table>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="image" class="form-label">Upload Image (1280px by 720px) <span style="color:red">*</span></label>
                                            <input type="file" name="image[]" id="image" class="form-control" multiple accept="image/*" onchange="showPreview(event)">
                                        </div>
                                    </div>
                        
                                    <div class="mb-3 form-check form-switch">
                                    </br>
                                    <label for="status">Status</label>
                                    </br>
                                        <input class="form-check-input" type="checkbox" name="status" @if ($roomType['status'] == 1) checked="" @endif>
                                        <label class="form-check-label" for="isEnabled">Enabled?</label>
                                    </div>
                                </div>
                            </div><!--end card-body-->
                            <div class="card-footer">
                                <div class="btn-toolbar form-group mb-0 float-left">
                                    <a href="{{ route('hotel.roomType', ['hotelId' => Crypt::encryptString($hotel['id'])]) }}" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                </div>
                                <div class="btn-toolbar form-group mb-0 float-right">
                                    <button type="submit" class="btn btn-success m-1" id="btnSubmit"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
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
    function showPreview(event){
        $('.newElement').remove();
        var count = parseInt("<?php echo count($roomType['room_image']); ?>")
        var noOfImages = event.target.files.length;
        var total = count + noOfImages
            for(i=count; i<total ; i++) {
            $('#tablePreviews').append(`
                <tr class="form-input col-md-4 newElement" id="row`+i+`">
                    <td class="text-center">
                        <input type="radio" value="`+i+`" name="primaryImage" class="primary-image">
                    </td>
                    <td>
                        <div class="preview">
                            <img id="imagePreview`+i+`">
                        </div>   
                    </td>
                    <td class="action">
                        <a href="#newImages" class="btn btn-danger" id="deleteImage`+i+`" onclick="deleteRow(`+i+`)"><i class="fa fa-trash"></i> Delete</a>
                    </td>
                </tr>
                <input type="hidden" name="toDelete[]" id="toDelete`+i+`" class="newElement" value="0">
            `)
            $('#note').html("Tick radio button if you want to set an image as primary image.")
            var preview = document.getElementById("imagePreview"+i);
            preview.style.display = "none";
            }
            
            for(i=0; i<event.target.files.length ; i++) {
                var idCtr = count+i;
                var src = URL.createObjectURL(event.target.files[i]);
                var preview = document.getElementById("imagePreview"+idCtr);
                preview.src = src;
                preview.style.display = "block";
            }
    }

    function deleteRow(index)
    {
        $('#row'+index).remove()
        $('#toDelete'+index).val(1)
    }

    $('#btnSubmit').on('click', function(e){
        var primary = document.getElementsByClassName('primary-image')
        var hasPrimary = 0;
        for (var x = 0; x < primary.length; x++) {
            if (primary[x].checked) {
                hasPrimary = 1
            }
        }

        if(primary.length == 0){
            e.preventDefault()
            alert('Please upload at least 1 image')
        }
        else if(hasPrimary == 0){
            e.preventDefault()
            alert('Select one primary image')
        }
    })
</script>

@endsection
