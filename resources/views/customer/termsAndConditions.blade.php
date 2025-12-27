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
                    <h3 class="theme">Masaya Asia Limited Terms of Service</h3>
                    {{-- <h5 class="mt-1">Effective Date: Nov 4, 2024</h5>
                    <p class="mt-1">Welcome to Masaya Trip! By accessing our website and using our travel services, you agree to comply with and be bound by the
                        following terms and conditions. Please read them carefully before making any bookings.
                    </p> --}}

                    <h4 class="theme mt-3">1. Introduction and Acceptance of Terms</h4>
                    <p>Welcome to Masaya Asia Limited ("Masaya," "we," "us," or "our"). These Terms of Service ("Terms")
                        govern your access to and use of our website, applications, and all related services (collectively,
                        the "Services").
                        <br>
                        By accessing or using our Services, you confirm that you have read, understood, and agree to be
                        bound by these Terms and our Privacy Policy, which is incorporated by reference. If you do not agree
                        with any part of these Terms, you must not use our Services.
                    </p>

                    <h4 class="theme mt-3">2. Our Role as an Intermediary</h4>
                    <p>
                        Masaya Asia Limited operates as an online travel agency. We act as an <b> intermediary or
                            agent</b> for
                        third-party travel suppliers, such as airlines, hotels, tour operators, and other service providers
                        (collectively, "Suppliers").
                        <br>
                        When you make a booking through our Services, you are entering into a direct contract with the
                        relevant Supplier, not with Masaya Asia Limited. The Supplier's own terms and conditions will apply
                        to your booking, in addition to these Terms. We are not a party to that contractual relationship and
                        are not responsible for the provision of the travel services
                    </p>
                    <h4 class="theme mt-3">3. User Accounts and Responsibilities</h4>
                    <p>
                        To use our Services, you must be at least 18 years old and have the legal capacity to enter into
                        binding contracts. When using our Services, you agree to:
                    </p>
                    <ul class="privacy">
                        <li>
                            Provide true, accurate, current, and complete information during the booking process.
                        </li>
                        <li>
                            Safeguard your account information, including your password, and be fully responsible for all
                            use of your account.
                        </li>
                        <li>
                            Notify us immediately of any unauthorized use of your account.
                        </li>
                        <li>
                            Comply with all applicable laws and regulations, both in your home jurisdiction and in your
                            travel destination.
                        </li>
                        <li>
                            Not use our Services for any speculative, false, fraudulent, or commercial purposes.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">4. Bookings, Payments, and Pricing</h4>
                    <p><b>Bookings:</b> All bookings are subject to availability at the time of confirmation. A
                        booking is considered confirmed only when you receive a confirmation email with a valid booking
                        reference. You are responsible for reviewing all confirmation details and notifying us immediately
                        of any discrepancies.</p>
                    <p><b>Pricing:</b> Prices displayed on our Services are dynamic and subject to change until a
                        booking is confirmed. Prices do not include baggage fees, resort fees, visa fees, or other charges
                        unless explicitly stated.</p>
                    <p><b>Payment:</b></p>
                    <ul class="privacy">
                        <li>
                            Payments must be made in full at the time of booking unless a different payment plan is
                            specified.
                        </li>
                        <li>
                            We accept various payment methods as indicated on our website.
                        </li>
                        <li>
                            Prices may be displayed in various currencies for your convenience. The final charge will be
                            processed in a base currency (e.g., Hong Kong Dollars (HKD) or United States Dollars (USD)) as
                            specified during the checkout process. Your bank or card issuer may apply currency conversion
                            rates and fees.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">5. Cancellation, Refunds, and Modifications</h4>
                    <p>Cancellation policies are set entirely by the Suppliers (e.g., hotels, airlines) and vary by product.
                    </p>
                    <ul class="privacy">
                        <li>
                            <b>Cancellation by You:</b> The specific cancellation policy for your booking will be displayed
                            during the booking process and in your confirmation. You are responsible for reading and
                            understanding this policy. Some bookings may be non-refundable. Cancellation requests must be
                            made through our platform. Fees from both the Supplier and Masaya may apply.
                        </li>
                        <li>
                            <b>Cancellation by Supplier:</b> In the event a Supplier cancels your booking, your rights and
                            remedies will be governed by the Supplier's terms. We will provide reasonable assistance in
                            contacting the Supplier, but we are not responsible for providing re-bookings or refunds.
                        </li>
                        <li>
                            <b>Refunds:</b> Refunds, if any, are processed according to the Supplier's policy and timeline.
                            We will facilitate the refund request, but the final amount and approval rest with the Supplier.
                            Any service fees charged by Masaya Asia Limited are generally non-refundable.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">6. Data Privacy and Data Lifecycle Management</h4>
                    <p>Masaya Asia Limited is committed to protecting your personal information. Our collection, use,
                        processing, and disclosure of your personal data are governed by our <a
                            href="https://masayatrip.com/privacy-policy">Privacy Policy</a>, which provides full details on
                        our data handling practices.</p>
                    <br>
                    <p>We comply with the Personal Data (Privacy) Ordinance (PDPO) (Cap. 486) of the laws of Hong Kong and
                        are guided by global data protection standards. We implement the following principles for the entire
                        data lifecycle:</p>
                    <ul class="privacy">
                        <li>
                            <b>Capture and Use:</b> We only collect personal data that is necessary to provide our Services,
                            process your bookings, and fulfill our legal obligations. Data is used only for the purposes for
                            which it was collected (purpose limitation).
                        </li>
                        <li>
                            <b>Storage and Security:</b> We implement robust technical and organizational measures
                            (including encryption, access controls, and secure servers) to store your data and protect it
                            against unauthorized access, loss, or disclosure.
                        </li>
                        <li>
                            <b>Retention:</b> We retain your personal data only for as long as is necessary to fulfill the
                            purposes for which it was collected, including for the purposes of satisfying any legal,
                            accounting, or reporting requirements.
                        </li>
                        <li>
                            <b>Archiving and Disposal: </b> When your data is no longer needed, it is either securely
                            archived in accordance with our retention policies or permanently and securely deleted or
                            anonymized.
                        </li>
                    </ul>

                    <h4 class="theme mt-3">7. Intellectual Property</h4>
                    <p>All content on our Services, including text, graphics, logos, trademarks, and software, is the
                        property of Masaya Asia Limited or its licensors and is protected by Hong Kong and international
                        copyright and trademark laws. You may not copy, reproduce, modify, or distribute any content from
                        our Services without our prior written permission.</p>


                    <h4 class="theme mt-3">8. Limitation of Liability</h4>
                    <p>
                        To the fullest extent permitted by law, Masaya Asia Limited, its officers, directors, and employees
                        shall not be liable for:
                    </p>
                    <ul class="privacy">
                        <li>
                            Any acts, errors, omissions, representations, warranties, breaches, or negligence of any
                            <b>Suppliers.</b>
                        </li>
                        <li>
                            Any personal injury, death, property damage, or other direct, indirect, incidental, special, or
                            consequential damages arising from your booking or use of the Supplier's services.
                        </li>
                        <li>
                            Any damages, losses, or delays arising from your use of our Services, or any inability to access
                            our Services.
                        </li>
                        <li>
                            Any viruses, bugs, or other harmful code obtained by accessing our Services.
                        </li>
                    </ul>
                    <p class="mt-1">If Masaya Asia Limited is found liable for any loss or damage, our total liability
                        shall, in no event, exceed the total service fees you paid to us for the specific booking in
                        question.</p>

                    <h4 class="theme mt-3">9. Third-Party Links</h4>
                    <p>
                        Our Services may contain links to websites operated by parties other than Masaya Asia Limited. These
                        links are provided for your reference only. We do not control these websites and are not responsible
                        for their content or privacy practices.
                    </p>

                    <h4 class="theme mt-3">10. Modifications to Terms</h4>
                    <p>
                        Masaya Asia Limited reserves the right to modify these Terms at any time, at our sole discretion. We
                        will post the revised Terms on our website, and the changes will be effective immediately upon
                        posting. Your continued use of our Services after any modifications indicates your acceptance of the
                        revised Terms.
                    </p>

                    <h4 class="theme mt-3">11. Governing Law and Jurisdiction</h4>
                    <p>
                        These Terms and your use of our Services shall be governed by and construed in accordance with the
                        laws of the Hong Kong Special Administrative Region (HKSAR).
                        <br>
                        You irrevocably agree that the courts of Hong Kong shall have exclusive jurisdiction to resolve any
                        dispute or claim that arises out of or in connection with these Terms or our Services.

                    </p>

                    <h4 class="theme mt-3">12. Contact Us</h4>
                    <p>
                        If you have any questions or concerns about this Privacy Policy or our data practices, please
                        contact our Data Protection Officer at:
                    </p>
                    <p>Masaya Asia Limited (for Masaya Trip) </p>
                    <p><b>Phone: </b>+85263856774</p>
                    <p><b>Email: </b><a href="mailto:suppport@masayaasia.com" class="theme">suppport@masayaasia.com</a></p>
                    <p><b>Address: </b>Unit 1603,the L.Plaza,367-375 Queen's Road Central,Sheung wan,HK</p>
                </div>

            </div>
        </div>
    </section>
@endsection
