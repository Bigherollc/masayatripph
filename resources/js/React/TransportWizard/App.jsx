import React, { useState, useEffect, createContext, useContext } from 'react';
import transportApi from './services/api';

// Context for wizard state
const WizardContext = createContext(null);

export const useWizard = () => {
    const context = useContext(WizardContext);
    if (!context) {
        throw new Error('useWizard must be used within WizardProvider');
    }
    return context;
};

// Import step components
import CustomerInfo from './components/CustomerInfo';
import ServiceSelection from './components/ServiceSelection';
import VehicleSelection from './components/VehicleSelection';
import PaymentStep from './components/PaymentStep';
import BookingSuccess from './components/BookingSuccess';



function TransportWizardApp({ isAuthenticated = false, user = null, translations = {} }) {
    const [currentStep, setCurrentStep] = useState(1);
    const [isComplete, setIsComplete] = useState(false);
    const [mapConfig, setMapConfig] = useState({ api_key: null, enabled: false });
    const [loading, setLoading] = useState(true);

    // Helper function to get translation
    const t = (key, fallback = '') => translations[key] || fallback || key;

    const STEPS = [
        { id: 1, title: t('step_your_details', 'Your Details'), component: CustomerInfo },
        { id: 2, title: t('step_service_location', 'Service & Location'), component: ServiceSelection },
        { id: 3, title: t('step_select_vehicle', 'Select Vehicle'), component: VehicleSelection },
        { id: 4, title: t('step_payment', 'Payment'), component: PaymentStep },
    ];

    // Wizard data state
    const [wizardData, setWizardData] = useState({
        // Step 1: Customer Info
        customerName: '',
        customerEmail: '',
        customerPhone: '',
        customerCountryCode: '+63',

        // Step 2: Service Selection
        serviceType: 'pickup_drop', // 'pickup_drop' or 'car_hire'
        pickupAddress: '',
        pickupLatitude: null,
        pickupLongitude: null,
        dropoffAddress: '',
        dropoffLatitude: null,
        dropoffLongitude: null,
        pickupDate: '',
        pickupTime: '',
        scheduleNow: false,
        hireDurationType: 'half_day', // 'half_day', 'daily'
        hireDurationValue: 1,

        // Step 3: Vehicle Selection
        selectedVehicle: null,
        estimate: null,

        // Step 4: Payment
        paymentMethod: '',

        // Booking result
        booking: null,
    });

    // Load map configuration on mount
    useEffect(() => {
        const loadConfig = async () => {
            try {
                const config = await transportApi.getMapConfig();
                setMapConfig(config);
            } catch (error) {
                console.error('Failed to load map config:', error);
            } finally {
                setLoading(false);
            }
        };
        loadConfig();
    }, []);

    const updateWizardData = (data) => {
        setWizardData(prev => ({ ...prev, ...data }));
    };

    const nextStep = () => {
        if (currentStep < STEPS.length) {
            setCurrentStep(prev => prev + 1);
        }
    };

    const prevStep = () => {
        if (currentStep > 1) {
            setCurrentStep(prev => prev - 1);
        }
    };

    const goToStep = (step) => {
        if (step >= 1 && step <= STEPS.length) {
            setCurrentStep(step);
        }
    };

    const completeBooking = (booking) => {
        updateWizardData({ booking });
        setIsComplete(true);
    };

    const resetWizard = () => {
        setWizardData({
            customerName: '',
            customerEmail: '',
            customerPhone: '',
            customerCountryCode: '+63',
            serviceType: 'pickup_drop',
            pickupAddress: '',
            pickupLatitude: null,
            pickupLongitude: null,
            dropoffAddress: '',
            dropoffLatitude: null,
            dropoffLongitude: null,
            pickupDate: '',
            pickupTime: '',
            scheduleNow: false,
            hireDurationType: 'half_day',
            hireDurationValue: 1,
            selectedVehicle: null,
            estimate: null,
            paymentMethod: '',
            booking: null,
        });
        setCurrentStep(1);
        setIsComplete(false);
    };

    const contextValue = {
        currentStep,
        wizardData,
        mapConfig,
        isAuthenticated,
        user,
        translations,
        t,
        updateWizardData,
        nextStep,
        prevStep,
        goToStep,
        completeBooking,
        resetWizard,
    };

    if (loading) {
        return (
            <div className="tw-flex tw-items-center tw-justify-center tw-min-h-[400px]">
                <div className="tw-animate-spin tw-rounded-full tw-h-12 tw-w-12 tw-border-b-2 tw-border-purple-600"></div>
            </div>
        );
    }

    if (isComplete) {
        return (
            <WizardContext.Provider value={contextValue}>
                <BookingSuccess />
            </WizardContext.Provider>
        );
    }

    const CurrentStepComponent = STEPS[currentStep - 1].component;
    const progress = (currentStep / STEPS.length) * 100;

    return (
        <WizardContext.Provider value={contextValue}>
            <div className="tw-min-h-screen tw-bg-gray-50">

                {/* <div className="tw-bg-white tw-shadow-sm tw-border-b">
                    <div className="tw-container tw-mx-auto tw-px-4 tw-py-4">
                        <div className="tw-flex tw-items-center tw-justify-between">
                            <div className="tw-flex tw-items-center tw-gap-3">
                                <div className="tw-w-10 tw-h-10 tw-bg-purple-600 tw-rounded-lg tw-flex tw-items-center tw-justify-center">
                                    <svg className="tw-w-6 tw-h-6 tw-text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                    </svg>
                                </div>
                                <span className="tw-text-xl tw-font-semibold tw-text-gray-800">Transport Booking</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div className="tw-bg-white tw-border-b">
                    <div className="tw-container tw-mx-auto tw-px-4 tw-py-6">
                        <div className="tw-flex tw-items-center tw-justify-between tw-mb-4">
                            <span className="tw-text-sm tw-font-medium tw-text-purple-600">
                                STEP {currentStep} OF {STEPS.length}
                            </span>
                            <span className="tw-text-sm tw-text-gray-500">
                                {Math.round(progress)}% Completed
                            </span>
                        </div>
                        <div className="tw-w-full tw-bg-gray-200 tw-rounded-full tw-h-2">
                            <div 
                                className="tw-bg-purple-600 tw-h-2 tw-rounded-full tw-transition-all tw-duration-300"
                                style={{ width: `${progress}%` }}
                            ></div>
                        </div>
                        
                        <div className="tw-flex tw-justify-between tw-mt-4">
                            {STEPS.map((step, index) => (
                                <div 
                                    key={step.id}
                                    className={`tw-flex tw-items-center tw-gap-2 ${index < currentStep - 1 ? 'tw-cursor-pointer' : ''}`}
                                    onClick={() => index < currentStep - 1 && goToStep(step.id)}
                                >
                                    <div className={`tw-w-8 tw-h-8 tw-rounded-full tw-flex tw-items-center tw-justify-center tw-text-sm tw-font-medium ${
                                        step.id < currentStep 
                                            ? 'tw-bg-green-500 tw-text-white' 
                                            : step.id === currentStep 
                                                ? 'tw-bg-purple-600 tw-text-white' 
                                                : 'tw-bg-gray-200 tw-text-gray-500'
                                    }`}>
                                        {step.id < currentStep ? (
                                            <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                                            </svg>
                                        ) : step.id}
                                    </div>
                                    <span className={`tw-text-sm tw-hidden sm:tw-block ${
                                        step.id === currentStep ? 'tw-text-purple-600 tw-font-medium' : 'tw-text-gray-500'
                                    }`}>
                                        {step.title}
                                    </span>
                                </div>
                            ))}
                        </div>
                    </div>
                </div> */}

                {/* Main Content */}
                <div className="tw-container tw-mx-auto tw-px-4 tw-py-8">
                    <CurrentStepComponent />
                </div>
            </div>
        </WizardContext.Provider>
    );
}

export default TransportWizardApp;
