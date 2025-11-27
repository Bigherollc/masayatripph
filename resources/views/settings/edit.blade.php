@extends('layout')

@section('title', 'Edit Hotel UI Settings')

@section('customPageCSS')
    {{-- Upload File Plugin CSS --}}
    <link href={{asset('plugins/dropify/css/dropify.min.css')}} rel="stylesheet">
    {{-- Video Player CSS --}}
    <link rel="stylesheet" type="text/css" href={{asset('assets/css/plyr.css')}}>

    {{-- Video Player JS --}}
    <script src={{asset('assets/js/plyr.js')}}></script>
    
    <style>
        ul.list_fonts {
            background:#fff;
            height: 100px;
            width:100%;
            padding:5px;
            margin:0px;
            display:none;
        }

        ul.list_fonts li{
            list-style:none;
            font-size:14px;
            cursor:pointer;
        }

        #display_fonts{
            background:#fff;
            margin:0;
            width:100%;
            padding:5px;
            height:calc(1.8em + 0.75rem + 2px);
            cursor:pointer;
            border: 1px solid #e8ebf3;
            list-style: none;
        }
        .center {
            height:20%;
            display:flex;
            align-items:center;
            justify-content:center;

        }
        .form-input {
            width:350px;
            padding:20px;
            /* background:#fff;
            box-shadow: -3px -3px 7px rgba(94, 104, 121, 0.377),
                        3px 3px 7px rgba(94, 104, 121, 0.377); */
            }
        .form-input img {
            width:50%;
            /* height: 20%; */
            display:block;
            margin-bottom:30px;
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
                                    @if (Auth::user()->userRole[0]->roleId == 1)
                                    <li class="breadcrumb-item"><a href="/settings">UI Settings</a></li>
                                    @endif
                                    <li class="breadcrumb-item"><a href="active">Edit Hotel UI Settings</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Hotel UI Settings</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-sm-12 col-md-10 offset-md-1 offset-lg-1 ">
                        <div class="card p-4">
                            <div class="card-body">
                                <p class="mt-0 h6">Edit Hotel UI Settings </p>
                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                  @if(session('response')!== NULL )
                                      @if(session('response')['message']!="Error" && session('response')['message']!="Image Error")
                                          <div class="alert alert-success mb-5" role="alert">
                                              <i data-feather="info" class="align-self-center menu-icon "></i> {{ session('response')['message'] }}
                                          </div>
                                      @elseif(session('response')['message']=="Image Error")
                                      <div class="alert alert-danger" role="alert">
                                          <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                          <ul>
                                              @foreach(session('response')['errors'] as $error)
                                                  <li> {{ $error }}</li>
                                              @endforeach
                                          </ul>    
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
                                      @else
                                      <div class="alert alert-warning mb-5" role="alert">
                                        <i data-feather="info" class="align-self-center menu-icon "></i> Please fill in the fields below and press submit to create hotel UI settings
                                    </div>
                                  @endif
                                  {{-- ENDS HERE --}}

                                <form action="/settings/update" method="POST" enctype="multipart/form-data">
                                @csrf
                                    <div class="row">
                                        <input type="hidden" name="id" value="{{ $settings['id'] }}">
                                        @if (Auth::user()->userRole[0]->roleId == 1)
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="email">Hotel</label>
                                                <select name="hotel" id="hotel" name="hotel" class="form-control">
                                                    <option value="{{ $settings['hotel']['id'] }}" selected>{{ $settings['hotel']['hotelName'] }}</option>
                                                    @foreach ($hotels as $hotel)
                                                        <option value="{{ $hotel['id'] }}">{{ $hotel['hotelName'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div><!--end form-group-->
                                        </div>
                                        @else
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="email">Hotel</label>
                                                <input type="text" class="form-control" name="hotelName" id="hotelName" value="{{ $hotelName }}" disabled>
                                                <input type="hidden" name="hotel" value="{{ Auth::user()->userRole[0]->hotelId }}">
                                            </div><!--end form-group-->
                                        </div>
                                        @endif
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="fontStyle">Font Style</label>
                                                <input type="hidden" name="fontStyle" id="fontStyle" value="{{ $settings['fontStyle'] }}">
                                                <ul id="display_fonts">
                                                    <li style="font-family: '{{ $settings['fontStyle'] }}'">{{ $settings['fontStyle'] }}</li>
                                                </ul>
                                                <ul class="list_fonts" style="overflow-y: scroll; max-height: 100px !important">
                                                    <li style="font-family: 'Arial'">Arial</li>
                                                    <li style="font-family: 'Verdana'">Verdana</li>
                                                    <li style="font-family: 'Fearless'">Fearless</li>
                                                    <li style="font-family: 'Courier New'">Courier New</li>
                                                    <li style="font-family: 'Franklin Gothic Medium'">Franklin Gothic Medium</li>
                                                    <li style="font-family: 'Gill Sans'">Gill Sans</li>
                                                    <li style="font-family: 'Lucida Sans'">Lucida Sans</li>
                                                    <li style="font-family: 'Segoe UI'">Segoe UI</li>
                                                    <li style="font-family: 'Times New Roman'">Times New Roman</li>
                                                    <li style="font-family: 'Trebuchet MS'">Trebuchet MS</li>
                                                    <li style="font-family: 'Roboto'">Roboto</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="navbarColor">Navbar Color</label>
                                                <input type="color" class="form-control" name="navBarColor" id="navBarColor" value="{{ $settings['navBarColor'] }}">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="navbarColor">Tab Color</label>
                                                <input type="color" class="form-control" name="tabColor" id="tabColor" value="{{ $settings['tabColor'] }}">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="background">Background</label>
                                                <select name="background" id="background" name="background" class="form-control" onchange="showBackground(event);">
                                                    <option value="" disabled hidden selected>Select Background</option>
                                                    <option value="Color" @if(!empty($settings['backgroundColor'])) {{ 'selected' }} @endif>Color</option>
                                                    <option value="Image" @if(!empty($settings['backgroundImage'])) {{ 'selected' }} @endif>Image</option>
                                                </select>
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-12" id="backgroundColorDiv">
                                            <div class="form-group mb-6">
                                                <label for="navbarColor">Background Color</label>
                                                <input type="color" class="form-control" name="backgroundColor" id="backgroundColor" value="{{ $settings['backgroundColor'] }}">
                                            </div>
                                        </div>
                                        <div class="col-12" id="backgroundImageDiv">
                                            <div class="form-group mb-6">
                                                <div class="center">
                                                    <div class="form-input">
                                                        <div class="preview">
                                                            <img id="imagePreview1" src="{{ Storage::url('public/'.$settings['backgroundImage']) }}">
                                                            <input type="hidden" name="savedBackgroundImage" value="{{ $settings['backgroundImage'] }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <label for="image1">Background Image</label>
                                                <input type="file" id="image1" accept="image/*" name="backgroundImage" onchange="showPreview(event, this.id);" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <div class="center">
                                                    <div class="form-input">
                                                        <div class="preview">
                                                            <img id="imagePreview2" src="{{ Storage::url('public/'.$settings['logo']) }}">
                                                            <input type="hidden" name="savedLogo" value="{{ $settings['logo'] }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <label for="image2">Logo / Branding</label>
                                                <input type="file" id="image2" accept="image/*" name="logo" onchange="showPreview(event, id);" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                            <div class="center">
                                                    <div class="form-input">
                                                        <div class="preview">
                                                            @if(!empty($settings['banner'][0]))
                                                                <img id="imagePreview3" src="{{ Storage::url('public/'.$settings['banner'][0]['banner']) }}">
                                                                <input type="hidden" name="savedBanner0" value="{{ $settings['banner'][0]['banner'] }}">
                                                            @else
                                                                <img id="imagePreview3">
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="form-input">
                                                        <div class="preview">
                                                            @if(!empty($settings['banner'][1]))
                                                                <img id="imagePreview4" src="{{ Storage::url('public/'.$settings['banner'][1]['banner']) }}">
                                                                <input type="hidden" name="savedBanner1" value="{{ $settings['banner'][1]['banner'] }}">
                                                            @else
                                                                <img id="imagePreview4">
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="form-input">
                                                        <div class="preview">
                                                            @if(!empty($settings['banner'][2]))
                                                                <img id="imagePreview5" src="{{ Storage::url('public/'.$settings['banner'][2]['banner']) }}">
                                                                <input type="hidden" name="savedBanner2" value="{{ $settings['banner'][2]['banner'] }}">
                                                            @else
                                                                <img id="imagePreview5">
                                                            @endif
                                                        </div>
                                                    </div>
                                                    
                                                </div>
                                                <label for="image3">Banner 1200 x 250 ( up to 3 images ) </label>
                                                <label id="bannerError" style="display: none"; class="text-danger">Up to 3 images only</label>
                                                <input type="file" id="image3" class="form-control" name="banner[]" multiple onchange="showPreview(event, id);"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btn-toolbar form-group mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1"><span>Submit</span> <i class="far fa-edit ml-3"></i></button>
                                    </div><!--end form-group-->                                        
                                </form><!--end form-->
                                
                            </div><!--end card-body--> 
                        </div><!--end card--> 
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
        $(function(){
            // $('ul.list_fonts li:first').clone().appendTo('#display_fonts');
            
            $('ul.list_fonts li').on('click',function(){
            $('#display_fonts').html('');
            $(this).clone().appendTo('#display_fonts');
            $('ul.list_fonts').slideUp();   
            });
            $('#display_fonts').click(function(){
            $('ul.list_fonts').slideToggle();
            });
            
        });
    </script>
    <script>
        $('.list_fonts>li').on('click', function(){
            $('#fontStyle').val($(this).text())
        })
    </script>
    <script>
        function codeAddress() {
            var background = document.getElementById("background");
            var image = document.getElementById("backgroundImageDiv");
            var color = document.getElementById("backgroundColorDiv");

            if(background.value=="Image") {
                image.style.display = "block";
                color.style.display = "none";
            } else {
                image.style.display = "none";
                color.style.display = "block";
            }
        }
        window.onload = codeAddress;
        function showBackground(event){
            var image = document.getElementById("backgroundImageDiv");
            var color = document.getElementById("backgroundColorDiv");
            if(event.target.value=="Image") {
                image.style.display = "block";
                color.style.display = "none";
            } else {
                image.style.display = "none";
                color.style.display = "block";
            }
        };
        function showPreview(event, id){
            if(id == "image3"){
                var bannerError = document.getElementById("bannerError");
                bannerError.style.display = "none";

                if( event.target.files.length> 3){
                    var bannerError = document.getElementById("bannerError");
                    bannerError.style.display = "block";
                } else {
                    for(i=0; i<3 ; i++) {
                        var idCtr = i+3;
                        var preview = document.getElementById("imagePreview"+idCtr);    
                        preview.style.display = "none";
                    }
                    for(i=0; i<event.target.files.length ; i++) {
                        var idCtr = i+3;
                        var src = URL.createObjectURL(event.target.files[i]);
                        var preview = document.getElementById("imagePreview"+idCtr);
                        preview.src = src;
                        preview.style.display = "block";
                    }
                }
            } else {
                var id = id.split('image')
                var src = URL.createObjectURL(event.target.files[0]);
                var preview = document.getElementById("imagePreview"+id[1]);
                preview.src = src;
                preview.style.display = "block";
            } 
        }
    </script>
@endsection 