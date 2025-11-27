<style>

</style>
<div style="padding: 20px;font-family: Arial, sans-serif; line-height: 1.6; color: #595a59;">
    <div style="text-align: right">
        <img src="<?php echo e(asset('/images/masaya-logo.png')); ?>" style="height: 75px" alt="logo">
    </div>
    <div style="margin-top: 20px">
        <div style="font-size: 25pt; font-weight: 500">
            Receipt
        </div>
        <div>Booking No.: <?php echo e($data['transactionNumber']); ?></div>
        <div>Charge Date: <?php echo e(\Carbon\Carbon::now()->format('l, F j Y')); ?></div>
    </div>
    <div style="margin-top: 20px">
        <table style="width: 100%; margin-bottom: 20px; border: 1px solid #e0e0e0; padding: 10px; vertical-align: top; border-collapse: collapse;">
            <tr>
                <td colspan="2" style="background-color: rgba(239,25,200,0.09);border: 1px solid #e0e0e0; padding: 15px; vertical-align: top; font-weight: 400">Customer Information</td>
            </tr>
            <tr>
                <td colspan="2" style="padding: 15px; vertical-align: top;">
                    <table style="width: 100%;">
                        <tr>
                            <td>Full Name</td>
                            <td><?php echo e($data['guestName']); ?></td>
                        </tr>
                        <tr>
                            <td>Email</td>
                            <td><?php echo e($data['email']); ?></td>
                        </tr>
                    </table>
                </td>
                <td>

                </td>
            </tr>
        </table>
    </div>
    <div style="margin-top: 40px">
        <table style="width: 100%; margin-bottom: 20px; border: 1px solid #e0e0e0; padding: 10px; vertical-align: top; border-collapse: collapse;">
            <tr>
                <td style="background-color: rgba(239,25,200,0.09);border: 1px solid #e0e0e0; padding: 15px; vertical-align: top;">Description</td>
                <td style="background-color: rgba(239,25,200,0.09);border: 1px solid #e0e0e0; padding: 15px; vertical-align: top; text-align: center">Amount</td>
            </tr>
            <tr>
                <td style=" padding: 15px; vertical-align: top;">
                    <table style="width: 100%;">
                        <tr>
                            <td>Hotel Name</td>
                            <td><?php echo e($data['hotelName']); ?></td>
                        </tr>
                        <tr>
                            <td>Room Type</td>
                            <td><?php echo e($data['roomType']); ?></td>
                        </tr>
                        <tr>
                            <td>Period</td>
                            <td><?php echo e($data['checkIn']); ?> - <?php echo e($data['checkOut']); ?></td>
                        </tr>
                    </table>
                </td>
                <td style="border-left: 1px solid #e0e0e0; padding: 15px; vertical-align: top;text-align: right">

                </td>
            </tr>
            <tr>
                <td style="padding: 15px; vertical-align: top;">Total Room Charge</td>
                <td style="border-left: 1px solid #e0e0e0;padding: 15px; vertical-align: top;text-align: right"><?php echo e($data['amountPaid']); ?></td>
            </tr>
            <tr>
                <td style="padding: 15px; vertical-align: top;">Total Extra Charge</td>
                <td style="border-left: 1px solid #e0e0e0;padding: 15px; vertical-align: top;text-align: right">0.00</td>
            </tr>
            <tr>
                <td style="border: 1px solid #e0e0e0;padding: 15px; vertical-align: top;text-align: right">GRAND TOTAL</td>
                <td style="border: 1px solid #e0e0e0;padding: 15px; vertical-align: top;text-align: right"><?php echo e($data['amountPaid']); ?></td>
            </tr>
        </table>
        <p style="margin-top: 20px">This receipt is automatically generated.</p>
    </div>
</div>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/pdf/receipt/booking.blade.php ENDPATH**/ ?>