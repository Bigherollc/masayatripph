@extends('layout')

@section('title', config('app.name').' - Create Post')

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
                                <li class="breadcrumb-item"><a href="{{ route('community.category.index') }}">Category</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Add New Category</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title">Add Post</h4>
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
                            <small>Below are the details of the Category.</small>
                        </div>
                        <div class="card-body">
                            <livewire:community::category-form />
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
