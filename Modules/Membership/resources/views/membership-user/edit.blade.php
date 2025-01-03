@extends('layout')

@section('title', config('app.name').' - Edit Users')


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Membership</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('admin.membership.users.index')}}">Membership Users</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Edit Users</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Users</h4>
                        </div>
                    </div>
                </div>
                <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="{{route('admin.membership.users.index')}}" class="btn btn-primary">Back</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                              <div class="d-flex justify-content-between">
                                  <div>
                                      <small>Below are the details of membership users.</small>
                                  </div>
                              </div>
                            </div>
                            <div class="card-body">
                                <livewire:membership::form-membership-user :id="$id"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
