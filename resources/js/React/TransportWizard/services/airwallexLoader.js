// airwallexLoader.js
let airwallexLoadPromise = null;
let airwallexModule = null;

export async function loadAirwallex(env = 'demo') {
  // If SDK is already fully loaded and ready, return it immediately
  if (airwallexModule && window.__AIRWALLEX_READY__) {
    return airwallexModule;
  }

  // If loading is in progress, wait for it
  if (airwallexLoadPromise) {
    return airwallexLoadPromise;
  }

  // Start loading and cache the promise
  airwallexLoadPromise = (async () => {
    try {
      // If already loaded in this session, return cached module
      if (airwallexModule) {
        return airwallexModule;
      }

      // Import the SDK module
      const module = await import('@airwallex/components-sdk');

      // Initialize the SDK only once
      if (!window.__AIRWALLEX_INITIALIZED__) {
        console.log('Initializing Airwallex SDK...');
        await module.init({
          env: env === 'live' ? 'prod' : 'demo',
          enabledElements: ['payments'],
        });
        window.__AIRWALLEX_INITIALIZED__ = true;
        console.log('Airwallex SDK initialized successfully');
      } else {
        console.log('Airwallex SDK already initialized');
      }

      // Cache the module globally
      airwallexModule = module;
      window.__AIRWALLEX_READY__ = true;
      window.AirwallexComponentsSDK = module;
      
      return module;
    } catch (error) {
      console.error('Error loading Airwallex:', error);
      // Reset on error so next attempt can retry
      airwallexLoadPromise = null;
      airwallexModule = null;
      window.__AIRWALLEX_INITIALIZED__ = false;
      window.__AIRWALLEX_READY__ = false;
      throw error;
    }
  })();

  return airwallexLoadPromise;
}
