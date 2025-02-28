@extends('layout')

@section('title', 'General Setting')

@section('customPageCSS')
    {{-- {{ module_vite('build-general-setting', 'resources/assets/sass/app.scss') }} --}}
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
                            <h4 class="page-title">General Setting</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="container">
                                    @if (session('success'))
                                        <div class="alert alert-success">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                    <form action="{{ route('general-setting.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="site_name">Site Name</label>
                                            <input type="text" name="site_name" class="form-control"
                                                value="{{ $generalSetting->payload['site_name'] ?? '' }}">
                                            @error('site_name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="tagline">Tagline</label>
                                            <input type="text" name="tagline" class="form-control"
                                                value="{{ $generalSetting->payload['tagline'] ?? '' }}">
                                            @error('tagline')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_tags">Meta Tags</label>
                                            <input type="text" name="meta_tags" class="form-control"
                                                value="{{ $generalSetting->payload['meta_tags'] ?? '' }}">
                                            @error('meta_tags')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="meta_description">Meta Description</label>
                                            <textarea name="meta_description" class="form-control">{{ $generalSetting->payload['meta_description'] ?? '' }}</textarea>
                                            @error('meta_description')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="favicon">Favicon</label>
                                            <input type="file" name="favicon" class="form-control">
                                            @if ($generalSetting->payload['favicon'] ?? '')
                                                <img src="{{ asset('storage/' . $generalSetting->payload['favicon']) }}"
                                                    width="50">
                                            @endif
                                            @error('favicon')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="header_dark_logo">Header Dark Logo</label>
                                            <input type="file" name="header_dark_logo" class="form-control">
                                            @if ($generalSetting->payload['header_dark_logo'] ?? '')
                                                <img src="{{ asset('storage/' . $generalSetting->payload['header_dark_logo']) }}"
                                                    width="50">
                                            @endif
                                            @error('header_dark_logo')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="header_light_logo">Header Light Logo</label>
                                            <input type="file" name="header_light_logo" class="form-control">
                                            @if ($generalSetting->payload['header_light_logo'] ?? '')
                                                <img src="{{ asset('storage/' . $generalSetting->payload['header_light_logo']) }}"
                                                    width="50">
                                            @endif
                                            @error('header_light_logo')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="footer_dark_logo">Footer Dark Logo</label>
                                            <input type="file" name="footer_dark_logo" class="form-control">
                                            @if ($generalSetting->payload['footer_dark_logo'] ?? '')
                                                <img src="{{ asset('storage/' . $generalSetting->payload['footer_dark_logo']) }}"
                                                    width="50">
                                            @endif
                                            @error('footer_dark_logo')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="footer_light_logo">Footer Light Logo</label>
                                            <input type="file" name="footer_light_logo" class="form-control">
                                            @if ($generalSetting->payload['footer_light_logo'] ?? '')
                                                <img src="{{ asset('storage/' . $generalSetting->payload['footer_light_logo']) }}"
                                                    width="50">
                                            @endif
                                            @error('footer_light_logo')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </form>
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
    {{-- <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    {{-- {{ module_vite('build-general-setting', 'resources/assets/js/app.js') }} --}}
@endsection
