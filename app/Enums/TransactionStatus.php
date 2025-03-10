<?php

namespace App\Enums;

enum TransactionStatus: string
{
    case ADDED_TO_CART = 'Added to Cart';
    case CHECKOUT_UNPAID = 'Checkout / Unpaid';
    case PAID = 'Paid';
    case CANCELLED = 'Cancelled';
    case ADD_TO_LIKES = 'Add to Likes';
    case USED = 'Used';
    case MASAYA_POINT_EARNED = 'Masaya Point Earned';
    case CANCELLED_BY_MASAYA_TEAM = 'Cancelled By Masaya Team';
    case FORFEITED = 'Forfeited';
    case CONFIRMED = 'Confirmed';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
