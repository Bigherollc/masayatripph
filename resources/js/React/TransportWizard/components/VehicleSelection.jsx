import React, { useState, useEffect } from 'react';
import { useWizard } from '../App';
import transportApi from '../services/api';

// Placeholder images by vehicle type
const VEHICLE_PLACEHOLDERS = {
    sedan: 'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=400&h=300&fit=crop',
    suv: 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=400&h=300&fit=crop',
    van: 'https://images.unsplash.com/photo-1559416523-140ddc3d238c?w=400&h=300&fit=crop',
    luxury: 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=400&h=300&fit=crop',
    minibus: 'https://images.unsplash.com/photo-1570125909232-eb263c188f7e?w=400&h=300&fit=crop',
    default: 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=400&h=300&fit=crop',
};

const getVehicleImage = (vehicle) => {
    if (vehicle.image) return vehicle.image;
    return VEHICLE_PLACEHOLDERS[vehicle.vehicle_type] || VEHICLE_PLACEHOLDERS.default;
};

function VehicleSelection() {
    const { wizardData, updateWizardData, nextStep, prevStep, t } = useWizard();
    const [vehicles, setVehicles] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [filterType, setFilterType] = useState('all');

    useEffect(() => {
        fetchAvailableVehicles();
    }, []);

    const fetchAvailableVehicles = async () => {
        setLoading(true);
        setError(null);
        try {
            const result = await transportApi.getAvailableVehicles({
                service_type: wizardData.serviceType,
                pickup_date: wizardData.pickupDate,
                pickup_time: wizardData.pickupTime,
                pickup_latitude: wizardData.pickupLatitude,
                pickup_longitude: wizardData.pickupLongitude,
                dropoff_latitude: wizardData.dropoffLatitude,
                dropoff_longitude: wizardData.dropoffLongitude,
                hire_duration_type: wizardData.hireDurationType,
                hire_duration_value: wizardData.hireDurationValue,
            });

            setVehicles(result.vehicles || []);
        } catch (err) {
            console.error('Failed to fetch vehicles:', err);
            setError(t('error_loading_vehicles_retry', 'Failed to load available vehicles. Please try again.'));
        } finally {
            setLoading(false);
        }
    };

    const handleVehicleSelect = (vehicle) => {
        updateWizardData({
            selectedVehicle: vehicle,
            estimate: vehicle.estimate,
        });
    };

    const handleContinue = () => {
        if (wizardData.selectedVehicle) {
            nextStep();
        }
    };

    const filteredVehicles = filterType === 'all'
        ? vehicles
        : vehicles.filter(v => v.vehicle_type === filterType);

    const vehicleTypes = [...new Set(vehicles.map(v => v.vehicle_type))];

    if (loading) {
        return (
            <div className="tw-max-w-6xl tw-mx-auto">
                <div className="tw-bg-white tw-rounded-2xl tw-shadow-lg tw-p-8">
                    <div className="tw-flex tw-items-center tw-justify-center tw-h-64">
                        <div className="tw-text-center">
                            <div className="tw-animate-spin tw-rounded-full tw-h-12 tw-w-12 tw-border-b-2 tw-border-purple-600 tw-mx-auto tw-mb-4"></div>
                            <p className="tw-text-gray-500">{t('finding_available_vehicles', 'Finding available vehicles...')}</p>
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    if (error) {
        return (
            <div className="">
                <div className="tw-bg-white tw-rounded-2xl tw-shadow-lg tw-p-8">
                    <div className="tw-text-center tw-py-12">
                        <svg className="tw-w-16 tw-h-16 tw-mx-auto tw-text-red-400 tw-mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 className="tw-text-xl tw-font-semibold tw-text-gray-800 tw-mb-2">{t('error_loading_vehicles', 'Error Loading Vehicles')}</h3>
                        <p className="tw-text-gray-500 tw-mb-4">{error}</p>
                        <button
                            onClick={fetchAvailableVehicles}
                            className="tw-px-6 tw-py-2 tw-bg-purple-600 tw-text-white tw-rounded-xl hover:tw-bg-purple-700"
                        >
                            {t('try_again', 'Try Again')}
                        </button>
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div className="tw-max-w-6xl tw-mx-auto">
            <div className="tw-grid tw-grid-cols-1 lg:tw-grid-cols-3 tw-gap-8">
                {/* Vehicle List */}
                <div className="lg:tw-col-span-2">
                    <div className="tw-bg-white tw-rounded-2xl tw-shadow-lg tw-p-8">
                        <h1 className="tw-text-3xl tw-font-bold tw-text-gray-800 tw-mb-2">
                            {t('choose_your', 'Choose your')} <span className="tw-text-purple-600">{t('ride', 'ride')}</span>
                        </h1>
                        <p className="tw-text-gray-500 tw-mb-6">
                            {t('select_premium_fleet', 'Select from our premium fleet of vehicles')}
                        </p>

                        {/* Filter Tabs */}
                        <div className="tw-flex tw-gap-2 tw-mb-6 tw-overflow-x-auto tw-pb-2">
                            <button
                                onClick={() => setFilterType('all')}
                                className={`tw-px-4 tw-py-2 tw-rounded-full tw-text-sm tw-font-medium tw-whitespace-nowrap tw-transition-colors ${filterType === 'all'
                                    ? 'tw-bg-purple-600 tw-text-white'
                                    : 'tw-bg-gray-100 tw-text-gray-600 hover:tw-bg-gray-200'
                                    }`}
                            >
                                {t('all_vehicles', 'All Vehicles')}
                            </button>
                            {vehicleTypes.map(type => (
                                <button
                                    key={type}
                                    onClick={() => setFilterType(type)}
                                    className={`tw-px-4 tw-py-2 tw-rounded-full tw-text-sm tw-font-medium tw-whitespace-nowrap tw-capitalize tw-transition-colors ${filterType === type
                                        ? 'tw-bg-purple-600 tw-text-white'
                                        : 'tw-bg-gray-100 tw-text-gray-600 hover:tw-bg-gray-200'
                                        }`}
                                >
                                    {type}
                                </button>
                            ))}
                        </div>

                        {/* Vehicle Cards */}
                        {filteredVehicles.length === 0 ? (
                            <div className="tw-text-center tw-py-12">
                                <svg className="tw-w-16 tw-h-16 tw-mx-auto tw-text-gray-300 tw-mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <p className="tw-text-gray-500">{t('no_vehicles_available', 'No vehicles available for this service')}</p>
                            </div>
                        ) : (
                            <div className="tw-space-y-4">
                                {filteredVehicles.map(vehicle => (
                                    <div
                                        key={vehicle.id}
                                        onClick={() => handleVehicleSelect(vehicle)}
                                        className={`tw-border-2 tw-rounded-xl tw-p-4 tw-cursor-pointer tw-transition-all ${wizardData.selectedVehicle?.id === vehicle.id
                                            ? 'tw-border-purple-600 tw-bg-purple-50'
                                            : 'tw-border-gray-200 hover:tw-border-gray-300'
                                            }`}
                                    >
                                        <div className="tw-flex tw-gap-4">
                                            {/* Vehicle Image */}
                                            <div className="tw-w-32 tw-h-24 tw-bg-gray-100 tw-rounded-lg tw-overflow-hidden tw-flex-shrink-0">
                                                <img
                                                    src={getVehicleImage(vehicle)}
                                                    alt={vehicle.name}
                                                    className="tw-w-full tw-h-full tw-object-cover"
                                                    onError={(e) => {
                                                        e.target.src = VEHICLE_PLACEHOLDERS.default;
                                                    }}
                                                />
                                            </div>

                                            {/* Vehicle Info */}
                                            <div className="tw-flex-1">
                                                <div className="tw-flex tw-items-start tw-justify-between">
                                                    <div>
                                                        <h3 className="tw-font-semibold tw-text-gray-800">{vehicle.name}</h3>
                                                        <p className="tw-text-sm tw-text-gray-500">
                                                            {vehicle.brand} {vehicle.model}
                                                        </p>
                                                    </div>
                                                    <span className={`tw-px-2 tw-py-1 tw-text-xs tw-font-medium tw-rounded-full tw-capitalize ${vehicle.vehicle_type === 'luxury'
                                                        ? 'tw-bg-yellow-100 tw-text-yellow-700'
                                                        : vehicle.vehicle_type === 'suv'
                                                            ? 'tw-bg-blue-100 tw-text-blue-700'
                                                            : 'tw-bg-gray-100 tw-text-gray-700'
                                                        }`}>
                                                        {vehicle.vehicle_type}
                                                    </span>
                                                </div>

                                                <div className="tw-flex tw-items-center tw-gap-4 tw-mt-2">
                                                    <div className="tw-flex tw-items-center tw-gap-1 tw-text-sm tw-text-gray-500">
                                                        <svg className="tw-w-4 tw-h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                        </svg>
                                                        {vehicle.passenger_capacity} {t('passengers', 'passengers')}
                                                    </div>
                                                    <div className="tw-flex tw-items-center tw-gap-1 tw-text-sm tw-text-gray-500">
                                                        <svg className="tw-w-4 tw-h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                        </svg>
                                                        {vehicle.luggage_capacity} {t('bags', 'bags')}
                                                    </div>
                                                </div>
                                            </div>

                                            {/* Price */}
                                            <div className="tw-text-right">
                                                {vehicle.estimate && (
                                                    <>
                                                        <p className="tw-text-2xl tw-font-bold tw-text-purple-600">
                                                            {vehicle.estimate?.currency || vehicle.pricing?.currency || 'PHP'} {vehicle.estimate.total_fare?.toLocaleString()}
                                                        </p>
                                                        {vehicle.estimate.total_points && (
                                                            <p className="tw-text-sm tw-font-medium tw-text-pink-600">
                                                                {t('or', 'or')} {vehicle.estimate.total_points?.toLocaleString()} {t('points', 'Points')}
                                                            </p>
                                                        )}
                                                        {wizardData.serviceType === 'pickup_drop' && vehicle.estimate.distance_km && (
                                                            <p className="tw-text-xs tw-text-gray-500">
                                                                {vehicle.estimate.distance_km} km • {vehicle.estimate.duration_minutes} mins
                                                            </p>
                                                        )}
                                                    </>
                                                )}
                                            </div>
                                        </div>

                                        {/* Selected indicator */}
                                        {wizardData.selectedVehicle?.id === vehicle.id && (
                                            <div className="tw-mt-3 tw-pt-3 tw-border-t tw-border-purple-200">
                                                <div className="tw-flex tw-items-center tw-gap-2 tw-text-purple-600">
                                                    <svg className="tw-w-5 tw-h-5" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                                                    </svg>
                                                    <span className="tw-text-sm tw-font-medium">{t('selected', 'Selected')}</span>
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                ))}
                            </div>
                        )}
                    </div>
                </div>

                {/* Booking Summary Sidebar */}
                <div className="lg:tw-col-span-1">
                    <div className="tw-bg-white tw-rounded-2xl tw-shadow-lg tw-p-6 tw-sticky tw-top-4">
                        <div className="tw-flex tw-items-center tw-justify-between tw-mb-6">
                            <h2 className="tw-text-lg tw-font-semibold tw-text-gray-800">{t('booking_summary', 'Booking Summary')}</h2>
                            <svg className="tw-w-5 tw-h-5 tw-text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>

                        {/* Service Type */}
                        <div className="tw-flex tw-items-center tw-gap-3 tw-mb-4 tw-pb-4 tw-border-b">
                            <div className="tw-w-10 tw-h-10 tw-bg-purple-100 tw-rounded-lg tw-flex tw-items-center tw-justify-center">
                                <svg className="tw-w-5 tw-h-5 tw-text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                            </div>
                            <div>
                                <p className="tw-text-xs tw-text-gray-500 tw-uppercase">{t('service', 'Service')}</p>
                                <p className="tw-font-medium tw-text-gray-800">
                                    {wizardData.serviceType === 'pickup_drop' ? t('pickup_drop', 'Pickup & Drop') : t('car_hire', 'Car Hire')}
                                </p>
                            </div>
                        </div>

                        {/* Pickup Location */}
                        <div className="tw-flex tw-items-start tw-gap-3 tw-mb-4">
                            <div className="tw-w-10 tw-h-10 tw-bg-blue-100 tw-rounded-lg tw-flex tw-items-center tw-justify-center tw-flex-shrink-0">
                                <svg className="tw-w-5 tw-h-5 tw-text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p className="tw-text-xs tw-text-gray-500 tw-uppercase">{t('pickup', 'Pickup')}</p>
                                <p className="tw-font-medium tw-text-gray-800 tw-text-sm">{wizardData.pickupAddress || t('not_set', 'Not set')}</p>
                            </div>
                        </div>

                        {/* Dropoff Location (for pickup_drop) */}
                        {wizardData.serviceType === 'pickup_drop' && (
                            <div className="tw-flex tw-items-start tw-gap-3 tw-mb-4 tw-pb-4 tw-border-b">
                                <div className="tw-w-10 tw-h-10 tw-bg-pink-100 tw-rounded-lg tw-flex tw-items-center tw-justify-center tw-flex-shrink-0">
                                    <svg className="tw-w-5 tw-h-5 tw-text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p className="tw-text-xs tw-text-gray-500 tw-uppercase">{t('dropoff', 'Drop-off')}</p>
                                    <p className="tw-font-medium tw-text-gray-800 tw-text-sm">{wizardData.dropoffAddress || t('not_set', 'Not set')}</p>
                                </div>
                            </div>
                        )}

                        {/* Schedule */}
                        <div className="tw-flex tw-items-center tw-gap-3 tw-mb-4 tw-pb-4 tw-border-b">
                            <div className="tw-w-10 tw-h-10 tw-bg-green-100 tw-rounded-lg tw-flex tw-items-center tw-justify-center">
                                <svg className="tw-w-5 tw-h-5 tw-text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p className="tw-text-xs tw-text-gray-500 tw-uppercase">{t('schedule', 'Schedule')}</p>
                                <p className="tw-font-medium tw-text-gray-800">
                                    {wizardData.pickupDate ? new Date(wizardData.pickupDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) : t('not_set', 'Not set')}
                                    {wizardData.pickupTime && `, ${wizardData.pickupTime}`}
                                </p>
                                {wizardData.serviceType === 'car_hire' && (
                                    <p className="tw-text-xs tw-text-gray-500">
                                        {t('duration_label', 'Duration:')} {wizardData.hireDurationValue} {
                                            wizardData.hireDurationType === 'hourly' ? t('hour_unit', 'hour(s)') :
                                                wizardData.hireDurationType === 'half_day' ? t('half_day_unit', 'half-day(s)') : t('day_unit', 'day(s)')
                                        }
                                    </p>
                                )}
                            </div>
                        </div>

                        {/* Estimated Price */}
                        {wizardData.selectedVehicle && wizardData.estimate && (
                            <div className="tw-bg-purple-50 tw-rounded-xl tw-p-4 tw-mb-6">
                                <div className="tw-flex tw-justify-between tw-items-center">
                                    <span className="tw-text-gray-600">{t('estimated_total', 'Estimated Total')}</span>
                                    <span className="tw-text-2xl tw-font-bold tw-text-purple-600">
                                        {wizardData.estimate?.currency || wizardData.selectedVehicle.pricing?.currency || 'PHP'} {wizardData.estimate.total_fare?.toLocaleString()}
                                    </span>
                                </div>
                            </div>
                        )}

                        {/* Action Buttons */}
                        <button
                            onClick={handleContinue}
                            disabled={!wizardData.selectedVehicle}
                            className={`tw-w-full tw-py-3 tw-rounded-xl tw-font-semibold tw-flex tw-items-center tw-justify-center tw-gap-2 tw-transition-colors ${wizardData.selectedVehicle
                                ? 'tw-bg-purple-600 tw-text-white hover:tw-bg-purple-700'
                                : 'tw-bg-gray-200 tw-text-gray-500 tw-cursor-not-allowed'
                                }`}
                        >
                            {t('continue_to_payment', 'Continue to Payment')}
                            <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>

                        <button
                            onClick={prevStep}
                            className="tw-w-full tw-py-3 tw-text-gray-600 tw-font-medium hover:tw-text-gray-800 tw-mt-3"
                        >
                            {t('back', 'Back')}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    );
}

export default VehicleSelection;
