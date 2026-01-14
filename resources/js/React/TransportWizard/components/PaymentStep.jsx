import React, { useState, useEffect, useRef } from 'react';
import { useWizard } from '../App';
import transportApi from '../services/api';
import { loadAirwallexSDK } from '../utils/airwallexUnifiedLoader';

// Cache Airwallex module reference
let airwallexModuleCache = null;
let airwallexInitPromise = null;

const COUNTRY_CODES = [
    { code: '+63', country: 'PH', name: 'Philippines' },
    { code: '+1', country: 'US', name: 'United States' },
    { code: '+44', country: 'GB', name: 'United Kingdom' },
    { code: '+61', country: 'AU', name: 'Australia' },
    { code: '+65', country: 'SG', name: 'Singapore' },
    { code: '+81', country: 'JP', name: 'Japan' },
    { code: '+82', country: 'KR', name: 'South Korea' },
    { code: '+86', country: 'CN', name: 'China' },
    { code: '+91', country: 'IN', name: 'India' },
];

function PaymentStep() {
    const { wizardData, updateWizardData, prevStep, completeBooking, isAuthenticated, t } = useWizard();
    const [paymentMethods, setPaymentMethods] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);
    const [specialRequest, setSpecialRequest] = useState('');
    const [bookingCreated, setBookingCreated] = useState(null);
    const [airwallexLoading, setAirwallexLoading] = useState(false);
    const [creatingBooking, setCreatingBooking] = useState(false);
    const dropInRef = useRef(null);
    const dropInInstanceRef = useRef(null);
    const loadingAirwallexRef = useRef(false);
    const [errors, setErrors] = useState({});
    const isMasayaPoints = wizardData.paymentMethod?.toLowerCase().includes('masaya points');

    const totalAmount = isMasayaPoints
        ? (wizardData.estimate?.total_points || 0)
        : (wizardData.estimate?.total_fare || 0);

    const currency = wizardData.estimate?.currency || wizardData.selectedVehicle?.pricing?.currency || 'PHP';

    // Check if selected payment method is Airwallex
    const isAirwallex = wizardData.paymentMethod?.toLowerCase().includes('airwallex') ||
        wizardData.paymentMethod?.toLowerCase().includes('e-payment');

    const getFormattedPrice = (amount, currencyCode, isMasaya = false) => {
        if (isMasaya) {
            return `${Math.round(amount).toLocaleString()} Masaya Points`;
        }
        return `${currencyCode} ${amount.toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        })}`;
    };

    const priceDisplay = getFormattedPrice(totalAmount, currency, isMasayaPoints);

    useEffect(() => {
        fetchPaymentMethods();
    }, []);

    // Auto-trigger Airwallex when it becomes selected (including auto-selection)
    useEffect(() => {
        if (isAirwallex && !bookingCreated && !creatingBooking && paymentMethods.length > 0) {
            createBookingAndShowDropIn();
        }
    }, [isAirwallex, paymentMethods]);

    const validateForm = () => {
        const newErrors = {};

        if (!wizardData.customerName.trim()) {
            newErrors.customerName = t('error_full_name_required', 'Full name is required');
        }

        if (!wizardData.customerEmail.trim()) {
            newErrors.customerEmail = t('error_email_required', 'Email is required');
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(wizardData.customerEmail)) {
            newErrors.customerEmail = t('error_invalid_email', 'Please enter a valid email');
        }

        if (!wizardData.customerPhone.trim()) {
            newErrors.customerPhone = t('error_phone_required', 'Phone number is required');
        }

        setErrors(newErrors);
        return Object.keys(newErrors).length === 0;
    };


    const handleChange = (field) => (e) => {
        updateWizardData({ [field]: e.target.value });
        if (errors[field]) {
            setErrors(prev => ({ ...prev, [field]: undefined }));
        }
    };

    const fetchPaymentMethods = async () => {
        try {
            const result = await transportApi.getPaymentGateways();
            if (result.payment_gateways) {
                let activeGateways = result.payment_gateways.filter(g => g.active == 1);

                if (!isAuthenticated) {
                    activeGateways = activeGateways.filter(g =>
                        !g.method.toLowerCase().includes('masaya') &&
                        !g.method.toLowerCase().includes('wallet')
                    );
                }

                setPaymentMethods(activeGateways);
                if (activeGateways.length > 0 && !wizardData.paymentMethod) {
                    updateWizardData({ paymentMethod: activeGateways[0].method });
                }
            }
        } catch (err) {
            console.error('Failed to fetch payment methods:', err);
        }
    };

    // Handle payment method selection
    const handlePaymentMethodChange = async (method) => {
        if (!validateForm()) {
            return;
        }
        // Cleanup previous Airwallex instance
        if (dropInInstanceRef.current) {
            try {
                dropInInstanceRef.current.unmount();
                dropInInstanceRef.current = null;
            } catch (e) {
                console.log('Airwallex cleanup:', e);
            }
        }

        updateWizardData({ paymentMethod: method });
        setError(null);

        const isAirwallexMethod = method.toLowerCase().includes('airwallex') ||
            method.toLowerCase().includes('e-payment');

        // If Airwallex is selected, create booking and show drop-in immediately
        if (isAirwallexMethod && !bookingCreated) {
            await createBookingAndShowDropIn();
        } else if (isAirwallexMethod && bookingCreated) {
            // Booking already created, just show drop-in
            await loadAirwallexDropIn(bookingCreated);
        }
    };

    // Create booking and load Airwallex drop-in
    const createBookingAndShowDropIn = async () => {
        if (creatingBooking) return;

        setCreatingBooking(true);
        setError(null);

        try {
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
                await loadAirwallexDropIn(bookingResult.booking);
            } else {
                setError(bookingResult.message || t('error_booking_creation_failed', 'Failed to create booking'));
            }
        } catch (err) {
            console.error('Booking creation failed:', err);
            setError(t('error_booking_failed_retry', 'Failed to create booking. Please try again.'));
        } finally {
            setCreatingBooking(false);
        }
    };

    const loadAirwallexDropIn = async (booking) => {
        if (!booking) return;

        // Prevent multiple simultaneous loads
        if (loadingAirwallexRef.current) {
            console.log('Airwallex already loading...');
            return;
        }

        if (dropInInstanceRef.current) {
            console.log('Airwallex drop-in already mounted');
            return;
        }

        loadingAirwallexRef.current = true;
        setAirwallexLoading(true);

        try {
            // 1️⃣ Create payment intent
            console.log('Creating payment intent for booking:', booking.id);
            const intentResult = await transportApi.createPaymentIntent({
                amount: totalAmount,
                currency,
                booking_id: booking.id,
            });

            if (!intentResult.success) {
                throw new Error(intentResult.message || 'Failed to create payment intent');
            }

            console.log('Payment intent created:', intentResult.intent_id);

            // 2️⃣ Load Airwallex (ensures SDK is initialized)
            console.log('Loading Airwallex SDK with mode:', intentResult.mode);
            const airwallex = await loadAirwallexSDK(intentResult.mode);

            if (!airwallex) {
                throw new Error('Airwallex SDK failed to load');
            }

            console.log('Airwallex SDK loaded, checking if initialized...');

            // Give the SDK a moment to be fully ready
            await new Promise((r) => setTimeout(r, 200));

            // 3️⃣ Create drop-in
            console.log('Creating drop-in element with intent:', intentResult.intent_id);
            const dropInInstance = await airwallex.createElement('dropIn', {
                intent_id: intentResult.intent_id,
                client_secret: intentResult.client_secret,
                currency: intentResult.currency || currency,
                allowedPaymentMethods: [
                    'card',
                ],
                theme: {
                    palette: { primary: '#9333ea' },
                },
            });

            console.log('Drop-in instance created successfully');

            // 4️⃣ Mount
            await new Promise((r) => setTimeout(r, 100));

            if (!dropInRef.current) {
                throw new Error('Drop-in container not found');
            }

            console.log('Mounting drop-in to container');
            dropInInstance.mount(dropInRef.current);
            dropInInstanceRef.current = dropInInstance;
            console.log('Drop-in mounted successfully');

            // 5️⃣ Events
            dropInInstance.on('ready', () => {
                console.log('Airwallex drop-in ready');
                setAirwallexLoading(false);
            });

            dropInInstance.on('success', async () => {
                console.log('Payment successful');
                try {
                    const verifyResult = await transportApi.handlePaymentSuccess(booking.id);
                    verifyResult?.success
                        ? completeBooking(verifyResult.booking)
                        : setError(t('error_payment_verification_failed', 'Payment verification failed'));
                } catch (err) {
                    console.error(err);
                    completeBooking(booking);
                }
            });

            dropInInstance.on('error', (event) => {
                console.error('Airwallex error:', event.detail);
                setError(event.detail?.message || t('error_payment_failed', 'Payment failed'));
                setAirwallexLoading(false);
            });

        } catch (err) {
            console.error('Failed to load Airwallex:', err.message, err.stack);
            setError(err.message || t('error_load_payment_form', 'Failed to load payment form. Please refresh and try again.'));
            setAirwallexLoading(false);
        } finally {
            loadingAirwallexRef.current = false;
        }
    };

    // Cleanup on unmount
    useEffect(() => {
        return () => {
            if (dropInInstanceRef.current) {
                try {
                    dropInInstanceRef.current.unmount();
                    dropInInstanceRef.current = null;
                } catch (e) {
                    console.log('Airwallex cleanup:', e);
                }
            }
        };
    }, []);

    // Handle form submission for non-Airwallex payments only
    const handleSubmit = async (e) => {
        e.preventDefault();
        if (!validateForm()) {
            // setError('Please fill out all required fields');
            return;
        }

        if (!wizardData.paymentMethod) {
            setError(t('error_select_payment_method', 'Please select a payment method'));
            return;
        }

        // Airwallex is handled via radio button selection
        if (isAirwallex) {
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
                // For non-Airwallex payment methods (demo/direct)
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
                    setError(confirmResult.message || t('error_payment_confirmation_failed', 'Failed to confirm payment'));
                }
            } else {
                setError(bookingResult.message || t('error_booking_creation_failed', 'Failed to create booking'));
            }
        } catch (err) {
            console.error('Booking failed:', err);
            setError(t('error_booking_process_failed', 'Failed to process booking. Please try again.'));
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
                            {t('secure_payment', 'Secure Payment')}
                        </h1>
                        <p className="tw-text-gray-500 tw-mb-8">
                            {t('choose_payment_method', 'Choose your payment method to complete the booking.')}
                        </p>

                        {error && (
                            <div className="tw-mb-6 tw-p-4 tw-bg-red-50 tw-border tw-border-red-200 tw-rounded-xl tw-text-red-600">
                                {error}
                            </div>
                        )}

                        <form onSubmit={handleSubmit}>
                            {/* Customer Info */}
                            <div className="tw-space-y-6 tw-mb-8">
                                <div>
                                    <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2">
                                        {t('full_name', 'Full Name')}
                                    </label>
                                    <div className="tw-relative">
                                        <span className="tw-absolute tw-inset-y-0 tw-left-0 tw-flex tw-items-center tw-text-gray-400">
                                            <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </span>
                                        <input
                                            type="text"
                                            value={wizardData.customerName}
                                            onChange={handleChange('customerName')}
                                            placeholder="Enter your full name"
                                            className={`tw-w-full tw-pl-12 tw-pr-4 tw-py-3 tw-border tw-rounded-xl focus:tw-ring-2 focus:tw-ring-purple-500 focus:tw-border-purple-500 tw-outline-none tw-transition-all ${errors.customerName ? 'tw-border-red-500' : 'tw-border-gray-300'
                                                }`}
                                        />
                                    </div>
                                    {errors.customerName && (
                                        <p className="tw-mt-1 tw-text-sm tw-text-red-500">{errors.customerName}</p>
                                    )}
                                </div>

                                <div>
                                    <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2">
                                        {t('email', 'Email Address')}
                                    </label>
                                    <div className="tw-relative">
                                        <span className="tw-absolute tw-inset-y-0 tw-left-0 tw-flex tw-items-center tw-text-gray-400">
                                            <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                        </span>
                                        <input
                                            type="email"
                                            value={wizardData.customerEmail}
                                            onChange={handleChange('customerEmail')}
                                            placeholder="your@email.com"
                                            className={`tw-w-full tw-pl-12 tw-pr-4 tw-py-3 tw-border tw-rounded-xl focus:tw-ring-2 focus:tw-ring-purple-500 focus:tw-border-purple-500 tw-outline-none tw-transition-all ${errors.customerEmail ? 'tw-border-red-500' : 'tw-border-gray-300'
                                                }`}
                                        />
                                    </div>
                                    {errors.customerEmail && (
                                        <p className="tw-mt-1 tw-text-sm tw-text-red-500">{errors.customerEmail}</p>
                                    )}
                                </div>

                                <div>
                                    <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2">
                                        {t('phone_number', 'Phone Number')}
                                    </label>
                                    <div className="tw-flex tw-gap-2">
                                        <select
                                            value={wizardData.customerCountryCode}
                                            onChange={handleChange('customerCountryCode')}
                                            className="tw-w-28 tw-py-3 tw-px-3 tw-border tw-border-gray-300 tw-rounded-xl focus:tw-ring-2 focus:tw-ring-purple-500 focus:tw-border-purple-500 tw-outline-none tw-bg-white tw-text-sm"
                                        >
                                            {COUNTRY_CODES.map(({ code, country }) => (
                                                <option key={code} value={code}>{country} {code}</option>
                                            ))}
                                        </select>
                                        <input
                                            type="tel"
                                            value={wizardData.customerPhone}
                                            onChange={handleChange('customerPhone')}
                                            placeholder="912 345 6789"
                                            className={`tw-flex-1 tw-px-4 tw-py-3 tw-border tw-rounded-xl focus:tw-ring-2 focus:tw-ring-purple-500 focus:tw-border-purple-500 tw-outline-none tw-transition-all ${errors.customerPhone ? 'tw-border-red-500' : 'tw-border-gray-300'
                                                }`}
                                        />
                                    </div>
                                    {errors.customerPhone && (
                                        <p className="tw-mt-1 tw-text-sm tw-text-red-500">{errors.customerPhone}</p>
                                    )}
                                </div>
                            </div>

                            {/* Payment Methods */}
                            <div className="tw-mb-8">
                                <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-4">
                                    {t('payment_method', 'Payment Method')}
                                </label>
                                <div className="tw-space-y-3">
                                    {paymentMethods.length > 0 ? (
                                        paymentMethods.map((method) => (
                                            <label
                                                key={method.id}
                                                className={`tw-flex tw-items-center tw-p-4 tw-border-2 tw-rounded-xl tw-cursor-pointer tw-transition-all ${wizardData.paymentMethod === method.method
                                                    ? 'tw-border-purple-600 tw-bg-purple-50'
                                                    : 'tw-border-gray-200 hover:tw-border-gray-300'
                                                    }`}
                                            >
                                                <input
                                                    type="radio"
                                                    name="paymentMethod"
                                                    value={method.method}
                                                    checked={wizardData.paymentMethod === method.method}
                                                    onChange={(e) => handlePaymentMethodChange(e.target.value)}
                                                    className="tw-sr-only"
                                                    disabled={creatingBooking || airwallexLoading}
                                                />
                                                <div className={`tw-w-5 tw-h-5 tw-rounded-full tw-border-2 tw-mr-4 tw-flex tw-items-center tw-justify-center ${wizardData.paymentMethod === method.method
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
                                            {t('loading_payment_methods', 'Loading payment methods...')}
                                        </div>
                                    )}
                                </div>
                            </div>

                            {/* Airwallex Drop-in Container - Shows immediately when Airwallex selected */}
                            {isAirwallex && (
                                <div className="tw-mb-8">
                                    <div className="tw-p-4 tw-bg-gray-50 tw-rounded-xl tw-border tw-border-gray-200">
                                        {(airwallexLoading || creatingBooking) && (
                                            <div className="tw-flex tw-items-center tw-justify-center tw-py-8">
                                                <div className="tw-animate-spin tw-rounded-full tw-h-8 tw-w-8 tw-border-b-2 tw-border-purple-600 tw-mr-3"></div>
                                                <span className="tw-text-gray-600">
                                                    {creatingBooking ? t('creating_booking', 'Creating booking...') : t('loading_payment_form', 'Loading payment form...')}
                                                </span>
                                            </div>
                                        )}
                                        <div ref={dropInRef} id="transport-airwallex-dropin"></div>
                                    </div>
                                </div>
                            )}

                            {/* Special Request */}


                            <div className="tw-mb-8">
                                <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2">
                                    {t('special_requests_optional', 'Special Requests (Optional)')}
                                </label>
                                <textarea
                                    value={specialRequest}
                                    onChange={(e) => setSpecialRequest(e.target.value)}
                                    placeholder={t('any_special_requirements', 'Any special requirements for your trip...')}
                                    rows={3}
                                    className="tw-w-full tw-px-4 tw-py-3 tw-border tw-border-gray-300 tw-rounded-xl tw-focus:ring-2 tw-focus:ring-purple-500"
                                />
                            </div>

                            {/* SSL Badge */}
                            <div className="tw-flex tw-items-center tw-gap-2 tw-mb-8 tw-text-green-600">
                                <svg className="tw-w-5 tw-h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z" />
                                </svg>
                                <span className="tw-text-sm tw-font-medium">{t('ssl_encrypted', 'SSL ENCRYPTED')}</span>
                            </div>

                            {/* Submit Button - Only show for non-Airwallex methods */}
                            {!isAirwallex && (
                                <>
                                    <button
                                        type="submit"
                                        disabled={loading || !wizardData.paymentMethod}
                                        className={`tw-w-full tw-py-4 tw-rounded-xl tw-font-semibold tw-flex tw-items-center tw-justify-center tw-gap-2 tw-transition-colors ${loading || !wizardData.paymentMethod
                                            ? 'tw-bg-gray-200 tw-text-gray-500 tw-cursor-not-allowed'
                                            : 'tw-bg-purple-600 tw-text-white hover:tw-bg-purple-700'
                                            }`}
                                    >
                                        {loading ? (
                                            <>
                                                <div className="tw-animate-spin tw-rounded-full tw-h-5 tw-w-5 tw-border-b-2 tw-border-white"></div>
                                                {t('processing', 'Processing...')}
                                            </>
                                        ) : (
                                            <>
                                                {t('confirm_and_pay', 'Confirm and Pay')} {priceDisplay}
                                                <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                </svg>
                                            </>
                                        )}
                                    </button>

                                    <p className="tw-text-center tw-text-sm tw-text-gray-500 tw-mt-4">
                                        {t('agree_to_terms_prefix_button', 'By clicking the button above, you agree to our')}{' '}
                                        <a href="#" className="tw-text-purple-600 hover:tw-underline">{t('terms_of_service', 'Terms of Service')}</a>
                                        {' '}{t('and', 'and')}{' '}
                                        <a href="#" className="tw-text-purple-600 hover:tw-underline">{t('privacy_policy', 'Privacy Policy')}</a>.
                                    </p>
                                </>
                            )}

                            {/* Terms for Airwallex */}
                            {isAirwallex && (
                                <p className="tw-text-center tw-text-sm tw-text-gray-500 tw-mt-4">
                                    {t('agree_to_terms_prefix_payment', 'By completing payment, you agree to our')}{' '}
                                    <a href="#" className="tw-text-purple-600 hover:tw-underline">{t('terms_of_service', 'Terms of Service')}</a>
                                    {' '}{t('and', 'and')}{' '}
                                    <a href="#" className="tw-text-purple-600 hover:tw-underline">{t('privacy_policy', 'Privacy Policy')}</a>.
                                </p>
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
                                        <p className="tw-text-xs tw-text-gray-500 tw-uppercase">{t('pickup', 'Pickup')}</p>
                                        <p className="tw-font-medium tw-text-gray-800 tw-text-sm">{wizardData.pickupAddress}</p>
                                    </div>
                                </div>

                                {wizardData.serviceType === 'pickup_drop' && wizardData.dropoffAddress && (
                                    <div className="tw-flex tw-items-start tw-gap-3">
                                        <div className="tw-w-3 tw-h-3 tw-rounded-full tw-bg-pink-500 tw-mt-1.5"></div>
                                        <div>
                                            <p className="tw-text-xs tw-text-gray-500 tw-uppercase">{t('dropoff', 'Drop-off')}</p>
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
                                    <span className="tw-text-gray-600">{t('base_fare', 'Base Fare')}</span>
                                    <span className="tw-text-gray-800">{priceDisplay}</span>
                                </div>
                                <div className="tw-flex tw-justify-between tw-text-sm">
                                    <span className="tw-text-gray-600">{t('taxes_and_fees', 'Taxes & Fees')}</span>
                                    <span className="tw-text-gray-800">{currency} 0.00</span>
                                </div>
                            </div>

                            {/* Total */}
                            <div className="tw-pt-4 tw-border-t">
                                <div className="tw-flex tw-justify-between tw-items-center">
                                    <span className="tw-font-semibold tw-text-gray-800">{t('total', 'Total')}</span>
                                    <span className="tw-text-2xl tw-font-bold tw-text-purple-600">
                                        {priceDisplay}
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
                                        <p className="tw-font-medium tw-text-gray-800 tw-text-sm">{t('need_help', 'Need help?')}</p>
                                        <p className="tw-text-xs tw-text-gray-500">{t('contact_support_team', 'Contact our 24/7 support team')}</p>
                                    </div>
                                </div>
                                <button className="tw-mt-3 tw-text-pink-600 tw-text-sm tw-font-medium hover:tw-underline">
                                    {t('chat_with_support', 'Chat with Support')}
                                </button>
                            </div>
                        </div>
                    </div>

                    <button
                        onClick={prevStep}
                        className="tw-w-full tw-py-3 tw-text-gray-600 tw-font-medium hover:tw-text-gray-800 tw-mt-4"
                    >
                        {t('back_to_vehicle_selection', 'Back to Vehicle Selection')}
                    </button>
                </div>
            </div>
        </div>
    );
}

export default PaymentStep;
