@extends('layout')

@section('title', 'Dashboard - Hotel')

@section('customPageCSS')
    <link href={{asset('assets/css/app-material.min.css')}} rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css"/>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Dashboard</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Hotel Dashboard</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>
                <!-- end page title end breadcrumb -->
                <livewire:dashboard::hotel-dashboard />
            </div><!-- container -->

            <footer class="footer text-center text-sm-left">
                &copy; 2023 Voucher Management System <span class="text-muted d-none d-sm-inline-block float-right">Developed by One Over Zero Tech</span>
            </footer><!--end footer-->
        </div>
        <!-- end page content -->
    </div>

    @section('customPageJS')

        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        <script src="{{ URL::asset('assets/pages/overallHotelDashboard.js') }}"></script>
    @endsection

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
        <script type="text/javascript"
                src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        <script src="{{ URL::asset('assets/pages/overallHotelDashboard.js') }}"></script>

        <script>
            const date = new Date();
            $('input[name="dates"]').daterangepicker({
                maxDate: date,
                maxSpan: 14
            });
            $('#dates').on('change', function (event) {
                var tempDate = $('#dates').val().split(' - ')
                var ogStart = new Date(tempDate[0])
                var ogEnd = new Date(tempDate[1])
                var diff = Math.floor((ogEnd - ogStart) / (1000 * 60 * 60 * 24));
                if (diff > 14) {
                    alert("You have reached the maximum date range.")
                    event.preventDefault()
                } else {
                    document.getElementById('filterForm').submit()
                }
            })
        </script>
    @endsection
