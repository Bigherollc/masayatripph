@extends('layout')

@section('title', 'Banner')

@section('customPageCSS')
    {{-- Upload File Plugin CSS --}}
    <link href={{asset('plugins/dropify/css/dropify.min.css')}} rel="stylesheet">
    {{-- Video Player CSS --}}
    <link rel="stylesheet" type="text/css" href={{asset('assets/css/plyr.css')}}>
    {{-- Video Player JS --}}
    <script src={{asset('assets/js/plyr.js')}}></script>

    <style>
        .banner{
            border-color: #506ee4 !important;
            border: 1px solid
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Banners</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Set Up Banners</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                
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
                @endif {{-- ENDS HERE --}}

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Set Up Banner</h5>
                                <small>Choose the banner you want to use and display on the customer side.</small>
                            </div>
                            <div class="card-body">
                                @csrf
                                <div class="row">
                                    <div class="col-6">
                                        <form action="/banners/uploadVideo" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="card mt-2">
                                                <div class="card-header">
                                                    <h6>Upload New Video</h6>
                                                    <small>Upload new banner video.</small>
                                                </div>
                                                <div class="card-body">
                                                    <div class="mb-3">
                                                        <label for="video" class="form-label">Video</label>
                                                        <input type="file" name="video" id="video" class="form-control" accept="video/*" required>
                                                        <input type="hidden" name="currentBanner" value="@if($isSetBannerVideo==1) {{ "video" }} @elseif($isSetBannerImage==1) {{ "image" }} @else {{ "none" }} @endif">
                                                    </div>
                                                </div>
                                                <div class="card-footer">
                                                    <div class="col-6 offset-3 w-100">
                                                        <button class="btn btn-success w-100">Upload</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <form action="/banners/set" method="POST">
                                            @csrf
                                            <div class="card mt-2 @if($isSetBannerVideo==1) {{ "banner" }} @endif" style="height: 500px;">
                                                <div class="card-header @if($isSetBannerVideo==1) {{ "bg-primary text-white" }} @endif">
                                                    <h6 class="@if($isSetBannerVideo==1) {{ "text-white" }} @endif">Video</h6>
                                                    <small>Select this video as the platform banner.</small>
                                                </div>
                                                <div class="card-body">
                                                    @if (!empty($banners['banners']))
                                                        @foreach ($banners['banners'] as $banner)
                                                            @if ($banner['status'] == 1 && $banner['banner'] == 'video')      
                                                                <video autoplay muted loop id="vid" class="w-100 h-75">
                                                                    <source src="{{ url('storage/'.$banner['path']) }}" type="video/mp4">
                                                                </video>
                                                                <input type="hidden" name="id[]" value="{{ $banner['id'] }}">
                                                            @elseif($banner['status'] == 2 && $banner['banner'] == 'video' && $isSetBannerVideo == 0)
                                                                <video autoplay muted loop id="vid" class="w-100 h-75">
                                                                    <source src="{{ url('storage/'.$banner['path']) }}" type="video/mp4">
                                                                </video>
                                                                <input type="hidden" name="id[]" value="{{ $banner['id'] }}">
                                                            @endif
                                                        @endforeach
                                                    @else
                                                        <p class="text-center" style="padding-top:25%">No Video Uploaded</p>
                                                    @endif
                                                </div>
                                                <div class="card-footer">
                                                    <div class="col-6 offset-3 w-100">
                                                        <input type="hidden" name="banner" value="image"> {{-- banner to change, if video update image --}}
                                                        <button class="btn btn-primary w-100" @if ($isSetBannerVideo==1) {{ "disabled" }} @endif>Set as Banner</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-6">
                                        <form action="/banners/uploadImages" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="card mt-2">
                                                <div class="card-header">
                                                    <h6>Upload New Photos</h6>
                                                    <small>Upload new banner images.</small>
                                                </div>
                                                <div class="card-body">
                                                    <div class="mb-3">
                                                        <label for="image" class="form-label">Photos (1280px by 720px)</label>
                                                        <input type="file" name="image[]" id="image" class="form-control" multiple accept="image/*" required>
                                                        <input type="hidden" name="currentBanner" value="@if($isSetBannerVideo==1) {{ "video" }} @elseif($isSetBannerImage==1) {{ "image" }} @else {{ "none" }} @endif">
                                                    </div>
                                                </div>
                                                <div class="card-footer">
                                                    <div class="col-6 offset-3 w-100">
                                                        <button class="btn btn-success w-100">Upload</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        <form action="/banners/set" method="POST">
                                            @csrf
                                            <div class="card mt-2 @if($isSetBannerImage==1) {{ "banner" }} @endif" style="height: 500px">
                                                <div class="card-header @if($isSetBannerImage==1) {{ "bg-primary text-white" }} @endif">
                                                    <h6 class="@if($isSetBannerImage==1) {{ "text-white" }} @endif">Photos</h6>
                                                    <small>Select these photos as the platform banner.</small>
                                                </div>
                                                <div class="card-body" style="overflow-y: scroll">
                                                    @php $withImage = 0; @endphp
                                                    @if (!empty($banners['banners']))
                                                        <div class="row">
                                                            @foreach ($banners['banners'] as $banner)
                                                                @if ($banner['status'] == 1 && $banner['banner'] == 'image')
                                                                    <div class="col-4 mt-2">
                                                                        <img src="{{ url('storage/'.$banner['path']) }}" alt="" class="w-100">
                                                                    </div>
                                                                    <input type="hidden" name="id[]" value="{{ $banner['id'] }}">
                                                                    @php $withImage = 1; @endphp
                                                                @elseif($banner['status'] == 2 && $banner['banner'] == 'image' && $isSetBannerImage == 0)
                                                                    <div class="col-4 mt-2">
                                                                        <img src="{{ url('storage/'.$banner['path']) }}" alt="" class="w-100">
                                                                    </div>
                                                                    <input type="hidden" name="id[]" value="{{ $banner['id'] }}">
                                                                    @php $withImage = 1; @endphp
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                    @if($withImage==0)
                                                        <p class="text-center" style="padding-top:25%">No Image Uploaded</p>
                                                    @endif
                                                </div>
                                                <div class="card-footer">
                                                    <div class="col-6 offset-3 w-100">
                                                        <input type="hidden" name="banner" value="video"> {{-- banner to change, if image update video --}}
                                                        <button class="btn btn-primary w-100" @if($isSetBannerImage==1) {{ "disabled" }} @endif>Set as Banner</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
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
            $('ul.list_fonts li:first').clone().appendTo('#display_fonts');
            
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