@extends('layout')

@section('title', 'Dashboard')

@section('customPageCSS')
    <link href={{asset('assets/css/app-material.min.css')}} rel="stylesheet" type="text/css" />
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
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Home</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title">Dashboard</h4>
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div>
            <!-- end page title end breadcrumb -->

            <div class="row justify-content-center">

                <div class="col-md-4 col-lg-4">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-8">
                                    <p class="text-dark font-weight-semibold font-14">Hotels</p>
                                    <h3 class="my-3">{{ $hotelOverview['hotelTotalCount'] }}</h3>
                                    <p class="mb-0 text-truncate"><span class="text-success"><i class="mdi mdi-trending-up"></i>{{ $hotelOverview['hotelNewCount'] }}</span> New Hotels</p>
                                </div>
                                <div class="col-4 align-self-center">
                                    <div class="report-main-icon bg-light-alt">
                                        <i data-feather="home" class="align-self-center icon-dual-primary icon-lg"></i>  
                                    </div>
                                </div>            
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col--> 
                <div class="col-md-4 col-lg-4">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">                                                
                                <div class="col-8">
                                    <p class="text-dark font-weight-semibold font-14">Customers</p>
                                    <h3 class="my-3">{{ $customerOverview['customerTotalCount'] }}</h3>
                                    <p class="mb-0 text-truncate"><span class="text-success"><i class="mdi mdi-trending-up"></i>{{ $customerOverview['customerNewCount'] }}</span> New Sign Ups</p>
                                </div>
                                <div class="col-4 align-self-center">
                                    <div class="report-main-icon bg-light-alt">
                                        <i data-feather="users" class="align-self-center icon-dual-purple icon-lg"></i>  
                                    </div>
                                </div> 
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->  
                <div class="col-md-4 col-lg-4">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">                                                
                                <div class="col-8">
                                    <p class="text-dark font-weight-semibold font-14">Vouchers</p>
                                    <h3 class="my-3">{{ $voucherOverview['voucherTotalCount'] }}</h3>
                                    <p class="mb-0 text-truncate"><span class="text-success"><i class="mdi mdi-trending-up"></i>{{ $voucherOverview['voucherNewCount'] }}</span> New vouchers</p>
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
            </div><!--end row-->

            <div class="row justify-content-center">
 
                <div class="col-md-4 col-lg-4">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">                                                
                                <div class="col-8">
                                    <p class="text-dark font-weight-semibold font-14">Rooms</p>
                                    <h3 class="my-3">{{ $roomOverview['roomTotalCount'] }}</h3>
                                    <p class="mb-0 text-truncate"><span class="text-success"><i class="mdi mdi-trending-up"></i>{{ $roomOverview['roomNewCount'] }}</span> New Rooms</p>
                                </div>
                                <div class="col-4 align-self-center">
                                    <div class="report-main-icon bg-light-alt">
                                        <i data-feather="layers" class="align-self-center icon-dual-purple icon-lg"></i>  
                                    </div>
                                </div> 
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->  
                <div class="col-md-4 col-lg-4">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">                                                
                                <div class="col-8">
                                    <p class="text-dark font-weight-semibold font-14">Travel Packages</p>
                                    <h3 class="my-3">{{ $travelPackageOverview['travelPackageTotalCount'] }}</h3>
                                    <p class="mb-0 text-truncate"><span class="text-success"><i class="mdi mdi-trending-up"></i>{{ $travelPackageOverview['travelPackageNewCount'] }}</span> New vouchers</p>
                                </div>
                                <div class="col-4 align-self-center">
                                    <div class="report-main-icon bg-light-alt">
                                        <i data-feather="map" class="align-self-center icon-dual-purple icon-lg"></i>  
                                    </div>
                                </div> 
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col--> 
                <div class="col-md-4 col-lg-4">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">                                                
                                <div class="col-8">
                                    <p class="text-dark font-weight-semibold font-14">Sales</p>
                                    <h3 class="my-3">{{ $transactionOverview['transactionTotalCount'] }}</h3>
                                    <p class="mb-0 text-truncate"><span class="text-success"><i class="mdi mdi-trending-up"></i>{{ $transactionOverview['transactionNewCount'] }}</span> New transactions</p>
                                </div>
                                <div class="col-4 align-self-center">
                                    <div class="report-main-icon bg-light-alt">
                                        <i data-feather="credit-card" class="align-self-center icon-dual-purple icon-lg"></i>  
                                    </div>
                                </div> 
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->                           
            </div><!--end row-->
            <div class="row">
                <div class="col-lg-6">                                                        
                    <div class="card">
                        <div class="card-body">
                        <a href="/hotel" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">Hotel Overview</h4>                                 
                            <div class="">
                                <div id="hotel_overview" class="apex-charts"></div>
                            </div>  
                        </div><!--end card-body--> 
                        <div class="card-body bg-light-alt chart-report-card">
                            <div class="row d-flex justify-content-between">
                                <div class="col-lg-4">
                                </div><!--end col-->
                                <div class="col-lg-4">
                                    <div class="media">
                                        <div class="report-main-icon bg-card mr-2">
                                            <i data-feather="layers" class="align-self-center icon-dual-2"></i>  
                                        </div>                                                                 
                                        <div class="media-body align-self-center text-truncate">
                                            <h4 class="mt-0 mb-0 font-weight-semibold text-dark font-24">{{ $hotelOverview['hotelTotalCount'] }}
                                                <span class="text-success  font-12 font-weight-normal"><i class="mdi mdi-arrow-up mr-1"></i>{{ $hotelOverview['hotelNewCount'] }}</span>
                                            </h4> 
                                            <p class="text-dark font-weight-semibold mb-0 font-14">Hotels</p>
                                        </div><!--end media-body-->
                                    </div><!--end media-->
                                </div><!--end col-->
                                <div class="col-lg-4">
                                </div><!--end col-->
                            </div><!--end row-->
                        </div> <!--end card-body-->                              
                    </div><!--end card-->                            
                </div><!--end col-->
                <div class="col-lg-6">                                                        
                    <div class="card">
                        <div class="card-body">
                        <a href="/customer" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">Customer Overview</h4>                                 
                            <div class="">
                                <div id="customer_overview" class="apex-charts"></div>
                            </div>  
                        </div><!--end card-body--> 
                        <div class="card-body bg-light-alt chart-report-card">
                            <div class="row d-flex justify-content-between">
                                <div class="col-lg-4">
                                </div><!--end col-->
                                <div class="col-lg-4">
                                    <div class="media">
                                        <div class="report-main-icon bg-card mr-2">
                                            <i data-feather="users" class="align-self-center icon-dual-2"></i>  
                                        </div>                                                                 
                                        <div class="media-body align-self-center text-truncate">
                                            <h4 class="mt-0 mb-0 font-weight-semibold text-dark font-24">{{ $customerOverview['customerTotalCount'] }} 
                                                <span class="text-success  font-12 font-weight-normal"><i class="mdi mdi-arrow-up mr-1"></i>{{ $customerOverview['customerNewCount'] }} </span>
                                            </h4> 
                                            <p class="text-dark font-weight-semibold mb-0 font-14">Customers</p>
                                        </div><!--end media-body-->
                                    </div><!--end media-->
                                </div><!--end col-->
                                <div class="col-lg-4">
                                </div><!--end col-->
                            </div><!--end row-->
                        </div> <!--end card-body-->                              
                    </div><!--end card-->                            
                </div><!--end col-->
            </div><!--end row-->
            
            <div class="row">
                <div class="col-lg-4">                            
                    <div class="card">
                        <div class="card-body">
                            <a href="/voucher" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">Travel Packages</h4>  
                            <div id="travel_package_graph" class="apex-charts"></div>
                            <div class="table-responsive mt-4">
                                <table class="table mb-0">
                                    <thead class="thead-light">
                                    <tr>
                                        {{-- <th>Hotels</th> --}}
                                        <th>Paid</th>
                                        <th>Unpaid</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    {{-- @for ($i = 0; $i < count($transactionOverview['hotelVouchers']); $i++) --}}
                                    <tr>
                                        {{-- <th scope="row">{{$voucherOverview['hotelVouchers'][$i]['hotelName']}}</th> --}}
                                        <td>{{ $travelPackageOverview['activeTravelPackageCount'] }}</td>
                                        <td>{{ $travelPackageOverview['inactiveTravelPackageCount'] }}</td>
                                        <td>{{ $travelPackageOverview['activeTravelPackageCount'] + $travelPackageOverview['inactiveTravelPackageCount']  }}</td>
                                    </tr>
                                    {{-- @endfor --}}
                                    </tbody>
                                </table><!--end /table-->
                            </div>
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div><!--end col-->
                <div class="col-lg-8">                                                        
                    <div class="card">
                        <div class="card-body">
                        <a href="/hotel" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">Travel Package Overview</h4>                                 
                            <div class="">
                                <div id="travel_package_overview" class="apex-charts"></div>
                            </div>  
                        </div><!--end card-body--> 
                        <div class="card-body bg-light-alt chart-report-card">
                            <div class="row d-flex justify-content-between">
                                <div class="col-lg-4">
                                </div><!--end col-->
                                <div class="col-lg-4">
                                    <div class="media">
                                        <div class="report-main-icon bg-card mr-2">
                                            <i data-feather="map" class="align-self-center icon-dual-2"></i>  
                                        </div>                                                                 
                                        <div class="media-body align-self-center text-truncate">
                                            <h4 class="mt-0 mb-0 font-weight-semibold text-dark font-24">{{ $hotelOverview['hotelTotalCount'] }}
                                                <span class="text-success  font-12 font-weight-normal"><i class="mdi mdi-arrow-up mr-1"></i>{{ $hotelOverview['hotelNewCount'] }}</span>
                                            </h4> 
                                            <p class="text-dark font-weight-semibold mb-0 font-14">Travel Packages</p>
                                        </div><!--end media-body-->
                                    </div><!--end media-->
                                </div><!--end col-->
                                <div class="col-lg-4">
                                </div><!--end col-->
                            </div><!--end row-->
                        </div> <!--end card-body-->                              
                    </div><!--end card-->                            
                </div><!--end col-->
            </div><!--end row-->
            <div class="row">
                <div class="col-lg-4">                            
                    <div class="card">
                        <div class="card-body">
                            <a href="/voucher" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">Rooms</h4>  
                            <div id="room_graph" class="apex-charts"></div>
                            <div class="table-responsive mt-4">
                                <table class="table mb-0">
                                    <thead class="thead-light">
                                    <tr>
                                        {{-- <th>Hotels</th> --}}
                                        <th>Active</th>
                                        <th>Inactive</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    {{-- @for ($i = 0; $i < count($transactionOverview['hotelVouchers']); $i++) --}}
                                    <tr>
                                        {{-- <th scope="row">{{$voucherOverview['hotelVouchers'][$i]['hotelName']}}</th> --}}
                                        <td>{{ $roomOverview['activeRooms'] }}</td>
                                        <td>{{ $roomOverview['inactiveRooms'] }}</td>
                                        <td>{{ $roomOverview['activeRooms'] + $roomOverview['inactiveRooms']  }}</td>
                                    </tr>
                                    {{-- @endfor --}}
                                    </tbody>
                                </table><!--end /table-->
                            </div>
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div><!--end col-->
                
                <div class="col-lg-8">                                                        
                    <div class="card">
                        <div class="card-body">
                        <a href="/customer" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">Room Overview</h4>                                 
                            <div class="">
                                <div id="room_overview" class="apex-charts"></div>
                            </div>  
                        </div><!--end card-body--> 
                        <div class="card-body bg-light-alt chart-report-card">
                            <div class="row d-flex justify-content-between">
                                <div class="col-lg-4">
                                </div><!--end col-->
                                <div class="col-lg-4">
                                    <div class="media">
                                        <div class="report-main-icon bg-card mr-2">
                                            <i data-feather="layers" class="align-self-center icon-dual-2"></i>  
                                        </div>                                                                 
                                        <div class="media-body align-self-center text-truncate">
                                            <h4 class="mt-0 mb-0 font-weight-semibold text-dark font-24">{{ $roomOverview['roomTotalCount'] }} 
                                                <span class="text-success  font-12 font-weight-normal"><i class="mdi mdi-arrow-up mr-1"></i>{{ $roomOverview['roomNewCount'] }} </span>
                                            </h4> 
                                            <p class="text-dark font-weight-semibold mb-0 font-14">Rooms</p>
                                        </div><!--end media-body-->
                                    </div><!--end media-->
                                </div><!--end col-->
                                <div class="col-lg-4">
                                </div><!--end col-->
                            </div><!--end row-->
                        </div> <!--end card-body-->                              
                    </div><!--end card-->                            
                </div><!--end col-->
            </div>
            <div class="row">
            <div class="col-lg-6">                            
                    <div class="card">
                        <div class="card-body">
                            <a href="/voucher" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">Transactions</h4>  
                            <div id="transaction_overview" class="apex-charts"></div>
                            <div class="table-responsive mt-4">
                                <table class="table mb-0">
                                    <thead class="thead-light">
                                    <tr>
                                        {{-- <th>Hotels</th> --}}
                                        <th>Paid</th>
                                        <th>Unpaid</th>
                                        <th>Cart</th>
                                        <th>Cancelled</th>
                                        <th>Liked</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    {{-- @for ($i = 0; $i < count($transactionOverview['hotelVouchers']); $i++) --}}
                                    <tr>
                                        {{-- <th scope="row">{{$voucherOverview['hotelVouchers'][$i]['hotelName']}}</th> --}}
                                        <td>{{ $transactionOverview['paidTransactions'] }}</td>
                                        <td>{{ $transactionOverview['unpaidTransactions'] }}</td>
                                        <td>{{ $transactionOverview['cartTransactions'] }}</td>
                                        <td>{{ $transactionOverview['cancelledTransactions'] }}</td>
                                        <td>{{ $transactionOverview['likedTransactions'] }}</td>
                                        <td>{{ $transactionOverview['transactionTotalCount'] }}</td>
                                    </tr>
                                    {{-- @endfor --}}
                                    </tbody>
                                </table><!--end /table-->
                            </div>
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div><!--end col-->
                <div class="col-lg-6    ">
                    <div class="card">
                        <div class="card-body">
                            <a href="/voucherSales" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0 mb-3">Transaction History</h4>
                            <div class="table-responsive browser_users">
                                <table class="table mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="border-top-0">Transaction No.</th>
                                            <th class="border-top-0">Customer</th>
                                            <th class="border-top-0">Reference No.</th>
                                            <th class="border-top-0">Payment Status</th>
                                            <th class="border-top-0">Order Date</th>
                                        </tr><!--end tr-->
                                    </thead>
                                    <tbody>
                                        @foreach ($transactionOverview['transactions'] as $transaction)
                                            <tr>
                                                <td>{{ $transaction['transactionNumber'] }}</td>
                                                <td>{{ $transaction['user']['firstName'] }} {{ $transaction['user']['lastName'] }}</td>
                                                <td>{{ $transaction['paymentReferenceNo'] }}</td>
                                                <td>
                                                    @if (!empty($transaction['transaction_status']))
                                                    {{ $transaction['transaction_status']['transactionStatus'] }}
                                                    @endif
                                                    {{-- @if ($transaction['paymentStatus']==1)
                                                        <span style="color: green">Paid</span>
                                                    @else
                                                        <span style="color: red">Unpaid</span>
                                                    @endif --}}
                                                </td>
                                                <td>{{ $transaction['orderDate']!=null ? date('M j, Y', strtotime($transaction['orderDate'])):'--' }}</td>
                                            </tr><!--end tr-->   
                                        @endforeach                                 
                                    </tbody>
                                </table> <!--end table-->                                               
                            </div><!--end /div-->
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div><!--end col-->
            </div><!--end row--> 

        </div><!-- container -->

        <footer class="footer text-center text-sm-left">
            &copy; 2023 Voucher Management System <span class="text-muted d-none d-sm-inline-block float-right">Developed by One Over Zero Tech</span>
        </footer><!--end footer-->
    </div>
    <!-- end page content -->
</div>
<script>
    var months = <?php echo json_encode($hotelOverview['months']); ?>;
    var hotelMonthlyTotalCount = <?php echo json_encode($hotelOverview['hotelMonthlyTotalCount']); ?>;
    var hotelMonthlyNewCount = <?php echo json_encode($hotelOverview['hotelMonthlyNewCount']); ?>;
    var customerMonthlyTotalCount = <?php echo json_encode($customerOverview['customerMonthlyTotalCount']); ?>;
    var customerMonthlyNewCount = <?php echo json_encode($customerOverview['customerMonthlyNewCount']); ?>;
    var activeVoucherPercent = <?php echo json_encode($voucherOverview['activeVoucherPercent']); ?>;
    var inactiveVoucherPercent = <?php echo json_encode($voucherOverview['inactiveVoucherPercent']); ?>;
    var travelPackageMonthlyTotalCount = <?php echo json_encode($travelPackageOverview['travelPackageMonthlyTotalCount']); ?>;
    var travelPackageMonthlyNewCount = <?php echo json_encode($travelPackageOverview['travelPackageMonthlyNewCount']); ?>;
    var activeTravelPackagePercentage = <?php echo json_encode($travelPackageOverview['activePercentage']); ?>;
    var inactiveTravelPackagePercentage = <?php echo json_encode($travelPackageOverview['inactivePercentage']); ?>;
    var roomMonthlyTotalCount = <?php echo json_encode($roomOverview['roomMonthlyTotalCount']); ?>;
    var roomMonthlyNewCount = <?php echo json_encode($roomOverview['roomMonthlyNewCount']); ?>;
    var activeRoomsPercentage = <?php echo json_encode($roomOverview['activeRoomsPercentage']); ?>;
    var inactiveRoomsPercentage = <?php echo json_encode($roomOverview['inactiveRoomsPercentage']); ?>;
    var paidTransactions = <?php echo json_encode($transactionOverview['paidPercentage']); ?>;
    var unpaidTransactions = <?php echo json_encode($transactionOverview['unpaidPercentage']); ?>;
    var cartTransactions = <?php echo json_encode($transactionOverview['cartPercentage']); ?>;
    var cancelledTransactions = <?php echo json_encode($transactionOverview['cancelledPercentage']); ?>;
    var likedTransactions = <?php echo json_encode($transactionOverview['likedPercentage']); ?>;

</script>
<!-- end page-wrapper -->
@endsection

@section('customPageJS')
<script src="{{ URL::asset('assets/pages/admindashboard.js') }}"></script>   
@stop
