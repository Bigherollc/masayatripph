@extends('layout')
@section('title', 'Add Room')

@section('customPageCSS')

    <style>
        .btn-cursor {
            cursor: pointer;
        }

        .datepicker td,th{
            text-align: center;
            padding: 8px 12px;
            font-size: 12px;
        }

        .form-control {
            font-size: 12px;
        }

        .input-group-text {
            font-size: 12px;
        }

        select {
            border: 1px solid #e8ebf3;
            border-radius: 0.25rem;
            border-bottom: 1px solid #e8ebf3;
            -webkit-transition: border-color 0s ease-out;
            transition: border-color 0s ease-out;
            background-color: #fff;
            color: #64719E;
            font-size: 12px;
            width: 100%;
            padding: 8px;
        }

        body > div.datepicker.datepicker-dropdown.dropdown-menu.datepicker-orient-left.datepicker-orient-top {
            top: 150px !important;
            left: 580px !important;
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item"><a href="/hotel"></a>{{ $hotel['hotelName'] }}</li> 
                                    <li class="breadcrumb-item"><a href="#"></a>Room Type</li>
                                    <li class="breadcrumb-item"><a href="/hotel/room"></a>Room</li>
                                    <li class="breadcrumb-item active">Add</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Add Room</h4>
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

                                <h4 class="header-title mt-0">Add Room</h4>
                                
                                <form action="/hotel/room/store/{{$id}}" class="outer-repeater" method="POST">
                                    @csrf
                                    <!-- Box 1 -->
                                     <input type="hidden" name="hotelId" value="{{$id}}">

                                    <div class="row container outer" data-repeater-list="outer-group">
                                        <div class="col-12 border rounded p-2 my-3 outer" data-repeater-item>
                                            {{-- <div id="addRow" class="btn-cursor outer" data-repeater-create><i class="fas fa-plus-circle text-info"></i></div> --}}
                                            {{-- <div id="removeRow" class="btn-cursor outer" data-repeater-delete><i class="fas fa-minus-circle text-danger"></i></div> --}}
                                            <!-- Box 2 -->
                                            <div class="row container m-2 inner-repeater">
                                                <div class="col-12 inner" data-repeater-list="inner-group">
                                                    <!-- Box 3 -->
                                                    <div class="row container border rounded p-3 inner" data-repeater-item style="background-color: #f4eff8">
                                                        <div class="col-md-4">
                                                            <!-- Box 4 -->
                                                            <div class="row container">
                                                                <div class="col-md-1">
                                                                    <div id="addRow" class="btn-cursor inner" data-repeater-create><i class="fas fa-plus-circle text-info"></i></div>
                                                                    <div id="removeRow" class="btn-cursor inner" data-repeater-delete><i class="fas fa-minus-circle text-danger"></i></div>
                                                                </div>
                                                                <div class="col-md-10">
                                                                    <div class="row align-items-center">
                                                                        <label for="date" class="col-md-3 ml-2 m-0">Date From</label>
                                                                        <div class="col-md-8 p-3">
                                                                            <div class="input-group date">
                                                                                <input type="date" name="fromDate" class="form-control" value="{{ old('fromDate') }}">
                                                                                {{-- <span class="input-group-append">
                                                                                    <span class="input-group-text bg-white">
                                                                                        <i class="fa fa-calendar"></i>
                                                                                    </span>
                                                                                </span> --}}
                                                                            </div>
                                                                        </div>

                                                                        <label for="date" class="col-md-3 ml-2 m-0">Date To</label>
                                                                        <div class="col-md-8 p-3">
                                                                            <div class="input-group date">
                                                                                <input type="date" name="toDate" class="form-control" value="{{ old('toDate') }}">
                                                                                {{-- <span class="input-group-append">
                                                                                    <span class="input-group-text bg-white">
                                                                                        <i class="fa fa-calendar"></i>
                                                                                    </span>
                                                                                </span> --}}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div> <!-- end col -->
                                                        <div class="col-md-8">
                                                            <!-- Box 5 -->
                                                            {{-- <div class="innermost-repeater"> --}}
                                                                {{-- <div data-repeater-list="innermost-group" class="innermost"> --}}
                                                                    {{-- <div class="row border p-3 innermost" data-repeater-item> --}}
                                                                    <div class="row border p-3">
                                                                        <div class="row p-3">
                                                                            <div class="col-md-4">
                                                                                <label>Room Type</label>
                                                                                <select name="roomTypeId" id="roomTypeId" class="form-control" required>
                                                                                    <option value="" disabled hidden selected>Select Room Type</option>
                                                                                    @foreach ($roomTypes as $roomType)
                                                                                        <option value="{{ $roomType->id }}">{{ $roomType->type }}</option>
                                                                                    @endforeach
                                                                                </select>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label>Number of Pax</label>
                                                                                <input type="text" name="noOfPax" class="form-control" placeholder="Number of Pax" value="{{ old('noOfPax') }}" required>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label>Allocation</label>
                                                                                <input type="text" name="allocation" class="form-control" placeholder="Allocation" value="{{ old('allocation') }}" required>
                                                                            </div>
                                                                        </div>

                                                                        <div class="row p-3">
                                                                            <div class="col-md-4">
                                                                                <label>Contract Price</label>
                                                                                <input type="text" name="contractPrice" id="contractPrice" class="form-control" placeholder="Contract Price" value="{{ old('contractPrice') }}" required onkeyup="compute(this.id, this.name)">
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label>Markup Percentage</label>
                                                                                <input type="text" name="markupPercentage" id="markupPercentage" class="form-control" placeholder="Markup Percent" value="{{ old('markupPercentage') }}" required onkeyup="compute(this.id, this.name)">
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label>Selling Price</label>
                                                                                <input type="text" name="sellingPrice" class="form-control" placeholder="Selling Price" value="{{ old('sellingPrice') }}" required>
                                                                            </div>
                                                                        </div>
                                                                       
                                                                        <div class="row p-3">
                                                                            <div class="col-md-6">
                                                                                <label>Masaya Points</label>
                                                                                <input type="text" name="masayaPoints" class="form-control" placeholder="Points" value="{{ old('masayaPoints') }}" required>
                                                                            </div>
    
                                                                            <div class="col-md-6">
                                                                                <label>Highlight</label>
                                                                                <input type="text" name="highlight" class="form-control" placeholder="Highlight" value="{{ old('highlight') }}" required>
                                                                            </div>
    
                                                                            {{-- <div class="col-md-4">
                                                                                <label>Status</label>
                                                                                <select name="status" class="form-control" value="{{ old('status') }}" required>
                                                                                    <option value="1">Active</option>
                                                                                    <option value="0">Inactive</option>
                                                                                </select>
                                                                            </div> --}}
                                                                        </div>
                                                                       
                                                                    </div>
                                                                {{-- </div> --}}
                                                            {{-- </div> --}}
                                                        </div> <!-- end col -->
                                                    
                                                    </div> <!-- end row -->

                                                </div> <!-- end col -->
                                            </div> <!-- end row -->

                                        </div> <!-- end col -->
                                    </div> <!-- end row -->

                                    <!-- Buttons -->
                                    <div class="row mt-5">
                                        <div class="col-md-3">
                                            <a href="{{ route('hotel.roomType', ['hotelId' => Crypt::encryptString($id)]) }}" class="btn btn-primary w-100 mb-2" type="button">Back</a>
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
            </div> <!-- container-fluid -->
        </div> <!-- page-content-tab -->
    </div> <!-- page-wrapper -->
@endsection

@section('customPageJS')

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src={{ asset('plugins/repeater/jquery.repeater.min.js') }}></script>

<script>
   
        $(function() {
        $('#datepickerFrom').datepicker();
        $('#datepickerTo').datepicker();
        });

    $(document).ready(function () {
        'use strict';


        window.outerRepeater = $('.outer-repeater').repeater({
            isFirstItemUndeletable: true,
            defaultValues: { 'text-input': 'outer-default' },
            show: function () {
                console.log('outer show');
                $(this).slideDown();
            },
            hide: function (deleteElement) {
                console.log('outer delete');
                $(this).slideUp(deleteElement);
            },
            repeaters: [
                {
                    isFirstItemUndeletable: true,
                    selector: '.inner-repeater',
                    defaultValues: { 'inner-text-input': 'inner-default' },
                    show: function () {
                        console.log('inner show');
                        $(this).slideDown();
                    },
                    hide: function (deleteElement) {
                        console.log('inner delete');
                        $(this).slideUp(deleteElement);
                    },
                
                },

                // {
                //     isFirstItemUndeletable: true,
                //     selector: '.innermost-repeater',
                //     defaultValues: { 'innermost-text-input': 'innermost-default' },
                //     show: function () {
                //         console.log('innermost show');
                //         $(this).slideDown();
                //     },
                //     hide: function (deleteElement) {
                //         console.log('innermost delete');
                //         $(this).slideUp(deleteElement);
                //     },
                    
                // }
        
            ]
        });
    });
    </script>
    
    <script>
        // $('#contractPrice, #markupPercentage').on('keyup', function(){
            // var contractPrice = parseFloat($('#contractPrice').val())
            // var markup = parseFloat($('#markupPercentage').val())
            // // var sellingPrice = 0;

            // if(contractPrice>0 && markup>0)
            // {
                
            //     sellingPrice = contractPrice + (markup/100 * contractPrice)
            // }
            // else
            // {
            //     sellingPrice = contractPrice
            // }

            // $('#sellingPrice').val(sellingPrice)
        // })

        // function compute(id, name)
        // { 
        //     var temp = name.split('[')
        //     var myId = temp[3].split(']')
        //     // console.log(name)

        //     var price = document.getElementByName('outer-group[0][inner-group][`+myId[0]+`][contractPrice]').value
        //     console.log(price)
        // }
    </script>
@endsection