@extends('layout')

@section('title', 'Edit Banner Group')

@section('customPageCSS')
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
                                    <li class="breadcrumb-item active">Edit</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Banner Group</h4>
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
                        <form action="{{ route('banners.update', $group['group_id']) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Edit Banner Details</h4>
                                    <p class="text-muted mb-0">Update information and manage files. Note: Old files will be
                                        kept unless you upload replacement files (logic depends on your backend). Currently,
                                        new files are added to the group.</p>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Pages <span class="text-danger">*</span> (Hold
                                                    Ctrl to select multiple)</label>
                                                <select name="pages[]" class="form-control" multiple required
                                                    style="height: 150px;">
                                                    @foreach (['home', 'hotel', 'tour', 'dining', 'transportation', 'all'] as $p)
                                                        <option value="{{ $p }}"
                                                            {{ in_array($p, $group['pages']) ? 'selected' : '' }}>
                                                            {{ ucfirst($p) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Title</label>
                                                <input type="text" name="title" class="form-control"
                                                    value="{{ $group['title'] }}" placeholder="Promotional Title">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" class="form-control" rows="3" placeholder="Brief description...">{{ $group['description'] }}</textarea>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Button Text</label>
                                                <input type="text" name="btn_text" class="form-control"
                                                    value="{{ $group['btn_text'] }}" placeholder="e.g. Shop Now">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label">Redirect URL</label>
                                                <input type="text" name="redirect_url" class="form-control"
                                                    value="{{ $group['redirect_url'] }}" placeholder="https://...">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Current Files</label>
                                                <div class="d-flex flex-wrap gap-2 mb-2">
                                                    @foreach ($group['files'] as $file)
                                                        <div class="position-relative">
                                                            @if ($file['type'] == 'image')
                                                                <img src="{{ url('storage/' . $file['path']) }}"
                                                                    class="img-thumbnail"
                                                                    style="width: 100px; height: 100px; object-fit: cover;">
                                                            @else
                                                                <video src="{{ url('storage/' . $file['path']) }}"
                                                                    class="img-thumbnail"
                                                                    style="width: 100px; height: 100px; object-fit: cover;"></video>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <small class="text-muted">Files currently in this group. New uploads will be
                                                    added to these (or replace them depending on backend logic).</small>
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label">Add New Images</label>
                                                <input type="file" name="image[]" class="form-control" multiple
                                                    accept="image/*">
                                            </div>

                                            <div class="mb-4">
                                                <label class="form-label">Add New Video</label>
                                                <input type="file" name="video" class="form-control" accept="video/*">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end">
                                    <a href="{{ route('banners.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Update Banner Group</button>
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
