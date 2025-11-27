<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GoogleTranslateService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TranslationController extends Controller
{
    private GoogleTranslateService $googleTranslateService;

    public function __construct(GoogleTranslateService $googleTranslateService)
    {
        $this->googleTranslateService = $googleTranslateService;
    }

    /**
     * Translate a single text
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function translate(Request $request): JsonResponse
    {
        $request->validate([
            'text' => 'required|string|max:5000',
            'target_language' => 'required|string|size:2',
            'source_language' => 'sometimes|string|size:2'
        ]);

        try {
            $translatedText = $this->googleTranslateService->translate(
                $request->text,
                $request->target_language,
                $request->source_language ?? 'en'
            );

            return response()->json([
                'success' => true,
                'translated_text' => $translatedText,
                'original_text' => $request->text,
                'source_language' => $request->source_language ?? 'en',
                'target_language' => $request->target_language
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Translation failed: ' . $e->getMessage(),
                'translated_text' => $request->text // Return original text as fallback
            ], 500);
        }
    }

    /**
     * Translate multiple texts at once
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function translateBatch(Request $request): JsonResponse
    {
        $request->validate([
            'texts' => 'required|array|max:1000', // Increased limit since we handle chunking in service
            'texts.*' => 'string|max:5000',
            'target_language' => 'required|string|size:2',
            'source_language' => 'sometimes|string|size:2'
        ]);

        try {
            $translations = $this->googleTranslateService->translateBatch(
                $request->texts,
                $request->target_language,
                $request->source_language ?? 'en'
            );

            return response()->json([
                'success' => true,
                'translations' => $translations,
                'source_language' => $request->source_language ?? 'en',
                'target_language' => $request->target_language
            ]);

        } catch (\Exception $e) {
            // Return original texts as fallback
            $fallbackTranslations = [];
            foreach ($request->texts as $text) {
                $fallbackTranslations[$text] = $text;
            }

            return response()->json([
                'success' => false,
                'message' => 'Batch translation failed: ' . $e->getMessage(),
                'translations' => $fallbackTranslations
            ], 500);
        }
    }

    /**
     * Detect language of given text
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function detectLanguage(Request $request): JsonResponse
    {
        $request->validate([
            'text' => 'required|string|max:5000'
        ]);

        try {
            $detectedLanguage = $this->googleTranslateService->detectLanguage($request->text);

            return response()->json([
                'success' => true,
                'detected_language' => $detectedLanguage,
                'text' => $request->text
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Language detection failed: ' . $e->getMessage(),
                'detected_language' => null
            ], 500);
        }
    }

    /**
     * Get supported languages
     *
     * @return JsonResponse
     */
    public function getSupportedLanguages(): JsonResponse
    {
        try {
            $languages = $this->googleTranslateService->getSupportedLanguages();

            return response()->json([
                'success' => true,
                'languages' => $languages
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get supported languages: ' . $e->getMessage(),
                'languages' => []
            ], 500);
        }
    }
}
