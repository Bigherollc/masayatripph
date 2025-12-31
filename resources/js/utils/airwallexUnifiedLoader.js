/**
 * Global Airwallex SDK Loader
 * Ensures the Airwallex SDK is loaded and initialized ONLY ONCE globally
 * to prevent "Cannot redefine property" errors
 * 
 * This is the single global instance used by all modules
 */

// Use a single global variable to track the loader across all modules
if (!window.__AIRWALLEX_GLOBAL__) {
  window.__AIRWALLEX_GLOBAL__ = {
    loadPromise: null,
    module: null,
    initPromise: null,
  };
}

const globalState = window.__AIRWALLEX_GLOBAL__;

export async function loadAirwallexSDK(env = 'demo') {
  // If SDK is already fully loaded and ready, return it immediately
  if (globalState.module && window.__AIRWALLEX_READY__) {
    console.log('[Airwallex] SDK already loaded globally, returning cached module');
    return globalState.module;
  }

  // If loading is in progress, wait for it
  if (globalState.loadPromise) {
    console.log('[Airwallex] Loading already in progress globally, waiting...');
    return globalState.loadPromise;
  }

  // Start loading and cache the promise in global state
  globalState.loadPromise = (async () => {
    try {
      // If already loaded in this session, return cached module
      if (globalState.module) {
        console.log('[Airwallex] Module cached globally, returning...');
        return globalState.module;
      }

      console.log('[Airwallex] Importing SDK module globally...');
      // Import the SDK module
      const module = await import('@airwallex/components-sdk');

      // Initialize the SDK only once globally
      if (!window.__AIRWALLEX_INITIALIZED__) {
        console.log('[Airwallex] Initializing SDK globally with env:', env === 'live' ? 'prod' : 'demo');
        
        // Guard against multiple concurrent init calls globally
        if (!globalState.initPromise) {
          globalState.initPromise = module.init({
            env: env === 'live' ? 'prod' : 'demo',
            enabledElements: ['payments'],
          });
        }
        
        await globalState.initPromise;
        window.__AIRWALLEX_INITIALIZED__ = true;
        console.log('[Airwallex] SDK initialized globally successfully');
      } else {
        console.log('[Airwallex] SDK already initialized globally');
      }

      // Cache the module globally
      globalState.module = module;
      window.__AIRWALLEX_READY__ = true;
      
      // Only set window.AirwallexComponentsSDK if it doesn't exist
      if (!window.AirwallexComponentsSDK) {
        window.AirwallexComponentsSDK = module;
        console.log('[Airwallex] SDK set to global window property');
      } else {
        console.log('[Airwallex] SDK window property already exists, using global cache');
      }
      
      console.log('[Airwallex] SDK fully loaded and ready globally');
      return module;
    } catch (error) {
      console.error('[Airwallex] Error loading SDK globally:', error.message);
      // Reset on error so next attempt can retry
      globalState.loadPromise = null;
      globalState.module = null;
      globalState.initPromise = null;
      window.__AIRWALLEX_INITIALIZED__ = false;
      window.__AIRWALLEX_READY__ = false;
      throw error;
    }
  })();

  return globalState.loadPromise;
}

/**
 * For Vue components: Returns init and createElement from loaded SDK
 */
export async function getAirwallexFunctions(env = 'demo') {
  const module = await loadAirwallexSDK(env);
  return {
    init: module.init,
    createElement: module.createElement,
  };
}
