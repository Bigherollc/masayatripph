@extends('customer.components.layout')
@section('title', 'Masaya Trip - Terms and Conditions')
@section('customPageCSS')
    <style>
        input::placeholder {

            opacity: 0.5;

        }

        input::-ms-input-placeholder {
            opacity: 0.5;
        }

        .custom-font-h1 {
            font-weight: 600 !important;
            font-size: 32px;
            color: black !important;
        }

        .custom-font-h2 {
            font-weight: 500;
            font-size: 20px;
        }

        .custom-font-h3 {
            font-weight: 500;
            font-size: 16px;
        }

        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        ul.privacy li {
            list-style-type: disc;
            display: list-item !important;
            margin-left: 50px;
            margin-top: 10px;
            line-height: 30px;
        }

        p {

            line-height: 30px;
        }
    </style>
@endsection
@section('content')

    <section class="trending pt-0">
        <div class="container d-flex justify-content-center">
            <div style="width:100%">

                <div class="d-flex flex-column justify-content-center mt-4">
                    <h3 class="theme">Terms and Conditions for Masaya Trip</h3>
                    <h5 class="mt-1">Effective Date: Nov 4, 2024</h5>
                    <p class="mt-1">Welcome to Masaya Trip! By accessing our website and using our travel services, you agree to comply with and be bound by the
                        following terms and conditions. Please read them carefully before making any bookings.
                    </p>

                    <h4 class="theme mt-3">1. Acceptance of Terms</h4>
                    <p>By using our website and services, you confirm that you have read, understood, and agree to be bound by these Terms and Conditions.
                        If you do not agree with any part of these terms, you must not use our services.</p>

                    <h4 class="theme mt-3">2. Services Offered</h4>
                    <p>Masaya Trip provides online travel agency services, including but not limited to:</p>
                    <ul class="privacy">
                        <li>
                            Booking accommodations
                        </li>
                        <li>
                            Arranging transportation
                        </li>
                        <li>
                            Organizing tours and activities
                        </li>
                        <li>
                            Providing travel-related information
                        </li>
                    </ul>

                    <h4 class="theme mt-3">3. User Responsibilities</h4>
                    <p>When using our services, you agree to:</p>
                    <ul class="privacy">
                        <li>
                            Provide accurate, current, and complete information during the booking process.
                        </li>
                        <li>
                            Maintain the confidentiality of your account information, including your password.
                        </li>
                        <li>
                            Notify us immediately of any unauthorized use of your account or any other breach of security.
                        </li>
                        <li>
                            Comply with all applicable laws and regulations related to your use of our services.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">4. Booking Process</h4>
                    <p>When making a booking through Masaya Trip:</p>
                    <ul class="privacy">
                        <li>
                            You will receive a confirmation email upon successful completion of your booking.
                        </li>
                        <li>
                            All bookings are subject to availability at the time of confirmation.
                        </li>
                        <li>
                            Prices are subject to change until the booking is confirmed.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">5. Payment Terms</h4>
                    <ul class="privacy">
                        <li>
                            Payments must be made in full at the time of booking unless otherwise specified.
                        </li>
                        <li>
                            We accept various payment methods as indicated on our website.
                        </li>
                        <li>
                            All prices are quoted in Philippine Pesos (PHP) unless stated otherwise.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">6. Cancellation and Refund Policy</h4>
                    <p>Our cancellation and refund policies are governed by the following principles:</p>
                    <ul class="privacy">
                        <li>
                            <b>Cancellation by You: </b> The cancellation terms will depend on the specific policy of the product you purchased. Please note that refunds may be subject to transaction
                            fees.
                        </li>
                        <li>
                            <b>Cancellation by Us: </b> In the event that we need to cancel your booking due to unforeseen circumstances, we will promptly notify you. You will be provided with options for
                            rebooking or a full refund.
                        </li>
                        <li>
                            <b>Refunds: </b> Refund requests will be processed according to the policies of the service provider. To facilitate this process, please retain all documentation related to
                            your booking for reference. If you have any further questions or require assistance with your booking, feel free to reach out!
                        </li>
                    </ul>

                    <h4 class="theme mt-3">7. Consumer Rights</h4>
                    <p>Masaya Trip adheres to consumer protection laws in the Philippines, including:</p>
                    <ul class="privacy">
                        <li>
                            <b>Right to Information: </b> You have the right to receive accurate information regarding your travel services.
                        </li>
                        <li>
                            <b>Right to Redress: </b> If services are not provided as promised, you are entitled to seek a refund or compensation.
                        </li>
                    </ul>
                    <p class="mt-1">
                        For more details on your consumer rights, please refer to the Consumer Act of the Philippines (RA 7394) and relevant regulations from the
                        Department of Trade and Industry (DTI).
                    </p>

                    <h4 class="theme mt-3">8. Data Privacy Compliance</h4>
                    <p>
                        Masaya Trip is committed to protecting your personal information in accordance with the Data Privacy Act of 2012 (Republic Act No. 10173) in the Philippines. We adhere strictly to
                        all applicable data privacy laws and regulations concerning the collection, processing, storage, and sharing of personal data.
                        Key Principles:
                    </p>
                    <ul class="privacy">
                        <li>
                            <b>Lawfulness: </b> We ensure that personal data is processed lawfully and fairly.
                        </li>
                        <li>
                            <b>Transparency: </b> We inform users about how their data is collected and used through our Privacy Policy.
                        </li>
                        <li>
                            <b>Data Minimization: </b> We collect only the necessary data required for providing our services.
                        </li>
                        <li>
                            <b>Security Measures: </b> We implement appropriate technical and organizational measures to protect personal data against unauthorized access or disclosure.
                        </li>
                    </ul>
                    <p class="mt-1">You can find more detailed information about how we handle your personal information in our Privacy Policy.</p>

                    <h4 class="theme mt-3">9. Limitation of Liability</h4>
                    <p>
                        To the fullest extent permitted by law, Masaya Trip shall not be liable for any direct, indirect, incidental, special, consequential, or
                        punitive damages arising from or related to your use of our services or any third-party services linked through our website.
                    </p>

                    <h4 class="theme mt-3">10. Modifications to Terms</h4>
                    <p>
                        Masaya Trip reserves the right to modify these Terms and Conditions at any time. Any changes will be effective immediately upon
                        posting on our website. Your continued use of our services after any modifications indicates your acceptance of the revised terms.
                    </p>

                    <h4 class="theme mt-3">11. Governing Law</h4>
                    <p>
                        These Terms and Conditions shall be governed by and construed in accordance with the laws of the Philippines.
                        Any disputes arising from these terms shall be resolved in accordance with Philippine law.
                    </p>

                    <h4 class="theme mt-3">12. Contact Us</h4>
                    <p>
                        If you have any questions or concerns regarding these Terms and Conditions or our services, please contact us at:
                    </p>
                    <p><a href="https://www.facebook.com/masayatrip.ph" class="theme" target="_blank">Masaya Trip</a></p>
                    <p><b>Email: </b><a href="mailto:booking@masayatrip.com" class="theme">booking@masayatrip.com</a></p>
                    <p><b>Phone: </b> +63 917 1131791 /+63 2 88019702</p>
                    <p><b>Address: </b> Unit 604 Alabang Business Tower, 1216 Acacia Avenue, Madrigal Business Park, Ayala Alabang, Muntinlupa City, 1780</p>
                    <p class="mt-3">By using our website and services, you acknowledge that you have read these Terms and Conditions and agree to abide by them.
                        Thank you for choosing Masaya Trip!
                    </p>
                </div>

            </div>
        </div>
    </section>
@endsection
