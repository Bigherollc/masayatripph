<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Voucher</title>
</head>
<body>
    <h1>Thank you for your purchase!</h1>
    
    <p>Here is your 
        <strong>
            {{ $transaction->userVouchers->first()->voucherRestaurant->name }} 
            {{ $transaction->userVouchers->first()->voucherRestaurant->discount_type == 'fixed' 
                ? "{$transaction->currency}{$transaction->userVouchers->first()->voucherRestaurant->discount_value}" 
                : "{$transaction->userVouchers->first()->voucherRestaurant->discount_value}%"
            }} off
        </strong> 
        voucher for <strong>{{ $transaction->userVouchers->first()->voucherRestaurant->restaurant->name }}</strong>.
    </p>

    <p>Please present the QR code below at the restaurant.</p>

    <h1>Your QR Code:</h1>

    <img src="data:image/png;base64,{{ $qrCode }}" alt="QR Code" />

    <p>Enjoy your meal! 🍽️</p>
</body>
</html>
