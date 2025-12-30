// airwallexLoader.js
export async function loadAirwallex(env = 'demo') {
  if (window.__AIRWALLEX_READY__) {
    return window.AirwallexComponentsSDK;
  }

  if (window.__AIRWALLEX_LOADING__) {
    return window.__AIRWALLEX_LOADING__;
  }

  window.__AIRWALLEX_LOADING__ = import('@airwallex/components-sdk')
    .then(async (module) => {
      await module.init({
        env: env === 'live' ? 'prod' : 'demo',
        enabledElements: ['payments'],
      });

      window.AirwallexComponentsSDK = module;
      window.__AIRWALLEX_READY__ = true;
      return module;
    });

  return window.__AIRWALLEX_LOADING__;
}
