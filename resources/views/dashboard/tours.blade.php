@extends('layout')

@section('title', 'Dashboard - Tours')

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
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Tour Package Dashboard</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title">Tour Package Dashboard</h4>
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div>
            <!-- end page title end breadcrumb -->

            <livewire:dashboard::tour-package-dashboard/>

        </div><!-- container -->

{{--        <footer class="footer text-center text-sm-left">--}}
{{--            &copy; 2023 Voucher Management System <span class="text-muted d-none d-sm-inline-block float-right">Developed by One Over Zero Tech</span>--}}
{{--        </footer><!--end footer-->--}}
    </div>
    <!-- end page content -->
</div>

<script>
    var months = <?php echo json_encode($response['months']); ?>;
    var monthlySales = <?php echo json_encode($response['monthlySales']); ?>;
    var monthlyEpicSales = <?php echo json_encode($response['monthlyEpicSales']); ?>;
    var monthlyMasayaSales = <?php echo json_encode($response['monthlyMasayaSales']); ?>;
    var days = <?php echo json_encode($response['days']); ?>;
    var dailyRevenueGraph = <?php echo json_encode($response['dailyRevenueGraph']); ?>;
    var dailyEpicRevenueGraph = <?php echo json_encode($response['dailyEpicRevenueGraph']); ?>;
    var dailyMasayaRevenueGraph = <?php echo json_encode($response['dailyMasayaRevenueGraph']); ?>;
    var dailyBookingsGraph = <?php echo json_encode($response['dailyBookingsGraph']); ?>;
    var dailyTourVouchersSoldGraph = <?php echo json_encode($response['dailyTourVouchersSoldGraph']); ?>;
    var totalVouchers = <?php echo json_encode($response['totalVouchers']); ?>;
    var activeVouchers = <?php echo json_encode($response['activeVouchers']); ?>;
    var inactiveVouchers = <?php echo json_encode($response['inactiveVouchers']); ?>;
</script>

@section('customPageJS')

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script src="{{ URL::asset('assets/pages/overallTourDashboard.js') }}"></script>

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
