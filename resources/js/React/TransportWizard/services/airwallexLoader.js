// airwallexLoader.js
let airwallexLoadPromise = null;

export async function loadAirwallex(env = 'demo') {
  // If SDK is already ready, return it immediately
  if (window.__AIRWALLEX_READY__ && window.AirwallexComponentsSDK) {
    return window.AirwallexComponentsSDK;
  }

  // If loading is in progress, return the existing promise
  if (airwallexLoadPromise) {
    return airwallexLoadPromise;
  }

  // Start loading and cache the promise
  airwallexLoadPromise = (async () => {
    try {
      // Prevent multiple script loads by checking if already defined
      if (window.AirwallexComponentsSDK) {
        window.__AIRWALLEX_READY__ = true;
        return window.AirwallexComponentsSDK;
      }

      // Import the SDK
      const module = await import('@airwallex/components-sdk');

      // Initialize only once
      if (!window.__AIRWALLEX_INITIALIZED__) {
        await module.init({
          env: env === 'live' ? 'prod' : 'demo',
          enabledElements: ['payments'],
        });
        window.__AIRWALLEX_INITIALIZED__ = true;
      }

      // Cache the module
      window.AirwallexComponentsSDK = module;
      window.__AIRWALLEX_READY__ = true;
      return module;
    } catch (error) {
      // Reset on error so next attempt can retry
      airwallexLoadPromise = null;
      throw error;
    }
  })();

  return airwallexLoadPromise;
}
