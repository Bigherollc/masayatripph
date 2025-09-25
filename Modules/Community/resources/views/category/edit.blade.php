@extends('layout')

@section('title', config('app.name').' - Edit Post')

@section('content')
<div class="page-wrapper">
    <div class="page-content-tab">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <div class="float-right">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('community.category.index') }}">Posts</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Edit Post</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title">Edit Post</h4>
                    </div>
                </div>
            </div>

            <div class="row pb-4">
                <div class="col d-flex justify-content-end">
                    <a href="{{ route('community.category.index') }}" class="btn btn-primary">Back</a>
                </div>
            </div>

            <!-- Form Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <small>Edit the details of the Category below.</small>
                        </div>
                        <div class="card-body">
                            <livewire:community::category-form :category="$category" />
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
