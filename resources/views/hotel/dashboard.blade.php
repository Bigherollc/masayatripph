@extends('layout')

@section('title', 'Hotel Dashboard')

@section('headerStyle')
<!-- jvectormap -->
<link href="{{ URL::asset('plugins/jvectormap/jquery-jvectormap-2.0.2.css')}}" rel="stylesheet">
@stop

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
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Home</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title mb-4">Hotel Dashboard</h4>
                        @if (Auth::user()->isSuperAdmin())
                        <a href="/hotel" class="previous">&laquo; Back to List of Hotels</a>
                        @endif
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div>
            <!-- end page title end breadcrumb -->
            <div class="row justify-content-center">
                <!-- <div class="col-md-6 col-lg-4">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">
                                <div class="col-8">
                                    <p class="text-dark font-weight-semibold font-14">Customer</p>
                                    <h3 class="my-3">24k</h3>
                                    <p class="mb-0 text-truncate"><span class="text-success"><i class="mdi mdi-trending-up"></i>12</span> New Sign Ups</p>
                                </div>
                                <div class="col-4 align-self-center">
                                    <div class="report-main-icon bg-light-alt">
                                        <i data-feather="users" class="align-self-center icon-dual-pink icon-lg"></i>  
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
                <div class="col-md-6 col-lg-6">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">                                                
                                <div class="col-8">
                                    <p class="text-dark font-weight-semibold font-14">Active Vouchers</p>
                                    <h3 class="my-3">{{$voucherOverview['activeVoucher']}}</h3>
                                    <p class="mb-0 text-truncate"><span class="text-danger"><i class="mdi mdi-trending-down"></i>{{$voucherOverview['inactiveVoucher']}}</span> Inactive</p>
                                </div>
                                <div class="col-4 align-self-center">
                                    <div class="report-main-icon bg-light-alt">
                                        <i data-feather="shopping-bag" class="align-self-center icon-dual-purple icon-lg"></i>  
                                    </div>
                                </div> 
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col--> 
                <div class="col-md-6 col-lg-6">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">
                                <div class="col-8">
                                    <p class="text-dark font-weight-semibold font-14">Sales</p>
                                    <h3 class="my-3">{{$voucherSalesOverview['voucherSalesTotalCount']}}</h3>
                                    <p class="mb-0 text-truncate"><span class="text-success"><i class="mdi mdi-trending-up"></i>{{$voucherSalesOverview['voucherSalesNewCount']}}</span> New Transaction</p>
                                </div>
                                <div class="col-4 align-self-center">
                                    <div class="report-main-icon bg-light-alt">
                                        <i data-feather="credit-card" class="align-self-center icon-dual-warning icon-lg"></i>  
                                    </div>
                                </div> 
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->                               
            </div><!--end row-->
            <div class="row">
                <!-- <div class="col-lg-8">                                                        
                    <div class="card">
                        <div class="card-body">
                        <a href="" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">Users Overview</h4>                                 
                            <div class="">
                                <div id="ana_dash_1" class="apex-charts"></div>
                            </div>  
                        </div>
                        <div class="card-body bg-light-alt chart-report-card">
                            <div class="row d-flex justify-content-between">
                                <div class="col-lg-4">
                                </div>
                                <div class="col-lg-4">
                                    <div class="media">
                                        <div class="report-main-icon bg-card mr-2">
                                            <i data-feather="users" class="align-self-center icon-dual-2"></i>  
                                        </div>                                                                 
                                        <div class="media-body align-self-center text-truncate">
                                            <h4 class="mt-0 mb-0 font-weight-semibold text-dark font-24">140k 
                                                <span class="text-success  font-12 font-weight-normal"><i class="mdi mdi-arrow-up mr-1"></i>21%</span>
                                            </h4> 
                                            <p class="text-dark font-weight-semibold mb-0 font-14">Users</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                </div>
                            </div>
                        </div>            
                    </div>                  
                </div> -->
                
                
                
                <div class="col-lg-4">                            
                    <div class="card">
                        <div class="card-body">
                            <a href="/voucher/list/{{$id}}" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">Vouchers</h4>  
                            <div id="voucher_overview" class="apex-charts"></div>
                            <div class="table-responsive mt-4">
                                <table class="table mb-0">
                                    <thead class="thead-light">
                                    <tr>
                                        <th>Vouchers</th>
                                        <th>Daily</th>
                                        <th>Weekly</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @for ($i = 0; $i < count($voucherOverview['voucherList']); $i++)
                                    <tr>
                                        <th scope="row">{{$voucherOverview['voucherList'][$i]['voucherName']}}</th>
                                        <td>{{$voucherOverview['voucherList'][$i]['dailySales']}}</td>
                                        <td>{{$voucherOverview['voucherList'][$i]['weeklySales']}}</td>
                                        <td>{{$voucherOverview['voucherList'][$i]['totalSales']}}</td>
                                    </tr>
                                    @endfor
                                    {{-- <tr>
                                        <th scope="row">ABC100</th>
                                        <td>10</td>
                                        <td>15</td>
                                        <td>50</td>
                                    </tr>
                                    <tr>
                                        <th scope="row">SALE50</th>
                                        <td>32</td>
                                        <td>70</td>
                                        <td>150</td>                                                 
                                    </tr>
                                    <tr>
                                        <th scope="row">LESS10</th>
                                        <td>4</td>
                                        <td>10</td>
                                        <td>22</td>
                                    </tr> --}}
                                    
                                    </tbody>
                                </table><!--end /table-->
                            </div>
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div><!--end col-->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <a href="/voucherSales/list/{{$id}}" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0 mb-3">Transaction History</h4>
                            <div class="table-responsive browser_users">
                                <table class="table mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="border-top-0">Customer</th>
                                            <th class="border-top-0">Reference No.</th>
                                            <th class="border-top-0">Voucher</th>
                                            <th class="border-top-0">Hotel Attendee</th>
                                            <th class="border-top-0">Date Claimed</th>
                                        </tr><!--end tr-->
                                    </thead>
                                    <tbody>
                                        @foreach ($voucherSales['voucherSales'] as $sales)
                                            <tr>                                                        
                                                <td><i class="fa fa-user mr-2 text-info font-16"></i>{{ $sales['customer']['mobileNumber'] }}</td>
                                                <td>{{ $sales['invoice']['referenceNo'] }}</td>                                   
                                                <td>{{ $sales['voucher']['voucherName'] }}</td>
                                                <td>{{ $sales['user']!=null  ? $sales['user']['firstName'].' '.$sales['user']['lastName']:'--' }}</td>
                                                <td>{{ $sales['claimedDate']!=null ? date('M j, Y', strtotime($sales['claimedDate'])):'--' }}</td>
                                            </tr><!--end tr-->   
                                        @endforeach                            
                                    </tbody>
                                </table> <!--end table-->                                               
                            </div><!--end /div-->
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div>
            </div><!--end row-->
        </div>
    </div>
</div>
<script>
    var activeVoucherPercent = <?php echo json_encode($voucherOverview['activeVoucherPercent']); ?>;
    var inactiveVoucherPercent = <?php echo json_encode($voucherOverview['inactiveVoucherPercent']); ?>;
</script>
@stop

@section('customPageJS')
<script src="{{ URL::asset('plugins/jvectormap/jquery-jvectormap-2.0.2.min.js') }}"></script>
<script src="{{ URL::asset('plugins/jvectormap/jquery-jvectormap-us-aea-en.js') }}"></script>        
<script src="{{ URL::asset('assets/pages/hoteldashboard.js') }}"></script>   
@stop