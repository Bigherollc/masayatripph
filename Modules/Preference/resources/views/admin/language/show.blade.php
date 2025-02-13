@extends('layout')

@section('title', config('app.name').' - Membership Users')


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Translation</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Translation List</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Translation List - {{$language->name}} ({{$language->locale}})</h4>
                        </div>
                    </div>
                </div>
                <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="{{route('preference.languages.index')}}" class="btn btn-primary">Back</a>
                    </div>
                </div>
                <livewire:preference::language-translation-list :id="$language->id"/>
            </div>
        </div>
    </div>
@endsection
