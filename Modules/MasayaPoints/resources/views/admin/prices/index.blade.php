@extends('layout')

@section('title', config('app.name').' - Masaya Points Prices')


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Masaya Points</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Prices</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Prices</h4>
                        </div>
                    </div>
                </div>
                <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="{{route('admin.masaya-points.prices.create')}}" class="btn btn-primary">Add New</a>
                    </div>
                </div>
                <div class="row">

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                              <div class="d-flex justify-content-between">
                                  <div>
                                      <small>Below are the list of masaya points prices.</small>
                                  </div>
                              </div>
                            </div>
                            <div class="card-body">
                                <livewire:masaya-points::prices-list/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
