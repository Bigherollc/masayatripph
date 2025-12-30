import React from 'react';
import { useWizard } from '../App';

function BookingSuccess() {
    const { wizardData, resetWizard, t } = useWizard();
    const booking = wizardData.booking;

    if (!booking) {
        return (
            <div className="tw-max-w-2xl tw-mx-auto tw-text-center tw-py-12">
                <p className="tw-text-gray-500">No booking information available</p>
                <button
                    onClick={resetWizard}
                    className="tw-mt-4 tw-px-6 tw-py-2 tw-bg-purple-600 tw-text-white tw-rounded-xl hover:tw-bg-purple-700"
                >
                    Start New Booking
                </button>
            </div>
        );
    }

    return (
        <div className="tw-min-h-screen tw-bg-gray-50 tw-py-12">
            <div className="tw-max-w-2xl tw-mx-auto tw-px-4">
                <div className="tw-bg-white tw-rounded-2xl tw-shadow-lg tw-overflow-hidden">
                    {/* Success Header */}
                    <div className="tw-bg-gradient-to-br tw-from-green-400 tw-to-green-600 tw-p-8 tw-text-center tw-text-white">
                        <div className="tw-w-20 tw-h-20 tw-bg-white tw-rounded-full tw-flex tw-items-center tw-justify-center tw-mx-auto tw-mb-4">
                            <svg className="tw-w-10 tw-h-10 tw-text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={3} d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h1 className="tw-text-3xl tw-font-bold tw-mb-2">{t('booking_confirmed', 'Booking Confirmed!')}</h1>
                        <p className="tw-opacity-90">{t('thank_you_booking', 'Your transport has been successfully booked')}</p>
                    </div>

                    {/* Booking Details */}
                    <div className="tw-p-8">
                        <div className="tw-bg-gray-50 tw-rounded-xl tw-p-6 tw-mb-6">
                            <div className="tw-flex tw-justify-between tw-items-center tw-mb-4">
                                <span className="tw-text-sm tw-text-gray-500">{t('booking_number', 'Booking Number')}</span>
                                <span className="tw-font-mono tw-font-bold tw-text-purple-600 tw-text-lg">
                                    {booking.booking_number}
                                </span>
                            </div>
                            <div className="tw-flex tw-justify-between tw-items-center">
                                <span className="tw-text-sm tw-text-gray-500">Status</span>
                                <span className="tw-px-3 tw-py-1 tw-bg-green-100 tw-text-green-700 tw-rounded-full tw-text-sm tw-font-medium tw-capitalize">
                                    {booking.status}
                                </span>
                            </div>
                        </div>

                        {/* Trip Details */}
                        <h2 className="tw-font-semibold tw-text-gray-800 tw-mb-4">{t('trip_details', 'Trip Details')}</h2>
                        
                        <div className="tw-space-y-4 tw-mb-6">
                            <div className="tw-flex tw-items-start tw-gap-4">
                                <div className="tw-w-10 tw-h-10 tw-bg-purple-100 tw-rounded-full tw-flex tw-items-center tw-justify-center tw-flex-shrink-0">
                                    <svg className="tw-w-5 tw-h-5 tw-text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7h12m0 0l-4-4m4 4l-4 4" />
                                    </svg>
                                </div>
                                <div>
                                    <p className="tw-text-sm tw-text-gray-500">{t('service_type', 'Service Type')}</p>
                                    <p className="tw-font-medium tw-text-gray-800">
                                        {booking.service_type === 'pickup_drop' ? 'Pickup & Drop' : 'Car Hire'}
                                    </p>
                                </div>
                            </div>

                            <div className="tw-flex tw-items-start tw-gap-4">
                                <div className="tw-w-10 tw-h-10 tw-bg-blue-100 tw-rounded-full tw-flex tw-items-center tw-justify-center tw-flex-shrink-0">
                                    <svg className="tw-w-5 tw-h-5 tw-text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p className="tw-text-sm tw-text-gray-500">Pickup</p>
                                    <p className="tw-font-medium tw-text-gray-800">{booking.pickup?.address}</p>
                                    <p className="tw-text-sm tw-text-gray-500">
                                        {booking.pickup?.date} at {booking.pickup?.time}
                                    </p>
                                </div>
                            </div>

                            {booking.dropoff && (
                                <div className="tw-flex tw-items-start tw-gap-4">
                                    <div className="tw-w-10 tw-h-10 tw-bg-pink-100 tw-rounded-full tw-flex tw-items-center tw-justify-center tw-flex-shrink-0">
                                        <svg className="tw-w-5 tw-h-5 tw-text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p className="tw-text-sm tw-text-gray-500">Drop-off</p>
                                        <p className="tw-font-medium tw-text-gray-800">{booking.dropoff.address}</p>
                                    </div>
                                </div>
                            )}

                            {booking.vehicle && (
                                <div className="tw-flex tw-items-start tw-gap-4">
                                    <div className="tw-w-10 tw-h-10 tw-bg-gray-100 tw-rounded-full tw-flex tw-items-center tw-justify-center tw-flex-shrink-0 tw-overflow-hidden">
                                        {booking.vehicle.image ? (
                                            <img src={booking.vehicle.image} alt={booking.vehicle.name} className="tw-w-full tw-h-full tw-object-cover" />
                                        ) : (
                                            <svg className="tw-w-5 tw-h-5 tw-text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7h12m0 0l-4-4m4 4l-4 4" />
                                            </svg>
                                        )}
                                    </div>
                                    <div>
                                        <p className="tw-text-sm tw-text-gray-500">Vehicle</p>
                                        <p className="tw-font-medium tw-text-gray-800">{booking.vehicle.name}</p>
                                        <p className="tw-text-sm tw-text-gray-500 tw-capitalize">{booking.vehicle.type}</p>
                                    </div>
                                </div>
                            )}
                        </div>

                        {/* Payment Summary */}
                        <div className="tw-border-t tw-pt-6">
                            <h2 className="tw-font-semibold tw-text-gray-800 tw-mb-4">{t('payment_summary', 'Payment Summary')}</h2>
                            <div className="tw-flex tw-justify-between tw-items-center tw-py-4 tw-bg-purple-50 tw-rounded-xl tw-px-4">
                                <span className="tw-text-gray-600">{t('total_paid', 'Total Paid')}</span>
                                <span className="tw-text-2xl tw-font-bold tw-text-purple-600">
                                    {booking.pricing?.currency} {booking.pricing?.total_amount?.toLocaleString()}
                                </span>
                            </div>
                            <p className="tw-text-sm tw-text-gray-500 tw-text-center tw-mt-2">
                                Payment Status: <span className="tw-text-green-600 tw-font-medium tw-capitalize">{booking.payment_status}</span>
                            </p>
                        </div>

                        {/* Contact Info */}
                        <div className="tw-border-t tw-pt-6 tw-mt-6">
                            <h2 className="tw-font-semibold tw-text-gray-800 tw-mb-4">{t('contact_information', 'Contact Information')}</h2>
                            <div className="tw-grid tw-grid-cols-2 tw-gap-4">
                                <div>
                                    <p className="tw-text-sm tw-text-gray-500">Name</p>
                                    <p className="tw-font-medium tw-text-gray-800">{booking.customer?.name}</p>
                                </div>
                                <div>
                                    <p className="tw-text-sm tw-text-gray-500">Email</p>
                                    <p className="tw-font-medium tw-text-gray-800">{booking.customer?.email}</p>
                                </div>
                                <div>
                                    <p className="tw-text-sm tw-text-gray-500">Phone</p>
                                    <p className="tw-font-medium tw-text-gray-800">{booking.customer?.phone}</p>
                                </div>
                            </div>
                        </div>

                        {/* Actions */}
                        <div className="tw-mt-8 tw-space-y-3">
                            <button
                                onClick={() => window.print()}
                                className="tw-w-full tw-py-3 tw-border-2 tw-border-purple-600 tw-text-purple-600 tw-rounded-xl tw-font-semibold hover:tw-bg-purple-50 tw-transition-colors tw-flex tw-items-center tw-justify-center tw-gap-2"
                            >
                                <svg className="tw-w-5 tw-h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                Print Confirmation
                            </button>
                            <button
                                onClick={resetWizard}
                                className="tw-w-full tw-py-3 tw-bg-purple-600 tw-text-white tw-rounded-xl tw-font-semibold hover:tw-bg-purple-700 tw-transition-colors"
                            >
                                {t('book_another', 'Book Another Trip')}
                            </button>
                        </div>

                        {/* Help Text */}
                        <p className="tw-text-center tw-text-sm tw-text-gray-500 tw-mt-6">
                            A confirmation email has been sent to {booking.customer?.email}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    );
}

export default BookingSuccess;
