@extends('layout')
@section('title', 'Edit Transaction Type')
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
                                    <li class="breadcrumb-item"><a href="/transaction">Transactions</a></li>
                                    <li class="breadcrumb-item active">Edit Transaction Type</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Transaction Type</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                @if (session('response') !== null)
                                    @if (session('response')['message'] != 'Error')
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            {{ session('response')['message'] }}
                                        </div>
                                    @else
                                        <div class="alert alert-danger" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                            <ul>
                                                @foreach (session('response')['errors'] as $error)
                                                    <li> {{ $error[0] }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif
                                {{-- ENDS HERE --}}

                                <h4 class="header-title mt-0">Edit Transaction Type</h4>
                                <form autocomplete="off" action="/transactionType/update/{{ $transactionType['id'] }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="transactionType" class="form-label">Transaction Type</label>
                                        <input type="text" name="transactionType" class="form-control" id="transactionType" value="{{ $transactionType['transactionType'] }}" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-3">
                                            <a href="/transactionType" class="btn btn-primary w-100 mb-2" type="button">Back</a>
                                        </div>
                                        <div class="col-md-3 offset-md-6">
                                            <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div> <!--end col-->
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection
