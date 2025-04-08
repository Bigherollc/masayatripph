<?php

namespace App\Imports;


use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Modules\Dining\Models\VoucherRestaurant;

class VoucherRestaurantImport implements ToModel, WithUpserts
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new VoucherRestaurant([
            //
        ]);
    }

    public function uniqueBy()
    {
        return [
            'unique',
        ];
    }
}
