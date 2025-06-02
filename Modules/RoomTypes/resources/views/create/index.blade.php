@extends('layout')
@section('title', 'Create Room Type')
@section('customPageCSS')
<!-- DataTables -->
<link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
{{-- <!-- <link href={{asset('plugins/datatables/buttons.dataTables.min.css')}} rel="stylesheet" type="text/css" /> --> --}}
<link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
<link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

{{-- Selectize Email Tags Plugin --}}
<link href={{ asset('plugins/selectize/css/selectize.default.css') }} rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <style>
         th {
            vertical-align: middle !important;
            white-space: nowrap !important;
        }

        .dt-button {
            color: #fff;
            background-color: #506ee4;
            border-color: #506ee4;
            font-weight: 400;
            text-align: center;
            vertical-align: middle;
            display: inline-block;
            padding: 0.375rem 0.75rem;
            font-size: 0.845rem;
            border-radius: 0.25rem;
            border: 1px solid transparent;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        button {
            border: none;
            background-color: transparent;
        }
        /* The container */
        .container {
            display: block;
            position: relative;
            padding-left: 35px;
            margin-bottom: 12px;
            cursor: pointer;
            font-size: 22px;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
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
        div>.required::after
        {
            content: '*';
            color: red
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
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item"><a href="/hotel"></a>{{ $hotel['hotelName'] }}</li>
                                    <li class="breadcrumb-item active">Room Type Details</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create Room Type</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>
                
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="mb-0 float-left">
                            <a href="{{ route('hotel.room', ['hotelId' => Crypt::encryptString($id)]) }}" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back to Room Types</span></a>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-general-tab" data-bs-toggle="pill" data-bs-target="#pills-general" type="button" role="tab" aria-controls="pills-general" aria-selected="true">General</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pills-amenities-tab" data-bs-toggle="pill" data-bs-target="#pills-amenities" type="button" role="tab" aria-controls="pills-amenities" aria-selected="false">Features and Amenities</button>
                            </li>
                          </ul>
                          
                            <form autocomplete="off" action="/hotel/roomType/store/{{$id}}" method="POST" enctype="multipart/form-data">
                            @csrf
                                <div class="tab-content" id="pills-tabContent">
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
                                    <div class="tab-pane fade active" id="pills-general" role="tabpanel" aria-labelledby="pills-general-tab">
                                        @include('roomType.create.general')
                                    </div>
                                    <div class="tab-pane fade" id="pills-amenities" role="tabpanel" aria-labelledby="pills-amenities-tab">
                                        @include('roomType.create.amenities')
                                    </div>
                                </div>
                          </form>
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')

    <script>
        $('#pills-amenities-tab, #generalNext').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-amenities-tab, #pills-amenities').addClass('show active')
            $('#pills-general-tab, #pills-general').removeClass('active')
            $('.current-tab').html('Features and Amenities')
        })

        $('#pills-general-tab, #amenitiesBack').on('click', function(e){
            localStorage.setItem('activeTab', $(e.target).attr('data-bs-target'));
            var activeTab = localStorage.getItem('activeTab');
            $('#pills-general-tab, #pills-general').addClass('show active')
            $('#pills-amenities-tab, #pills-amenities').removeClass('active')
            $('.current-tab').html('General Information')
        })
    </script>

    <script>
        $(document).ready(function(){
            var activeTab = localStorage.getItem('activeTab');
            if(activeTab == '#pills-amenities' || activeTab == '#pills-general'){
                $('#pills-amenities-tab, #pills-amenities, #pills-general-tab, #pills-general').removeClass('active')
                var temp = activeTab.split('#pills-')
                $('#pills-tab button[data-bs-target="' + activeTab + '"]').tab('show');
                $("#pills-"+temp[1]+"-tab, #pills-"+temp[1]+"").addClass('show active')
                var text = '';
                if(temp[1]=='amenities'){ text = 'Fetures and Amenities'; }
                else if(temp[1]=='general'){ text ='General Information'; }
                
                $('.current-tab').html(text)
            }
            else
            {
                $('#pills-tab button[data-bs-target="#pills-general"]').tab('show');
                $("#pills-general-tab, #pills-general").addClass('show active')
            }
        });
    </script>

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
    }
</script>

<script>
    $('.roomAmenity').on('click', function()
    {
        var id = $(this).val()
        var ctr = 0;
        var check = document.getElementById('roomAmenity'+id).checked
        if(!check)
        {
            document.getElementById('isHighlight'+id).checked = false
        }
        $('#isHighlight'+id).attr('disabled', !check)
    })
    
</script>

@endsection
