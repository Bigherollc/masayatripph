<?php

namespace App\Enums;

enum TransactionPaymentMethods: string
{
    case MASAYA_POINTS = 'Masaya Points';
    case EPIC_POINTS = 'Epic Points';
    case VISA = 'visa';
    case MASTER_CARD = 'master-card';
    case STRIPE = 'Stripe';
    case EWALLET = 'EWALLET';
    case DRAGON_PAY = 'dragonpay';
    case CREDIT_CARD = 'CREDIT_CARD';
}
