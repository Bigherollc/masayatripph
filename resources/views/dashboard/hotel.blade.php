@extends('layout')

@section('title', 'Dashboard - Hotel')

@section('customPageCSS')
    <link href={{asset('assets/css/app-material.min.css')}} rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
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

                <div class="col-md-3 col-lg-3">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12 text-center">
                                    <p class="text-dark font-weight-semibold font-16">Total Revenue</p>
                                    <h3 class="my-3 text-primary">₱ {{ number_format($response['totalRevenue']) }}</h3>
                                    <small>Total sales paid with credit/debit card.</small>
                                </div>       
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col--> 
                <div class="col-md-3 col-lg-3">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12 text-center">
                                    <p class="text-dark font-weight-semibold font-16">No. of Expected Guest Today</p>
                                    <h3 class="my-3 text-primary">{{ number_format($response['dailyGuest']) }}</h3>
                                    <small>Number of expected guest checking-in today.</small>
                                </div>       
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col--> 
                <div class="col-md-3 col-lg-3">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12 text-center">
                                    <p class="text-dark font-weight-semibold font-16">Total Bookings</p>
                                    <h3 class="my-3 text-primary">{{ number_format($response['totalBookings']) }}</h3>
                                    <small>Total number of bookings made.</small>
                                </div>       
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col--> 
                <div class="col-md-3 col-lg-3">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12 text-center">
                                    <p class="text-dark font-weight-semibold font-16">Total Room/Night</p>
                                    <h3 class="my-3 text-primary">{{ number_format($response['totalRoomCount']) }}</h3>
                                    <small>Total number of rooms / nights booked.</small>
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
                                <div class="col-12">
                                    <p class="text-dark font-weight-semibold font-16">{{ date('M d, Y') }}</p>
                                    <table class="table font-14">
                                        <tr>
                                            <th>Debit/Credit</th>
                                            <td class="text-primary">₱ {{ number_format($response['dailyRevenue']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Epic Points</th>
                                            <td class="text-primary">{{ number_format($response['dailyEpicRevenue']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Masaya Points</th>
                                            <td class="text-primary">{{ number_format($response['dailyMasayaRevenue']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Bookings</th>
                                            <td class="text-primary">{{ number_format($response['dailyBookings']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Room nights</th>
                                            <td class="text-primary">{{ number_format($response['dailyRoomCount']) }}</td>
                                        </tr>
                                    </table>
                                </div>       
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->
                <div class="col-md-4 col-lg-4">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12">
                                    <p class="text-dark font-weight-semibold font-16">{{ date('F') }}</p>
                                    <table class="table font-14">
                                        <tr>
                                            <th>Debit/Credit</th>
                                            <td class="text-primary">₱ {{ number_format($response['monthlyRevenue']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Epic Points</th>
                                            <td class="text-primary">{{ number_format($response['monthlyEpicRevenue']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Masaya Points</th>
                                            <td class="text-primary">{{ number_format($response['monthlyMasayaRevenue']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Bookings</th>
                                            <td class="text-primary">{{ number_format($response['monthlyBookings']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Room nights</th>
                                            <td class="text-primary">{{ number_format($response['monthlyRoomCount']) }}</td>
                                        </tr>
                                    </table>
                                </div>       
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->
                <div class="col-md-4 col-lg-4">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12">
                                    <p class="text-dark font-weight-semibold font-16">{{ date('Y') }}</p>
                                    <table class="table font-14">
                                        <tr>
                                            <th>Debit/Credit</th>
                                            <td class="text-primary">₱ {{ number_format($response['annualRevenue']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Epic Points</th>
                                            <td class="text-primary">{{ number_format($response['annualEpicRevenue']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Masaya Points</th>
                                            <td class="text-primary">{{ number_format($response['annualMasayaRevenue']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Bookings</th>
                                            <td class="text-primary">{{ number_format($response['annualBookings']) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Room nights</th>
                                            <td class="text-primary">{{ number_format($response['annualRoomCount']) }}</td>
                                        </tr>
                                    </table>
                                </div>           
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->
            </div>
 

            <div class="row justify-content-center">
                <div class="col-lg-12">                                                        
                    <div class="card">
                        <div class="card-body">
                            <form action="/dashboard/hotels" method="get" id="filterForm">
                                <label for="filter">Filter By</label>
                                <input type="text" name="dates" id="dates" class="form-control dates rates-filter" value="{{ $dateRange }}">
                            </form>   
                            <h4 class="header-title mt-0">Daily Revenue</h4>
                            <small>Shows overall daily revenue which divided into 3 payment methods: Credit/Debit, Epic Points and Masaya Points.</small>              
                            <div class="mb-4">
                                <div id="daily_revenue" class="apex-charts"></div>
                            </div> 

                            <h4 class="header-title mt-0">Daily Bookings</h4>
                            <small>Shows a report of bookings made for a specific day.</small>
                            <div class="mb-4">
                                <div id="daily_bookings" class="apex-charts"></div>
                            </div>  

                            <h4 class="header-title mt-0">No. of Rooms Booked on this day</h4>
                            <small>Shows the number of rooms that are booked on this day, whether it is a same day booking or future booking.</small> 
                            <div class="mb-4">
                                <div id="daily_bookingRoomCount" class="apex-charts"></div>
                            </div>

                            <h4 class="header-title mt-0">No. of Rooms Booked for this day</h4>
                            <small>Shows the number of rooms that are booked for a particular day.</small> 
                            <div class="mb-4">
                                <div id="daily_count" class="apex-charts"></div>
                            </div>
                        </div><!--end card-body-->                          
                    </div><!--end card-->                            
                </div><!--end col-->
            </div>

            
            <div class="row justify-content-center">
                <div class="col-lg-12">                                                        
                    <div class="card">
                        <div class="card-body">
                        <a href="/transaction/room" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">Sales Overview</h4>
                            <small>Show monthly sales overview.</small>                                 
                            <div class="">
                                <div id="sales_overview" class="apex-charts"></div>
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
                                            <h4 class="mt-0 mb-0 font-weight-semibold text-dark font-24">
                                                <span class="text-success  font-12 font-weight-normal"><i class="mdi mdi-arrow-up mr-1"></i></span>
                                            </h4> 
                                            <p class="text-dark font-weight-semibold mb-0 font-14">Sales</p>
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

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <a href="/hotel" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">No. of Active and Inactive Hotels</h4>  
                            <div id="hotel_overview" class="apex-charts"></div>
                            <div class="table-responsive mt-4">
                                <table class="table mb-0 font-14 text-center">
                                    <thead class="thead-light">
                                    <tr>
                                        {{-- <th>Hotels</th> --}}
                                        <th>Active</th>
                                        <th>Inactive</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ count($response['active']) }}</td>
                                            <td>{{ count($response['inactive']) }}</td>
                                            {{-- <td>{{ count($response['expiringThisMonth']) }}</td>
                                            <td>{{ count($response['expired']) }}</td> --}}
                                            <td>{{ count($response['active']) + count($response['inactive']) }}</td>
                                        </tr>
                                    </tbody>
                                </table><!--end /table-->
                            </div>
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div> <!--end col-->

                <div class="col-md-6 col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <a href="/hotel" class="float-right text-info">View All</a>
                            <h4 class="header-title mt-0">No. of Expiring and Expired Hotels</h4>  
                            <div id="hotel_expiring_overview" class="apex-charts"></div>
                            <div class="table-responsive mt-4">
                                <table class="table mb-0 font-14 text-center">
                                    <thead class="thead-light">
                                    <tr>
                                        {{-- <th>Hotels</th> --}}
                                        <th>Expiring This Month</th>
                                        <th>Expired</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ count($response['expiringThisMonth']) }}</td>
                                            <td>{{ count($response['expired']) }}</td>
                                            <td>{{ count($response['expiringThisMonth']) + count($response['expired']) }}</td>
                                        </tr>
                                    </tbody>
                                </table><!--end /table-->
                            </div>
                        </div><!--end card-body-->
                    </div><!--end card-->
                </div> <!--end col-->

                
            </div>
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-6">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12">
                                    <p class="text-dark font-weight-semibold font-16">Top Performing Hotels</p>
                                    <table class="table table-bordered text-center font-14">
                                        <thead>
                                            <tr>
                                                <th>Rank</th>
                                                <th>Hotel</th>
                                                <th>No. of Bookings</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @for ($x = 1; $x <= count($response['topHotel']) && $x <= 10; $x++)
                                                <tr>
                                                    <td>{{ $x }}</td>
                                                    <td>{{ $response['topHotel'][$x-1]['hotelName'] }}</td>
                                                    <td>{{ $response['topHotel'][$x-1]['sale'] }}</td>
                                                </tr>
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>       
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->
                <div class="col-md-6 col-lg-6">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12">
                                    <p class="text-dark font-weight-semibold font-16">Least Performing Hotel</p>
                                    <table class="table table-bordered font-14 text-center">
                                        <thead>
                                            <tr>
                                                <th>Rank</th>
                                                <th>Hotel</th>
                                                <th>No. of Bookings</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @for ($x = 1; $x <= count($response['leastHotel']) && $x <= 10; $x++)
                                                <tr>
                                                    <td>{{ $x }}</td>
                                                    <td>{{ $response['leastHotel'][$x-1]['hotelName'] }}</td>
                                                    <td>{{ $response['leastHotel'][$x-1]['sale'] }}</td>
                                                </tr>
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>           
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->
            </div>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-6">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12">
                                    <p class="text-dark font-weight-semibold font-16">Top Performing Cities</p>
                                    <table class="table table-bordered text-center font-14">
                                        <thead>
                                            <tr>
                                                <th>Rank</th>
                                                <th>City</th>
                                                <th>No. of Bookings</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @for ($x = 1; $x <= count($response['topCity']) && $x <= 10; $x++)
                                                <tr>
                                                    <td>{{ $x }}</td>
                                                    <td>{{ $response['topCity'][$x-1]['city'] }}</td>
                                                    <td>{{ $response['topCity'][$x-1]['sale'] }}</td>
                                                </tr>
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>       
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->
                <div class="col-md-6 col-lg-6">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12">
                                    <p class="text-dark font-weight-semibold font-16">Least Performing Cities</p>
                                    <table class="table table-bordered font-14 text-center">
                                        <thead>
                                            <tr>
                                                <th>Rank</th>
                                                <th>City</th>
                                                <th>No. of Bookings</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @for ($x = 1; $x <= count($response['leastCity']) && $x <= 10; $x++)
                                                <tr>
                                                    <td>{{ $x }}</td>
                                                    <td>{{ $response['leastCity'][$x-1]['city'] }}</td>
                                                    <td>{{ $response['leastCity'][$x-1]['sale'] }}</td>
                                                </tr>
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>           
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->
            </div>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-6">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12">
                                    <p class="text-dark font-weight-semibold font-16">Top Performing Countries</p>
                                    <table class="table table-bordered text-center font-14">
                                        <thead>
                                            <tr>
                                                <th>Rank</th>
                                                <th>Country</th>
                                                <th>No. of Bookings</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @for ($x = 1; $x <= count($response['topCountry']) && $x <= 10; $x++)
                                                @if ($x <= 10)
                                                    <tr>
                                                        <td>{{ $x }}</td>
                                                        <td>{{ $response['topCountry'][$x-1]['country'] }}</td>
                                                        <td>{{ $response['topCountry'][$x-1]['sale'] }}</td>
                                                    </tr>
                                                @endif
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>       
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->
                <div class="col-md-6 col-lg-6">
                    <div class="card report-card">
                        <div class="card-body">
                            <div class="row d-flex justify-content-center">    
                                <div class="col-12">
                                    <p class="text-dark font-weight-semibold font-16">Least Performing Countries</p>
                                    <table class="table table-bordered font-14 text-center">
                                        <thead>
                                            <tr>
                                                <th>Rank</th>
                                                <th>Country</th>
                                                <th>No. of Bookings</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @for ($x = 1; $x <= count($response['leastCountry']) && $x <= 10; $x++)
                                                @if ($x <= 10)
                                                    <tr>
                                                        <td>{{ $x }}</td>
                                                        <td>{{ $response['leastCountry'][$x-1]['country'] }}</td>
                                                        <td>{{ $response['leastCountry'][$x-1]['sale'] }}</td>
                                                    </tr>
                                                @endif
                                            @endfor
                                        </tbody>
                                    </table>
                                </div>           
                            </div>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->
            </div>

        </div><!-- container -->

        <footer class="footer text-center text-sm-left">
            &copy; 2023 Voucher Management System <span class="text-muted d-none d-sm-inline-block float-right">Developed by One Over Zero Tech</span>
        </footer><!--end footer-->
    </div>
    <!-- end page content -->
</div>

<script>
    var months = <?php echo json_encode($response['months']); ?>;
    var monthlySales = <?php echo json_encode($response['monthlySales']); ?>;
    var active = <?php echo count($response['active']); ?>;
    var inactive = <?php echo count($response['inactive']); ?>;
    var expiring = <?php echo count($response['expiringThisMonth']); ?>;
    var expired = <?php echo count($response['expired']); ?>;
    var hotels = <?php echo json_encode($response['hotelNames']); ?>;
    var hotelSales = <?php echo json_encode($response['hotelSales']); ?>;
    var dailySales = <?php echo json_encode($response['dailySales']); ?>;
    var dailyEpicSales = <?php echo json_encode($response['dailyEpicSales']); ?>;
    var dailyMasayaSales = <?php echo json_encode($response['dailyMasayaSales']); ?>;
    var dailyBookingsReport = <?php echo json_encode($response['dailyBookingsReport']); ?>;
    var dailyRoomCountReport = <?php echo json_encode($response['dailyRoomCountReport']); ?>;
    var dailyRoomCountBookings = <?php echo json_encode($response['dailyRoomCountBookings']); ?>;
    var monthlyEpicSales = <?php echo json_encode($response['monthlyEpicSales']); ?>;
    var monthlyMasayaSales = <?php echo json_encode($response['monthlyMasayaSales']); ?>;
    var days = <?php echo json_encode($response['days']); ?>;
</script>

@section('customPageJS')

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="{{ URL::asset('assets/pages/overallHotelDashboard.js') }}"></script>   

<script>
    const date = new Date();
    $('input[name="dates"]').daterangepicker({
        maxDate: date,
        maxSpan: 14
    });
    $('#dates').on('change', function(event){
        var tempDate = $('#dates').val().split(' - ')
        var ogStart = new Date(tempDate[0])
        var ogEnd = new Date(tempDate[1])
        var diff = Math.floor((ogEnd - ogStart) / (1000 * 60 * 60 * 24));
        if(diff > 14){
            alert("You have reached the maximum date range.")
            event.preventDefault()
        }else{
            document.getElementById('filterForm').submit()
        }
    })
</script>
@endsection