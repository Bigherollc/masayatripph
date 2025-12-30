/**
 * Unified Airwallex SDK Loader
 * Ensures the Airwallex SDK is loaded and initialized ONLY ONCE globally
 * to prevent "Cannot redefine property" errors
 * 
 * This is used by both Vue and React components across all modules
 */

let airwallexLoadPromise = null;
let airwallexModule = null;
let initializationPromise = null;

export async function loadAirwallexSDK(env = 'demo') {
  // If SDK is already fully loaded and ready, return it immediately
  if (airwallexModule && window.__AIRWALLEX_READY__) {
    console.log('[Airwallex] SDK already loaded, returning cached module');
    return airwallexModule;
  }

  // If loading is in progress, wait for it
  if (airwallexLoadPromise) {
    console.log('[Airwallex] Loading already in progress, waiting...');
    return airwallexLoadPromise;
  }

  // Start loading and cache the promise
  airwallexLoadPromise = (async () => {
    try {
      // If already loaded in this session, return cached module
      if (airwallexModule) {
        console.log('[Airwallex] Module cached, returning...');
        return airwallexModule;
      }

      console.log('[Airwallex] Importing SDK module...');
      // Import the SDK module
      const module = await import('@airwallex/components-sdk');

      // Initialize the SDK only once
      if (!window.__AIRWALLEX_INITIALIZED__) {
        console.log('[Airwallex] Initializing SDK with env:', env === 'live' ? 'prod' : 'demo');
        
        // Guard against multiple concurrent init calls
        if (!initializationPromise) {
          initializationPromise = module.init({
            env: env === 'live' ? 'prod' : 'demo',
            enabledElements: ['payments'],
          });
        }
        
        await initializationPromise;
        window.__AIRWALLEX_INITIALIZED__ = true;
        console.log('[Airwallex] SDK initialized successfully');
      } else {
        console.log('[Airwallex] SDK already initialized');
      }

      // Cache the module globally
      airwallexModule = module;
      window.__AIRWALLEX_READY__ = true;
      window.AirwallexComponentsSDK = module;
      
      console.log('[Airwallex] SDK fully loaded and ready');
      return module;
    } catch (error) {
      console.error('[Airwallex] Error loading SDK:', error.message);
      // Reset on error so next attempt can retry
      airwallexLoadPromise = null;
      airwallexModule = null;
      initializationPromise = null;
      window.__AIRWALLEX_INITIALIZED__ = false;
      window.__AIRWALLEX_READY__ = false;
      throw error;
    }
  })();

  return airwallexLoadPromise;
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
