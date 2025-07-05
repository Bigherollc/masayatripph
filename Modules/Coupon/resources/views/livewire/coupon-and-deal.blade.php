@php
    // Helper function to get category translation key
    function getCategoryTranslationKey($categoryName) {
        $categoryMappings = [
            'Hotel' => 'messages.category_hotel',
            'Last Minute Sale' => 'messages.category_last_minute_sale',
            'Membership' => 'messages.category_membership',
            'Coupons' => 'messages.category_coupons',
            'Limited Time Offers' => 'messages.category_limited_time_offers',
            'Special Campaigns' => 'messages.category_special_campaigns',
            'Flash Sales' => 'messages.category_flash_sales',
            'Seasonal Deals' => 'messages.category_seasonal_deals',
            'Holiday Specials' => 'messages.category_holiday_specials',
            'VIP Offers' => 'messages.category_vip_offers',
            'Early Bird' => 'messages.category_early_bird',
        ];
        
        return $categoryMappings[$categoryName] ?? 'messages.category_' . strtolower(str_replace(' ', '_', $categoryName));
    }

    // Helper function to get coupon/deal name translation key
    function getCouponNameTranslationKey($couponName) {
        // Normalize the name for comparison (case-insensitive)
        $normalizedName = strtolower($couponName);
        
        $couponMappings = [
            'flash sale' => 'messages.coupon_flash_sale',
            'hotel hot deals' => 'messages.coupon_hotel_hot_deals',
            'hotel hot deal' => 'messages.coupon_hotel_hot_deals',
            'last minute hotel deals' => 'messages.coupon_last_minute_hotel_deals',
            'weekend getaway' => 'messages.coupon_weekend_getaway',
            'summer special' => 'messages.coupon_summer_special',
            'holiday package' => 'messages.coupon_holiday_package',
            'early bird special' => 'messages.coupon_early_bird_special',
            'vip exclusive' => 'messages.coupon_vip_exclusive',
            'member discount' => 'messages.coupon_member_discount',
            'limited time offer' => 'messages.coupon_limited_time_offer',
        ];
        
        // Check if normalized name exists in our mappings
        $translationKey = $couponMappings[$normalizedName] ?? null;
        
        // If translation key exists, return it, otherwise return original name
        if ($translationKey) {
            return $translationKey;
        }
        
        return $couponName; // Fallback to original name if no translation
    }

    // Helper function to get coupon description translation key
    function getCouponDescriptionTranslationKey($description) {
        $normalizedDesc = strtolower($description);
        
        $descriptionMappings = [
            'flash sale deals for member exclusive program' => 'messages.coupon_desc_flash_sale_member',
            'hotel hot deals for members' => 'messages.coupon_desc_hotel_hot_deals_member',
            'last minute hotel deals for travelers' => 'messages.coupon_desc_last_minute_hotel',
            'weekend getaway packages' => 'messages.coupon_desc_weekend_getaway',
            'summer special offers' => 'messages.coupon_desc_summer_special',
            'holiday package deals' => 'messages.coupon_desc_holiday_package',
            'early bird special discounts' => 'messages.coupon_desc_early_bird_special',
            'vip exclusive member benefits' => 'messages.coupon_desc_vip_exclusive',
            'member discount programs' => 'messages.coupon_desc_member_discount',
            'limited time special offers' => 'messages.coupon_desc_limited_time_offer',
        ];
        
        $translationKey = $descriptionMappings[$normalizedDesc] ?? null;
        
        if ($translationKey) {
            return $translationKey;
        }
        
        return $description; // Fallback to original description
    }

    // Helper function to get button label translation key
    function getButtonLabelTranslationKey($buttonLabel) {
        $normalizedLabel = strtolower($buttonLabel);
        
        $buttonMappings = [
            'claim now' => 'messages.claim_coupon',
            'flash sale' => 'messages.coupon_flash_sale',
            'get deal' => 'messages.get_deal',
            'book now' => 'messages.book_now',
            'view offer' => 'messages.view_offer',
        ];
        
        $translationKey = $buttonMappings[$normalizedLabel] ?? null;
        
        if ($translationKey) {
            return $translationKey;
        }
        
        return $buttonLabel; // Fallback to original label
    }
@endphp

<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h3 class="custom-font-h2 text-start">{{ __('messages.applicable_products') }}</h3>
                <div class="mt-2">
                    @foreach($product_list as $product)
                        <div>
                            <input type="checkbox" wire:model.live.debounce.300ms="filter_products"
                                   value="{{ $product['value'] }}">
                            <label>{{ __('messages.product_' . $product['value']) }}</label>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    <h3 class="custom-font-h2 text-start">{{ __('messages.deals') }}</h3>
                    <div class="mt-2">
                        @foreach($category_list as $category)
                            <div>
                                <input type="checkbox" wire:model.live.debounce.300ms="filter_categories"
                                       value="{{ $category['value'] }}">
                                <label>{{ $category['title'] }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-9 px-4">
        @if (session('success'))
            <div class="col-12 mb-2">

                <div class="alert alert-success alert-dismissible fade p-2 show text-success" role="alert" wire:poll.3s>
                    {{ session('success') }}
                </div>

            </div>
        @endif
        @if(count($data) > 0)
            <div class="row">
                @foreach($data as $item)
                    <div class="col-md-4">
                        <div style="overflow: hidden" class="card mb-4">
                            <img style="height: 13rem; width: 100%; object-fit: cover"
                                 src="{{ getImageResource($item['image'])}}" alt="">
                            <div class="card-body">
                                @php
                                    $translationKey = getCouponNameTranslationKey($item['name']);
                                    $translatedName = ($translationKey !== $item['name']) ? __($translationKey) : $item['name'];
                                    
                                    $descriptionKey = getCouponDescriptionTranslationKey($item['description']);
                                    $translatedDescription = ($descriptionKey !== $item['description']) ? __($descriptionKey) : $item['description'];
                                @endphp
                                <h3 class="custom-font-h2 text-start">{{ $translatedName }}</h3>
                                <div class="mt-2">
                                    <p style="font-size: 14px" class="tw-line-clamp-2">
                                        {{ $translatedDescription }}
                                    </p>
                                </div>
                                <div class="mt-3">
                                    @if($item['button_label'] && $item['button_link'])
                                        @php
                                            $buttonKey = getButtonLabelTranslationKey($item['button_label']);
                                            $translatedButtonLabel = ($buttonKey !== $item['button_label']) ? __($buttonKey) : $item['button_label'];
                                        @endphp                                        
                                        <div>
                                            @if(Auth::check())
                                                <button wire:click="claim({{ $item['id'] }})"
                                                        style="background-color: #f614cd; border-color: #f614cd"
                                                        class="btn btn-primary w-100">
                                                    {{ $translatedButtonLabel }}
                                                </button>
                                            @else
                                                <button data-bs-toggle="modal"
                                                        data-bs-target="#loginModal"
                                                        style="background-color: #f614cd; border-color: #f614cd"
                                                        class="btn btn-primary w-100">
                                                    {{ $translatedButtonLabel }}
                                                </button>
                                            @endif

                                        </div>
                                    @else
                                        <div>
                                            @if(Auth::check())
                                                <button wire:click="claim({{ $item['id'] }})"
                                                        style="background-color: #f614cd; border-color: #f614cd"
                                                        class="btn btn-primary w-100">
                                                    {{ __('messages.claim_coupon') }}
                                                </button>
                                            @else
                                                <button data-bs-toggle="modal"
                                                        data-bs-target="#loginModal"
                                                        style="background-color: #f614cd; border-color: #f614cd"
                                                        class="btn btn-primary w-100">
                                                    {{ __('messages.claim_coupon') }}
                                                </button>
                                            @endif

                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="py-8">
                {{ $data->links() }}
            </div>
        @else
            <div class="row">
                <div class="col d-flex justify-content-center py-20 align-items-center">
                    {{ __('messages.no_coupons_or_deals_available') }}
                </div>
            </div>
        @endif
    </div>
</div>
