@extends('customer.components.layout')
@section('title', 'Masaya Trip - Privacy Policy')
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
        ul.privacy li{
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
                    <h3 class="theme">Privacy Policy for Masaya Trip</h3>
                    <h5 class="mt-1">Effective Date: Nov 4, 2024</h5>
                    <p class="mt-1">Masaya Trip, located in the Philippines, is dedicated to safeguarding your privacy. 
                        This Privacy Policy explains how we collect, use, disclose, and protect your personal information 
                        when you access our website and utilize our services.
                    </p>
                    
                    <h4 class="theme mt-3">1. Information We Collect</h4>
                    <p>We may collect various types of information from you, including:</p>
                    <ul class="privacy">
                        <li>
                            <b>Personal Information:</b> This includes your name, email address, phone number, billing information,
                            and any other information you provide when making a booking or registering on our site.
                        </li>
                        <li>
                            <b>Technical Data:</b> We automatically collect data about your device and usage patterns when you visit our site. This includes:
                            <ul>
                                <li>IP address</li>
                                <li>Browser type and version</li>
                                <li>Pages visited and time spent on those pages</li>
                                <li>Referring website addresses</li>
                                <li>Device type and operating system</li>
                            </ul>
                        </li>
                        <li>
                            <b>Cookies and Tracking Technologies:</b> We use cookies and similar tracking technologies to monitor activity on our website and store certain 
                            information. Cookies are small data files that are placed on your device when you visit our site.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">2. How We Use Your Information</h4>
                    <p>Masaya Trip uses the collected information for various purposes:</p>
                    <ul class="privacy">
                        <li>
                            <b>Service Provision:</b> To process your bookings, manage your account, and provide customer support.
                        </li>
                        <li>
                            <b>Communication:</b> To send you confirmations, updates regarding your bookings, promotional materials, and newsletters.
                        </li>
                        <li>
                            <b>Website Improvement:</b> To analyze user behavior and improve our website's functionality and user experience.
                        </li>
                        <li>
                            <b>Marketing Purposes:</b> To personalize content and advertisements based on your preferences and interests.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">3. Cookies Policy</h4>
                    <p><b>What Are Cookies?</b></p>
                    <p>Cookies are small text files stored on your device by your web browser. They help us remember information about your visit to enhance your experience.</p>
                    <p>Types of Cookies We Use:</p>
                    <ul class="privacy">
                        <li>
                            <b>Essential Cookies:</b> These cookies are necessary for the website to function properly (e.g., session cookies).
                        </li>
                        <li>
                            <b>Performance Cookies:</b> These cookies collect information about how visitors use our site (e.g., Google Analytics) to improve its performance.
                        </li>
                        <li>
                            <b>Functionality Cookies:</b> These cookies allow the website to remember choices you make (e.g., language preferences) to provide enhanced features.
                        </li>
                    </ul>
                    <p class="mt-1"><b>Managing Cookies:</b></p>
                    <p>You can manage cookie preferences through your browser settings. However, disabling cookies may affect the functionality of our website.</p>

                    <h4 class="theme mt-3">4. Data Sharing and Disclosure</h4>
                    <p>We do not sell or rent your personal information to third parties. We may share your data with:</p>
                    <ul class="privacy">
                        <li>
                            <b>Service Providers:</b> Third-party vendors who assist us in operating our website or conducting our business 
                            (e.g., payment processors, email service providers) under strict confidentiality agreements.
                        </li>
                        <li>
                            <b>Legal Obligations:</b> If required by law or in response to valid requests by public authorities.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">5. Data Security</h4>
                    <p>We take reasonable measures to protect the security of your personal information from unauthorized access, use, or disclosure. 
                        This includes using encryption technology and secure servers to safeguard sensitive data.</p>

                    <h4 class="theme mt-3">6. International Data Transfers</h4>
                    <p>Your personal information may be transferred to — and maintained on — computers located outside of your jurisdiction 
                        where data protection laws may differ. By using our services, you consent to this transfer.
                    </p>

                    <h4 class="theme mt-3">7. Data Retention</h4>
                    <p>We retain personal information only for as long as necessary to fulfill the purposes outlined in this Privacy Policy or as required by law.</p>

                    <h4 class="theme mt-3">8. Your Rights</h4>
                    <p>Depending on applicable laws, you may have the following rights regarding your personal data:</p>
                    <ul class="privacy">
                        <li>
                            The right to access the personal data we hold about you.
                        </li>
                        <li>
                            The right to request correction of any inaccurate data.
                        </li>
                        <li>
                            The right to request deletion of your personal data.
                        </li>
                        <li>
                            The right to object to or restrict processing of your data.
                        </li>
                    </ul>
                    <p class="mt-1">To exercise these rights, please contact us using the contact details provided below. </p>

                    <h4 class="theme mt-3">9. Changes to This Privacy Policy</h4>
                    <p>
                        We may update this Privacy Policy from time to time. Any changes will be posted on this page with an updated effective date. 
                        We encourage you to review this Privacy Policy periodically for any updates.
                    </p>

                    <h4 class="theme mt-3">10. Contact Us</h4>
                    <p>
                        If you have any questions or concerns about this Privacy Policy or our data practices, please contact us at:
                    </p>
                    <p><a href="https://www.facebook.com/masayatrip.ph" class="theme" target="_blank">Masaya Trip</a></p>
                    <p><b>Email: </b><a href="mailto:booking@masayatrip.com" class="theme">booking@masayatrip.com</a></p>
                    <p><b>Phone: </b>  +63 917 1131791 /+63 2 88019702</p>
                    <p><b>Address: </b> Unit 604 Alabang Business Tower, 1216 Acacia Avenue, Madrigal Business Park, Ayala Alabang, Muntinlupa City, 1780</p>
                    <p class="mt-3">By using our website, you consent to the terms outlined in this Privacy Policy.
                    </p>
                </div>
                
            </div>
        </div>
    </section>
@endsection
