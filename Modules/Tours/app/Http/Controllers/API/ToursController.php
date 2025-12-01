<?php

namespace Modules\Tours\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pages\TravelPackageController;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ActionHistory;
use App\Models\GuestInformation;
use App\Models\Transaction;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionStatus;
use App\Models\TransactionTravelPackageDetail;
use App\Models\TransactionType;
use App\Models\TravelPackage;
use App\Models\TravelPackageImage;
use App\Models\TravelRate;
use App\Models\Voucher;
use App\Models\VoucherCategory;
use App\Models\VoucherImage;
use App\Models\VoucherInclusion;
use App\Models\VoucherPackageExclusion;
use App\Models\VoucherPackageInclusion;
use App\Services\MasayaServices;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Modules\MasayaPoints\Services\MasayaPointsService;
use Modules\PaymentGateways\Services\PaymentGatewayService;
use Modules\Preference\Models\Currency;
use Modules\Tours\Services\BookingService;
use Modules\Tours\Transformers\InclusionResource;
use Modules\Tours\Transformers\TourResource;
use Modules\Tours\Transformers\DetailResource;
use Modules\Tours\Transformers\TransactionResource;

class ToursController extends Controller
{

    public function tourDetails(Request $request, $id)
    {
        try {
            $id = Crypt::decryptString($id);
            $desired_date = $request->has('desired_date')
                ? \Carbon\Carbon::parse($request->desired_date)
                : \Carbon\Carbon::now();

            $tour = TravelPackage::whereHas('voucher')
                ->with([
                    'voucher' => function ($query) {
                        $query->where('status', 1)
                            ->whereDate('validUntil', '>=', date('Y-m-d'));
                    },
                    'merchant.merchantPolicy',
                    'merchant.merchantTermsAndConditions',
                    'voucher.voucherImage',
                    'voucher.packageInclusion.voucherInclusion',
                    'voucher.packageExclusion.voucherExclusion',
                    // 👇 Add dynamic rates eager load for details page
                    'rates' => function ($q) use ($desired_date) {
                        $q->where('date', $desired_date->format('Y-m-d'))
                        ->where('availability', '>', 0);
                    }
                ])
                ->find($id);

            return response()->json([
                'message' => 'success',
                'tour' => new DetailResource($tour)
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }



    public function locations(Request $request)
    {
        try {

            $locations = Voucher::whereHas('travelPackage')
                ->select('country')
                ->groupBy('country')
                ->orderBy('country', 'ASC')
                ->get()->map(function ($location) {
                    // Add a custom value 'status' to each post
                    $location->cities = Voucher::where('country', $location->country)
                        ->distinct()
                        ->pluck('city')
                        ->toArray();

                    return $location;
                });



            return response()->json(['message' => 'success', 'locations' => $locations], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function inclusions(Request $request)
    {
        try {

            $inclusions = VoucherInclusion::where('voucherCategoryId', VoucherCategory::tours())->get();

            return response()->json(['message' => 'success', 'inclusions' => InclusionResource::collection($inclusions)], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // public function search(Request $request)
    // {
    //     try {

    //         $destination = $request->destination;
    //         $desired_date = $request->has('desired_date') ? Carbon::parse($request->desired_date) : Carbon::now();
    //         $pax = $request->pax;
    //         $country = $request->country;
    //         $city = $request->city;
    //         $inclusions = $request->inclusions;
    //         $tour_types = $request->tour_types;
    //         $filters = $request->filters;

    //         // --- Rates logic start ---
    //         $minPrice = (float) $request->input('minPrice', 0);
    //         $maxPrice = (float) $request->input('maxPrice', 0);

    //         $overallPriceRange = TravelRate::selectRaw('MIN(selling_price) as minPrice, MAX(selling_price) as maxPrice')
    //             ->first();

    //         $minPrice = $minPrice > 0 ? $minPrice : ($overallPriceRange->minPrice ?? 0);
    //         $maxPrice = $maxPrice > 0 ? $maxPrice : ($overallPriceRange->maxPrice ?? 999999);
    //         // --- Rates logic end ---

    //         $query = TravelPackage::with(['voucher', 'voucher.packageInclusion', 'voucher.voucherImage'])
    //             ->whereIn('tourCategory', ['domestic', 'international'])
    //             ->whereHas('voucher', function ($q) use ($request, $desired_date, $pax, $country, $city, $inclusions, $destination) {
    //                 $q->whereDate('validUntil', '>=', $desired_date->format('Y-m-d'))
    //                     ->whereDate('validFrom', '<=', $desired_date->format('Y-m-d'))
    //                     ->where('status', 1)
    //                     ->where('quantity', '>', 0);

    //                 // --- Rates availability filter start ---
    //                 $q->whereHas('travelPackage.rates', function ($rateQuery) use ($desired_date) {
    //                     $rateQuery->whereDate('date', $desired_date->format('Y-m-d'))
    //                         ->where('availability', '>', 0);
    //                 });
    //                 // --- Rates availability filter end ---

    //                 $q->when($request->filled('destination'), function ($q) use ($destination) {
    //                     $q->where(function ($q)  use ($destination) {
    //                         $q->orWhere('voucherName', 'LIKE', '%' . $destination . '%')
    //                             ->orWhere('city', 'LIKE', '%' . $destination . '%')
    //                             ->orWhere('country', 'LIKE', '%' . $destination . '%');
    //                     });
    //                 });
    //                 $q->when($request->filled('pax'), function ($q) use ($pax) {
    //                     $q->where('noOfPax', '>=', $pax);
    //                 });
    //                 $q->when($request->filled('inclusions') && count($inclusions) > 0, function ($q) use ($inclusions) {
    //                     $q->whereHas('packageInclusion', function ($query) use ($inclusions) {
    //                         $query->whereIn('voucherInclusionId', $inclusions);
    //                     });
    //                 });
    //                 $q->when($request->filled('country'), function ($q) use ($country) {
    //                     $q->where('country', $country);
    //                 });
    //                 $q->when($request->filled('city'), function ($q) use ($city) {
    //                     $q->where('city', $city);
    //                 });;
    //             })
    //             ->when($request->filled('tour_types') && count($tour_types) > 0, function ($q) use ($tour_types) {
    //                 $q->whereIn('touristCategory', $tour_types);
    //             })
    //             ->when($request->filled('filters') && count($filters) > 0, function ($q) use ($filters) {
    //                 if (in_array('accommodation', $filters)) {
    //                     $q->whereNotNull('accommodation');
    //                 }
    //                 if (in_array('transportations', $filters)) {
    //                     $q->whereNotNull('transportations');
    //                 }
    //             });

    //         // --- Add rates min price eager load ---
    //         $query->with(['rates' => function ($q) use ($desired_date, $minPrice, $maxPrice) {
    //             $q->select('travel_package_id', DB::raw('MIN(selling_price) as min_price'), DB::raw('MIN(points) as points'))
    //                 ->whereDate('date', $desired_date->format('Y-m-d'))
    //                 ->whereBetween('selling_price', [$minPrice, $maxPrice])
    //                 ->where('availability', '>', 0)
    //                 ->groupBy('travel_package_id');
    //         }]);

    //         $tours = $query->paginate(12);

    //         if ($tours->isEmpty()) {
    //             $tours = TravelPackage::with(['voucher', 'voucher.packageInclusion', 'voucher.voucherImage', 'rates' => function ($q) use ($desired_date, $minPrice, $maxPrice) {
    //                 $q->select('travel_package_id', DB::raw('MIN(selling_price) as min_price'), DB::raw('MIN(points) as points'))
    //                     ->whereDate('date', $desired_date->format('Y-m-d'))
    //                     ->whereBetween('selling_price', [$minPrice, $maxPrice])
    //                     ->where('availability', '>', 0)
    //                     ->groupBy('travel_package_id');
    //             }])
    //                 ->where('isFeatured', 1)
    //                 ->whereHas('rates', function ($rateQuery) use ($desired_date) {
    //                     $rateQuery->whereDate('date', $desired_date->format('Y-m-d'))
    //                         ->where('availability', '>', 0);
    //                 })
    //                 ->paginate(12);
    //         }

    //         return response()->json([
    //             'message' => 'success',
    //             'tours' =>  [
    //                 'data' =>  TourResource::collection($tours),
    //                 'current_page' => $tours->currentPage(),
    //                 'per_page' => $tours->perPage(),
    //                 'total' => $tours->total(),
    //                 'last_page' => $tours->lastPage(),
    //                 'next_page_url' => $tours->nextPageUrl(),
    //                 'prev_page_url' => $tours->previousPageUrl(),
    //                 'min_price' => $overallPriceRange->minPrice ?? 0,
    //                 'max_price' => $overallPriceRange->maxPrice ?? 999999,
    //             ]
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }


    public function searchOld(Request $request)
    {
        try {

            $destination = $request->destination;
            $desired_date = $request->has('desired_date') ? Carbon::parse($request->desired_date) : Carbon::now();
            $pax = $request->pax;
            $country = $request->country;
            $city = $request->city;
            $inclusions = $request->inclusions;
            $tour_types = $request->tour_types;
            $filters = $request->filters;

            $query = TravelPackage::with(['voucher','voucher.packageInclusion','voucher.voucherImage'])
                ->whereIn('tourCategory', ['domestic', 'international'])
                ->whereHas('voucher', function ($q) use ($request,$desired_date,$pax,$country,$city,$inclusions,$destination) {
                    $q->whereDate('validUntil', '>=',$desired_date->format('Y-m-d'))
                        ->whereDate('validFrom', '<=', $desired_date->format('Y-m-d'))
                        ->where('status', 1)
                        ->where('quantity', '>', 0);
                    $q->when($request->filled('destination'), function ($q) use($destination) {
                        $q->where(function ($q)  use($destination) {
                            $q->orWhere('voucherName', 'LIKE', '%' . $destination . '%')
                                ->orWhere('city', 'LIKE', '%' . $destination . '%')
                                ->orWhere('country', 'LIKE', '%' . $destination . '%');
                        });
                    });
                    $q->when($request->filled('pax'), function ($q) use($pax) {
                        $q->where('noOfPax','>=',$pax);
                    });
                    $q->when($request->filled('inclusions') && count($inclusions) > 0, function ($q) use($inclusions) {
                        $q->whereHas('packageInclusion', function ($query) use ($inclusions) {
                            $query->whereIn('voucherInclusionId', $inclusions);
                        });
                    });
                    $q->when($request->filled('country'), function ($q) use($country) {
                        $q->where('country', $country);
                    });
                    $q->when($request->filled('city'), function ($q) use($city) {
                        $q->where('city', $city);
                    });;
                })
                ->when($request->filled('tour_types') && count($tour_types) > 0, function ($q) use($tour_types) {
                    $q->whereIn('touristCategory', $tour_types);
                })
                ->when($request->filled('filters') && count($filters) > 0, function ($q) use($filters) {
                    if (in_array('accommodation', $filters)) {
                        $q->whereNotNull('accommodation');
                    }
                    if (in_array('transportations', $filters)) {
                        $q->whereNotNull('transportations');
                    }
                });


            $tours = $query->paginate(12);

            return response()->json([
                'message' => 'success',
                'tours' =>  [
                    'data' =>  TourResource::collection($tours),
                    'current_page' => $tours->currentPage(),
                    'per_page' => $tours->perPage(),
                    'total' => $tours->total(),
                    'last_page' => $tours->lastPage(),
                    'next_page_url' => $tours->nextPageUrl(),
                    'prev_page_url' => $tours->previousPageUrl(),
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function search(Request $request)
    {
        try {
            $destination = $request->destination;
            $desired_date = $request->has('desired_date') ? Carbon::parse($request->desired_date) : Carbon::now();
            $pax = $request->pax;
            $country = $request->countries;
            $city = $request->cities;
            $inclusions = $request->inclusions;
            $tour_types = $request->tour_types;
            $filters = $request->filters;
            $minPrice = $request->input('minPrice', 0);
            $maxPrice = $request->input('maxPrice', 999999);

            $filter_tour_type = $request->filter_tour_type;
            $filter_tour_category = $request->tour_category;

            $vouchers = TravelPackage::pluck('voucherId');

            // Get distinct countries and cities from filtered query (without pagination)
            // $packageIds = (clone $query)->pluck('voucherId');

            // Now, query the Vouchers that belong to these packages and get the distinct countries/cities
            $countries = Voucher::whereIn('id', $vouchers)
                ->distinct()
                ->pluck('country')
                ->filter()
                ->values();

            $cities = Voucher::whereIn('id', $vouchers)
                ->distinct()
                ->pluck('city')
                ->filter()
                ->values();

            $query = TravelPackage::with([
                'voucher',
                'voucher.packageInclusion',
                'voucher.voucherImage',
                // Eager load rates for the desired date
                'rates' => function ($q) use ($desired_date) {
                    $q->where('date', $desired_date->format('Y-m-d'))
                      ->where('availability', '>', 0);
                }
            ])
            ->whereIn('tourCategory', ['domestic', 'international'])
            // Price filtering: Check dynamic rates OR voucher prices
            ->where(function ($q) use ($desired_date, $minPrice, $maxPrice) {
                // Tours with dynamic rates within price range
                $q->whereHas('rates', function ($rateQuery) use ($desired_date, $minPrice, $maxPrice) {
                    $rateQuery->where('date', $desired_date->format('Y-m-d'))
                        ->where('availability', '>', 0)
                        ->whereBetween('selling_price', [$minPrice, $maxPrice]);
                })
                // OR tours without dynamic rates but voucher price within range
                ->orWhereDoesntHave('rates', function ($rateQuery) use ($desired_date) {
                    $rateQuery->where('date', $desired_date->format('Y-m-d'));
                })->whereHas('voucher', function ($voucherQuery) use ($desired_date, $minPrice, $maxPrice) {
                    $voucherQuery->whereDate('validUntil', '>=', $desired_date->format('Y-m-d'))
                        ->whereDate('validFrom', '<=', $desired_date->format('Y-m-d'))
                        ->where('status', 1)
                        ->where('quantity', '>', 0)
                        ->whereBetween('price', [$minPrice, $maxPrice]);
                });
            })
            // Main voucher validation
            ->whereHas('voucher', function ($q) use ($request, $desired_date, $pax, $country, $city, $inclusions, $destination) {
                $q->whereDate('validUntil', '>=', $desired_date->format('Y-m-d'))
                    ->whereDate('validFrom', '<=', $desired_date->format('Y-m-d'))
                    ->where('status', 1)
                    ->where('quantity', '>', 0);

                // Destination search
                $q->when($request->filled('destination'), function ($q) use ($destination) {
                    $q->where(function ($q) use ($destination) {
                        $q->where('voucherName', 'LIKE', '%' . $destination . '%')
                            ->orWhere('city', 'LIKE', '%' . $destination . '%')
                            ->orWhere('country', 'LIKE', '%' . $destination . '%');
                    });
                });

                // Pax filter
                $q->when($request->filled('pax'), function ($q) use ($pax) {
                    $q->where('noOfPax', '>=', $pax);
                });

                // Inclusions filter
                $q->when($request->filled('inclusions') && count($inclusions) > 0, function ($q) use ($inclusions) {
                    $q->whereHas('packageInclusion', function ($query) use ($inclusions) {
                        $query->whereIn('voucherInclusionId', $inclusions);
                    });
                });

                // Country filter
                $q->when($request->filled('countries') && !empty($country), function ($q) use ($country) {
                    $q->whereIn('country', $country);
                });

                // City filter
                $q->when($request->filled('cities') && !empty($city), function ($q) use ($city) {
                    $q->whereIn('city', $city);
                });
            })
            // Tour types filter
            ->when($request->filled('tour_types') && count($tour_types) > 0, function ($q) use ($tour_types) {
                $q->whereIn('touristCategory', $tour_types);
            })
            // Additional filters
            ->when($request->filled('filters') && count($filters) > 0, function ($q) use ($filters) {
                if (in_array('accommodation', $filters)) {
                    $q->whereNotNull('accommodation');
                }
                if (in_array('transportations', $filters)) {
                    $q->whereNotNull('transportations');
                }
            })

            // Tour type and category filter
            ->when($request->filled('filter_tour_type') && count($filter_tour_type) > 0, function ($q) use ($filter_tour_type) {
                $q->whereIn('tour_type', $filter_tour_type);
            })
            ->when($request->filled('tour_category') && count($filter_tour_category) > 0, function ($q) use ($filter_tour_category) {
                $q->whereIn('tour_category', $filter_tour_category);
            });

            $tours = $query->paginate(12);

            return response()->json([
                'message' => 'success',
                'tours' => [
                    'data' => TourResource::collection($tours),
                    'current_page' => $tours->currentPage(),
                    'per_page' => $tours->perPage(),
                    'total' => $tours->total(),
                    'last_page' => $tours->lastPage(),
                    'next_page_url' => $tours->nextPageUrl(),
                    'prev_page_url' => $tours->previousPageUrl(),
                ],
                'filters' => [
                    'countries' => $countries,
                    'cities' => $cities,
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function transactionDetails($id)
    {

        try {

            $id = Crypt::decryptString($id);

            $transaction = Transaction::with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.voucherImage')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantPolicy')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.merchant.merchantTermsAndConditions')
                ->with('guestInformation')
                ->with('user')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageInclusion.voucherInclusion')
                ->with('transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageExclusion.voucherExclusion')
                ->find($id);

            return response()->json(['message' => 'success', 'transaction' => new TransactionResource($transaction)], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function checkoutOld(Request $request)
    {
        try {

            DB::beginTransaction();

            $tour_id = Crypt::decryptString($request->tour_id);
            $total_voucher = $request->total_voucher;
            $pax = $request->pax;
            $travelPackage = TravelPackage::with('voucher')->find($tour_id);


            if (!$travelPackage) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tour not found!'
                ], 500);
            }



            if ($travelPackage->voucher->quantity < $total_voucher) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Quantity exceed the availability of this tour package.'
                ], 500);
            }


            if ($pax > ($total_voucher * $travelPackage->voucher->noOfPax)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Max pax for ' . $total_voucher . ' voucher is ' . ($travelPackage->voucher->noOfPax * $total_voucher) . ' only.'
                ], 500);
            }


            $expiration_date = Carbon::parse($travelPackage->voucher->validUntil);
            $desired_date = Carbon::parse($request->desired_date);
            if ($desired_date->gt($expiration_date)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tour is valid until ' . $expiration_date->format('F d, Y') . ' only!'
                ], 500);
            }

            $totalPrice = $travelPackage->voucher->price * $total_voucher;
            $transaction = Transaction::create([
                'userId' => auth()->user()->id,
                'transactionStatusId' => TransactionStatus::cart(),
                'addedToCart' => Carbon::now(),
                'totalPrice' => $totalPrice,
                'unitPrice' => $travelPackage->voucher->price,
            ]);

            $transactionDeal = TransactionDeal::create([
                'transactionTypeId' => TransactionType::travelPackageTransactionType(),
                'transactionId' => $transaction->id,
            ]);

            // loop to generate x number of vouchers and voucher no
            for ($x = 1; $x <= $total_voucher; $x++) {
                TransactionTravelPackageDetail::create([
                    'travelPackageId' => $travelPackage->id,
                    'voucherNo' => $this->generateVoucherNo(),
                    'transactionDealsId' => $transactionDeal->id,
                    'count' => $total_voucher,
                    'pax' => $pax,
                    'desiredDate' => $desired_date->format('Y-m-d'),
                    'transactionStatusId' => TransactionStatus::cart(),
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Travel Package Transaction Added!',
                'checkout_url' => url('/tours/checkout/' . Crypt::encryptString($transaction->id))
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }


    public function checkout(Request $request)
    {
        try {

            DB::beginTransaction();

            $tour_id = Crypt::decryptString($request->tour_id);
            $total_voucher = $request->total_voucher;
            $pax = $request->pax;
            $desired_date = Carbon::parse($request->desired_date);
            $travelPackage = TravelPackage::with([
                'voucher',
                'rates' => function ($q) use ($desired_date) {
                    $q->where('date', $desired_date->format('Y-m-d'))
                    ->where('availability', '>', 0);
                }
            ])->find($tour_id);


            if (!$travelPackage) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tour not found!'
                ], 500);
            }

            $rate = $travelPackage->rates->first();
            $unitPrice = $rate ? $rate->selling_price : $travelPackage->voucher->price;
            $availableQty = $rate ? $rate->availability : $travelPackage->voucher->quantity;

            if ($availableQty < $total_voucher) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Quantity exceed the availability of this tour package.'
                ], 500);
            }


            if ($pax > ($total_voucher * $travelPackage->voucher->noOfPax)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Max pax for ' . $total_voucher . ' voucher is ' . ($travelPackage->voucher->noOfPax * $total_voucher) . ' only.'
                ], 500);
            }


            $expiration_date = Carbon::parse($travelPackage->voucher->validUntil);
            $desired_date = Carbon::parse($request->desired_date);
            if ($desired_date->gt($expiration_date)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tour is valid until ' . $expiration_date->format('F d, Y') . ' only!'
                ], 500);
            }


            $currency =  session('currency', 'PHP');

            $currency_rate = 1;
            // dd($currency);
            // if ($currency != 'PHP') {
            //     $currencyRate =  Currency::where('code', $currency)->first();
            //         $currency_rate =  $currencyRate->convert_rate;
                
            // }

            $totalPrice = $unitPrice * $total_voucher;

            $masayaServices = new MasayaServices;
            $unitPrice = $masayaServices->convertValue($unitPrice,$currency);
            $totalPrice = $masayaServices->convertValue($totalPrice,$currency);
            $transaction = Transaction::create([
                'userId' => auth()->user()->id,
                'transactionStatusId' => TransactionStatus::cart(),
                'addedToCart' => Carbon::now(),
                'totalPrice' => $totalPrice,
                'unitPrice' => $unitPrice,
                'currency' => $currency,
            ]);

            $transactionDeal = TransactionDeal::create([
                'transactionTypeId' => TransactionType::travelPackageTransactionType(),
                'transactionId' => $transaction->id,
            ]);

            // loop to generate x number of vouchers and voucher no
            for ($x = 1; $x <= $total_voucher; $x++) {
                TransactionTravelPackageDetail::create([
                    'travelPackageId' => $travelPackage->id,
                    'voucherNo' => $this->generateVoucherNo(),
                    'transactionDealsId' => $transactionDeal->id,
                    'count' => $total_voucher,
                    'pax' => $pax,
                    'desiredDate' => $desired_date->format('Y-m-d'),
                    'transactionStatusId' => TransactionStatus::cart(),
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Travel Package Transaction Added!',
                'checkout_url' => url('/tours/checkout/' . Crypt::encryptString($transaction->id))
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function processBooking(Request $request)
    {

        try {


            $id = Crypt::decryptString($request->transaction_id);
            $transaction = Transaction::with(['transactionDeal.transactionTravelPackageDetail.travelPackage.voucher', 'transactionDeal.transactionTravelPackageDetail.travelPackage.rates'])->find($id);

            if (!$transaction) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Transaction not found!'
                ], 500);
            }

            $travel_package_details = $transaction->transactionDeal[0]->transactionTravelPackageDetail[0];
            $voucher = $travel_package_details->travelPackage->voucher;
            if ($voucher->quantity <  $travel_package_details->count) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Quantity exceed the availability of this tour package.'
                ], 500);
            }

            GuestInformation::where('transactionId', $transaction->id)->delete();
            foreach ($request->guest_info as $key => $guest) {
                GuestInformation::create([
                    'transactionId' => $transaction->id,
                    'fullName' => $guest['full_name'],
                    'email' => $guest['email'],
                    'type' =>  'Adult'
                ]);
            }

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => $transaction->userId,
                'action' => 'Save Guest Information',
                'description' => 'Guest Information has been saved.'
            ]);


            $transaction->specialRequest = $request->special_request;
            $transaction->transactionStatusId = TransactionStatus::unpaid();
            $transaction->save();

            $travel_package_details->transactionStatusId =  TransactionStatus::unpaid();
            $travel_package_details->save();


            if ($request->payment_mode == 'masaya_points') {

                $package = $travel_package_details->travelPackage;
                $desiredDate = $travel_package_details->desiredDate;
                $rate = $package->rates->where('date', $desiredDate)->first();
                $unitPoints = $rate ? $rate->points : $voucher->masayaPoints;
                $masaya_points_payment = $unitPoints * $travel_package_details->count;
                $payment_reference_no = Str::random(20);
                $description =  'Deduct ' . $masaya_points_payment . ' points for tour booking (Payment Reference # ' . $payment_reference_no . ')';

                if ((new MasayaPointsService)->deduct($transaction->userId, $masaya_points_payment, $description)) {
                    $transaction->load([
                        'guestInformation',
                        'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageInclusion',
                        'transactionDeal.transactionTravelPackageDetail.travelPackage.voucher.packageExclusion',
                        'transactionDeal.transactionTravelPackageDetail.travelPackage.merchant',
                    ]);

                    // Generate a proper transaction number or use fallback
                    $transactionNumber = $transaction->transactionNumber ?? ('TXN-' . str_pad($transaction->id, 6, '0', STR_PAD_LEFT));

                    // Get customer info (assuming relation user or available fields)
                    $customerEmail = $transaction->user->email ?? $transaction->email ?? 'N/A';
                    $customerMobile = $transaction->user->mobile ?? 'N/A';

                    // Build the email body cleanly
                    $emailBody = [
                        'subject' => 'Masaya Trip: Confirm Voucher Booking - ' . $transactionNumber,
                        'guestInformation' => $transaction->guestInformation,
                        'voucherNos' => $transaction->transactionDeal[0]->transactionTravelPackageDetail,
                        'travelPackageDetails' => $transaction->transactionDeal[0]->transactionTravelPackageDetail[0]->travelPackage,
                        'voucherDetails' => $transaction->transactionDeal[0]->transactionTravelPackageDetail[0]->travelPackage->voucher,
                        'inclusions' => $transaction->transactionDeal[0]->transactionTravelPackageDetail[0]->travelPackage->voucher->packageInclusion,
                        'exclusions' => $transaction->transactionDeal[0]->transactionTravelPackageDetail[0]->travelPackage->voucher->packageExclusion,
                        'merchantDetails' => $transaction->transactionDeal[0]->transactionTravelPackageDetail[0]->travelPackage->merchant,
                        'transactionNo' => $transactionNumber,
                        'paymentMethod' => 'Masaya Points',
                        'amount' => $masaya_points_payment,
                        'currency' => $transaction->currency ?? 'PHP',
                        'paymentReferenceNo' => $payment_reference_no,
                        'specialRequest' => $transaction->specialRequest ?? '',
                        'customerMobile' => $customerMobile,
                        'customerEmail' => $customerEmail,
                        'voucherLink' => env('APP_URL') . '/tourBookingDetail/' . Crypt::encryptString($transaction->id),
                        'desiredDate' => $transaction->transactionDeal[0]->transactionTravelPackageDetail[0]->desiredDate,
                    ];
                    (new BookingService)->paid($transaction, $voucher, $travel_package_details, $payment_reference_no, 'Masaya Points', $masaya_points_payment, 'MP');

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Successfully Booked!'
                    ], 200);
                } else {

                    return response()->json([
                        'status' => 'error',
                        'message' => 'Not enough Masaya Points!'
                    ], 500);
                }
            } else if ($request->payment_mode == 'stripe') {

                $tourImages = array_map(function ($item) {
                    return Storage::url($item['imagePath']);
                }, $voucher->voucherImage->toArray());

                $sessionData = [
                    'line_items' => [[
                        'price_data' => [
                            'currency' => session('currency') ?? 'PHP',
                            'product_data' => [
                                'name' => $voucher->voucherName,
                                'description' => 'Tour Package' . ' on ' . date('D M d Y', strtotime($travel_package_details->desiredDate)) . ' for ' . $travel_package_details->pax . ' pax',
                                'images' => $tourImages,
                            ],
                            'unit_amount' => $transaction->totalPrice * 100, // Convert to cents
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'payment_intent_data' => [
                        'metadata' => [
                            'transaction_id' => $transaction->id,
                            'type' => 'tours'
                        ],
                    ],
                    'success_url' => url('/membership/my-account#bookings'),
                    'cancel_url' => url('/tours/checkout/' . Crypt::encryptString($transaction->id)),
                ];


                $session_id = (new PaymentGatewayService)->striperCheckoutSession($sessionData);

                return response()->json([
                    'status' => 'success',
                    'session_id' => $session_id
                ], 200);
            }
        } catch (\Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generateVoucherNo()
    {
        try {
            $currentYear = date('Y');
            $count = TransactionTravelPackageDetail::where('voucherNo', '!=', null)
                ->whereDate('created_at', '>=', $currentYear . '-01-01')
                ->whereDate('created_at', '<=', ($currentYear) . '-12-31')
                ->get()->count();
            $voucherNo = 'TOUR-' . $currentYear . '-' . sprintf('%04d', $count + 1);

            return $voucherNo;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function generateTransactionNo()
    {
        try {

            $currentYear = date('Y');
            $count = Transaction::with('user')->where('transactionNumber', '!=', null)
                ->where('orderDate', '>=', $currentYear . '-01-01')
                ->where('orderDate', '<=', ($currentYear) . '-12-31')
                ->get()->count();
            $transactionNo = 'MASAYA-' . $currentYear . '-' . sprintf('%04d', $count + 1);

            return response()->json($transactionNo, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
