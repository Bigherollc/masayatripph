<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank you for your purchase!</title>
</head>
<body> 
    <p>Dear <?php echo e($transaction->userVouchers->first()->user->name ?? 'User'); ?>,</p><br>
    <p>Thank you for your purchase!</p>
    <p>Here is your
        <strong>
            <?php echo e($transaction->userVouchers->first()->voucherRestaurant->name); ?> 
            <?php echo e($transaction->userVouchers->first()->voucherRestaurant->discount_type == 'fixed' 
                ? "{$transaction->currency}{$transaction->userVouchers->first()->voucherRestaurant->discount_value}" 
                : "{$transaction->userVouchers->first()->voucherRestaurant->discount_value}%"); ?> off
        </strong> 
        voucher for <strong><?php echo e($transaction->userVouchers->first()->voucherRestaurant->restaurant->name); ?></strong>.
    </p>
    <p>Please present the QR code below at the restaurant.</p><br>
    <p><strong>Here are your voucher details:</strong></p>
    <p><strong>Voucher Code: </strong><?php echo e($transaction->userVouchers->first()->unique_identifier ?? 'n/a'); ?></p>
    <p><strong>Restaurant Name: </strong><?php echo e($transaction->userVouchers->first()->voucherRestaurant->restaurant->name ?? 'n/a'); ?></p>
    <p><strong>QR Code:</strong></p>
    <div><img src="<?php echo e($qrCodeUrl); ?>" alt="QR Code" /></div><br>
    <p>For any changes or inquiries, please contact us at <?php echo e($supportEmail); ?> or call us at <?php echo e($supportPhoneNumber); ?>.</p>
    <p>Enjoy your meal! 🍽️</p>
    <p>Best regards,</p>
    <p><strong>The Masaya Team</strong></p>
</body>
</html>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/emails/voucher.blade.php ENDPATH**/ ?>