@extends('layout')

@section('title', 'Create Banner')

@section('customPageCSS')
    {{-- Upload File Plugin CSS --}}
    <link href={{ asset('plugins/dropify/css/dropify.min.css') }} rel="stylesheet">
@endsection

@section('content')
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Settings</a></li>
                                    <li class="breadcrumb-item"><a href="{{ route('banners.index') }}">Banners</a></li>
                                    <li class="breadcrumb-item active">Create</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create Banner Group</h4>
                        </div>
                    </div>
                </div>

                @if (session('response') !== null)
                    <div class="alert alert-danger" role="alert">
                        <i data-feather="alert-circle" class="align-self-center menu-icon "></i>
                        @if (is_array(session('response')['errors']))
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li>{{ is_array($error) ? $error[0] : $error }}</li>
                                @endforeach
                            </ul>
                        @else
                            {{ session('response')['message'] }}
                        @endif
                    </div>
                @endif

                <div class="row">
                    <div class="col-12">
                        <form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Banner Details</h4>
                                    <p class="text-muted mb-0">Upload images/video and select pages to display this banner.
                                    </p>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Pages <span class="text-danger">*</span> (Hold
                                                    Ctrl to select multiple)</label>
                                                <select name="pages[]" class="form-control" multiple required
                                                    style="height: 150px;">
                                                    <option value="home">Home</option>
                                                    <option value="hotel">Hotel</option>
                                                    <option value="tour">Tour</option>
                                                    <option value="dining">Dining</option>
                                                    <option value="transportation">Transportation</option>
                                                    <option value="all">All</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Title (Optional)</label>
                                                <input type="text" name="title" class="form-control"
                                                    placeholder="Promotional Title">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Description (Optional)</label>
                                                <textarea name="description" class="form-control" rows="3" placeholder="Brief description..."></textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Button Text (Optional)</label>
                                                <input type="text" name="btn_text" class="form-control"
                                                    placeholder="e.g. Shop Now">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Redirect URL (Optional)</label>
                                                <input type="text" name="redirect_url" class="form-control"
                                                    placeholder="https://...">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-4">
                                                <label class="form-label">Images (1280px by 720px)</label>
                                                <input type="file" name="image[]" class="form-control" multiple
                                                    accept="image/*">
                                                <small class="text-muted">You can select multiple images.</small>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label">Video</label>
                                                <input type="file" name="video" class="form-control" accept="video/*">
                                                <small class="text-muted">Upload a video file (optional).</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <a href="{{ route('banners.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Create Banner Group</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    <script src={{ asset('plugins/dropify/js/dropify.min.js') }}></script>
@endsection
