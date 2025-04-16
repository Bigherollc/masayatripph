<?php
namespace App\Exports;

use App\Models\Transaction;
use App\Models\TransactionDeal;
use App\Models\TransactionHotelDetail;
use App\Models\TransactionStatus;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Hotel;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BookingReportExport implements FromCollection, WithHeadings
{
    protected $startDate, $endDate;

    public function __construct($granularity, $startDate, $endDate)
    {
        // $this->reportType = $reportType;
        $this->granularity = $granularity;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Transaction::with('user', 'transactionDeal', 'transactionDeal.transactionHotelDetail','transactionStatus','transactionDeal.transactionHotelDetail.room','transactionDeal.transactionHotelDetail.room.roomType','transactionDeal.transactionHotelDetail.hotel')
            ->whereBetween('orderDate', [$this->startDate, $this->endDate])
            ->get()
            ->map(function ($transaction) {
                $hotelDetail = $transaction->transactionDeal?->first()?->transactionHotelDetail;
                $room = $hotelDetail?->first()?->room;
                $roomType = $room?->first()?->roomType;
                $hotel = $hotelDetail?->first()?->hotel;

                $orderDate = \Carbon\Carbon::parse($transaction->orderDate);
                $cancelledDate = $transaction->cancelledDate ? \Carbon\Carbon::parse($transaction->cancelledDate) : null;

                return [
                    'Hotel' => $hotel?->hotelName ?? 'N/A',
                    'Guest Primary Name' => $transaction->user ? ($transaction->user->firstName . ' ' . $transaction->user->lastName) : '',
                    'Guest Email' => $transaction->user?->email ?? '',
                    'Booking ID' => $transaction->transactionNumber,
                    'Booking Date' => $orderDate->format('Y-m-d'),
                    'Room Type' => $roomType?->type ?? 'N/A',
                    'Check In' => $orderDate->format('Y-m-d'),
                    'Check Out' => $cancelledDate ? $cancelledDate->format('Y-m-d') : 'N/A',
                    'Total Nights' => $cancelledDate ? $cancelledDate->diffInDays($orderDate) : '-',
                    'Rate' => $transaction->unitPrice,
                    'Contract Price' => $room?->contractPrice ?? 'N/A',
                    'Selling Price' => $room?->sellingPrice ?? 'N/A',
                    'Total Charges' => $transaction->totalPrice,
                    'Type of Payment' => $transaction->paymentMethod,
                    'Payment Status' => $transaction->transactionStatus?->transactionStatus ?? 'N/A',
                ];
            });
            
    }

    public function headings(): array
    {
        return [
            'Hotel',
            'Guest Primary Name',
            'Guest Email',
            'Booking ID',
            'Booking Date',
            'Room Type',
            'Check In',
            'Check Out',
            'Total Nights',
            'Rate',
            'Contract Price',
            'Selling Price',
            'Total Charges',
            'Type of Payment',
            'Payment Status',
        ];
    }
}