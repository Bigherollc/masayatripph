<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Content;
use App\Models\ContentTranslation;
use Modules\Preference\Models\Language;
use App\Services\GeminiTranslator;
use Modules\Dining\Models\Restaurant;
use App\Models\Hotel;
use App\Models\TermsAndConditions;
use App\Models\TravelPackage;
use App\Models\MerchantTermsAndCondition;
use App\Models\Post;

class ContentTranslationSeeder extends Seeder
{
    public function run()
    {
        $languages = Language::where('is_active', 1)
            ->where('locale', '!=', 'en')
            ->get();

        if ($languages->isEmpty()) {
            $this->command->info('No active languages found for translation.');
            return;
        }

        $translator = new GeminiTranslator();

        // 1. Tours (TravelPackage) - Process First
        $tours = TravelPackage::with('voucher')->get();
        $this->command->info('Processing ' . $tours->count() . ' tours...');
        foreach ($tours as $tour) {
            if (!$tour->voucher) continue;

            $terms = MerchantTermsAndCondition::where('merchantId', $tour->merchantId)->first();
            $termsContent = $terms ? $terms->termsAndConditions : '';

            $inclusions = is_array($tour->voucher->custom_inclusions) ? json_encode($tour->voucher->custom_inclusions) : $tour->voucher->custom_inclusions;
            $exclusions = is_array($tour->voucher->custom_exclusions) ? json_encode($tour->voucher->custom_exclusions) : $tour->voucher->custom_exclusions;

            $this->processContent(
                'tour',
                $tour->id,
                $tour->voucher->voucherName,
                $tour->voucher->description,
                $termsContent,
                $languages,
                $translator,
                [
                    'inclusions' => $inclusions,
                    'exclusions' => $exclusions
                ]
            );
            sleep(1); // Delay to avoid rate limits
        }

        // 2. Restaurants
        $restaurants = Restaurant::all();
        $this->command->info('Processing ' . $restaurants->count() . ' restaurants...');
        foreach ($restaurants as $restaurant) {
            $this->processContent(
                'restaurant',
                $restaurant->id,
                $restaurant->name,
                $restaurant->description,
                $restaurant->termsAndConditions,
                $languages,
                $translator
            );
            sleep(1);
        }

        // 3. Hotels
        $hotels = Hotel::all();
        $this->command->info('Processing ' . $hotels->count() . ' hotels...');
        foreach ($hotels as $hotel) {
            $terms = TermsAndConditions::where('hotelId', $hotel->id)->first();
            $termsContent = $terms ? $terms->termsAndConditions : '';

            // Fetch Cancellation Policy
            $policy = \App\Models\CancellationPolicy::where('hotelId', $hotel->id)->first();
            $policyContent = $policy ? $policy->policy : '';

            $this->processContent(
                'hotel',
                $hotel->id,
                $hotel->hotelName,
                $hotel->description,
                $termsContent,
                $languages,
                $translator,
                [
                    'cancellation_policy' => $policyContent
                ]
            );
            sleep(1);
        }

        // 4. Community (Posts)
        $posts = Post::all();
        $this->command->info('Processing ' . $posts->count() . ' posts...');
        foreach ($posts as $post) {
            $this->processContent(
                'post',
                $post->id,
                $post->title,
                $post->description,
                '', // No terms for posts
                $languages,
                $translator
            );
            sleep(1);
        }
    }

    private function processContent($type, $id, $title, $description, $terms, $languages, $translator, $extraFields = [])
    {
        $data = [
            'request_id' => $id,
            'request_type' => $type,
            'title' => $title,
            'description' => $description,
            'terms_and_conditions' => $terms,
            'language' => 'en',
        ];

        if (isset($extraFields['cancellation_policy'])) {
            $data['cancellation_policy'] = $extraFields['cancellation_policy'];
        }
        if (isset($extraFields['inclusions'])) {
            $data['inclusions'] = $extraFields['inclusions'];
        }
        if (isset($extraFields['exclusions'])) {
            $data['exclusions'] = $extraFields['exclusions'];
        }

        // Check or Create Content
        $content = Content::updateOrCreate(
            [
                'request_id' => $id,
                'request_type' => $type,
            ],
            $data
        );

        foreach ($languages as $lang) {

            try {
                // Ensure values are strings
                $titleVal = $content->title ?? '';
                $descVal = $content->description ?? '';
                $termsVal = $content->terms_and_conditions ?? '';

                $fieldsToTranslate = [
                    'title' => $titleVal,
                    'description' => $descVal,
                    'terms_and_conditions' => $termsVal,
                ];

                if (isset($extraFields['cancellation_policy'])) {
                    $fieldsToTranslate['cancellation_policy'] = $content->cancellation_policy ?? '';
                }
                if (isset($extraFields['inclusions'])) {
                    $fieldsToTranslate['inclusions'] = $content->inclusions ?? '';
                }
                if (isset($extraFields['exclusions'])) {
                    $fieldsToTranslate['exclusions'] = $content->exclusions ?? '';
                }

                // Check if translation exists for this language
                $existingTranslation = ContentTranslation::where('content_id', $content->id)
                    ->where('language', $lang->locale)
                    ->first();

                // If translation exists, decide whether to skip or update
                // For now, if we have new fields like policy/inclusions that might be missing in old translations,
                // we should update if they are missing.
                if ($existingTranslation) {
                    $needsUpdate = false;
                    if (isset($extraFields['cancellation_policy']) && empty($existingTranslation->cancellation_policy)) {
                        $needsUpdate = true;
                    }
                    if (isset($extraFields['inclusions']) && empty($existingTranslation->inclusions)) {
                        $needsUpdate = true;
                    }

                    if (!$needsUpdate) {
                        continue;
                    }
                }

                $translation = $translator->translateFields($fieldsToTranslate, $lang->name);

                $translationData = [
                    'content_id' => $content->id,
                    'language' => $lang->locale,
                    'title' => $translation['title'] ?? $titleVal,
                    'description' => $translation['description'] ?? $descVal,
                    'terms_and_conditions' => $translation['terms_and_conditions'] ?? $termsVal,
                ];

                if (isset($extraFields['cancellation_policy'])) {
                    $translationData['cancellation_policy'] = $translation['cancellation_policy'] ?? ($content->cancellation_policy ?? '');
                }
                if (isset($extraFields['inclusions'])) {
                    $translationData['inclusions'] = $translation['inclusions'] ?? ($content->inclusions ?? '');
                }
                if (isset($extraFields['exclusions'])) {
                    $translationData['exclusions'] = $translation['exclusions'] ?? ($content->exclusions ?? '');
                }

                ContentTranslation::updateOrCreate(
                    [
                        'content_id' => $content->id,
                        'language' => $lang->locale,
                    ],
                    $translationData
                );
            } catch (\Exception $e) {
                $this->command->error("Failed to translate {$type} #{$id} to {$lang->name}: " . $e->getMessage());
            }
        }
    }
}
