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
                    <h3 class="theme">Privacy Policy for Masaya Trip</h3>
                    <h5 class="mt-1">1. Introduction</h5>
                    <p class="mt-1">Masaya Trip ("we," "us," or "our"), owned and operated by Masaya Asia Limited, a
                        company incorporated in Hong Kong, is dedicated to safeguarding your privacy.
                        This Privacy Policy is designed to comply with the Personal Data (Privacy) Ordinance (PDPO) of the
                        Hong Kong Special Administrative Region.
                        It explains how we collect, use, disclose, and protect your personal information when you access our
                        website <a href="https://masayatrip.com/" class="theme">(www.masayatrip.com)</a> and utilize our
                        services. By using our website, you consent to the terms outlined in this Privacy Policy.
                    </p>

                    <h4 class="theme mt-3">2. Information We Collect</h4>
                    <p>We may collect various types of information from you, including:</p>
                    <ul class="privacy">
                        <li>
                            <b>Personal Information:</b> This includes your name, email address, phone number, billing
                            information, and any other information you provide when making a booking or registering on our
                            site.
                        </li>
                        <li>
                            <b>Technical Data:</b> We automatically collect data about your device and usage patterns when
                            you visit our site. This includes:
                            <ul>
                                <li>IP address</li>
                                <li>Browser type and version</li>
                                <li>Pages visited and time spent on those pages</li>
                                <li>Referring website addresses</li>
                                <li>Device type and operating system</li>
                            </ul>
                        </li>
                        <li>
                            <b>Cookies and Tracking Technologies:</b> We use cookies and similar tracking technologies to
                            monitor activity on our website and store certain information.
                            Cookies are small data files placed on your device when you visit our site.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">2. How We Use Your Information</h4>
                    <p>Masaya Trip uses the collected information for various purposes:</p>
                    <ul class="privacy">
                        <li>
                            <b>Service Provision:</b> To process your bookings, manage your account, and provide customer
                            support.
                        </li>
                        <li>
                            <b>Communication:</b> To send you confirmations, updates regarding your bookings, promotional
                            materials, and newsletters, subject to your consent where required by law.
                        </li>
                        <li>
                            <b>Website Improvement:</b> To analyze user behavior and improve our website's functionality and
                            user experience.To analyze user behavior and improve our website's functionality and user
                            experience.
                        </li>
                        <li>
                            <b>Marketing Purposes:</b> To personalize content and advertisements based on your preferences
                            and interests.
                        </li>
                        <li>
                            <b>Legal Compliance:</b> To comply with applicable laws, regulations, and legal processes in
                            Hong Kong and other jurisdictions.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">4. Cookies Policy</h4>
                    {{-- <p><b>What Are Cookies?</b></p> --}}
                    <p>Cookies are small text files stored on your device by your web browser.
                        They help us remember information about your visit to enhance your experience.</p>
                    <p>Types of Cookies We Use:</p>
                    <ul class="privacy">
                        <li>
                            <b>Essential Cookies:</b> Necessary for the website to function properly (e.g., session
                            cookies).
                        </li>
                        <li>
                            <b>Performance Cookies:</b> Collect information about how visitors use our site (e.g., Google
                            Analytics) to improve its performance.
                        <li>
                            <b>Functionality Cookies:</b> Allow the website to remember choices you make (e.g., language
                            preferences) to provide enhanced features.
                        </li>
                    </ul>
                    <p class="mt-1"><b>Managing Cookies:</b></p>
                    <p>You can manage cookie preferences through your browser settings. However, disabling cookies may
                        affect the functionality of our website.</p>

                    <h4 class="theme mt-3">5. Data Sharing and Disclosure</h4>
                    <p>We do not sell or rent your personal information to third parties. We may share your data with:</p>
                    <ul class="privacy">
                        <li>
                            <b>Service Providers:</b> Third-party vendors who assist us in operating our website or
                            conducting our business (e.g., payment processors, email service providers) under strict
                            confidentiality agreements.
                        </li>
                        <li>
                            <b>Legal Obligations:</b> If required by law or in response to valid requests by public
                            authorities, including to meet national security or law enforcement requirements.
                        </li>
                        <li>
                            <b>Business Transfers:</b> In connection with any merger, sale of company assets, financing, or
                            acquisition of all or a portion of our business by another company. We will notify you before
                            your personal information is transferred and becomes subject to a different privacy policy.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">6. Data Security</h4>
                    <p>We take reasonable measures to protect the security of your personal information from unauthorized
                        access, use, or disclosure. This includes using encryption technology and secure servers to
                        safeguard sensitive data.
                        However, no method of transmission over the Internet or method of electronic storage is 100% secure,
                        and we cannot guarantee its absolute security.</p>

                    <h4 class="theme mt-3">7. International Data Transfers</h4>
                    <p>Your personal information may be transferred to and maintained on computers located outside of Hong
                        Kong
                        where data protection laws may differ. By using our services, you consent to this transfer, storage,
                        and processing of your information in such jurisdictions. We will take all steps reasonably
                        necessary to
                        ensure that your data is treated securely and in accordance with this Privacy Policy.
                    </p>

                    <h4 class="theme mt-3">8. Data Retention</h4>
                    <p>We retain personal information only for as long as necessary to fulfill the purposes for which it was
                        collected,
                        as outlined in this Privacy Policy, or as required by law.</p>

                    <h4 class="theme mt-3">9. Your Rights Under the PDPO</h4>
                    <p>Under the Hong Kong Personal Data (Privacy) Ordinance, you have the following rights regarding your
                        personal data:</p>
                    <ul class="privacy">
                        <li>
                            <b>Right of Access:</b> The right to ascertain whether we hold your personal data and to request
                            a copy of that data.
                        </li>
                        <li>
                            <b>Right of Correction:</b> The right to request the correction of any of your personal data
                            which is inaccurate.
                        </li>
                    </ul>
                    <p class="mt-1">To exercise these rights, please contact us using the contact details provided below.
                        We may charge a reasonable fee for the processing of any data access request. </p>

                    <h4 class="theme mt-3">10. Third-Party Websites</h4>
                    <p>
                        Our website may contain links to other websites not operated by us. If you click on a third-party
                        link,
                        you will be directed to that third party's site. We have no control over and assume no
                        responsibility
                        for the content, privacy policies, or practices of any third-party sites or services.
                    </p>

                    <h4 class="theme mt-3">11. Children's Privacy</h4>
                    <p>
                        Our services are not intended for use by individuals under the age of 18. We do not knowingly
                        collect personally
                        identifiable information from children. If you become aware that a child has provided us with
                        personal data,
                        please contact us immediately.
                    </p>

                    <h4 class="theme mt-3">12. Changes to This Privacy Policy</h4>
                    <p>
                        We may update this Privacy Policy from time to time to reflect changes in our practices or for other
                        operational,
                        legal, or regulatory reasons. Any changes will be posted on this page with an updated effective
                        date.
                        We encourage you to review this Privacy Policy periodically.
                    </p>

                    <h4 class="theme mt-3">13. Governing Law</h4>
                    <p>
                        This Privacy Policy and any disputes arising in connection with it shall be governed by and
                        construed in
                        accordance with the laws of the Hong Kong Special Administrative Region.
                    </p>

                    <h4 class="theme mt-3">14. Contact Us</h4>
                    <p>
                        If you have any questions or concerns about this Privacy Policy or our data practices, please
                        contact our Data Protection Officer at:
                    </p>
                    <p>Masaya Asia Limited (for Masaya Trip) </p>
                    <p><b>Phone: </b>+85263856774</p>
                    <p><b>Email: </b><a href="mailto:booking@masayatrip.com" class="theme">booking@masayatrip.com</a></p>
                    <p><b>Address: </b>Unit 1603,the L.Plaza,367-375 Queen's Road Central,Sheung wan,HK</p>
                </div>

            </div>
        </div>
    </section>
@endsection
