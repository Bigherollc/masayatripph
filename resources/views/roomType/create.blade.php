@extends('layout')

@section('title', 'Create Room Type')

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
            width:60%;
            /* height: 20%; */
            display:none;
            margin-bottom:10px;
        }
        </style>
@endsection


@section('content')
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item"><a href="/hotel"></a>{{ $hotel['hotelName'] }}</li>
                                    <li class="breadcrumb-item active">Room Type Details</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create Room Type</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                @if(session('response')!== NULL )
                    @if(session('response')['message']!="Error")
                    <div class="alert alert-success mb-5" role="alert">
                        <i data-feather="info" class="align-self-center menu-icon "></i> {{ session('response')['message']}}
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

                <div class="row">
                    <div class="col-sm-12 col-md-10 offset-md-1 offset-lg-1 ">
                        <form autocomplete="off" action="/hotel/roomType/store/{{$id}}" method="POST" enctype="multipart/form-data">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Create Room Type</h5>
                                    <small>Please fill in the fields below and press submit to create room type</small>
                                    <small>Items with (<span style="color:red">*</span>) are required.</small>
                                </div>
                                <div class="card-body">
                                @csrf
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                            <input type="hidden" name="hotelId" value="{{$id}}">
                                                <label for="name">Room Type <span style="color:red">*</span></label>
                                                <input type="text" name="type" id="type" class="form-control" size="50" value="{{old('type')}}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="hotelId">Bed Type <span style="color:red">*</span></label>
                                                <input type="text" name="bedConfiguration" id="bedConfiguration" class="form-control" value="{{ old('bedConfiguration') }}" required>
                                                {{-- <select name="bedConfiguration" id="bedConfiguration" class="form-control" value="{{old('bedConfiguration')}}" required>
                                                    <option value="Single">Single</option>
                                                    <option value="Double">Double</option>
                                                    <option value="Single & Double">Single & Double</option>
                                                    <option value="Queen">Queen Size</option>
                                                    <option value="King"> King Size</option>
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
                                                        <td class="text-center"><input type="number" name="adultMax" value="{{old('adultMax')}}" style="width: 100%" class="form-control"></td>
                                                        <td class="text-center"><input type="number" name="adultMin" value="{{old('adultMin')}}" style="width: 100%" class="form-control"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Child</td>
                                                        <td class="text-center"><input type="number" name="childMax" value="{{old('childMax')}}"  style="width: 100%" class="form-control"></td>
                                                        <td class="text-center"><input type="number" name="childMin" value="{{old('childMin')}}"  style="width: 100%" class="form-control"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Maximum Occupant</td>
                                                        <td class="text-center"><input type="number" name="maximumOccupants" value="{{old('maximumOccupants')}}"  style="width: 100%" class="form-control"></td>
                                                        <td class="text-center"><input type="number" name="minimumOccupants" value="{{old('minimumOccupants')}}"  style="width: 100%" class="form-control"></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div></br>
                                        <div class="col-12">
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="description">Description <span style="color:red">*</span></label>
                                                <textarea name="description" placeholder="Enter description here..." cols="30" rows="7" value="{{old('description')}}" class="form-control"></textarea>

                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <x-form.file-picker   label="Featured Image" required name="featured_image"/>
                                        </div>
                                        <div class="col-md-12">
                                            <x-form.file-picker  label="Additional Images" required name="additional_images" multiple/>
                                        </div>
                                        </br>
                                    </div><!--end form row-->
                                </div><!--end card-body-->
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="{{ route('hotel.roomType', ['hotelId' => Crypt::encryptString($id)]) }}" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    </div>
                                    <div class="btn-toolbar form-group mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1" id="btnSubmit"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div><!--end card-->
                        </form><!--end form-->
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    {{-- Upload Plugin Scripts --}}
    <script src={{asset('plugins/dropify/js/dropify.min.js')}}></script>
            <script>
            function showPreview(event){
                // var error = document.getElementById("imageError");
                // error.style.display = "none";
                var noOfImages = event.target.files.length;

                // if( event.target.files.length> 3){
                //     var error = document.getElementById("imageError");
                //     error.style.display = "block";
                // } else {
                    for(i=0; i<noOfImages ; i++) {
                    // var idCtr = i+3;
                    // $('#divPreviews').append(
                    //     `<div class="form-input col-md-4">
                    //             <div class="preview">
                    //                 <img id="imagePreview`+i+`">
                    //             </div>
                    //         </div> `
                    // );
                    $('#tablePreviews').append(`
                    <tr>
                        <td class="text-center">
                            <input type="radio" value="`+i+`" name="primaryImage" class="primary-image">
                        </td>
                        <td>
                            <div class="form-input col-md-4">
                                <div class="preview">
                                    <img id="imagePreview`+i+`">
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
                // }
            }

            $('#btnSubmit').on('click', function(e){
                var primary = document.getElementById('featured_image')
                var additional = document.getElementById('additional_images')


                if(!primary.value){
                    e.preventDefault()
                    alert('Please upload featured image')
                }
                if(!additional.value){
                    e.preventDefault()
                    alert('Please upload additional image')
                }
            })
        </script>
@endsection

