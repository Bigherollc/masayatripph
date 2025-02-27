@extends('layout')

@section('title', 'Food Category')

@section('customPageCSS')
    <!-- DataTables -->
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

<style>
    th {
        vertical-align: middle !important;
    }

    .dt-button {
        color: #fff;
        background-color: #506ee4;
        border-color: #506ee4;
        font-weight: 400;
        text-align: center;
        vertical-align: middle;
        display: inline-block;
        padding: 0.375rem 0.75rem;
        font-size: 0.845rem;
        border-radius: 0.25rem;
        border: 1px solid transparent;
        padding-left: 1rem !important;
        padding-right: 1rem !important;
    }

    button {
        border: none;
        background-color: transparent;
    }

    #categoryFoodTable_paginate nav > div:nth-child(2) {
        display: none;
    }
</style>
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
                        <div class="float-right">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Dining Management</a></li>

                                <li class="breadcrumb-item active">Food Category </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Food Category </h4>
                    </div>
                </div>
            </div>
            
            {{-- RESPONSE MESSAGE STARTS HERE --}}
            @if (session('response') !== null)
                @if (session('response')['message'] != 'Error')
                    <div class="alert alert-success mb-5" role="alert">
                        <i data-feather="info" class="align-self-center category-icon "></i>
                        {{ session('response')['message'] }}
                    </div>
                @else
                    <div class="alert alert-danger" role="alert">
                        <i data-feather="info" class="align-self-center category-icon "></i> <span class="font-weight-bold">
                            Can't submit, please check the following error(s) first:</span><br>
                        <ul>
                            @foreach (session('response')['errors'] as $error)
                            <li> {{ $error[0] }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endif
            {{-- ENDS HERE --}}
            
            <div class="alert alert-success mb-5" role="alert" id="success" hidden>
                <i data-feather="info" class="align-self-center category-icon "></i>
            </div>

            <div class="alert alert-danger" role="alert" hidden id="error">
                <i data-feather="info" class="align-self-center category-icon "></i> <span class="font-weight-bold">Can't
                    submit, please check the following error(s) first:</span><br>
                <ul id="errorMessages">
                </ul>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Food Category</h5>
                            <small>Below are the list of Food Categories.</small>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive dash-social">
                                <table id="categoryFoodTable" class="table" style="width: 100%">
                                    @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->diningCreate == 1)
                                        <form action="{{ route('categoryFood.store') }}" method="POST">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name">Category Name</label>
                                                        <input type="text" class="form-control" id="name" name="name"
                                                            required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div>
                                                <button type="submit" class="btn btn-primary px-4 mt-0 mb-4">
                                                    <i class="mdi mdi-plus-circle-outline mr-2"></i>
                                                    Add Category
                                                </button>
                                            </div>
                                        </form>
                                    @endif

                                    <hr/>
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="15%">ID</th>
                                            <th>Name</th>
                                            {{-- <th>Created At</th> --}}
                                            @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->diningUpdate == 1)
                                            <th width="15%">Actions</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($categories as $category)
                                        <tr>
                                            <td>{{ $category->id }}</td>
                                            <td>{{ $category->name }}</td>
                                            {{-- <td>{{ $category->created_at }}</td> --}}
                                            
                                            @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->diningUpdate == 1)
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('categoryFood.edit', $category->id) }}"
                                                        type="button" class="mr-2">
                                                        <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                                    </a>
                                                    <form action="{{ route('categoryFood.destroy', $category->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Are you sure you want to delete this food category?')" style="cursor: pointer;">
                                                            <i class="fas fa-trash text-danger font-16" title="Delete"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                            @endif
                                            
                                        </tr>
                                        @empty
                                        <tr>
                                            <td>
                                                <p>No record found.</p>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                <div class="dataTables_info mb-3 ml-3" id="categoryFoodTable_info" role="status" aria-live="polite">
                                    Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} entries
                                </div>
                                <div class="dataTables_paginate paging_simple" id="categoryFoodTable_paginate">
                                    {{ $categories->links() }}
                                </div>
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
{{-- Required datatable js --}}
<script src={{ asset('plugins/datatables/jquery.dataTables.min.js') }}></script>
<script src={{ asset('plugins/datatables/dataTables.bootstrap4.min.js') }}></script>
<script src={{ asset('plugins/datatables/dataTables.select.min.js') }}></script>

{{-- DataTables Buttons extension --}}
<script src={{ asset('plugins/datatables/dataTables.buttons.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.bootstrap4.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.print.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.html5.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.colVis.min.js') }}></script>
<script src={{ asset('plugins/datatables/jszip.min.js') }}></script>

{{-- Responsive Datatable --}}
<script src={{ asset('plugins/datatables/dataTables.responsive.min.js') }}></script>
<script src={{ asset('plugins/datatables/responsive.bootstrap4.min.js') }}></script>
@endsection