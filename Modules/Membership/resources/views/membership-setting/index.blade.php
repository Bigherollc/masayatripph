@extends('layout')

@section('title', config('app.name').' - Membership Settings')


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Membership Settings</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Membership Settings</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                              <div class="d-flex justify-content-between">
                                  <div>
                                      <small>Below are the list of membership settings.</small>
                                  </div>
                              </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.membership.settings.store') }}" method="POST"
                                        enctype="multipart/form-data">
                                    @csrf
                                    @foreach($membershipPlans as $plan) 
                                        @php
                                            $discountName = $plan['slug'] . '_discount';
                                            $multiplierName = $plan['slug'] . '_multiplier';

                                        @endphp
                                        <div class="form-group">
                                            <label for="{{ $discountName }}">{{$plan['label_display']}}</label>
                                            <div class="row">
                                                <div class="form-group col-6">
                                                    <label for="{{ $discountName }}">Discount</label>
                                                    <input type="number" name="{{ $discountName }}" class="form-control"
                                                        value="{{ $generalSetting->payload[$discountName] ?? 0 }}">
                                                    @error($discountName)
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="form-group col-6">
                                                    <label for="{{ $multiplierName }}">Multiplier</label>
                                                    <input type="number" name="{{ $multiplierName }}" class="form-control"
                                                        value="{{ $generalSetting->payload[$multiplierName] ?? 0 }}">
                                                    @error($multiplierName)
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
