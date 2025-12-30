import React, { useState } from 'react';
import { useWizard } from '../App';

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

function CustomerInfo() {
    const { wizardData, updateWizardData, nextStep, t } = useWizard();
    const [errors, setErrors] = useState({});

    const validateForm = () => {
        const newErrors = {};

        if (!wizardData.customerName.trim()) {
            newErrors.customerName = 'Full name is required';
        }

        if (!wizardData.customerEmail.trim()) {
            newErrors.customerEmail = 'Email is required';
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(wizardData.customerEmail)) {
            newErrors.customerEmail = 'Please enter a valid email';
        }

        if (!wizardData.customerPhone.trim()) {
            newErrors.customerPhone = 'Phone number is required';
        }

        setErrors(newErrors);
        return Object.keys(newErrors).length === 0;
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        if (validateForm()) {
            nextStep();
        }
    };

    const handleChange = (field) => (e) => {
        updateWizardData({ [field]: e.target.value });
        if (errors[field]) {
            setErrors(prev => ({ ...prev, [field]: undefined }));
        }
    };

    return (
        <div className="">
            <div className="tw-bg-white tw-rounded-2xl tw-shadow-lg tw-overflow-hidden">
                <div className="tw-grid tw-grid-cols-1 lg:tw-grid-cols-2">
                    <div className="tw-p-8">
                        <h1 className="tw-text-3xl tw-font-bold tw-text-gray-800 tw-mb-2">
                            Let's get you <span className="tw-text-purple-600">moving</span>
                        </h1>
                        <p className="tw-text-gray-500 tw-mb-8">
                            Enter your details to start your premium ride experience.
                        </p>

                        <form onSubmit={handleSubmit} className="tw-space-y-5">
                            <div>
                                <label className="tw-block tw-text-sm tw-font-medium tw-text-gray-700 tw-mb-3">
                                    {t('service_type', 'Service Type')}
                                </label>
                                <div className="tw-grid tw-grid-cols-2 tw-gap-3">
                                    {/* Pickup & Drop Option */}
                                    <button
                                        type="button"
                                        onClick={() => updateWizardData({ serviceType: 'pickup_drop' })}
                                        className={`tw-relative tw-p-4 tw-rounded-xl tw-border-2 tw-text-left tw-transition-all tw-h-full ${
                                            wizardData.serviceType === 'pickup_drop'
                                                ? 'tw-border-purple-600 tw-bg-purple-50'
                                                : 'tw-border-gray-200 hover:tw-border-gray-300 hover:tw-bg-gray-50'
                                        }`}
                                    >
                                        {wizardData.serviceType === 'pickup_drop' && (
                                            <div className="tw-absolute tw-top-3 tw-right-3 tw-w-5 tw-h-5 tw-rounded-full tw-bg-purple-600 tw-flex tw-items-center tw-justify-center">
                                                <svg className="tw-w-3 tw-h-3 tw-text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        )}
                                        <div className="tw-w-10 tw-h-10 tw-rounded-lg tw-bg-purple-100 tw-flex tw-items-center tw-justify-center tw-mb-3">
                                            <svg className="tw-w-5 tw-h-5 tw-text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                            </svg>
                                        </div>
                                        <h3 className="tw-font-semibold tw-text-gray-800 tw-mb-1">Pickup & Drop</h3>
                                        <p className="tw-text-xs tw-text-gray-500 tw-leading-relaxed">Point-to-point transfer service</p>
                                    </button>

                                    {/* Car Hire Option */}
                                    <button
                                        type="button"
                                        onClick={() => updateWizardData({ serviceType: 'car_hire' })}
                                        className={`tw-relative tw-p-4 tw-rounded-xl tw-border-2 tw-text-left tw-transition-all tw-h-full ${
                                            wizardData.serviceType === 'car_hire'
                                                ? 'tw-border-purple-600 tw-bg-purple-50'
                                                : 'tw-border-gray-200 hover:tw-border-gray-300 hover:tw-bg-gray-50'
                                        }`}
                                    >
                                        {wizardData.serviceType === 'car_hire' && (
                                            <div className="tw-absolute tw-top-3 tw-right-3 tw-w-5 tw-h-5 tw-rounded-full tw-bg-purple-600 tw-flex tw-items-center tw-justify-center">
                                                <svg className="tw-w-3 tw-h-3 tw-text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                        )}
                                        <div className="tw-w-10 tw-h-10 tw-rounded-lg tw-bg-purple-100 tw-flex tw-items-center tw-justify-center tw-mb-3">
                                            <svg className="tw-w-5 tw-h-5 tw-text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </div>
                                        <h3 className="tw-font-semibold tw-text-gray-800 tw-mb-1">{t('car_hire', 'Car Hire')}</h3>
                                        <p className="tw-text-xs tw-text-gray-500 tw-leading-relaxed">Hire with driver by the hour</p>
                                    </button>
                                </div>
                            </div>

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
                                        className={`tw-w-full tw-pl-12 tw-pr-4 tw-py-3 tw-border tw-rounded-xl focus:tw-ring-2 focus:tw-ring-purple-500 focus:tw-border-purple-500 tw-outline-none tw-transition-all ${
                                            errors.customerName ? 'tw-border-red-500' : 'tw-border-gray-300'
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
                                        className={`tw-w-full tw-pl-12 tw-pr-4 tw-py-3 tw-border tw-rounded-xl focus:tw-ring-2 focus:tw-ring-purple-500 focus:tw-border-purple-500 tw-outline-none tw-transition-all ${
                                            errors.customerEmail ? 'tw-border-red-500' : 'tw-border-gray-300'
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
                                        className={`tw-flex-1 tw-px-4 tw-py-3 tw-border tw-rounded-xl focus:tw-ring-2 focus:tw-ring-purple-500 focus:tw-border-purple-500 tw-outline-none tw-transition-all ${
                                            errors.customerPhone ? 'tw-border-red-500' : 'tw-border-gray-300'
                                        }`}
                                    />
                                </div>
                                {errors.customerPhone && (
                                    <p className="tw-mt-1 tw-text-sm tw-text-red-500">{errors.customerPhone}</p>
                                )}
                            </div>

                            <button
                                type="submit"
                                className="tw-w-full tw-bg-purple-600 tw-text-white tw-py-3.5 tw-rounded-xl tw-font-semibold tw-flex tw-items-center tw-justify-center tw-gap-2 hover:tw-bg-purple-700 tw-transition-colors tw-shadow-lg tw-shadow-purple-200"
                            >
                                Continue to Destination
                                <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>

                            <p className="tw-text-center tw-text-xs tw-text-gray-500 tw-mt-4">
                                By continuing, you agree to our{' '}
                                <a href="#" className="tw-text-purple-600 hover:tw-underline">Terms</a>
                                {' '}and{' '}
                                <a href="#" className="tw-text-purple-600 hover:tw-underline">Privacy Policy</a>
                            </p>
                        </form>
                    </div>

                    <div className="tw-hidden lg:tw-block tw-bg-gradient-to-br tw-from-purple-500 tw-to-pink-500 tw-p-8 tw-relative tw-overflow-hidden">
                        {/* Background Image */}
                        <div 
                            className="tw-absolute tw-inset-0 tw-opacity-30"
                            style={{
                                backgroundImage: 'url(https://images.pexels.com/photos/787472/pexels-photo-787472.jpeg?w=800&h=1000&fit=crop)',
                                backgroundSize: 'cover',
                                backgroundPosition: 'center',
                            }}
                        ></div>
                        
                        <div className="tw-absolute tw-top-6 tw-text-white tw-text-opacity-80 tw-z-10">
                            <span className="tw-text-sm tw-font-medium tw-tracking-wider">PREMIUM</span>
                            <h2 className="tw-text-3xl tw-font-bold">RIDE EXPERIENCE</h2>
                        </div>
                        
                        <div className="tw-absolute tw-bottom-8 tw-left-8 tw-right-8 tw-text-white tw-z-10">
                            <div className="tw-flex tw-items-center tw-gap-2 tw-mb-2">
                                <svg className="tw-w-5 tw-h-5 tw-text-blue-300" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                                <span className="tw-text-sm">Secure Booking</span>
                            </div>
                            <h3 className="tw-text-2xl tw-font-bold tw-mb-2">Premium comfort, every mile.</h3>
                            <p className="tw-text-sm tw-text-white tw-text-opacity-80">
                                Experience the difference with our top-rated drivers and luxury fleet.
                            </p>
                            <div className="tw-flex tw-items-center tw-gap-3 tw-mt-4">
                                <div className="tw-flex -tw-space-x-2">
                                    <div className="tw-w-8 tw-h-8 tw-rounded-full tw-bg-blue-400"></div>
                                    <div className="tw-w-8 tw-h-8 tw-rounded-full tw-bg-green-400"></div>
                                    <div className="tw-w-8 tw-h-8 tw-rounded-full tw-bg-yellow-400"></div>
                                </div>
                                <div>
                                    <span className="tw-font-bold">4.9/5 Rating</span>
                                    <p className="tw-text-xs tw-text-white tw-text-opacity-80">from 2k+ reviews</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

export default CustomerInfo;
