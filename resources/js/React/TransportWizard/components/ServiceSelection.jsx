import React, { useState, useEffect, useRef, useCallback } from 'react';
import { useWizard } from '../App';
import transportApi from '../services/api';

function ServiceSelection() {
    const { wizardData, updateWizardData, nextStep, prevStep, mapConfig, t } = useWizard();
    const [errors, setErrors] = useState({});
    const [tripEstimate, setTripEstimate] = useState(null);
    const [estimating, setEstimating] = useState(false);
    const [mapsLoaded, setMapsLoaded] = useState(false);

    const pickupInputRef = useRef(null);
    const dropoffInputRef = useRef(null);
    const mapRef = useRef(null);
    const mapInstanceRef = useRef(null);
    const pickupMarkerRef = useRef(null);
    const dropoffMarkerRef = useRef(null);
    const pickupAutocompleteRef = useRef(null);
    const dropoffAutocompleteRef = useRef(null);

    // Load Google Maps script
    useEffect(() => {
        if (!mapConfig.enabled || !mapConfig.api_key) {
            console.log('Maps not enabled or no API key');
            return;
        }

        if (window.google && window.google.maps) {
            console.log('Google Maps already loaded');
            setMapsLoaded(true);
            return;
        }

        const script = document.createElement('script');
        script.src = `https://maps.googleapis.com/maps/api/js?key=${mapConfig.api_key}&libraries=places`;
        script.async = true;
        script.defer = true;
        script.onload = () => {
            console.log('Google Maps script loaded');
            setMapsLoaded(true);
        };
        script.onerror = (e) => {
            console.error('Failed to load Google Maps script:', e);
        };
        document.head.appendChild(script);
    }, [mapConfig]);

    // Initialize map when script is loaded
    useEffect(() => {
        if (!mapsLoaded || !mapRef.current || mapInstanceRef.current) return;

        const defaultCenter = { lat: 14.5995, lng: 120.9842 }; // Manila

        mapInstanceRef.current = new window.google.maps.Map(mapRef.current, {
            center: defaultCenter,
            zoom: 13,
            styles: [
                { featureType: 'poi', stylers: [{ visibility: 'off' }] },
            ],
        });

        console.log('Map initialized');
    }, [mapsLoaded]);

    // Initialize pickup autocomplete
    useEffect(() => {
        if (!mapsLoaded || !pickupInputRef.current || pickupAutocompleteRef.current) return;

        console.log('Initializing pickup autocomplete');
        pickupAutocompleteRef.current = new window.google.maps.places.Autocomplete(
            pickupInputRef.current,
            { types: ['geocode', 'establishment'] }
        );

        pickupAutocompleteRef.current.addListener('place_changed', () => {
            const place = pickupAutocompleteRef.current.getPlace();
            console.log('Pickup place selected:', place);
            if (place.geometry) {
                handleLocationSelect('pickup', place);
            }
        });
    }, [mapsLoaded]);

    // Initialize dropoff autocomplete (for pickup_drop service)
    useEffect(() => {
        if (!mapsLoaded || !dropoffInputRef.current || dropoffAutocompleteRef.current) return;
        if (wizardData.serviceType !== 'pickup_drop') return;

        console.log('Initializing dropoff autocomplete');
        dropoffAutocompleteRef.current = new window.google.maps.places.Autocomplete(
            dropoffInputRef.current,
            { types: ['geocode', 'establishment'] }
        );

        dropoffAutocompleteRef.current.addListener('place_changed', () => {
            const place = dropoffAutocompleteRef.current.getPlace();
            console.log('Dropoff place selected:', place);
            if (place.geometry) {
                handleLocationSelect('dropoff', place);
            }
        });
    }, [mapsLoaded, wizardData.serviceType]);

    const handleLocationSelect = async (type, place) => {
        const lat = place.geometry.location.lat();
        const lng = place.geometry.location.lng();
        const address = place.formatted_address || place.name;

        if (type === 'pickup') {
            updateWizardData({
                pickupAddress: address,
                pickupLatitude: lat,
                pickupLongitude: lng,
            });
            updateMarker('pickup', lat, lng);
        } else {
            updateWizardData({
                dropoffAddress: address,
                dropoffLatitude: lat,
                dropoffLongitude: lng,
            });
            updateMarker('dropoff', lat, lng);
        }

        // Center map on the location
        if (mapInstanceRef.current) {
            mapInstanceRef.current.setCenter({ lat, lng });
        }
        // Estimate calculation is handled by useEffect watching location changes
    };

    const updateMarker = (type, lat, lng) => {
        if (!mapInstanceRef.current) return;

        const markerRef = type === 'pickup' ? pickupMarkerRef : dropoffMarkerRef;

        if (markerRef.current) {
            markerRef.current.setMap(null);
        }

        markerRef.current = new window.google.maps.Marker({
            position: { lat, lng },
            map: mapInstanceRef.current,
            icon: {
                path: window.google.maps.SymbolPath.CIRCLE,
                scale: 10,
                fillColor: type === 'pickup' ? '#4F46E5' : '#EC4899',
                fillOpacity: 1,
                strokeColor: '#fff',
                strokeWeight: 2,
            },
            label: {
                text: type === 'pickup' ? 'A' : 'B',
                color: '#fff',
                fontSize: '12px',
                fontWeight: 'bold',
            },
        });

        // Fit bounds if both markers exist
        if (pickupMarkerRef.current && dropoffMarkerRef.current) {
            const bounds = new window.google.maps.LatLngBounds();
            bounds.extend(pickupMarkerRef.current.getPosition());
            bounds.extend(dropoffMarkerRef.current.getPosition());
            mapInstanceRef.current.fitBounds(bounds);
        }
    };

    const calculateTripEstimate = useCallback(async () => {
        if (wizardData.serviceType !== 'pickup_drop') return;
        if (!wizardData.pickupLatitude || !wizardData.dropoffLatitude) return;

        setEstimating(true);
        try {
            const result = await transportApi.calculateEstimate({
                service_type: 'pickup_drop',
                pickup_latitude: wizardData.pickupLatitude,
                pickup_longitude: wizardData.pickupLongitude,
                dropoff_latitude: wizardData.dropoffLatitude,
                dropoff_longitude: wizardData.dropoffLongitude,
            });

            if (result.estimates && result.estimates.length > 0) {
                // Get cheapest estimate
                setTripEstimate(result.estimates[0]);
            }
        } catch (error) {
            console.error('Failed to calculate estimate:', error);
        } finally {
            setEstimating(false);
        }
    }, [wizardData.serviceType, wizardData.pickupLatitude, wizardData.pickupLongitude, wizardData.dropoffLatitude, wizardData.dropoffLongitude]);

    // Trigger estimate calculation when both locations are set
    // useEffect(() => {
    //     if (wizardData.serviceType === 'pickup_drop' && 
    //         wizardData.pickupLatitude && wizardData.dropoffLatitude) {
    //         calculateTripEstimate();
    //     }
    // }, [wizardData.pickupLatitude, wizardData.pickupLongitude, 
    //     wizardData.dropoffLatitude, wizardData.dropoffLongitude, calculateTripEstimate]);

    const validateForm = () => {
        const newErrors = {};

        if (!wizardData.pickupAddress) {
            newErrors.pickupAddress = t('error_pickup_location_required', 'Pickup location is required');
        }

        if (wizardData.serviceType === 'pickup_drop' && !wizardData.dropoffAddress) {
            newErrors.dropoffAddress = t('error_dropoff_location_required', 'Drop-off location is required');
        }

        if (!wizardData.pickupDate) {
            newErrors.pickupDate = t('error_date_required', 'Date is required');
        }

        if (!wizardData.pickupTime) {
            newErrors.pickupTime = t('error_time_required', 'Time is required');
        }

        if (wizardData.serviceType === 'car_hire' && !wizardData.hireDurationValue) {
            newErrors.hireDurationValue = t('error_duration_required', 'Duration is required');
        }

        setErrors(newErrors);
        return Object.keys(newErrors).length === 0;
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (validateForm()) {
            // Navigate to vehicle selection immediately
            // The VehicleSelection component will fetch available vehicles
            nextStep();
        }
    };

    const handleDateChange = (e) => {
        updateWizardData({ pickupDate: e.target.value });
        if (errors.pickupDate) {
            setErrors(prev => ({ ...prev, pickupDate: undefined }));
        }
    };

    const handleTimeChange = (e) => {
        updateWizardData({ pickupTime: e.target.value });
        if (errors.pickupTime) {
            setErrors(prev => ({ ...prev, pickupTime: undefined }));
        }
    };

    // const today = new Date().toISOString().split('T')[0];
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);

    const tomorrowDate = tomorrow.toISOString().split('T')[0];

    return (
        <div className="">
            <div className="tw-grid tw-grid-cols-1 lg:tw-grid-cols-2 tw-gap-8">
                {/* Form Section */}
                <div className="tw-bg-white tw-rounded-2xl tw-shadow-lg tw-p-8">
                    <h1 className="tw-text-3xl tw-font-bold tw-text-gray-800 tw-mb-2">
                        {t('where_do_you', 'Where do you')}{' '}
                        <span className="tw-text-purple-600">{t('want_to_go', 'want to go?')}</span>
                    </h1>
                    <p className="tw-text-gray-500 tw-mb-8">
                        {wizardData.serviceType === 'pickup_drop'
                            ? t('enter_route_details', 'Enter your route and pickup time to get the best ride options.')
                            : t('enter_pickup_rental', 'Enter your pickup location and rental duration.')}
                    </p>

                    {errors.general && (
                        <div className="tw-mb-4 tw-p-4 tw-bg-red-50 tw-border tw-border-red-200 tw-rounded-xl tw-text-red-600">
                            {errors.general}
                        </div>
                    )}

                    <form onSubmit={handleSubmit}>
                        {/* Location inputs */}
                        <div className="tw-relative tw-mb-6">
                            <div className="tw-absolute tw-left-4 tw-top-0 tw-bottom-0 tw-w-0.5 tw-bg-gray-200"></div>

                            {/* Pickup Location */}
                            <div className="tw-relative tw-mb-4">
                                <div className="tw-absolute tw-left-2 tw-top-1/2 tw-transform tw--translate-y-1/2 tw-w-4 tw-h-4 tw-rounded-full tw-bg-purple-600 tw-border-2 tw-border-white tw-shadow"></div>
                                <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2 tw-ml-8">
                                    {t('pickup_location', 'Pickup Location')}
                                </label>
                                <div className="tw-ml-8">
                                    <input
                                        ref={pickupInputRef}
                                        type="text"
                                        value={wizardData.pickupAddress}
                                        onChange={(e) => updateWizardData({ pickupAddress: e.target.value })}
                                        placeholder={t('enter_pickup_address', "Enter pickup address")}
                                        className={`tw-w-full tw-px-4 tw-py-3 tw-border tw-rounded-xl ${errors.pickupAddress ? 'tw-border-red-500' : 'tw-border-gray-300'
                                            }`}
                                    />
                                    {errors.pickupAddress && (
                                        <p className="tw-mt-1 tw-text-sm tw-text-red-500">{errors.pickupAddress}</p>
                                    )}
                                </div>
                            </div>

                            {/* Dropoff Location (only for pickup_drop) */}
                            {wizardData.serviceType === 'pickup_drop' && (
                                <div className="tw-relative">
                                    <div className="tw-absolute tw-left-2 tw-top-1/2 tw-transform tw--translate-y-1/2 tw-w-4 tw-h-4 tw-rounded-full tw-bg-pink-500 tw-border-2 tw-border-white tw-shadow"></div>
                                    <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2 tw-ml-8">
                                        {t('dropoff_destination', 'Drop-off Destination')}
                                    </label>
                                    <div className="tw-ml-8">
                                        <input
                                            ref={dropoffInputRef}
                                            type="text"
                                            value={wizardData.dropoffAddress}
                                            onChange={(e) => updateWizardData({ dropoffAddress: e.target.value })}
                                            placeholder={t('enter_destination', "Enter destination")}
                                            className={`tw-w-full tw-px-4 tw-py-3 tw-border tw-rounded-xl ${errors.dropoffAddress ? 'tw-border-red-500' : 'tw-border-gray-300'
                                                }`}
                                        />
                                        {errors.dropoffAddress && (
                                            <p className="tw-mt-1 tw-text-sm tw-text-red-500">{errors.dropoffAddress}</p>
                                        )}
                                    </div>
                                </div>
                            )}
                        </div>

                        {/* Schedule Toggle */}
                        <div className="tw-flex tw-gap-2 tw-mb-4">
                            <button
                                type="button"
                                onClick={() => updateWizardData({ scheduleNow: false })}
                                className={`tw-px-4 tw-py-2 tw-rounded-full tw-text-sm tw-font-medium tw-transition-colors ${!wizardData.scheduleNow
                                    ? 'tw-bg-purple-600 tw-text-white'
                                    : 'tw-bg-gray-100 tw-text-gray-600 hover:tw-bg-gray-200'
                                    }`}
                            >
                                {t('schedule', 'Schedule')}
                            </button>
                            {/* <button
                                type="button"
                                onClick={() => {
                                    const now = new Date();
                                    updateWizardData({
                                        scheduleNow: true,
                                        pickupDate: now.toISOString().split('T')[0],
                                        pickupTime: now.toTimeString().slice(0, 5),
                                    });
                                }}
                                className={`tw-px-4 tw-py-2 tw-rounded-full tw-text-sm tw-font-medium tw-transition-colors ${
                                    wizardData.scheduleNow
                                        ? 'tw-bg-purple-600 tw-text-white'
                                        : 'tw-bg-gray-100 tw-text-gray-600 hover:tw-bg-gray-200'
                                }`}
                            >
                                Leave Now
                            </button> */}
                        </div>

                        {/* Date and Time */}
                        <div className="tw-grid tw-grid-cols-2 tw-gap-4 tw-mb-6">
                            <div>
                                <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2">
                                    {t('date', 'Date')}
                                </label>
                                <input
                                    type="date"
                                    value={wizardData.pickupDate}
                                    onChange={handleDateChange}
                                    min={tomorrowDate}
                                    disabled={wizardData.scheduleNow}
                                    className={`tw-w-full tw-px-4 tw-py-3 tw-border tw-rounded-xl ${errors.pickupDate ? 'tw-border-red-500' : 'tw-border-gray-300'
                                        } ${wizardData.scheduleNow ? 'tw-bg-gray-100' : ''}`}
                                />
                                {errors.pickupDate && (
                                    <p className="tw-mt-1 tw-text-sm tw-text-red-500">{errors.pickupDate}</p>
                                )}
                            </div>
                            <div>
                                <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-2">
                                    {t('time', 'Time')}
                                </label>
                                <input
                                    type="time"
                                    value={wizardData.pickupTime}
                                    onChange={handleTimeChange}
                                    disabled={wizardData.scheduleNow}
                                    className={`tw-w-full tw-px-4 tw-py-3 tw-border tw-rounded-xl ${errors.pickupTime ? 'tw-border-red-500' : 'tw-border-gray-300'
                                        } ${wizardData.scheduleNow ? 'tw-bg-gray-100' : ''}`}
                                />
                                {errors.pickupTime && (
                                    <p className="tw-mt-1 tw-text-sm tw-text-red-500">{errors.pickupTime}</p>
                                )}
                            </div>
                        </div>

                        {/* Car Hire Duration (only for car_hire) */}
                        {wizardData.serviceType === 'car_hire' && (
                            <div className="tw-mb-6">
                                <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-3">
                                    {t('duration', 'Duration')}
                                </label>
                                <div className="tw-grid tw-grid-cols-3 tw-gap-2 tw-mb-4">
                                    {['half_day', 'daily'].map((type) => (
                                        <button
                                            key={type}
                                            type="button"
                                            onClick={() => updateWizardData({ hireDurationType: type })}
                                            className={`tw-px-4 tw-py-3 tw-rounded-xl tw-text-sm tw-font-medium tw-transition-colors ${wizardData.hireDurationType === type
                                                ? 'tw-bg-purple-600 tw-text-white'
                                                : 'tw-bg-gray-100 tw-text-gray-600 hover:tw-bg-gray-200'
                                                }`}
                                        >
                                            {type === 'half_day' ? t('half_day', 'Half Day') : t('daily', 'Daily')}
                                        </button>
                                    ))}
                                </div>
                                <div className="tw-flex tw-items-center tw-gap-4">
                                    <button
                                        type="button"
                                        onClick={() => updateWizardData({ hireDurationValue: Math.max(1, wizardData.hireDurationValue - 1) })}
                                        className="tw-w-10 tw-h-10 tw-rounded-full tw-bg-gray-100 tw-flex tw-items-center tw-justify-center hover:tw-bg-gray-200"
                                    >
                                        <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 12H4" />
                                        </svg>
                                    </button>
                                    <span className="tw-text-2xl tw-font-bold tw-w-16 tw-text-center">
                                        {wizardData.hireDurationValue}
                                    </span>
                                    <button
                                        type="button"
                                        onClick={() => updateWizardData({ hireDurationValue: wizardData.hireDurationValue + 1 })}
                                        className="tw-w-10 tw-h-10 tw-rounded-full tw-bg-gray-100 tw-flex tw-items-center tw-justify-center hover:tw-bg-gray-200"
                                    >
                                        <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </button>
                                    <span className="tw-text-gray-500">
                                        {wizardData.hireDurationType === 'half_day'
                                            ? `${t('half_day_unit', 'half-day')}${wizardData.hireDurationValue > 1 ? 's' : ''}`
                                            : `${t('day_unit', 'day')}${wizardData.hireDurationValue > 1 ? 's' : ''}`}
                                    </span>
                                </div>
                            </div>
                        )}

                        {/* Navigation Buttons */}
                        <div className="tw-flex tw-justify-between tw-gap-4 tw-mt-8">
                            <button
                                type="button"
                                onClick={prevStep}
                                className="tw-px-6 tw-py-3 tw-text-gray-600 tw-font-medium hover:tw-text-gray-800 tw-flex tw-items-center tw-gap-2"
                            >
                                <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                {t('back', 'Back')}
                            </button>
                            <button
                                type="submit"
                                className="tw-px-8 tw-py-3 tw-bg-purple-600 tw-text-white tw-rounded-xl tw-font-semibold tw-flex tw-items-center tw-gap-2 hover:tw-bg-purple-700 tw-transition-colors"
                            >
                                {t('select_vehicle', 'Select Vehicle')}
                                <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                {/* Map Section */}
                <div className="tw-bg-white tw-rounded-2xl tw-shadow-lg tw-overflow-hidden">
                    <div
                        ref={mapRef}
                        className="tw-w-full tw-h-[400px] lg:tw-h-full tw-min-h-[400px] tw-bg-gray-200"
                    >
                        {!mapConfig.enabled && (
                            <div className="tw-flex tw-items-center tw-justify-center tw-h-full tw-text-gray-500">
                                <div className="tw-text-center">
                                    <svg className="tw-w-16 tw-h-16 tw-mx-auto tw-mb-4 tw-text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                                    </svg>
                                    <p>{t('map_preview_unavailable', "Map preview not available")}</p>
                                    <p className="tw-text-sm">{t('enter_addresses_above', "Please enter addresses above")}</p>
                                </div>
                            </div>
                        )}
                    </div>

                    {/* Trip Estimate Card */}
                    {/* {wizardData.serviceType === 'pickup_drop' && wizardData.pickupLatitude && wizardData.dropoffLatitude && (
                        <div className="tw-absolute tw-bottom-4 tw-left-4 tw-right-4 tw-bg-white tw-rounded-xl tw-shadow-lg tw-p-4">
                            <div className="tw-text-xs tw-text-gray-500 tw-uppercase tw-tracking-wide tw-mb-2">
                                Trip Estimation
                            </div>
                            {estimating ? (
                                <div className="tw-flex tw-items-center tw-gap-2 tw-text-gray-500">
                                    <div className="tw-animate-spin tw-rounded-full tw-h-4 tw-w-4 tw-border-b-2 tw-border-purple-600"></div>
                                    <span>Calculating...</span>
                                </div>
                            ) : tripEstimate ? (
                                <div className="tw-flex tw-items-center tw-justify-between">
                                    <div className="tw-flex tw-gap-6">
                                        <div>
                                            <span className="tw-text-2xl tw-font-bold">{tripEstimate.duration_minutes}</span>
                                            <span className="tw-text-gray-500 tw-ml-1">mins</span>
                                        </div>
                                        <div>
                                            <span className="tw-text-2xl tw-font-bold">{tripEstimate.distance_km}</span>
                                            <span className="tw-text-gray-500 tw-ml-1">km</span>
                                        </div>
                                    </div>
                                    <div className="tw-text-right">
                                        <span className="tw-text-2xl tw-font-bold tw-text-purple-600">
                                            {tripEstimate.currency} {tripEstimate.total_fare.toLocaleString()}
                                        </span>
                                        <p className="tw-text-xs tw-text-gray-500">Est. Cost</p>
                                    </div>
                                </div>
                            ) : null}
                        </div>
                    )} */}
                </div>
            </div>
        </div>
    );
}

export default ServiceSelection;
