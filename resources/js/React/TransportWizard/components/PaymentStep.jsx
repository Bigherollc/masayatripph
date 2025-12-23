import React, { useState, useEffect, useRef } from 'react';
import { useWizard } from '../App';
import transportApi from '../services/api';

function PaymentStep() {
    const { wizardData, updateWizardData, prevStep, completeBooking, isAuthenticated } = useWizard();
    const [paymentMethods, setPaymentMethods] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);
    const [specialRequest, setSpecialRequest] = useState('');
    const [bookingCreated, setBookingCreated] = useState(null);
    const [airwallexLoading, setAirwallexLoading] = useState(false);
    const dropInRef = useRef(null);
    const dropInInstanceRef = useRef(null);
    const loadingAirwallexRef = useRef(false);

    // Define these early so they can be used in loadAirwallexDropIn
    const totalAmount = wizardData.estimate?.total_fare || 0;
    const currency = wizardData.selectedVehicle?.pricing?.currency || 'PHP';

    useEffect(() => {
        fetchPaymentMethods();
    }, []);

    const fetchPaymentMethods = async () => {
        try {
            const result = await transportApi.getPaymentGateways();
            if (result.payment_gateways) {
                // Filter active methods
                let activeGateways = result.payment_gateways.filter(g => g.active == 1);
                
                // Filter out Masaya Points if user is not authenticated
                if (!isAuthenticated) {
                    activeGateways = activeGateways.filter(g => 
                        !g.method.toLowerCase().includes('masaya') && 
                        !g.method.toLowerCase().includes('wallet')
                    );
                }
                
                setPaymentMethods(activeGateways);
                // Set default selection to first active method if none selected
                if (activeGateways.length > 0 && !wizardData.paymentMethod) {
                    updateWizardData({ paymentMethod: activeGateways[0].method });
                }
            }
        } catch (err) {
            console.error('Failed to fetch payment methods:', err);
        }
    };

    // Check if selected payment method is Airwallex
    const isAirwallex = wizardData.paymentMethod?.toLowerCase().includes('airwallex');
    
    // Load Airwallex SDK when Airwallex is selected and booking is created
    useEffect(() => {
        if (isAirwallex && bookingCreated) {
            loadAirwallexDropIn(bookingCreated, totalAmount, currency);
        }
            
        return () => {
            // Cleanup Airwallex instance
            if (dropInInstanceRef.current) {
                try {
                    dropInInstanceRef.current.unmount();
                    dropInInstanceRef.current = null;
                } catch (e) {
                    console.log('Airwallex cleanup:', e);
                }
            }
        };
    }, [isAirwallex, bookingCreated, totalAmount, currency]);
    
    const loadAirwallexDropIn = async (booking, amount, curr) => {
        if (!booking) return;
        
        // Prevent re-initialization if already loading or mounted
        if (loadingAirwallexRef.current || dropInInstanceRef.current) {
            console.log('Airwallex drop-in already loading or mounted');
            return;
        }
        
        loadingAirwallexRef.current = true;
        setAirwallexLoading(true);
        
        try {
            // Create payment intent
            const intentResult = await transportApi.createPaymentIntent({
                amount: amount,
                currency: curr,
                booking_id: booking.id,
            });
    
            if (!intentResult.success) {
                setError(intentResult.message || 'Failed to create payment intent');
                setAirwallexLoading(false);
                loadingAirwallexRef.current = false;
                return;
            }
    
            // Dynamically import Airwallex SDK - handle if already loaded
            let init, createElement;
            
            // Check if SDK is already on window (from previous load)
            if (window.AirwallexComponentsSDK && window.Airwallex) {
                console.log('Airwallex SDK already on window, reusing');
                init = window.Airwallex.init || (async () => { console.log('Already initialized'); });
                createElement = window.Airwallex.createElement;
            } else {
                try {
                    const airwallexModule = await import('@airwallex/components-sdk');
                    init = airwallexModule.init;
                    createElement = airwallexModule.createElement;
                    
                    // Store reference for future use
                    window.Airwallex = { init, createElement };
                } catch (importError) {
                    // If import fails due to redefine, the SDK is already loaded
                    if (importError.message?.includes('redefine')) {
                        console.log('Airwallex module conflict, checking window');
                        if (window.Airwallex) {
                            init = window.Airwallex.init;
                            createElement = window.Airwallex.createElement;
                        } else {
                            throw new Error('Airwallex SDK not accessible after import error');
                        }
                    } else {
                        throw importError;
                    }
                }
            }
            
            // Only initialize if not already done
            if (!window._airwallexInitialized) {
                try {
                    await init({
                        env: intentResult.mode || 'demo',
                        enabledElements: ['payments'],
                    });
                    window._airwallexInitialized = true;
                } catch (initError) {
                    // If init fails due to already being initialized, continue
                    if (initError.message?.includes('redefine') || initError.message?.includes('already')) {
                        console.log('Airwallex SDK already initialized, continuing...');
                        window._airwallexInitialized = true;
                    } else {
                        throw initError;
                    }
                }
            } else {
                console.log('Airwallex SDK already initialized, skipping init');
            }
    
            const dropInInstance = await createElement('dropIn', {
                intent_id: intentResult.intent_id,
                client_secret: intentResult.client_secret,
                currency: intentResult.currency || curr,
                theme: {
                    palette: { primary: '#9333ea' },
                },
            });
    
            // Wait for the container to be ready
            await new Promise(resolve => setTimeout(resolve, 100));
    
            if (dropInRef.current) {
                dropInInstance.mount(dropInRef.current);
                dropInInstanceRef.current = dropInInstance;
    
                dropInInstance.on('ready', (event) => {
                    console.log('Airwallex Drop-in ready:', event.detail);
                    setAirwallexLoading(false);
                });
    
                dropInInstance.on('success', async (event) => {
                    console.log('Payment success:', event.detail);
                    // Verify payment on backend
                    try {
                        const verifyResult = await transportApi.handlePaymentSuccess(booking.id);
                        if (verifyResult.success) {
                            completeBooking(verifyResult.booking);
                        } else {
                            setError('Payment verification failed');
                        }
                    } catch (err) {
                        console.error('Payment verification error:', err);
                        // Still complete if intent succeeded
                        completeBooking(booking);
                    }
                });
    
                dropInInstance.on('error', (event) => {
                    console.error('Airwallex error:', event.detail);
                    setError('Payment failed: ' + (event.detail?.message || 'Please try again'));
                    setAirwallexLoading(false);
                });
            }
        } catch (err) {
            console.error('Failed to load Airwallex:', err);
            setError('Failed to load payment form. Please refresh and try again.');
            setAirwallexLoading(false);
        } finally {
            loadingAirwallexRef.current = false;
        }
    };
    
    const handleSubmit = async (e) => {
        e.preventDefault();
        
        if (!wizardData.paymentMethod) {
            setError('Please select a payment method');
            return;
        }

        setLoading(true);
        setError(null);

        try {
            // Create booking
            const bookingResult = await transportApi.createBooking({
                customer_name: wizardData.customerName,
                customer_email: wizardData.customerEmail,
                customer_phone: wizardData.customerPhone,
                customer_country_code: wizardData.customerCountryCode,
                service_type: wizardData.serviceType,
                vehicle_id: wizardData.selectedVehicle.id,
                pickup_address: wizardData.pickupAddress,
                pickup_latitude: wizardData.pickupLatitude,
                pickup_longitude: wizardData.pickupLongitude,
                dropoff_address: wizardData.dropoffAddress,
                dropoff_latitude: wizardData.dropoffLatitude,
                dropoff_longitude: wizardData.dropoffLongitude,
                pickup_date: wizardData.pickupDate,
                pickup_time: wizardData.pickupTime,
                schedule_now: wizardData.scheduleNow,
                hire_duration_type: wizardData.hireDurationType,
                hire_duration_value: wizardData.hireDurationValue,
                special_request: specialRequest,
            });

            if (bookingResult.success) {
                setBookingCreated(bookingResult.booking);
                
                // For Airwallex, the drop-in will handle payment
                if (isAirwallex) {
                    // Drop-in will be loaded via useEffect
                    return;
                }
                
                // For other payment methods (demo/direct)
                const confirmResult = await transportApi.confirmPayment(
                    bookingResult.booking.id,
                    { 
                        payment_method: wizardData.paymentMethod,
                        payment_reference: 'DEMO-' + Date.now()
                    }
                );

                if (confirmResult.success) {
                    completeBooking(confirmResult.booking);
                } else {
                    setError(confirmResult.message || 'Failed to confirm payment');
                }
            } else {
                setError(bookingResult.message || 'Failed to create booking');
            }
        } catch (err) {
            console.error('Booking failed:', err);
            setError('Failed to process booking. Please try again.');
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="">
            <div className="tw-grid tw-grid-cols-1 lg:tw-grid-cols-3 tw-gap-8">
                {/* Payment Form */}
                <div className="lg:tw-col-span-2">
                    <div className="tw-bg-white tw-rounded-2xl tw-shadow-lg tw-p-8">
                        <h1 className="tw-text-3xl tw-font-bold tw-text-gray-800 tw-mb-2">
                            Secure Payment
                        </h1>
                        <p className="tw-text-gray-500 tw-mb-8">
                            Choose your payment method to complete the booking.
                        </p>

                        {error && (
                            <div className="tw-mb-6 tw-p-4 tw-bg-red-50 tw-border tw-border-red-200 tw-rounded-xl tw-text-red-600">
                                {error}
                            </div>
                        )}

                        <form onSubmit={handleSubmit}>
                            {/* Payment Methods */}
                            <div className="tw-mb-8">
                                <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-4">
                                    Payment Method
                                </label>
                                <div className="tw-space-y-3">
                                    {paymentMethods.length > 0 ? (
                                        paymentMethods.map((method) => (
                                            <label
                                                key={method.id}
                                                className={`tw-flex tw-items-center tw-p-4 tw-border-2 tw-rounded-xl tw-cursor-pointer tw-transition-all ${
                                                    wizardData.paymentMethod === method.method
                                                        ? 'tw-border-purple-600 tw-bg-purple-50'
                                                        : 'tw-border-gray-200 hover:tw-border-gray-300'
                                                }`}
                                            >
                                                <input
                                                    type="radio"
                                                    name="paymentMethod"
                                                    value={method.method}
                                                    checked={wizardData.paymentMethod === method.method}
                                                    onChange={(e) => updateWizardData({ paymentMethod: e.target.value })}
                                                    className="tw-sr-only"
                                                />
                                                <div className={`tw-w-5 tw-h-5 tw-rounded-full tw-border-2 tw-mr-4 tw-flex tw-items-center tw-justify-center ${
                                                    wizardData.paymentMethod === method.method
                                                        ? 'tw-border-purple-600'
                                                        : 'tw-border-gray-300'
                                                }`}>
                                                    {wizardData.paymentMethod === method.method && (
                                                        <div className="tw-w-3 tw-h-3 tw-rounded-full tw-bg-purple-600"></div>
                                                    )}
                                                </div>
                                                <div className="tw-flex tw-items-center tw-gap-3">
                                                    {method.logo && (
                                                        <img 
                                                            src={method.logo} 
                                                            alt={method.method} 
                                                            className="tw-h-8 tw-w-auto tw-object-contain"
                                                            onError={(e) => e.target.style.display = 'none'}
                                                        />
                                                    )}
                                                    <span className="tw-font-medium tw-text-gray-800">{method.method}</span>
                                                </div>
                                            </label>
                                        ))
                                    ) : (
                                        <div className="tw-text-center tw-py-4 tw-text-gray-500">
                                            <div className="tw-animate-spin tw-rounded-full tw-h-6 tw-w-6 tw-border-b-2 tw-border-purple-600 tw-mx-auto tw-mb-2"></div>
                                            Loading payment methods...
                                        </div>
                                    )}
                                </div>
                            </div>

                            {/* Airwallex Drop-in Container */}
                            {isAirwallex && bookingCreated && (
                                <div className="tw-mb-8">
                                    <div className="tw-p-4 tw-bg-gray-50 tw-rounded-xl tw-border tw-border-gray-200">
                                        {airwallexLoading && (
                                            <div className="tw-flex tw-items-center tw-justify-center tw-py-8">
                                                <div className="tw-animate-spin tw-rounded-full tw-h-8 tw-w-8 tw-border-b-2 tw-border-purple-600 tw-mr-3"></div>
                                                <span className="tw-text-gray-600">Loading payment form...</span>
                                            </div>
                                        )}
                                        <div ref={dropInRef} id="transport-airwallex-dropin"></div>
                                    </div>
                                </div>
                            )}

                            {/* Special Request */}
                            <div className="tw-mb-8">
                                <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2">
                                    Special Requests (Optional)
                                </label>
                                <textarea
                                    value={specialRequest}
                                    onChange={(e) => setSpecialRequest(e.target.value)}
                                    placeholder="Any special requirements for your trip..."
                                    rows={3}
                                    className="tw-w-full tw-px-4 tw-py-3 tw-border tw-border-gray-300 tw-rounded-xl tw-focus:ring-2 tw-focus:ring-purple-500"
                                />
                            </div>

                            {/* SSL Badge */}
                            <div className="tw-flex tw-items-center tw-gap-2 tw-mb-8 tw-text-green-600">
                                <svg className="tw-w-5 tw-h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                                </svg>
                                <span className="tw-text-sm tw-font-medium">SSL ENCRYPTED</span>
                            </div>

                            {/* Submit Button - Hide when Airwallex drop-in is active */}
                            {!(isAirwallex && bookingCreated) && (
                                <>
                                    <button
                                        type="submit"
                                        disabled={loading || !wizardData.paymentMethod}
                                        className={`tw-w-full tw-py-4 tw-rounded-xl tw-font-semibold tw-flex tw-items-center tw-justify-center tw-gap-2 tw-transition-colors ${
                                            loading || !wizardData.paymentMethod
                                                ? 'tw-bg-gray-200 tw-text-gray-500 tw-cursor-not-allowed'
                                                : 'tw-bg-purple-600 tw-text-white hover:tw-bg-purple-700'
                                        }`}
                                    >
                                        {loading ? (
                                            <>
                                                <div className="tw-animate-spin tw-rounded-full tw-h-5 tw-w-5 tw-border-b-2 tw-border-white"></div>
                                                Processing...
                                            </>
                                        ) : (
                                            <>
                                                Confirm and Pay {currency} {totalAmount.toLocaleString()}
                                                <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                </svg>
                                            </>
                                        )}
                                    </button>

                                    <p className="tw-text-center tw-text-sm tw-text-gray-500 tw-mt-4">
                                        By clicking the button above, you agree to our{' '}
                                        <a href="#" className="tw-text-purple-600 hover:tw-underline">Terms of Service</a>
                                        {' '}and{' '}
                                        <a href="#" className="tw-text-purple-600 hover:tw-underline">Privacy Policy</a>.
                                    </p>
                                </>
                            )}
                        </form>
                    </div>
                </div>

                {/* Order Summary Sidebar */}
                <div className="lg:tw-col-span-1">
                    <div className="tw-bg-white tw-rounded-2xl tw-shadow-lg tw-overflow-hidden tw-sticky tw-top-4">
                        {/* Map Preview */}
                        <div className="tw-h-40 tw-bg-gradient-to-br tw-from-blue-400 tw-to-blue-600 tw-relative">
                            <div className="tw-absolute tw-bottom-4 tw-left-4 tw-text-white">
                                <p className="tw-text-sm tw-opacity-80">
                                    {new Date(wizardData.pickupDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric' })}, {wizardData.pickupTime}
                                </p>
                            </div>
                        </div>

                        <div className="tw-p-6">
                            {/* Pickup & Dropoff */}
                            <div className="tw-space-y-4 tw-mb-6">
                                <div className="tw-flex tw-items-start tw-gap-3">
                                    <div className="tw-w-3 tw-h-3 tw-rounded-full tw-bg-purple-600 tw-mt-1.5"></div>
                                    <div>
                                        <p className="tw-text-xs tw-text-gray-500 tw-uppercase">Pickup</p>
                                        <p className="tw-font-medium tw-text-gray-800 tw-text-sm">{wizardData.pickupAddress}</p>
                                    </div>
                                </div>
                                
                                {wizardData.serviceType === 'pickup_drop' && wizardData.dropoffAddress && (
                                    <div className="tw-flex tw-items-start tw-gap-3">
                                        <div className="tw-w-3 tw-h-3 tw-rounded-full tw-bg-pink-500 tw-mt-1.5"></div>
                                        <div>
                                            <p className="tw-text-xs tw-text-gray-500 tw-uppercase">Drop-off</p>
                                            <p className="tw-font-medium tw-text-gray-800 tw-text-sm">{wizardData.dropoffAddress}</p>
                                        </div>
                                    </div>
                                )}
                            </div>

                            {/* Selected Vehicle */}
                            {wizardData.selectedVehicle && (
                                <div className="tw-flex tw-items-center tw-gap-3 tw-py-4 tw-border-t tw-border-b">
                                    <div className="tw-w-16 tw-h-12 tw-bg-gray-100 tw-rounded-lg tw-overflow-hidden">
                                        {wizardData.selectedVehicle.image ? (
                                            <img
                                                src={wizardData.selectedVehicle.image}
                                                alt={wizardData.selectedVehicle.name}
                                                className="tw-w-full tw-h-full tw-object-cover"
                                            />
                                        ) : (
                                            <div className="tw-w-full tw-h-full tw-flex tw-items-center tw-justify-center">
                                                <svg className="tw-w-8 tw-h-8 tw-text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7h12m0 0l-4-4m4 4l-4 4" />
                                                </svg>
                                            </div>
                                        )}
                                    </div>
                                    <div className="tw-flex-1">
                                        <p className="tw-font-medium tw-text-gray-800">{wizardData.selectedVehicle.name}</p>
                                        <p className="tw-text-sm tw-text-gray-500">
                                            {wizardData.selectedVehicle.brand} {wizardData.selectedVehicle.model}
                                        </p>
                                    </div>
                                    <div className="tw-flex tw-items-center tw-gap-1 tw-text-sm tw-text-gray-500">
                                        <svg className="tw-w-4 tw-h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        {wizardData.selectedVehicle.passenger_capacity}
                                    </div>
                                </div>
                            )}

                            {/* Pricing Breakdown */}
                            <div className="tw-py-4 tw-space-y-2">
                                <div className="tw-flex tw-justify-between tw-text-sm">
                                    <span className="tw-text-gray-600">Base Fare</span>
                                    <span className="tw-text-gray-800">{currency} {totalAmount.toLocaleString()}</span>
                                </div>
                                <div className="tw-flex tw-justify-between tw-text-sm">
                                    <span className="tw-text-gray-600">Taxes & Fees</span>
                                    <span className="tw-text-gray-800">{currency} 0.00</span>
                                </div>
                            </div>

                            {/* Total */}
                            <div className="tw-pt-4 tw-border-t">
                                <div className="tw-flex tw-justify-between tw-items-center">
                                    <span className="tw-font-semibold tw-text-gray-800">Total</span>
                                    <span className="tw-text-2xl tw-font-bold tw-text-purple-600">
                                        {currency} {totalAmount.toLocaleString()}
                                    </span>
                                </div>
                            </div>

                            {/* Need Help */}
                            <div className="tw-mt-6 tw-p-4 tw-bg-pink-50 tw-rounded-xl">
                                <div className="tw-flex tw-items-center tw-gap-3">
                                    <div className="tw-w-10 tw-h-10 tw-bg-pink-100 tw-rounded-full tw-flex tw-items-center tw-justify-center">
                                        <svg className="tw-w-5 tw-h-5 tw-text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p className="tw-font-medium tw-text-gray-800 tw-text-sm">Need help?</p>
                                        <p className="tw-text-xs tw-text-gray-500">Contact our 24/7 support team</p>
                                    </div>
                                </div>
                                <button className="tw-mt-3 tw-text-pink-600 tw-text-sm tw-font-medium hover:tw-underline">
                                    Chat with Support
                                </button>
                            </div>
                        </div>
                    </div>

                    <button
                        onClick={prevStep}
                        className="tw-w-full tw-py-3 tw-text-gray-600 tw-font-medium hover:tw-text-gray-800 tw-mt-4"
                    >
                        Back to Vehicle Selection
                    </button>
                </div>
            </div>
        </div>
    );
}

export default PaymentStep;
