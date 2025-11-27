<?php $masaya = app('App\Services\MasayaServices'); ?>
<?php $__env->startSection('title', 'Masaya Trip - Hotel Checkout'); ?>

<?php $__env->startSection('customPageCSS'); ?>
    <style>
        .breadcrumb .breadcrumb-item+.breadcrumb-item:before {
            content: '|';
            color: #6c757d;
        }
         .cover-image-main {
            height: 10rem;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        .cover-image {
            height: 100%;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }
        .booking-container {
            width: 400px;
            font-family: sans-serif;
            position: relative;
        }

        .booking-content {
            overflow: hidden;
            max-height: 5.2em;
            line-height: 1.8em;
            transition: max-height 0.3s ease;
        }

        input[type="checkbox"].booking-toggle {
            display: none;
        }

        .booking-toggle-label {
            display: inline-block;
            color: blue;
            cursor: pointer;
            margin-top: 5px;
            user-select: none;
        }

        input[type="checkbox"].booking-toggle:checked ~ .booking-content {
            max-height: 1000px;
        }

        input[type="checkbox"].booking-toggle:checked ~ .booking-toggle-label::after {
            content: " See less";
        }

        .booking-toggle-label::after {
            content: " See more";
        }

        /* Hide by default, shown only if JS detects overflow */
        .booking-toggle-label-wrapper {
            display: none;
        }

        .booking-toggle-label-wrapper.show {
            display: inline;
        }
    </style>
  
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-hotel'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/assets/sass/app.scss'], 'build-checkout'); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<section class="trending pt-4 pb-0 bg-grey">
  <div class="container">
      <nav aria-label="breadcrumb" class="d-block mt-4">
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="/hotels/<?php echo e(Crypt::encryptString($hotel['id'])); ?>"><?php echo e($hotel['hotelName']); ?></a></li>
            <li class="breadcrumb-item"><a href="/hotels/room/<?php echo e(Crypt::encryptString($room['id'])); ?>"><?php echo e($room['room_type']['type']); ?></a></li>
            <li class="breadcrumb-item active text-muted" aria-current="page"> <?php echo e($masaya->translate('Checkout')); ?></li>
        </ul>
      </nav>
      <div class="row">          
          <div class="col-lg-7 mb-4" id="app-hotels">
              <checkout :hotel="<?php echo e(json_encode($hotel)); ?>"
                        :transaction="<?php echo e(json_encode($transaction)); ?>"
                        :total_rooms="<?php echo e($noOfRooms); ?>"
                        :total_adults="<?php echo e($adults); ?>"
                        :total_children="<?php echo e($children); ?>"
                        :room_type="<?php echo e(json_encode($room['room_type'])); ?>"
                        :user_masaya_points="<?php echo e(!empty($profile['masaya_points']) ? $profile['masaya_points']['available_points'] : 0); ?>"
                        :masaya_points_payment="<?php echo e($masayaPoints); ?>"
                        :payment_gateways="<?php echo e($payment_gateways); ?>"
                        :auth="<?php echo e(json_encode($user)); ?>"
                        currency="<?php echo e($currency); ?>"
                        >

                  <template #payment-option>
                      <div id="checkout-app">

                          <payment-checkout
                              :membership-discount="<?php echo e(json_encode($membershipDiscount)); ?>"
                              :masaya-purchase-ratio="<?php echo e(json_encode($masayaPurchaseRatio)); ?>"
                              :amount="<?php echo e(json_encode($transaction['totalPrice'])); ?>"
                              :masaya-amount="<?php echo e($masayaPoints); ?>"
                              :masaya-point-balance="<?php echo e(json_encode(auth()->user()->availableMasayaPoints)); ?>"
                              currency="<?php echo e($currency); ?>"
                              :order-id="<?php echo e(json_encode(\Illuminate\Support\Str::random(12))); ?>"
                              :merchant-order-id="<?php echo e(json_encode(now())); ?>"
                              :transaction-id="<?php echo e(json_encode($transaction['id'])); ?>"
                              :payment-methods="<?php echo e(json_encode($payment_methods)); ?>"
                              booking-type="hotel"
                          />
                      </div>
                  </template>
              </checkout>
          </div>

          <div class="col-lg-5 mb-4 ps-ld-4">
              <div class="sidebar-sticky">
                  <div class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4">
                      <h4>Your Booking Details</h4>
                      <div class="trend-full border-b pb-2 mb-2">
                          <div class="row">
                              <div class="col-lg-5 col-md-4">
                                <div id="hotelroomCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
                                  <div class="carousel-inner">
                                      <?php for($x = 0; $x < count($room['room_type']['room_image']); $x++): ?>
                                          <div class="carousel-item <?php if($x == 0): ?> <?php echo e('active'); ?> <?php endif; ?>">
                                              <div class="cover-image-main" style="background-image: url('<?php echo e(str_replace(' ', '%20', getImageResource($room['room_type']['room_image'][$x]['imagePath']))); ?>');"></div>
                                          </div>
                                      <?php endfor; ?>
                                  </div>
                                  <button class="carousel-control-prev" type="button" data-bs-target="#hotelroomCarousel" data-bs-slide="prev">
                                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                      <span class="visually-hidden">Previous</span>
                                  </button>
                                  <button class="carousel-control-next" type="button" data-bs-target="#hotelroomCarousel" data-bs-slide="next">
                                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                      <span class="visually-hidden">Next</span>
                                  </button>
                              </div>
                              </div>
                              <div class="col-lg-7 col-md-8 ps-0">
                                  <div class="trend-content position-relative">
                                      <h5 class="mb-0"><a href="grid-leftfilter.html"><?php echo e($hotel['hotelName']); ?></a></h5>

                                      <div class="rating mb-1">
                                        <span class="fa fa-star <?php if($reviews['average'] >= 1): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span class="fa fa-star <?php if($reviews['average'] >= 2): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span class="fa fa-star <?php if($reviews['average'] >= 3): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span class="fa fa-star <?php if($reviews['average'] >= 4): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <span class="fa fa-star <?php if($reviews['average'] >= 5): ?> <?php echo e('checked'); ?> <?php endif; ?>"></span>
                                        <small>(<?php echo e($noOfReviews > 0 ? $noOfReviews . ' Reviews' : 'No Reviews Yet'); ?>)</small>
                                      </div>
                                      <div class="d-flex align-items-center gap-2">
                                        <img src="<?php echo e(asset('images/hotelsvg/single bed.svg')); ?>" style="height: 14px" alt="single bed">
                                        <small class="text-dark"><?php echo e($room['room_type']['bedConfiguration']); ?></small>
                                      </div>
                                      <div class="d-flex gap-2 text-dark">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="25">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        <small><?php echo e($hotel['address']); ?> <?php echo e($hotel['city']); ?>, <?php echo e($hotel['country']); ?></small>
                                    </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="trend-check border-b pb-1">
                          <div class="row">


                              <div class="col-lg-6">
                                  <div class="trend-check-item bg-grey rounded p-3 mb-2 text-center">
                                      <p class="mb-0">Check In</p>
                                      <h6 class="mb-0"><?php echo e(date('D M d Y', strtotime($room['date']))); ?></h6>
                                      <small><?php echo e(date('g:i A', strtotime($hotel['checkIn']))); ?></small>
                                  </div>
                              </div>
                              <div class="col-lg-6">
                                  <div class="trend-check-item bg-grey rounded p-3 mb-2 text-center">
                                      <p class="mb-0">Check Out</p>
                                      <h6 class="mb-0"><?php echo e(date('D M d Y', strtotime('+' . $nights . ' day' . $room['date']))); ?></h6>
                                      <small><?php echo e(date('g:i A', strtotime($hotel['checkOut']))); ?></small>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="trend-check border-b  my-1">
                          <h6 class="mb-1">Total Length of Stay:  <span class="float-end fw-normal"><?php echo e($nights + 1); ?> <?php echo e(\Str::plural('Day', $nights + 1)); ?>, <?php echo e($nights); ?> <?php echo e(\Str::plural('Night', $nights)); ?></span></h6>
                      </div>
                      <div class="trend-check mt-1">
                          <p class="mb-0">You Selected:</p>
                          <h6 class="mb-0"><?php echo e($room['room_type']['type']); ?>  <span class="float-end fw-normal">
                            <?php echo e($noOfRooms); ?> <?php echo e(\Str::plural('Room', $noOfRooms)); ?>,
                            <?php echo e($adults); ?> <?php echo e(\Str::plural('Adult', $adults)); ?><?php if($children > 0): ?>, <?php echo e($children); ?> <?php echo e(\Str::plural('Children', $children)); ?><?php endif; ?>
                          </span> </h6>
                          
                      </div>

                  </div>
                  <?php if($cancellationPolicy): ?>
                      <div class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4">
                          <h4>How much will it cost to cancel?</h4>
                          <div class="booking-container">
                              <input type="checkbox" id="booking-toggle" class="booking-toggle" />
                              <div class="booking-content" id="booking-content">
                                  <?php if($cancellationPolicy->daysToCancel > 0 && !$cancellationPolicy->isWithCancellationFee): ?>
                                      <span class="text-success">Risk free booking!</span>
                                      Cancel before <?php echo e(now()->addDays($cancellationPolicy->daysToCancel > 0 ? $cancellationPolicy->daysToCancel : 5 )->format('d M Y')); ?> and you'll pay nothing. You can easily cancel or change your booking online for free!
                                  <?php endif; ?>
                                  <?php echo $cancellationPolicy->policy; ?>

                              </div>
                              <span class="booking-toggle-label-wrapper" id="booking-toggle-label-wrapper">
                              <label for="booking-toggle" class="booking-toggle-label"></label>
                            </span>
                          </div>
                      </div>
                  <?php endif; ?>
                  <div class="sidebar-item bg-white rounded box-shadow overflow-hidden p-3 mb-4">
                        <h4>Your Price Summary</h4>

                        <div class="mb-1 text-dark custom-font-h2 pb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" height="22">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46"></path>
                            </svg>
                            You can book this using <b class="theme" id="masaya_point"><?php echo e($masayaPoints); ?> Masaya
                                Points</b>.

                        </div>

                      <table>
                          <tbody>
                              <tr>
                                  <td><?php echo e($noOfRooms); ?> X <?php echo e($room['room_type']['type']); ?></td>
                                  <td class="theme2"><?php echo e($masaya->convert($room['sellingPrice'] * $noOfRooms)); ?></td>
                              </tr>
                              <tr>
                                <td>Number of Nights</td>
                                <td class="theme2"><?php echo e($nights); ?></td>
                            </tr>
                          </tbody>
                          <tfoot class="bg-title">
                              <tr>
                                  <th class="font-weight-bold white">Total</th>
                                  <th class="font-weight-bold white"  id="total_price"><?php echo e($masaya->convert($room['sellingPrice'] * $noOfRooms)); ?></th>
                              </tr>
                          </tfoot>
                      </table>
                  </div>

              </div>
          </div>
      </div>
  </div>
</section>

<?php echo $__env->make('masayapoints::partials.insufficient', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('customPageJS'); ?>
<?php echo e(module_vite('build-hotel', 'resources/assets/js/app.js')); ?>

<?php echo app('Illuminate\Foundation\Vite')(['resources/assets/js/app.js'], 'build-checkout'); ?>
<script>
   window.addEventListener("load", (e) => {
    localStorage.removeItem('totalDiscount')
    localStorage.removeItem('totalVoucher')
   })
    window.addEventListener('DOMContentLoaded', function () {
        const content = document.getElementById('booking-content');
        const labelWrapper = document.getElementById('booking-toggle-label-wrapper');

        if (content.scrollHeight > content.clientHeight) {
            labelWrapper.classList.add('show');
        }
    });

    let hasAppliedDiscount = false;

window.addEventListener('checkoutUpdated', function(event) {
    if (hasAppliedDiscount || event.detail.key !== 'totalDiscount') return;

        const element = document.getElementById("total_price");
        const masayaElement = document.getElementById("masaya_point");
        const masayaValue = parseFloat(localStorage.getItem('discountedMasaya'));
        console.log(masayaValue, 'masaya')

        const rawText = element.textContent || '';
        const numericValue = parseFloat(rawText.replace(/[^\d.-]/g, ''));

        const discount = parseFloat(localStorage.getItem('totalDiscount'));
        const currencyMatch = rawText.match(/[^0-9.,\s-]+/);
        const currencySymbol = currencyMatch ? currencyMatch[0] : '';

        if (!isNaN(discount)) {
            element.textContent = currencySymbol + '' +(numericValue - discount).toFixed(2);
            hasAppliedDiscount = true;
        }

        masayaElement.textContent = `${masayaValue} Masaya Points`;
});
</script>

<?php $__env->stopSection(); ?>


<?php echo $__env->make('hotels::layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Hotels/resources/views/checkout.blade.php ENDPATH**/ ?>