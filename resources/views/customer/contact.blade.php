@extends('customer.components.layout')
@section('customPageCSS')
    <style>
        /* (Your CSS styles remain here, but I will add custom styles for the alerts) */

        /* Custom Styles for Alerts/Messages */
        .alert-message {
            padding: 15px 25px;
            margin-bottom: 25px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            line-height: 1.5;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid transparent;
        }

        .alert-success {
            background-color: #e6ffed;
            color: #1f7743;
            border-color: #b7e8c4;
        }

        .alert-error {
            background-color: #ffe6e6;
            color: #d11a1a;
            border-color: #f0caca;
        }

        /* Style for individual field error message */
        .field-error {
            color: #d11a1a;
            font-size: 0.85rem;
            font-weight: 500;
            margin-top: 5px;
            display: block;
        }

        /* Highlight inputs with errors */
        .form-control.is-invalid {
            border-color: #d11a1a !important;
            background: #ffe6e6;
        }

        /* (Rest of your custom CSS styles...) */
        /* HERO SECTION - Enhanced */
        .contact-hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 120px 20px 100px;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .contact-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 50%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 70% 50%, rgba(255, 104, 198, 0.2) 0%, transparent 50%);
            animation: pulse 20s ease-in-out infinite;
        }

        .contact-hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: linear-gradient(to top, #f8f9fa, transparent);
        }

        @keyframes pulse {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(-5%, 5%) scale(1.05);
            }
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }

        .contact-hero h1 {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 25px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            letter-spacing: -1px;
            animation: fadeInUp 0.8s ease;
        }

        .contact-hero p {
            font-size: 1.3rem;
            opacity: 0.95;
            line-height: 1.8;
            font-weight: 300;
            animation: fadeInUp 0.8s ease 0.2s backwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* MAIN CONTACT SECTION - Enhanced Layout */
        .contact-main {
            padding: 80px 20px;
            background: #f8f9fa;
        }

        .contact-container {
            max-width: 1300px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 400px 1fr;
            gap: 50px;
            align-items: start;
        }

        /* CONTACT INFO CARDS - Enhanced Design */
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: sticky;
            top: 100px;
        }

        .info-card {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, #667eea, #764ba2);
            transform: scaleY(0);
            transform-origin: bottom;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .info-card::after {
            content: '';
            position: absolute;
            top: -100%;
            left: -100%;
            width: 300%;
            height: 300%;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.05) 0%, transparent 70%);
            transition: all 0.6s ease;
            opacity: 0;
        }

        .info-card:hover {
            transform: translateX(5px);
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
            border-color: rgba(102, 126, 234, 0.2);
        }

        .info-card:hover::before {
            transform: scaleY(1);
            transform-origin: top;
        }

        .info-card:hover::after {
            opacity: 1;
            top: -50%;
            left: -50%;
        }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .info-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.25);
            transition: all 0.3s ease;
        }

        .info-card:hover .info-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.35);
        }

        .info-card h3 {
            font-size: 1.3rem;
            color: #1a1a1a;
            font-weight: 600;
        }

        .info-card p {
            color: #666;
            line-height: 1.7;
            font-size: 0.95rem;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .info-card p:last-child {
            margin-bottom: 0;
        }

        .info-card a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
        }

        .info-card a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }

        .info-card a:hover {
            color: #764ba2;
        }

        .info-card a:hover::after {
            width: 100%;
        }

        /* CONTACT FORM - Premium Design */
        .contact-form-wrapper {
            background: #fff;
            padding: 60px;
            border-radius: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(102, 126, 234, 0.1);
        }

        .form-header {
            margin-bottom: 40px;
        }

        .contact-form-wrapper h2 {
            font-size: 2.5rem;
            color: #1a1a1a;
            margin-bottom: 12px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .contact-form-wrapper .subtitle {
            color: #666;
            font-size: 1.05rem;
            line-height: 1.6;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #333;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.3px;
        }

        .form-group label span {
            color: #ff68c6;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e8e8e8;
            border-radius: 14px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            background: #fafafa;
            color: #333;
        }

        .form-control:hover {
            border-color: #d0d0d0;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.08);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 160px;
            line-height: 1.6;
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 14px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            margin-top: 15px;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        /* QUICK STATS SECTION - New */
        .quick-stats {
            padding: 80px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .quick-stats::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg width="60" height="60" xmlns="http://www.w3.org/2000/svg"><circle cx="30" cy="30" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
        }

        .stats-container {
            max-width: 1300px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            position: relative;
            z-index: 1;
        }

        .stat-item {
            text-align: center;
            color: #fff;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
            display: block;
            text-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .stat-label {
            font-size: 1.05rem;
            opacity: 0.95;
            font-weight: 400;
        }

        /* RESPONSIVE */
        @media(max-width: 1200px) {
            .contact-container {
                grid-template-columns: 350px 1fr;
                gap: 40px;
            }
        }

        @media(max-width: 1024px) {
            .contact-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .contact-info {
                position: static;
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
        }

        @media(max-width: 768px) {
            .contact-hero h1 {
                font-size: 2.8rem;
            }

            .contact-hero p {
                font-size: 1.1rem;
            }

            .contact-form-wrapper {
                padding: 40px 30px;
            }

            .contact-form-wrapper h2 {
                font-size: 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .contact-info {
                grid-template-columns: 1fr;
            }

            .stats-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .stat-number {
                font-size: 2.5rem;
            }
        }

        @media(max-width: 480px) {
            .contact-hero {
                padding: 100px 15px 80px;
            }

            .contact-hero h1 {
                font-size: 2.2rem;
            }

            .contact-hero p {
                font-size: 1rem;
            }

            .contact-main,
            .quick-stats {
                padding: 60px 15px;
            }

            .contact-form-wrapper {
                padding: 30px 20px;
            }

            .info-card {
                padding: 25px 20px;
            }

            .info-icon {
                width: 50px;
                height: 50px;
                font-size: 1.4rem;
            }

            .contact-form-wrapper h2 {
                font-size: 1.8rem;
            }
        }
    </style>
@endsection

@section('content')
    <section class="contact-hero">
        <div class="hero-content">
            <h1>{{ __('messages.contact_get_in_touch') }}</h1>
            <p>{{ __('messages.contact_hero_desc') }}</p>
        </div>
    </section>

    <section class="contact-main" id="contactUsSection">
        <div class="contact-container">
            <div class="contact-info">
                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-icon">📧</div>
                        <h3>{{ __('messages.contact_email_us') }}</h3>
                    </div>
                    <p>{{ __('messages.contact_email_desc') }}</p>
                    <p><a href="mailto:customerservice@masayatrip.com">customerservice@masayatrip.com</a></p>
                </div>

                {{-- <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-icon">📞</div>
                        <h3>{{ __('messages.contact_call_us') }}</h3>
                    </div>
                    <p>{{ __('messages.contact_call_desc') }}</p>
                    <p><a href="tel:+639761442451">+63 976 1-4 2451</a></p>
                </div> --}}

                <div class="info-card">
                    <div class="info-card-header">
                        <div class="info-icon">🏢</div>
                        <h3>Visit our Local Office </h3>
                    </div>
                    <p><strong>Masaya Tour Indonesia </strong></p>
                    <p>Jl. Bypass Ngurah Rai No.66x,
                        <br>
                        Kuta, Kec. Kuta, Kabupaten Badung, Bali 80361, Indonesia
                    </p>
                    <p>Tel. Number : +62 3 61-9599576</p>
                    {{-- </div>

                <div class="info-card"> --}}
                    {{-- <div class="info-card-header">
                        <div class="info-icon">🏢</div>
                        <h3>Masaya Trip Ph </h3>
                    </div> --}}
                    <p>Masaya Trip Ph </p>
                    <p><strong>Office Address </strong></p>
                    <p>Alabang Business Tower Acacia Ave,
                        <br>
                        Muntinlupa, Metro Manila, Philippines
                    </p>
                    <p>Tel. Number : +63 288019702</p>
                </div>

            </div>

            <div class="contact-form-wrapper">

                @if (session('success'))
                    <div class="alert-message alert-success">
                        <p>✅ {{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any() && !session('success'))
                    <div class="alert-message alert-error">
                        <p>⚠️ {{ __('messages.contact_correct_errors') }}</p>
                    </div>
                @endif

                <div class="form-header">
                    <h2>{{ __('messages.contact_send_message') }}</h2>
                    <p class="subtitle">{{ __('messages.contact_form_subtitle') }}</p>
                </div>


                <form id="contactUsForm">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">{{ __('messages.contact_full_name') }} <span>*</span></label>
                            <input type="text" id="name" name="name" class="form-control" required
                                placeholder="{{ __('messages.enter_name') }}">
                            <span class="field-error" id="error-name"></span>
                        </div>

                        <div class="form-group">
                            <label for="email">{{ __('messages.contact_email_address') }} <span>*</span></label>
                            <input type="email" id="email" name="email" class="form-control" required
                                placeholder="{{ __('messages.enter_email') }}">
                            <span class="field-error" id="error-email"></span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">{{ __('messages.contact_phone_number') }}</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                placeholder="{{ __('messages.enter_phone') }}">
                            <span class="field-error" id="error-phone"></span>
                        </div>

                        <div class="form-group">
                            <label for="subject">{{ __('messages.contact_subject') }}</label>
                            <input type="text" id="subject" name="subject" class="form-control"
                                placeholder="{{ __('messages.enter_subject') }}">
                            <span class="field-error" id="error-subject"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">{{ __('messages.contact_message') }} <span>*</span></label>
                        <textarea id="message" name="message" class="form-control" required
                            placeholder="{{ __('messages.contact_message_placeholder') }}"></textarea>
                        <span class="field-error" id="error-message"></span>
                    </div>

                    <button type="submit" id="contactus-submit-btn"
                        class="submit-btn">{{ __('messages.contact_send_button') }}</button>
                </form>
            </div>
        </div>
    </section>
@endsection


@section('customPageJS')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('contactUsForm');
            const submitBtn = document.getElementById('contactus-submit-btn');

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Clear old errors
                document.querySelectorAll('.field-error').forEach(el => el.textContent = '');
                document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));

                submitBtn.disabled = true;
                submitBtn.textContent = '{{ __('messages.contact_sending') }}';

                const formData = new FormData(form);

                fetch("{{ route('contact.submit') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(async response => {
                        const data = await response.json();

                        if (response.ok) {
                            // ✅ Success Message
                            form.reset();
                            Swal.fire({
                                icon: 'success',
                                title: '{{ __('messages.contact_success_title') }}',
                                text: data.message ||
                                    "{{ __('messages.contact_success_message') }}",
                                confirmButtonColor: '#667eea'
                            });
                        } else if (response.status === 422) {
                            // ⚠️ Validation errors
                            const errors = data.errors;
                            for (const [field, messages] of Object.entries(errors)) {
                                const errorEl = document.getElementById(`error-${field}`);
                                const inputEl = document.getElementById(field);
                                if (errorEl) errorEl.textContent = messages[0];
                                if (inputEl) inputEl.classList.add('is-invalid');
                            }
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __('messages.contact_validation_error') }}',
                                text: '{{ __('messages.contact_validation_error_desc') }}',
                                confirmButtonColor: '#667eea'
                            });
                        } else {
                            // ❌ Unexpected Error
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __('messages.contact_error_title') }}',
                                text: '{{ __('messages.contact_error_desc') }}',
                                confirmButtonColor: '#667eea'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __('messages.contact_network_error') }}',
                            text: '{{ __('messages.contact_network_error_desc') }}',
                            confirmButtonColor: '#667eea'
                        });
                    })
                    .finally(() => {
                        submitBtn.disabled = false;
                        submitBtn.textContent = '{{ __('messages.contact_send_button') }}';
                    });
            });
        });
    </script>

    <!-- SweetAlert2 for beautiful notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
