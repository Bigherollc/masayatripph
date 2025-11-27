<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title></title>
    <!--[if mso]>
  <noscript>
    <xml>
      <o:OfficeDocumentSettings>
        <o:PixelsPerInch>96</o:PixelsPerInch>
      </o:OfficeDocumentSettings>
    </xml>
  </noscript>
  <![endif]-->

</head>

<body style="margin:0;padding:0; font-size: 16px;">
    <table role="presentation" style="margin: auto; width: 600px; padding: 42px 0 42px 0;">
        <tr>
            <td><img src="<?php echo e($message->embed(public_path() . '/images/masaya-logo.png')); ?>" alt="icon" style="height: 4rem"></td>
            <td>
                <p>Booking No. <b style="font-size:20px;"><?php echo e($mail['transactionNo']); ?></b></p>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <h1>Hey <?php echo e($mail['guestInformation']['firstName']); ?> <?php echo e($mail['guestInformation']['lastName']); ?>! Your booking is confirmed! 🎉</h1>
            </td>

        </tr>
        <tr>
            <td colspan="2">
                <p>
                    We’re excited to let you know that your <b style="color: #F614CD"><?php echo e($mail['voucherDetails']['voucherName']); ?></b> ticket is ready. You’ll find your voucher attached to this email.
                    Be sure to review the redemption
                    details before your
                    adventure.
                </p>
            </td>
        </tr>
        <tr>
            <td style="padding-bottom: 24px; ">
                <p>Happy travels!</p>
            </td>
        </tr>
        <tr>
            <td style="border-top: 1px solid #dcdcdc; padding:15px;">
                <small style="color: #808080">Booking No.</small>
                <p style="margin:0px;"><?php echo e($mail['transactionNo']); ?></p>
            </td>
            <td style="border-top: 1px solid #dcdcdc; padding:15px;">
                <small style="color: #808080">Total Vouchers</small>
                <p style="margin:0px;"><?php echo e($mail['voucherNos'][0]['count']); ?></p>
            </td>
        </tr>
        <?php $__currentLoopData = $mail['voucherNos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucherNo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td style="border-top: 1px solid #dcdcdc; padding:12px;">
                    <small style="color: #808080">Package</small>
                    <p style="margin:0px;"><?php echo e($mail['voucherDetails']['voucherName']); ?></p>
                </td>
                <td style="border-top: 1px solid #dcdcdc; padding:12px;">
                    <small style="color: #808080">Valid Until</small>
                    <p style="margin:0px;"><?php echo e(date('F j, Y', $mail['voucherDetails']['valid Until'])); ?></p>
                </td>

            </tr>
            <tr>
                <td style="padding:12px;">
                    <small style="color: #808080">Location</small>
                    <p style="margin:0px;"><?php echo e($mail['voucherDetails']['city']); ?>, <?php echo e($mail['voucherDetails']['country']); ?></p>
                </td>
                <td style="padding:12px;">
                    <small style="color: #808080">Contact</small>
                    <p style="margin:0px;"><?php echo e($mail['merchantDetails']['contactNo']); ?></p>
                </td>

            </tr>
            <tr>
                <td style="border-bottom: 1px solid #dcdcdc; padding:12px;">
                    <small style="color: #808080">Quantity</small>
                    <p style="margin:0px;">1 Voucher</p>
                </td>
                <td style="border-bottom: 1px solid #dcdcdc; padding:12px;">
                    <small style="color: #808080">Voucher No.</small>
                    <p style="margin:0px; font-size:20px; font-weight: 500;"><?php echo e($voucherNo['voucherNo']); ?></p>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td colspan="2" style="padding:12px;">
                <a href="<?php echo e($mail['voucherLink']); ?>"
                    style="display: block; width: 115px;height: 25px;background: #F614CD;padding: 10px;text-align: center; border-radius: 5px;color: white;font-weight: bold;line-height: 25px; text-decoration: none;">
                    See Vouchers
                </a>
            </td>
        </tr>


        <tr>
            <td colspan="2" style="padding-top: 24px; margin:0;">
                <h3 style="margin:0; color:#F614CD">About this package</h3>
            </td>
        </tr>
        <tr>
            <td colspan="2" style=" padding:12px;">
                <h3 style="margin:8px 0px;">Itinerary</h3>
                <?php echo $mail['travelPackageDetails']['itinerary']; ?>

            </td>
        </tr>
        <tr>
            <td colspan="2" style=" padding:12px;">
                <h3 style="margin:8px 0px;">Inclusion</h3>
                <ul>
                    <?php $__currentLoopData = $mail['inclusions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inclusion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($inclusion['voucherInclusion']['inclusion']); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td colspan="2" style=" padding:12px;">
                <h3 style="margin:8px 0px;">Exclusion</h3>
                <ul>
                    <?php $__currentLoopData = $mail['exclusions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exclusion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($exclusion['voucherExclusion']['exclusion']); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </td>
        </tr>
        <?php if($mail['travelPackageDetails']['accommodation'] != null): ?>
            <tr>
                <td colspan="2" style=" padding:12px;">
                    <h3 style="margin:8px 0px;">Accommodation</h3>
                    <?php echo $mail['travelPackageDetails']['accommodation']; ?>

                </td>
            </tr>
        <?php endif; ?>

        <?php if($mail['travelPackageDetails']['transportation'] != null): ?>
            <tr>
                <td colspan="2" style="border-bottom: 1px solid #dcdcdc; padding:12px 12px 24px 12px;">
                    <h3 style="margin:8px 0px;">Transportation</h3>
                    <?php echo $mail['travelPackageDetails']['transportation']; ?>

                </td>
            </tr>
        <?php endif; ?>
        <tr>
            <td colspan="2" style="border-bottom: 1px solid #dcdcdc; padding:12px;">
                <h3 style="margin:8px 0px;">Booking Condition</h3>
                <?php echo $mail['merchantDetails']['merchantTermsAndConditions'] != null ? $mail['merchantDetails']['merchantTermsAndConditions']['termsAndConditions'] : ''; ?>

            </td>
        </tr>


        <tr>
            <td colspan="2" style="padding-top: 24px; margin:0;">
                <h3 style="margin:0;color:#F614CD">Payment info</h3>
            </td>
        </tr>
        <tr>
            <td style="border-top: 1px solid #dcdcdc; padding:12px;">
                <small style="color: #808080"><?php echo e($mail['paymentMethod']); ?></small>
                <p style="margin:0px;"><?php echo e(substr($mail['paymentReferenceNo'], 0, 2)); ?>****************<?php echo e(substr($mail['paymentReferenceNo'], 18)); ?></p>
            </td>
            <td style="border-top: 1px solid #dcdcdc; padding:12px;">
                <small style="color: #808080">Amount</small>
                <p style="margin:0px; color: #0051FD; font-weight: bold"><?php echo e($mail['currency']); ?> <?php echo e(number_format($mail['amount'], 2)); ?></p>
            </td>
        </tr>
        <tr>
            <td style="border-top: 1px solid #dcdcdc; padding:12px;">
                <small style="color: #808080">Guest Name</small>
                <p style="margin:0px;"><?php echo e($mail['guestInformation']['firstName']); ?> <?php echo e($mail['guestInformation']['lastName']); ?></p>
            </td>
            
            <td style="border-top: 1px solid #dcdcdc; padding:12px;">
                <small style="color: #808080">Desired Date</small>
                <p style="margin:0px;"><?php echo e($mail['desiredDate'] != null ? $mail['desiredDate'] : 'Anytime'); ?></p>
            </td>
        </tr>

        <tr>
            <td style="border-top: 1px solid #dcdcdc; padding:12px;" colspan="2">
                <small style="color: #808080">Special Request.</small>
                <p style="margin:0px;"><?php echo e($mail['specialRequest'] != null ? $mail['specialRequest'] : 'N/A'); ?></p>
            </td>
        </tr>
    </table>


</body>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/email/voucher/customer/confirmTour.blade.php ENDPATH**/ ?>