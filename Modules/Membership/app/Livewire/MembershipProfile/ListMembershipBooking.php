<?php

namespace Modules\Membership\Livewire\MembershipProfile;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\Membership\Models\MembershipPlan;

class ListMembershipBooking extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    public $search = '';
    public $perPage = 10;

    // When search input updates, reset to page 1
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // When perPage dropdown changes, reset to page 1
    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public $columns = [
        ['field' => 'id', 'title' => 'Booking ID'],
        ['field' => 'hotelName', 'title' => 'Hotel Name'],
        ['field' => 'stayPeriod', 'title' => 'Booking Period'],
        ['field' => 'totalPrice', 'title' => 'Amount Charge'],
        ['field' => 'transactionStatus', 'title' => 'Booking Status'],
    ];

    public function render(Request $request)
    {
        if (empty($request->input('dates'))) {
            $startDate = date('m/d/Y', strtotime('monday this week'));
            $endDate = date('m/d/Y', strtotime('sunday this week'));
        } else {
            $filter = explode(' - ', $request->input('dates'));
            $startDate = $filter[0];
            $endDate = $filter[1];
        }


        $data = Transaction::with('user')->with('transactionStatus');
        $trans_type = 'Hotel';
        $data->leftjoin('users', 'users.id', '=', 'transactions.userId')
            ->leftJoin('transactionDeals', 'transactionDeals.transactionId', '=', 'transactions.id')
            ->leftJoin('transactionStatus', 'transactions.transactionStatusId', '=', 'transactionStatus.id')
            ->leftJoin('transactionTypes', 'transactionTypes.id', '=', 'transactionDeals.transactionTypeId')
            ->leftJoin('transactionHotelDetails', 'transactionHotelDetails.transactionDealsId', '=', 'transactionDeals.id')
            ->leftJoin('rooms', 'rooms.id', '=', 'transactionHotelDetails.roomId')
            ->leftJoin('roomTypes', 'roomTypes.id', '=', 'rooms.roomTypeId')
            ->leftJoin('hotels', 'hotels.id', '=', 'transactionHotelDetails.hotelId')
            ->where('transactionTypes.transactionType', $trans_type)
            ->where('transactions.userId', auth()->user()->id)
            ->when($request->has('filterBy'), function ($query) use ($startDate, $endDate, $request) {
                if ($request->get('filterBy') == 'bookingDate') {
                    $query->where('transactions.orderDate', '>=', $startDate)->where('transactions.orderDate', '<=', $endDate);
                } elseif ($request->get('filterBy') == 'stayDate') {
                    $query->where('rooms.date', '>=', $startDate)->where('rooms.date', '<=', $endDate);
                }
            })
            ->when($request->has('paymentStatus') && $request->get('paymentStatus'), function ($query) use ($startDate, $endDate, $request) {
                $query->where('transactions.transactionStatusId', (int)$request->get('paymentStatus'));
            })
            ->orderBy('transactions.created_at', 'desc')
            ->select([
                'transactions.id',
                'transactions.created_at',
                'transactions.paymentMethod',
                'transactions.specialRequest',
                'transactions.totalPrice',
                'transactions.transactionStatusId',
                'transactionStatus.transactionStatus',
                DB::raw('CONCAT(DATE_FORMAT(transactionHotelDetails.checkIn, "%b %e, %Y"), " - ", DATE_FORMAT(transactionHotelDetails.checkOut, "%b %e, %Y")) AS stayPeriod'),                'hotels.hotelName',
                'roomTypes.type as roomType',
                'rooms.date as stayDate',
                DB::raw('CONCAT(users.firstName, " ", users.lastName) AS guestName'),
            ])->groupBy('transactions.id');

        return view('membership::livewire.membership-profile.list-membership-booking', ['data' => $data->paginate($this->perPage)]);
    }

    public function destroy($id)
    {
        MembershipPlan::find($id)->delete();
        session()->flash('success', 'Data deleted successfully.');
    }
}
