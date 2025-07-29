import { ref, reactive } from 'vue';
import axios from 'axios';

// Create a global state for translations with dynamic caching
const translations = reactive({});
const isTranslating = ref(false);
const currentLanguage = ref('en');
const translationCount = ref(0);
const cacheEnabled = ref(true);
const maxCacheSize = ref(10000); // Maximum number of cached translations
const cacheStats = reactive({
    totalCached: 0,
    languagePairs: {},
    lastCleanup: null
});

export function useGoogleTranslate() {
    /**
     * Normalize language codes to Google Translate API compatible codes
     * @param {string} languageCode - Language code to normalize
     * @returns {string} - Normalized language code
     */
    const normalizeLanguageCode = (languageCode) => {
        // Language code mapping for common cases
        const languageMap = {
            'fil': 'tl',        // Filipino -> Tagalog
            'filipino': 'tl',   // Filipino -> Tagalog
            'tagalog': 'tl',    // Tagalog -> Tagalog
            'zh-cn': 'zh',      // Chinese Simplified
            'zh-tw': 'zh-TW',   // Chinese Traditional
            'pt-br': 'pt',      // Portuguese Brazil -> Portuguese
            'es-mx': 'es',      // Spanish Mexico -> Spanish
            'en-us': 'en',      // English US -> English
            'en-gb': 'en',      // English GB -> English
        };
        
        const normalized = languageCode.toLowerCase();
        return languageMap[normalized] || languageCode;
    };

    /**
     * Generate cache key for translation
     * @param {string} text - Original text
     * @param {string} targetLanguage - Target language code
     * @param {string} sourceLanguage - Source language code
     * @returns {string} - Cache key
     */
    const generateCacheKey = (text, targetLanguage, sourceLanguage = 'en') => {
        // Normalize language codes for consistent caching
        const normalizedSource = normalizeLanguageCode(sourceLanguage);
        const normalizedTarget = normalizeLanguageCode(targetLanguage);
        return `${normalizedSource}:${normalizedTarget}:${text}`;
    };

    /**
     * Get translation from cache
     * @param {string} text - Original text
     * @param {string} targetLanguage - Target language code
     * @param {string} sourceLanguage - Source language code
     * @returns {string|null} - Cached translation or null
     */
    const getFromCache = (text, targetLanguage, sourceLanguage = 'en') => {
        if (!cacheEnabled.value) return null;
        
        const cacheKey = generateCacheKey(text, targetLanguage, sourceLanguage);
        return translations[cacheKey] || null;
    };

    /**
     * Add translation to cache
     * @param {string} text - Original text
     * @param {string} translatedText - Translated text
     * @param {string} targetLanguage - Target language code
     * @param {string} sourceLanguage - Source language code
     */
    const addToCache = (text, translatedText, targetLanguage, sourceLanguage = 'en') => {
        if (!cacheEnabled.value) return;
        
        const cacheKey = generateCacheKey(text, targetLanguage, sourceLanguage);
        const normalizedSource = normalizeLanguageCode(sourceLanguage);
        const normalizedTarget = normalizeLanguageCode(targetLanguage);
        const languagePair = `${normalizedSource}-${normalizedTarget}`;
        
        // Check if we need to clean up cache
        if (Object.keys(translations).length >= maxCacheSize.value) {
            cleanupCache();
        }
        
        // Add to cache
        translations[cacheKey] = translatedText;
        
        // Update cache stats
        cacheStats.totalCached = Object.keys(translations).length;
        if (!cacheStats.languagePairs[languagePair]) {
            cacheStats.languagePairs[languagePair] = 0;
        }
        cacheStats.languagePairs[languagePair]++;
    };

    /**
     * Clean up cache when it gets too large
     */
    const cleanupCache = () => {
        const keys = Object.keys(translations);
        const deleteCount = Math.floor(keys.length * 0.3); // Remove 30% of oldest entries
        
        // Remove oldest entries (simple FIFO approach)
        for (let i = 0; i < deleteCount; i++) {
            delete translations[keys[i]];
        }
        
        // Update stats
        cacheStats.totalCached = Object.keys(translations).length;
        cacheStats.lastCleanup = new Date().toISOString();
    };
    /**
     * Set the current language
     * @param {string} language - Language code (e.g., 'ko', 'ja', 'zh')
     */
    const setLanguage = (language) => {
        currentLanguage.value = language;
    };

    /**
     * Translate text using Google Translate API via Laravel backend
     * @param {string} text - Text to translate
     * @param {string} targetLanguage - Target language code
     * @param {string} sourceLanguage - Source language code (default: 'en')
     * @returns {Promise<string>} - Translated text
     */
    const translateText = async (text, targetLanguage = currentLanguage.value, sourceLanguage = 'en') => {
        // Normalize language codes
        const normalizedSource = normalizeLanguageCode(sourceLanguage);
        const normalizedTarget = normalizeLanguageCode(targetLanguage);

        // Return original text if target language is the same as source
        if (normalizedTarget === normalizedSource || !text || !text.trim()) {
            return text;
        }

        // Check cache first
        const cached = getFromCache(text, normalizedTarget, normalizedSource);
        if (cached) {
            return cached;
        }

        try {
            isTranslating.value = true;
            
            const response = await axios.post('/api/translate', {
                text: text,
                target_language: normalizedTarget,
                source_language: normalizedSource
            });

            if (response.data && response.data.translated_text) {
                // Increment translation count
                translationCount.value++;
                
                const translatedText = response.data.translated_text;
                
                // Add to cache with persistence
                addToCacheWithPersistence(text, translatedText, normalizedTarget, normalizedSource);
                
                return translatedText;
            }

            // Return original text if no translation found
            return text;

        } catch (error) {
            // Return original text if translation fails
            return text;
        } finally {
            isTranslating.value = false;
        }
    };

    /**
     * Translate multiple texts at once
     * @param {Array<string>} texts - Array of texts to translate
     * @param {string} targetLanguage - Target language code
     * @param {string} sourceLanguage - Source language code (default: 'en')
     * @returns {Promise<Object>} - Object with original text as key and translated text as value
     */
    const translateBatch = async (texts, targetLanguage = currentLanguage.value, sourceLanguage = 'en') => {
        // Normalize language codes
        const normalizedSource = normalizeLanguageCode(sourceLanguage);
        const normalizedTarget = normalizeLanguageCode(targetLanguage);

        if (normalizedTarget === normalizedSource || !texts || texts.length === 0) {
            return texts.reduce((acc, text) => {
                acc[text] = text;
                return acc;
            }, {});
        }

        // Check cache for existing translations
        const results = {};
        const textsToTranslate = [];
        
        texts.forEach(text => {
            const cached = getFromCache(text, normalizedTarget, normalizedSource);
            if (cached) {
                results[text] = cached;
            } else {
                textsToTranslate.push(text);
            }
        });

        // If all texts are cached, return results
        if (textsToTranslate.length === 0) {
            return results;
        }

        // If more than 100 texts to translate, process in chunks
        if (textsToTranslate.length > 100) {
            const newTranslations = await translateInChunks(textsToTranslate, normalizedTarget, normalizedSource);
            return { ...results, ...newTranslations };
        }

        try {
            isTranslating.value = true;
            
            const response = await axios.post('/api/translate/batch', {
                texts: textsToTranslate,
                target_language: normalizedTarget,
                source_language: normalizedSource
            });

            if (response.data && response.data.translations) {
                // Increment translation count by the number of texts translated
                translationCount.value += textsToTranslate.length;
                
                // Add new translations to cache with persistence
                Object.entries(response.data.translations).forEach(([originalText, translatedText]) => {
                    addToCacheWithPersistence(originalText, translatedText, normalizedTarget, normalizedSource);
                });

                // Combine cached results with new translations
                const finalResults = { ...results, ...response.data.translations };
                return finalResults;
            }

            // Return original texts if translation fails
            const fallbackResults = textsToTranslate.reduce((acc, text) => {
                acc[text] = text;
                return acc;
            }, {});
            return { ...results, ...fallbackResults };

        } catch (error) {
            // Return original texts if translation fails
            const fallbackResults = textsToTranslate.reduce((acc, text) => {
                acc[text] = text;
                return acc;
            }, {});
            return { ...results, ...fallbackResults };
        } finally {
            isTranslating.value = false;
        }
    };

    /**
     * Translate texts in chunks of 100 to handle large batches
     * @param {Array<string>} texts - Array of texts to translate
     * @param {string} targetLanguage - Target language code (should already be normalized)
     * @param {string} sourceLanguage - Source language code (should already be normalized)
     * @returns {Promise<Object>} - Object with original text as key and translated text as value
     */
    const translateInChunks = async (texts, targetLanguage, sourceLanguage) => {
        const maxBatchSize = 100;
        const allTranslations = {};
        
        for (let i = 0; i < texts.length; i += maxBatchSize) {
            const chunk = texts.slice(i, i + maxBatchSize);
            
            try {
                const chunkTranslations = await translateSingleChunk(chunk, targetLanguage, sourceLanguage);
                Object.assign(allTranslations, chunkTranslations);
                
                // Small delay between chunks to avoid rate limiting
                if (i + maxBatchSize < texts.length) {
                    await new Promise(resolve => setTimeout(resolve, 100));
                }
            } catch (error) {
                // Add original texts as fallback for failed chunk
                chunk.forEach(text => {
                    allTranslations[text] = text;
                });
            }
        }
        
        return allTranslations;
    };

    /**
     * Translate a single chunk of texts (max 100 items)
     * @param {Array<string>} texts - Array of texts to translate (max 100)
     * @param {string} targetLanguage - Target language code (should already be normalized)
     * @param {string} sourceLanguage - Source language code (should already be normalized)
     * @returns {Promise<Object>} - Object with original text as key and translated text as value
     */
    const translateSingleChunk = async (texts, targetLanguage, sourceLanguage) => {
        try {
            isTranslating.value = true;
            
            const response = await axios.post('/api/translate/batch', {
                texts: texts,
                target_language: targetLanguage,
                source_language: sourceLanguage
            });

            if (response.data && response.data.translations) {
                // Increment translation count by the number of texts translated
                translationCount.value += texts.length;
                
                // Add translations to cache with persistence
                Object.entries(response.data.translations).forEach(([originalText, translatedText]) => {
                    addToCacheWithPersistence(originalText, translatedText, targetLanguage, sourceLanguage);
                });
                
                return response.data.translations;
            }

            // Return original texts if translation fails
            return texts.reduce((acc, text) => {
                acc[text] = text;
                return acc;
            }, {});

        } catch (error) {
            // Return original texts if translation fails
            return texts.reduce((acc, text) => {
                acc[text] = text;
                return acc;
            }, {});
        } finally {
            isTranslating.value = false;
        }
    };

    /**
     * Helper function to generate translation key from text
     * @param {string} text - Original text
     * @returns {string} - Generated key
     */
    const generateTranslationKey = (text) => {
        if (!text) return '';
        
        return text.toLowerCase()
            .replace(/\s+/g, '_')                    // Replace spaces with underscores
            .replace(/[()]/g, '')                    // Remove parentheses
            .replace(/,/g, '')                       // Remove commas
            .replace(/-/g, '_')                      // Replace hyphens with underscores
            .replace(/:/g, '__')                     // Replace colons with double underscore
            .replace(/\./g, '')                      // Remove dots
            .replace(/'/g, '')                       // Remove apostrophes
            .replace(/\//g, '_')                     // Replace slashes with underscore
            .replace(/\[|\]/g, '')                   // Remove square brackets
            .replace(/!/g, '')                       // Remove exclamation marks
            .replace(/&/g, '_and_')                  // Replace & with _and_
            .replace(/\+/g, '_plus_')                // Replace + with _plus_
            .replace(/%/g, '_percent_')              // Replace % with _percent_
            .replace(/@/g, '_at_')                   // Replace @ with _at_
            .replace(/#/g, '_hash_')                 // Replace # with _hash_
            .replace(/\$/g, '_dollar_')              // Replace $ with _dollar_
            .replace(/\*/g, '_star_')                // Replace * with _star_
            .replace(/\^/g, '_caret_')               // Replace ^ with _caret_
            .replace(/~/g, '_tilde_')                // Replace ~ with _tilde_
            .replace(/`/g, '_backtick_')             // Replace ` with _backtick_
            .replace(/\|/g, '_pipe_')                // Replace | with _pipe_
            .replace(/\\/g, '_backslash_')           // Replace \ with _backslash_
            .replace(/"/g, '')                       // Remove double quotes
            .replace(/</g, '_less_than_')            // Replace < with _less_than_
            .replace(/>/g, '_greater_than_')         // Replace > with _greater_than_
            .replace(/\?/g, '_question_')            // Replace ? with _question_
            .replace(/=/g, '_equals_')               // Replace = with _equals_
            .replace(/;/g, '_semicolon_')            // Replace ; with _semicolon_
            .replace(/_+/g, '_')                     // Replace multiple underscores with single
            .replace(/^_|_$/g, '')                   // Remove leading/trailing underscores
            .trim();                                 // Trim any remaining whitespace
    };

    /**
     * Clear translation cache
     */
    const clearCache = () => {
        Object.keys(translations).forEach(key => {
            delete translations[key];
        });
        cacheStats.totalCached = 0;
        cacheStats.languagePairs = {};
    };

    /**
     * Clear cache for specific language pair
     */
    const clearCacheForLanguage = (targetLanguage, sourceLanguage = 'en') => {
        const normalizedSource = normalizeLanguageCode(sourceLanguage);
        const normalizedTarget = normalizeLanguageCode(targetLanguage);
        const languagePair = `${normalizedSource}-${normalizedTarget}`;
        const keysToDelete = Object.keys(translations).filter(key => 
            key.startsWith(`${normalizedSource}:${normalizedTarget}:`)
        );
        
        keysToDelete.forEach(key => {
            delete translations[key];
        });
        
        // Update stats
        cacheStats.totalCached = Object.keys(translations).length;
        delete cacheStats.languagePairs[languagePair];
    };

    /**
     * Reset translation counter
     */
    const resetCounter = () => {
        translationCount.value = 0;
    };

    /**
     * Get debug statistics
     */
    const getCacheStats = () => {
        return {
            cacheSize: Object.keys(translations).length,
            translationCount: translationCount.value,
            languagePairs: { ...cacheStats.languagePairs },
            cacheEnabled: cacheEnabled.value,
            maxCacheSize: maxCacheSize.value,
            lastCleanup: cacheStats.lastCleanup
        };
    };

    /**
     * Enable or disable caching
     */
    const setCacheEnabled = (enabled) => {
        cacheEnabled.value = enabled;
        
        if (!enabled) {
            clearCache();
        }
    };

    /**
     * Set maximum cache size
     */
    const setMaxCacheSize = (size) => {
        maxCacheSize.value = size;
        
        // Clean up if current cache exceeds new limit
        if (Object.keys(translations).length > size) {
            cleanupCache();
        }
    };

    /**
     * Export/import cache for persistence
     */
    const exportCache = () => {
        return {
            translations: { ...translations },
            stats: { ...cacheStats },
            timestamp: new Date().toISOString()
        };
    };

    /**
     * Import cache data
     */
    const importCache = (cacheData) => {
        if (cacheData && cacheData.translations) {
            // Clear existing cache
            clearCache();
            
            // Import translations
            Object.assign(translations, cacheData.translations);
            
            // Update stats
            cacheStats.totalCached = Object.keys(translations).length;
            if (cacheData.stats && cacheData.stats.languagePairs) {
                Object.assign(cacheStats.languagePairs, cacheData.stats.languagePairs);
            }
        }
    };

    /**
     * Load cache from localStorage on initialization
     */
    const loadCacheFromStorage = () => {
        try {
            const storedCache = localStorage.getItem('google_translate_cache');
            if (storedCache) {
                const cacheData = JSON.parse(storedCache);
                
                // Check if cache is not too old (7 days)
                const cacheAge = new Date() - new Date(cacheData.timestamp);
                const maxAge = 7 * 24 * 60 * 60 * 1000; // 7 days in milliseconds
                
                if (cacheAge < maxAge) {
                    importCache(cacheData);
                } else {
                    localStorage.removeItem('google_translate_cache');
                }
            }
        } catch (error) {
            localStorage.removeItem('google_translate_cache');
        }
    };

    /**
     * Save cache to localStorage
     */
    const saveCacheToStorage = () => {
        try {
            const cacheData = exportCache();
            localStorage.setItem('google_translate_cache', JSON.stringify(cacheData));
        } catch (error) {
            // Silently fail if storage quota exceeded or other issues
        }
    };

    /**
     * Enhanced addToCache with localStorage persistence
     */
    const addToCacheWithPersistence = (text, translatedText, targetLanguage, sourceLanguage = 'en') => {
        addToCache(text, translatedText, targetLanguage, sourceLanguage);
        
        // Periodically save to localStorage (every 10 new translations)
        if (translationCount.value % 10 === 0) {
            saveCacheToStorage();
        }
    };

    // Load cache from localStorage on initialization
    loadCacheFromStorage();

    return {
        // Core translation functions
        translateText,
        translateBatch,
        translateInChunks,
        translateSingleChunk,
        
        // State
        translations,
        isTranslating,
        currentLanguage,
        translationCount,
        
        // Language management
        setLanguage,
        normalizeLanguageCode,
        
        // Cache management
        addToCache: addToCacheWithPersistence,
        getFromCache,
        clearCache,
        clearCacheForLanguage,
        setCacheEnabled,
        setMaxCacheSize,
        exportCache,
        importCache,
        getCacheStats,
        saveCacheToStorage,
        loadCacheFromStorage,
        
        // Utilities
        generateTranslationKey: generateCacheKey,
        resetCounter,
        cleanupCache,
        
        // Cache configuration
        cacheEnabled,
        maxCacheSize
    };
}
