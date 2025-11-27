<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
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
    <style>
        * {
            font-family: Arial, sans-serif;

        }

        :root {
            color-scheme: light only;
        }

        .container {
            margin: auto;
            width: 100%;
            max-width: 600px;
            text-align: start;
            padding: 24px 0;
        }

        .header {
            text-align: start;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header b {
            color: #0051FD;
        }

        p {
            font-size: 14px;
            font-weight: 400;
            text-align: start
        }

        .body {
            padding: 16px 0;
        }

        .body h2 {
            text-align: start;
            line-height: 120%;
        }

        .body-span {
            display: flex;
            gap: 4px;
            padding: 0 34px;

        }

        .body-sub-span span {

            margin-top: -1rem;
            display: flex;
            gap: 4px;

        }

        .body-span a {
            text-decoration: none;
            color: #0051FD;
            font-weight: 700;
        }

        .body table {
            border: 1px solid #ccc;
            width: 100%;
            border-radius: 16px;
        }

        .body td,
        .body th {
            padding: 0 10px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }

        .body-flex {
            display: flex;
            gap: 4px;
            align-items: center;
        }

        .body-first-col {
            width: 12rem;
        }

        .body-cancellation {
            padding: 6px 24px;
            display: flex;
            justify-content: space-between;
            margin-top: 24px;
            background: rgb(0, 81, 253, 0.2);
            border-radius: 16px;
            color: #0051FD;
        }
    </style>
</head>

<body style="margin:0;padding:0;">
    <table class="container" role="presentation">
        <tr>
            <th class="header">
                <img src="<?php echo e($message->embed(public_path() . '/images/masaya-logo.png')); ?>" alt="icon"
                    style="height: 4rem">
                <p>Booking No. <b><?php echo e($details['transactionNumber']); ?></b></p>
            </th>
        </tr>
        <tr>
            <td class="body">
                <p>This is to inform you that Masaya Admin <b>canceled</b> a booking from <?php echo e($details['firstName']); ?> <?php echo e($details['lastName']); ?>.
                </p>
                <span class="body-sub-span">
                    <a href="" style="text-decoration: none;color:black;">
                        <h2 style="padding-top: 16px;"><?php echo e($details['hotelName']); ?></h2>
                    </a>
                    <span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" width="20">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                        </svg>
                        <p>Please see cancelled booking details below.</p>
                    </span>
                </span>

                <h3>Booking Details</h3>
                <table>
                    <tr>
                        <td class="body-first-col">
                            <span class="body-flex">
                                <b>Room</b>
                            </span>
                        </td>
                        <td>
                            <p><?php echo e($details['roomType']); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="body-first-col">
                            <span class="body-flex">
                                <b>Check-in</b>
                            </span>
                        </td>
                        <td>
                            <p><?php echo e($details['checkIn']); ?> <?php echo e($details['checkInTime']); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="body-first-col">
                            <span class="body-flex">
                                <b>Check-out</b>
                            </span>
                        </td>
                        <td>
                            <p><?php echo e($details['checkOut']); ?> <?php echo e($details['checkOutTime']); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="body-first-col">
                            <span class="body-flex">
                                <b>Reservation</b>
                            </span>
                        </td>
                        <td>
                            <p><?php echo e($details['reservation']); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="body-first-col">
                          <span class="body-flex">
                              <b>Phone</b>
                          </span>
                        </td>
                        <td>
                          <p><?php echo e($details['mobileNo']); ?></p>
                        </td>
                    </tr>
                    <tr>
                      <td class="body-first-col">
                          <span class="body-flex">
                              <b>Email</b>
                          </span>
                      </td>
                      <td>
                        <p><?php echo e($details['email']); ?></p>
                      </td>
                    </tr>
                    <tr>
                      <td class="body-first-col">
                          <span class="body-flex">
                              <b>Reason for Cancellation</b>
                          </span>
                      </td>
                      <td>
                        <p><?php echo e($details['reasonForCancellation']); ?></p>
                      </td>
                    </tr>
                </table>

                <span class="body-cancellation">
                    <h3><b>Cancellation Fee: </b></h3>&nbsp;
                    <?php if($details['cancellationFee'] == 0): ?>
                        <h3> FREE</h3>
                    <?php else: ?>
                        <h3> <?php echo e($details['currency']); ?> <?php echo e(number_format($details['cancellationCost'])); ?></h3>
                    <?php endif; ?>
                </span>
            </td>
        </tr>
    </table>
</body>

</html>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/email/admin/cancel.blade.php ENDPATH**/ ?>