<?php

namespace Modules\Tours\Livewire\Admin;

use App\Models\TravelPackage;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class TourList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $columns = [
        ['field' => 'id', 'title' => 'ID'],
        ['field' => 'category', 'title' => 'Category'],
        ['field' => 'travelName', 'title' => 'Travel Name'],
        ['field' => 'merchantName', 'title' => 'Merchant'],
        ['field' => 'quantity', 'title' => 'Quantity'],
        ['field' => 'noOfPax', 'title' => 'No. of Pax'],
        ['field' => 'validity_period', 'title' => 'Validity Period'],
        ['field' => 'city', 'title' => 'City'],
        ['field' => 'country', 'title' => 'Country'],
    ];

    public $category = null;

    public $subCategory = null;

    public $touristType = null;

    public function mount($category = null, $subCategory = null, $touristType = null)
    {
        $this->category = $category;
        $this->subCategory = $subCategory;
        $this->touristType = $touristType;
    }
    public function destroy($id)
    {
        TravelPackage::where('id', $id)->delete();

        // Flash a success message if you want
        session()->flash('success', 'Package deleted successfully.');

        // Or just refresh pagination to avoid "empty page" issue
        $this->resetPage();
    }

    public function render()
    {
        $data = TravelPackage::query()
            ->leftJoin('merchants', 'merchants.id', '=', 'travelPackages.merchantId')
            ->leftJoin('vouchers', 'vouchers.id', '=', 'travelPackages.voucherId')
            ->where(function ($query) {
                $query->where('vouchers.voucherName', 'like', '%'.$this->search.'%')
                    ->orWhere('merchants.merchantName', 'like', '%'.$this->search.'%')
                    ->orWhere('travelPackages.tourCategory', 'like', '%'.$this->search.'%')
                    ->orWhere('travelPackages.tourSubCategory', 'like', '%'.$this->search.'%')
                    ->orWhere('travelPackages.touristCategory', 'like', '%'.$this->search.'%')
                    ->orWhere('vouchers.city', 'like', '%'.$this->search.'%')
                    ->orWhere('vouchers.country', 'like', '%'.$this->search.'%');
            })
            ->when($this->category, function ($query) {
                $query->where('travelPackages.tourCategory', $this->category);
            })
            ->when($this->subCategory, function ($query) {
                $query->where('travelPackages.tourSubCategory', $this->subCategory);
            })
            ->when($this->touristType, function ($query) {
                $query->where('travelPackages.touristCategory', $this->touristType);
            })
            ->select([
                'vouchers.id',
                'vouchers.voucherName as travelName',
                DB::raw('CONCAT(
                        UPPER(LEFT(travelPackages.tourCategory, 1)), LOWER(SUBSTRING(travelPackages.tourCategory, 2)), " ",
                        UPPER(LEFT(travelPackages.tourSubCategory, 1)), LOWER(SUBSTRING(travelPackages.tourSubCategory, 2)), " - ",
                        UPPER(travelPackages.touristCategory)
                    ) as category'),
                DB::raw('CONCAT(
                    DATE_FORMAT(vouchers.validFrom, "%b %d, %Y"),
                    " to ",
                    DATE_FORMAT(vouchers.validUntil, "%b %d, %Y")
                ) as validity_period'),
                'vouchers.quantity',
                'vouchers.noOfPax',
                'vouchers.city',
                'vouchers.country',
                'merchants.merchantName',
            ])
            ->paginate(10);

        return view('tours::livewire.admin.tour-list', compact('data'));
    }
}
