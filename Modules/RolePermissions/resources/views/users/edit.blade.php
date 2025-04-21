@extends('layout')

@section('title', config('app.name').' - Users Management')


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Users Management</a></li>
                                    <li class="breadcrumb-item"><a href="{{route('role-permissions.roles.index')}}">Users</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Edit User Roles</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit User Roles</h4>
                        </div>
                    </div>
                </div>
                <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="{{route('role-permissions.users.index')}}" class="btn btn-primary">Back</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                              <div class="d-flex justify-content-between">
                                  <div>
                                      <small>Below are the details of assign roles to a users.</small>
                                  </div>
                              </div>
                            </div>
                            <div class="card-body">
                                <livewire:rolepermissions::form-user :id="$id"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
