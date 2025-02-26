@extends('layout')

@section('title', 'Menu - Edit')

@section('customPageCSS')
@trixassets
<!-- DataTables -->
<link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
<link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
<link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

{{-- Selectize Email Tags Plugin --}}
<link href={{ asset('plugins/selectize/css/selectize.default.css') }} rel="stylesheet" type="text/css" />
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<style>
    th {
        vertical-align: middle !important;
        white-space: nowrap !important;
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

    /* The container */
    .container {
        display: block;
        position: relative;
        padding-left: 35px;
        margin-bottom: 12px;
        cursor: pointer;
        font-size: 22px;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    /* Hide the browser's default checkbox */
    .container input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
        height: 0;
        width: 0;
    }

    /* Create a custom checkbox */
    .checkmark {
        position: absolute;
        top: 0;
        left: 0;
        height: 25px;
        width: 25px;
        background-color: #C7DCA7;
    }

    /* On mouse-over, add a grey background color */
    .container:hover input~.checkmark {
        background-color: #FEDCDC;
    }

    .container:hover input:disabled~.checkmark {
        background-color: lightgray;
    }

    .container:hover input:checked~.checkmark {
        background-color: #C7DCA7;
    }

    /* When the checkbox is checked, add a blue background */
    .container input:checked~.checkmark {
        background-color: #FEB2B4;
    }

    .container .close-out-readonly~.checkmark {
        background-color: lightgray !important;
    }

    /* Create the checkmark/indicator (hidden when not checked) */
    .checkmark:after {
        content: "";
        position: absolute;
        display: none;
    }

    /* Show the checkmark when checked */
    .container input:checked~.checkmark:after {
        display: block;
        content: "";
        width: 0.65em;
        height: 0.65em;
        transform: scale(0);
        transition: 120ms transform ease-in-out;
        box-shadow: inset 1em 1em var(--form-control-color);
    }

    /* Style the checkmark/indicator */
    .container .checkmark:after {
        left: 9px;
        top: 5px;
        width: 5px;
        height: 10px;
        border: solid white;
        border-width: 0 3px 3px 0;
        -webkit-transform: rotate(45deg);
        -ms-transform: rotate(45deg);
        transform: rotate(45deg);
    }

    .square {
        height: 20px;
        width: 20px;
        background-color: lightgray;
        text-indent: 20px;
    }

    .square2 {
        height: 20px;
        width: 20px;
        background-color: #C7DCA7;
        text-indent: 20px;
    }

    .square3 {
        height: 20px;
        width: 20px;
        background-color: #FEB2B4;
        text-indent: 20px;
    }

    .label.bg-blue {
        background-color: #007bff;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-green {
        background-color: #28a745;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-yellow {
        background-color: #ffc107;
        color: black;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-red {
        background-color: #dc3545;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    div>.required::after {
        content: '*';
        color: red
    }

    .highlight~.checkmark {
        color: white !important;
        background-color: #4a31ee !important;
    }
</style>

@endsection

@section('content')
<div class="page-wrapper">
    <div class="page-content-tab">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <div class="float-right">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Dining Management</a></li>

                                <li class="breadcrumb-item active">Menu </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Edit Menu</h4>
                    </div>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-12">
                    <div class="mb-0 float-left">
                        <a href="{{ route('menu.index') }}" class="btn btn-primary m-1">
                            <i class="fa fa-arrow-left"></i>
                            <span> Back to Menu list</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <form id="menuForm" autocomplete="off" action="{{ route('menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="tab-content">
                            {{-- RESPONSE MESSAGE STARTS HERE --}}
                            {{-- @if(session('response'))
                                @if(session('response')['message'] != "Error")
                                    <div class="alert alert-success mb-5" role="alert">
                                        <i data-feather="info" class="align-self-center menu-icon"></i> {{ session('response')['message'] }}
                                    </div>
                                @else
                                    <div class="alert alert-danger" role="alert">
                                        <i data-feather="info" class="align-self-center menu-icon"></i> 
                                        <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                        <span>Please check each tab for error messages.</span>
                                        <ul>
                                            @php
                                                $tabs = ['general' => false, 'demographic' => false, 'contacts' => false, 'contracts' => false];
                                            @endphp
                                            @foreach (session('response')['errors'] as $error)
                                                @if(!$tabs['general'] && (strpos($error[0], 'Member Email') !== false || strpos($error[0], 'contact') !== false))
                                                    @php $tabs['general'] = true; @endphp
                                                    <li>General Tab</li>
                                                @elseif(!$tabs['demographic'] && (strpos($error[0], 'address') !== false || strpos($error[0], 'city') !== false || strpos($error[0], 'country') !== false))
                                                    @php $tabs['demographic'] = true; @endphp
                                                    <li>Demographic Tab</li>
                                                @elseif(!$tabs['contracts'] && (strpos($error[0], 'star rating') !== false || strpos($error[0], 'contracts expiration') !== false || strpos($error[0], 'contracts') !== false))
                                                    @php $tabs['contracts'] = true; @endphp
                                                    <li>Contracts Tab</li>
                                                @elseif(!$tabs['contacts'] && (strpos($error[0], 'days to cancel') !== false || strpos($error[0], 'cancellation') !== false || strpos($error[0], 'refund') !== false || strpos($error[0], 'policy') !== false || strpos($error[0], 'terms and conditions') !== false))
                                                    @php $tabs['contacts'] = true; @endphp
                                                    <li>Contact Tab</li>
                                                @endif
                                            @endforeach
                                            <li>For security reasons, we would like to ask you to re-upload hotel images and contract in general tab and affiliation tab.</li>
                                        </ul>
                                    </div>
                                @endif
                            @endif --}}

                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Menu</h5>
                                            <small>Items with (<span style="color:red">*</span>) are required.</small>
                                        </div>
                                        <div class="card-body" id="cardContactPerson">
                                            <div class="card" id="contacts">
                                                <div class="card-body col-6">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="restaurant_id" class="form-label required">Restaurant</label>
                                                            <select name="restaurant_id" class="form-control required-field" id="restaurant_id" required>
                                                                <option value="">Select Restaurant</option>
                                                                @foreach($restaurants as $restaurant)
                                                                    <option value="{{ $restaurant->id }}" {{ $menu->restaurant_id == $restaurant->id
                                                                        ? 'selected' : '' }}>{{ $restaurant->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('restaurant_id')
                                                                <small style="color:red">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="name" class="form-label required">Name</label>
                                                            <input type="text" name="name" class="form-control required-field" id="name" value="{{ old('name', $menu->name) }}" required>
                                                            @error('name')
                                                                <small style="color:red">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="description" class="form-label required">Description</label>
                                                            <textarea name="description" class="form-control required-field" id="description" rows="3" required>{{ old('description', $menu->description) }}</textarea>
                                                            @error('description')
                                                                <small style="color:red">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-6">
                                                            <label for="price" class="form-label required">Price</label>
                                                            <input type="text" name="price" class="form-control required-field" id="price" value="{{ old('price', $menu->price) }}" required>
                                                            @error('price')
                                                                <small style="color:red">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        <div class="col-6">
                                                            <label for="currency_id" class="form-label required">Currency</label>
                                                            <select name="currency_id" class="form-control required-field" id="currency_id" required>
                                                                <option value="">Select Price Currency</option>
                                                                @foreach($currencies as $currency)
                                                                    <option value="{{ $currency->id }}" {{ $menu->currency_id == $currency->id
                                                                        ? 'selected' : '' }}>{{ $currency->code }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('currency_id')
                                                                <small style="color:red">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-6">
                                                            <label for="capacity" class="form-label required">Good for</label>
                                                            <input type="number" name="capacity" class="form-control required-field" id="capacity" value="{{ old('capacity', $menu->capacity) }}" required min="1">
                                                            @error('capacity')
                                                                <small style="color:red">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                        
                                                        <div class="col-6">
                                                            <label for="quantity" class="form-label required">Quantity</label>
                                                            <input type="number" name="quantity" class="form-control required-field" id="quantity" value="{{ old('quantity', $menu->quantity) }}" required min="1">
                                                            @error('quantity')
                                                                <small style="color:red">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="category_food_id" class="form-label required">Food Category</label>
                                                            <select name="category_food_id" class="form-control required-field" id="category_food_id" required>
                                                                <option value="">Select Food Category</option>
                                                                @foreach($categories as $category)
                                                                    <option value="{{ $category->id }}" {{ $menu->menu_category_food_id == $category->id
                                                                        ? 'selected' : '' }}>{{ $category->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('category_food_id')
                                                                <small style="color:red">{{ $message }}</small>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <label for="image" class="form-label required">Menu Image</label>
                                                            <input type="file" name="image" class="form-control required-field" id="image"
                                                                onchange="previewImage(event)">
                                                            <img id="image_preview"
                                                                src="{{ $menu->image ? asset('storage/' . $menu->image) : '#' }}"
                                                                alt="Image Preview"
                                                                style="{{ $menu->image ? 'display:block;' : 'display:none;' }} margin-top: 10px; max-width: 1200px; height: 200px;">
                                                            @error('image')
                                                            <small style="color:red">{{ $message }}</small>
                                                            @enderror
                                                            <script>
                                                                function previewImage(event) {
                                                                    var reader = new FileReader();
                                                                    reader.onload = function(){
                                                                        var output = document.getElementById('image_preview');
                                                                        output.src = reader.result;
                                                                        output.style.display = 'block';
                                                                    };
                                                                    reader.readAsDataURL(event.target.files[0]);
                                                                }
                                                            </script>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="card-footer">
                                            <div class="mb-0 float-right">
                                                <a href="#" id="contactNext" class="btn btn-success m-1">
                                                    <span>Next</span>
                                                    <i class="fa fa-arrow-right"></i>
                                                </a>
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" id="submit" class="btn btn-success m-1">
                            <span> Submit </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('customPageJS')
{{-- Required datatable js --}}
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script src={{ asset('plugins/datatables/jquery.dataTables.min.js') }}></script>
<script src={{ asset('plugins/datatables/dataTables.select.min.js') }}></script>

<script src={{ asset('plugins/datatables/dataTables.bootstrap4.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.bootstrap4.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.print.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.html5.min.js') }}></script>
<script src={{ asset('plugins/datatables/dataTables.buttons.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.colVis.min.js') }}></script>
<script src={{ asset('plugins/datatables/jszip.min.js') }}></script>

{{-- Responsive Datatable --}}
<script src={{ asset('plugins/datatables/responsive.bootstrap4.min.js') }}></script>

{{-- Selectize Email Tags Plugin --}}
<script src={{ asset('plugins/selectize/js/standalone/selectize.min.js') }}></script>

<script src={{asset('plugins/dropify/js/dropify.min.js')}}></script>
@endsection