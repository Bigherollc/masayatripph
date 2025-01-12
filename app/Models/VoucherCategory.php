<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoucherCategory extends Model
{
    use HasFactory;

    protected $table = 'voucherCategories';

    protected $fillable = [
        'category',
        'description',
        'status',
    ];

    public function voucher()
    {
        return $this->hasMany(Voucher::class, 'categoryId', 'id');
    }

    public static function transportation()
    {
        $category = VoucherCategory::where('category', 'Transportation')->first();

        return $category->id;
    }

    public static function tours()
    {
        $category = VoucherCategory::where('category', 'Tours')->first();

        return $category->id;
    }

    public static function dining()
    {
        $dining = VoucherCategory::where('category', 'Dining')->first();

        return $dining->id;
    }
}
