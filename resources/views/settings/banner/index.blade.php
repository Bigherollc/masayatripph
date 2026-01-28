@extends('layout')

@section('title', 'Banner')

@section('customPageCSS')
    {{-- Upload File Plugin CSS --}}
    <link href={{ asset('plugins/dropify/css/dropify.min.css') }} rel="stylesheet">
    {{-- Video Player CSS --}}
    <link rel="stylesheet" type="text/css" href={{ asset('assets/css/plyr.css') }}>
    {{-- Video Player JS --}}
    <script src={{ asset('assets/js/plyr.js') }}></script>

    <style>
        .banner {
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Settings</a></li>
                                    <li class="breadcrumb-item active">Banners</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Banners</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                {{-- RESPONSE MESSAGE STARTS HERE --}}
                @if (session('response') !== null)
                    @if (session('response')['message'] != 'Error' && session('response')['message'] != 'Image Error')
                        <div class="alert alert-success mb-3" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            {{ session('response')['message'] }}
                        </div>
                    @else
                        <div class="alert alert-danger" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                class="font-weight-bold">Error:</span>
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li> {{ is_array($error) ? $error[0] : $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif {{-- ENDS HERE --}}

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Banner Groups</h4>
                                <a href="{{ route('banners.create') }}" class="btn btn-primary btn-sm"><i
                                        class="fas fa-plus me-2"></i>Create New Banner Group</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th width="20%">Preview</th>
                                                <th>Pages</th>
                                                <th>Details</th>
                                                <th>Status</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($bannerGroups as $group)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            @foreach ($group['files'] as $file)
                                                                @if ($file['type'] == 'image')
                                                                    <img src="{{ url('storage/' . $file['path']) }}"
                                                                        alt="Banner" class="img-thumbnail"
                                                                        style="width: 80px; height: 50px; object-fit: cover;">
                                                                @else
                                                                    <video src="{{ url('storage/' . $file['path']) }}"
                                                                        class="img-thumbnail"
                                                                        style="width: 80px; height: 50px; object-fit: cover;"></video>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @foreach ($group['pages'] as $page)
                                                            <span
                                                                class="badge badge-soft-primary">{{ ucfirst($page) }}</span>
                                                        @endforeach
                                                    </td>
                                                    <td>
                                                        @if ($group['title'])
                                                            <strong>{{ $group['title'] }}</strong><br>
                                                        @endif
                                                        @if ($group['description'])
                                                            <small
                                                                class="text-muted">{{ Str::limit($group['description'], 50) }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="javascript:void(0);"
                                                            class="text-decoration-none banner-toggle"
                                                            data-id="{{ $group['group_id'] }}"
                                                            title="Toggle Active Status">
                                                            @if ($group['status'] == 1)
                                                                <i class="fas fa-toggle-on text-success fa-2x"></i>
                                                            @else
                                                                <i class="fas fa-toggle-off text-muted fa-2x"></i>
                                                            @endif
                                                        </a>
                                                    </td>
                                                    <td class="text-end">
                                                        <a href="{{ route('banners.edit', $group['group_id']) }}"
                                                            class="btn btn-sm btn-outline-secondary"><i
                                                                class="las la-pen"></i> Edit</a>
                                                        <a href="{{ route('banners.delete', $group['group_id']) }}"
                                                            class="btn btn-sm btn-outline-danger"
                                                            onclick="return confirm('Are you sure you want to delete this group?');"><i
                                                                class="las la-trash"></i> Delete</a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center p-4">
                                                        <p class="mb-0">No banner groups found. Click "Create New Banner
                                                            Group" to add one.</p>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    {{-- Upload Plugin Scripts --}}
    <script src={{ asset('plugins/dropify/js/dropify.min.js') }}></script>
    <script>
        $(document).on('click', '.banner-toggle', function() {
            var groupId = $(this).data('id');
            var $this = $(this);
            var $icon = $this.find('i');

            // Construct the toggle URL
            var url = "/banners/toggle/" + groupId;

            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    // Toggle icon classes based on current state
                    if ($icon.hasClass('fa-toggle-on')) {
                        $icon.removeClass('fa-toggle-on text-success').addClass(
                            'fa-toggle-off text-muted');
                    } else {
                        $icon.removeClass('fa-toggle-off text-muted').addClass(
                            'fa-toggle-on text-success');
                    }
                },
                error: function(xhr) {
                    alert('Error toggling status');
                    console.error(xhr);
                }
            });
        });
    </script>
    <script>
        $(function() {
                    $('ul.list_fonts li:first').clone().appendTo('#display_fonts');
                    // ... rest of previous scripts kept implicitly or replaced entire section if needed

                    <
                    script >
                        $(function() {
                            $('ul.list_fonts li:first').clone().appendTo('#display_fonts');

                            $('ul.list_fonts li').on('click', function() {
                                $('#display_fonts').html('');
                                $(this).clone().appendTo('#display_fonts');
                                $('ul.list_fonts').slideUp();
                            });
                            $('#display_fonts').click(function() {
                                $('ul.list_fonts').slideToggle();
                            });

                        });
    </script>
    <script>
        $('.list_fonts>li').on('click', function() {
            $('#fontStyle').val($(this).text())
        })
    </script>
    <script>
        function showBackground(event) {
            var image = document.getElementById("backgroundImageDiv");
            var color = document.getElementById("backgroundColorDiv");
            if (event.target.value == "Image") {
                image.style.display = "block";
                color.style.display = "none";
            } else {
                image.style.display = "none";
                color.style.display = "block";
            }
        };

        function showPreview(event, id) {
            if (id == "image3") {
                var bannerError = document.getElementById("bannerError");
                bannerError.style.display = "none";

                if (event.target.files.length > 3) {
                    var bannerError = document.getElementById("bannerError");
                    bannerError.style.display = "block";
                } else {
                    for (i = 0; i < 3; i++) {
                        var idCtr = i + 3;
                        var preview = document.getElementById("imagePreview" + idCtr);
                        preview.style.display = "none";
                    }
                    for (i = 0; i < event.target.files.length; i++) {
                        var idCtr = i + 3;
                        var src = URL.createObjectURL(event.target.files[i]);
                        var preview = document.getElementById("imagePreview" + idCtr);
                        preview.src = src;
                        preview.style.display = "block";
                    }
                }
            } else {
                var id = id.split('image')
                var src = URL.createObjectURL(event.target.files[0]);
                var preview = document.getElementById("imagePreview" + id[1]);
                preview.src = src;
                preview.style.display = "block";
            }
        }
    </script>
@endsection
