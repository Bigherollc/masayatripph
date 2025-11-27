<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookingReportExport;
use App\Exports\MasayaReportExport;

class ReportExportController extends Controller
{
    public function export(Request $request)
    {
        $reportType = $request->get('report_type');
        $granularity = $request->get('granularity');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $format = $request->get('format', 'excel');

        if ($granularity === 'yearly') {
            $endDate = now()->toDateString();
        }

        $export = $reportType === 'masaya'
            ? new MasayaReportExport($granularity, $startDate, $endDate)
            : new BookingReportExport($granularity, $startDate, $endDate);

        $fileName = "{$reportType}_report_" . now()->format('Ymd_His') . ($format === 'csv' ? '.csv' : '.xlsx');

        return Excel::download($export, $fileName);
    }
}
?>
