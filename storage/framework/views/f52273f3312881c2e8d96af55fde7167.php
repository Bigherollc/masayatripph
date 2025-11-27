<?php $__env->startSection('content'); ?>
    <table width="100%" class="email-container" height="100%" cellpadding="0" cellspacing="0" border="0" style="height: 100vh; width: 100%; display: table">
        <tr style="display: table-row; height: 100%;">
            <td  align="center" valign="middle" class="email-padding" style="display: table-cell; vertical-align: middle; padding: 30px;">
                <table cellpadding="0" class="content-padding" cellspacing="0" style="max-width: 700px; width: 100%; background-color: #ffffff;">
                    <tr>
                        <td align="center">
                            <img src="<?php echo new \Illuminate\Support\EncodedHtmlString($message->embed(public_path() . '/images/masaya-logo.png')); ?>" alt="icon" style="height: 4rem;">
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-top: 20px">
                            <p style="padding-top: 20px">Dear <strong><?php echo new \Illuminate\Support\EncodedHtmlString($details['guestName']); ?></strong>,</p>

                            <p style="padding-top: 20px">Thank you for choosing <strong><?php echo new \Illuminate\Support\EncodedHtmlString(config('app.name')); ?></strong> for your travel needs! We are pleased to confirm your booking.</p>

                            <p style="padding-top: 20px"><strong>Here are your reservation details:</strong></p>

                            <table style="width: 100%; margin-bottom: 20px; border: 1px solid #e0e0e0; padding: 10px; vertical-align: top; border-collapse: collapse;">
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Booking ID:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><?php echo new \Illuminate\Support\EncodedHtmlString($details['transactionNumber']); ?></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Hotel Name:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><?php echo new \Illuminate\Support\EncodedHtmlString($details['hotelName']); ?></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Room Details:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><?php echo new \Illuminate\Support\EncodedHtmlString($details['roomType']); ?></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Check-in Date:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><?php echo new \Illuminate\Support\EncodedHtmlString($details['checkIn']); ?></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Check-out Date:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><?php echo new \Illuminate\Support\EncodedHtmlString($details['checkOut']); ?></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Summary of Charges:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><?php echo new \Illuminate\Support\EncodedHtmlString($details['amountPaid']); ?></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Hotel Address:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><?php echo new \Illuminate\Support\EncodedHtmlString($details['location']); ?></td>
                                </tr>
                                <tr>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;"><strong>Policy:</strong></td>
                                    <td style="border: 1px solid #e0e0e0; padding: 10px; vertical-align: top;">
                                        <?php if($details['paymentMethod'] == 'Masaya Points'): ?>
                                            <p>This booking is non-cancellable and non-refundable.</p>
                                        <?php else: ?>
                                            <?php if($details['cancellationFee'] == 0): ?>
                                                <p>You can cancel for FREE until <?php echo new \Illuminate\Support\EncodedHtmlString($details['cancelUntil']); ?> 11:59 PM (PST).</p>
                                            <?php else: ?>
                                                <p>You can cancel until <?php echo new \Illuminate\Support\EncodedHtmlString($details['cancelUntil']); ?> 11:59 PM (PST).</p>
                                                <p>Cancellation Cost: <b><?php echo new \Illuminate\Support\EncodedHtmlString($details['currency']); ?> <?php echo new \Illuminate\Support\EncodedHtmlString(number_format($details['cancellationCost'])); ?></b></p>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>


                            <p style="padding-top: 20px">For any changes or inquiries, please contact us at <strong><?php echo new \Illuminate\Support\EncodedHtmlString($details['hotelEmail']); ?>/<?php echo new \Illuminate\Support\EncodedHtmlString($details['hotelNo']); ?></strong>.</p>

                            <p style="padding-top: 20px">We wish you a wonderful stay and safe travels!</p>

                            <p style="padding-top: 20px">Best regards,<br><strong>The Masaya Team</strong></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table><?php $__env->stopSection(); ?>

<?php echo $__env->make('mail.mail-layout.mail-layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/mail/hotel-booking-confirmation-mail.blade.php ENDPATH**/ ?>