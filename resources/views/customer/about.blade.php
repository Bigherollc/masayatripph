@extends('customer.components.layout')

@section('customPageCSS')
    <style>
        .hero-section {
            position: relative;
            text-align: center;
            color: #fff;
        }

        .hero-section img {
            width: 100%;
            height: auto;
            object-fit: cover;
        }

        .hero-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem;
            font-weight: 700;
            font-family: 'Poppins', cursive;
        }

        /* ABOUT INTRO */
        .about-intro {
            text-align: center;
            padding: 0px 20px;
            max-width: 900px;
            margin: 0 auto;
        }

        .about-intro p {
            line-height: 1.8;
            color: #333;
        }

        .about-logos-container {
            margin-top: 50px;
            text-align: center;
            margin-bottom: 40px;
        }

        .about-logos-container h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 25px;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .about-logos {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            align-items: center;
        }

        .about-logos img {
            height: 275px;
            width: auto;
            object-fit: contain;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
            padding: 10px;
            background: #fff;
            border: 1px solid #eee;
        }

        .about-logos img:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        /* EXPLORE SECTION */
        .explore-section {
            /* background: #fafafa; */
            padding: 0px 20px;
            text-align: center;
        }

        .explore-section h2 {
            font-size: 2rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .explore-section p {
            /* color: #ffffffd9; */
            max-width: 700px;
            margin: 0 auto 40px;
        }

        .explore-section .p-color {
            color: #ffffffd9;
            max-width: 700px;
            margin: 0 auto 40px;
        }

        .explore-cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        /* EXPLORE CARD STYLING WITH BACKGROUND IMAGES */
        .explore-card {
            position: relative;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 20px;
            overflow: hidden;
            width: 280px;
            height: 360px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            color: #fff;
            transition: transform 0.3s ease;
        }

        .explore-card:hover {
            transform: translateY(-5px);
        }

        .explore-overlay {
            /* background: rgba(0, 0, 0, 0.5); */
            padding: 25px 20px;
            border-radius: 20px;
            text-align: center;
            height: 100%;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: background 0.3s ease;
        }

        /* .explore-card:hover .explore-overlay {
                                                    background: rgba(0, 0, 0, 0.6);
                                                } */

        .explore-card h3 {
            font-size: 1.4rem;
            margin-bottom: 15px;
            font-weight: 700;
            color: #fff;
        }

        .explore-card p {
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .learn-more-img {
            margin-top: 20px;
            margin-left: 51px;
            width: 130px;
            transition: transform 0.3s ease;
        }

        .learn-more-img:hover {
            transform: scale(1.05);
        }

        /* JOIN SECTION */
        .join-section {
            text-align: center;
            padding: 70px 20px;
            background: #fff;
        }

        .join-section h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .join-section p {
            max-width: 700px;
            margin: 0 auto 30px;
            color: #444;
        }

        .join-btn {
            background: linear-gradient(135deg, #ff68c6, #8a6bff);
            color: #fff;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .join-btn:hover {
            opacity: 0.9;
        }

        @media(max-width:768px) {
            .explore-cards {
                flex-direction: column;
                align-items: center;
            }

            .hero-text {
                font-size: 2rem;
            }
        }

        /* MASAYAPOINTS SECTION */
        .masayapoints-section {
            padding: 0;
            background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
        }

        .masayapoints-banner {
            width: 100%;
            margin-bottom: 60px;
        }

        .program-header-container {
            margin: 0 auto 40px;
            /* padding: 60px 40px; */
            /* background: #fff; */
            border-radius: 30px;
            max-width: 900px;
            /* box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08); */
            position: relative;
            /* overflow: hidden; */
        }

        .program-header h2 {
            font-size: 2rem;
            font-weight: 700;
            /* margin-bottom: 20px; */
            color: #1a1a1a;
            background: linear-gradient(135deg, #000000, #0d0d0d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
        }

        .program-header p {
            /* font-size: 25px; */
            /* color: #666; */
            line-height: 1.8;
            max-width: 100%;
            margin: 0;
            text-align: center;
        }

        /* MEMBERSHIP TIER */
        .membership-tier-container {
            margin: 0 auto 80px;
            padding: 0 20px;
            max-width: 1400px;
        }

        .membership-tier-img {
            width: 100%;
            height: auto;
            border-radius: 20px;
            /* box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1); */
            transition: transform 0.3s ease;
        }

        .membership-tier-img:hover {
            transform: scale(1.02);
        }

        /* FEATURE CARDS WITH BACKGROUND IMAGES */
        .feature-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 35px;
            max-width: 1300px;
            margin: 0 auto;
            padding: 40px 20px 100px;
        }

        .feature-card {
            position: relative;
            border-radius: 30px;
            overflow: hidden;
            height: 246px;
            width: 323px;
            color: #fff;
            text-align: left;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .feature-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* background: rgba(0, 0, 0, 0.45); */
            transition: background 0.4s ease;
        }

        .feature-card:hover::before {
            background: rgba(0, 0, 0, 0.6);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .feature-card h4,
        .feature-card p {
            position: relative;
            z-index: 2;
            padding: 0 30px;
        }

        .feature-card h4 {
            font-size: 2rem;
            font-weight: 700;
            margin-top: 40px;
            margin-bottom: 15px;
            color: #fff;
        }

        .feature-card p {
            font-size: 1rem;
            line-height: 1.8;
            max-width: 90%;
        }

        /* Specific background images for each card */
        .feature-card:nth-child(1) {
            background-image: url('{{ asset('assets/images/about/1.png') }}');
            background-size: cover;
            background-position: center;
        }

        .feature-card:nth-child(2) {
            background-image: url('{{ asset('assets/images/about/2.png') }}');
            background-size: cover;
            background-position: center;
        }

        .feature-card:nth-child(3) {
            background-image: url('{{ asset('assets/images/about/3.png') }}');
            background-size: cover;
            background-position: center;
        }

        .feature-card:nth-child(4) {
            background-image: url('{{ asset('assets/images/about/4.png') }}');
            background-size: cover;
            background-position: center;
        }

        .feature-card:nth-child(5) {
            background-image: url('{{ asset('assets/images/about/5.png') }}');
            background-size: cover;
            background-position: center;
        }
    </style>
@endsection

@section('content')
    <!-- HERO SECTION -->
    <section class="hero-section">
        <img src="{{ asset('assets/images/about/OURMISSION.png') }}" alt="Masaya Trip">
    </section>

    <!-- ABOUT INTRO -->
    <section class="about-intro">
        <p>
            Welcome to <strong>MasayaTrip</strong>, the premier travel brand under our parent company,
            <strong>Masaya Asia Limited</strong>. “Masaya” means <strong>“happy”</strong> in Filipino, and that single idea
            is the foundation of everything we do.
        </p>
        <br>
        <p>
            Based in Hong Kong with offices in Bali, Manila, Taipei, Beijing, Shanghai, Chengdu, and Osaka,
            we are a vibrant community of explorers dedicated to making travel seamless, rewarding, and exciting.
        </p>


    </section>

    <section class="hero-section">
        <img src="{{ asset('assets/images/about/BORDER.png') }}" alt="Masaya Trip">
    </section>

    <!-- EXPLORE SECTION -->
    <section class="explore-section">
        <h2>Explore More with Masaya Trip</h2>
        <p>Discover everything we offer — from unforgettable stays and exclusive rewards to a community that celebrates
            every journey.</p>
        <div class="explore-cards">

            <!-- CARD 1 -->
            <div class="explore-card" style="background-image: url('{{ asset('assets/images/about/6.png') }}');">
                <div class="explore-overlay">
                    <h3>Services</h3>
                    <p>Stay, dine, and explore with ease. Whether you’re booking a hotel, trying new flavors, or joining
                        unforgettable adventures, we’ve got every part of your trip covered.</p>
                    <a href="/">
                        <img src="{{ asset('assets/images/about/10.png') }}" alt="Learn More" class="learn-more-img">
                    </a>
                </div>
            </div>

            <!-- CARD 2 -->
            <div class="explore-card" style="background-image: url('{{ asset('assets/images/about/7.png') }}');">
                <div class="explore-overlay">
                    <h3>MasayaPoints</h3>
                    <p>Because every traveler deserves a little extra. MasayaPoints rewards your journeys with exclusive
                        benefits that make every trip more meaningful.</p>
                    <a href="/membership/my-account">
                        <img src="{{ asset('assets/images/about/10.png') }}" alt="Learn More" class="learn-more-img">
                    </a>
                </div>
            </div>

            <!-- CARD 3 -->
            <div class="explore-card" style="background-image: url('{{ asset('assets/images/about/8.png') }}');">
                <div class="explore-overlay">
                    <h3>Community</h3>
                    <p>Travel is better when shared. Be part of a community where stories inspire, experiences connect, and
                        every journey brings people closer together.</p>
                    <a href="/community">
                        <img src="{{ asset('assets/images/about/10.png') }}" alt="Learn More" class="learn-more-img">
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- JOIN SECTION -->
    <section class="join-section">
        <h2>Ready for Your Happiest Journey?</h2>
        <p>Join MasayaTrip today and start collecting points on every adventure. A world of rewards and a community of
            fellow explorers await.</p>
        @if (Auth::check())
            <a href="/" class="join-btn">Start Your Journey Now</a>
        @else
            <a href="/register" class="join-btn">Start Your Journey Now</a>
        @endif
    </section>
    <!-- MASAYAPOINTS SECTION -->
    <section class="masayapoints-section">
        <!-- Banner Image -->
        <div class="hero-section">
            <img src="{{ asset('assets/images/about/MASAYA MEMBERSHIP POINTS.png') }}" alt="MasayaPoints Banner"
                class="masayapoints-banner">
        </div>

        <!-- Program Header -->
        <div class="program-header-container">
            <div class="program-header">
                <h2>The MasayaPoints Program</h2>
                <p>The most flexible loyalty program designed for travelers like you.</p>
            </div>
        </div>

        <!-- Membership Tier Image -->
        <div class="membership-tier-container">
            <img src="{{ asset('assets/images/about/membership_tier.jpg') }}" alt="Membership Tiers"
                class="membership-tier-img">
        </div>

        <!-- Feature Cards -->
        <div class="feature-cards">
            <div class="feature-card">
                <h4>Convert</h4>
                <p>Transform MasayaPoints into partner miles or other loyalty currencies for ultimate flexibility.</p>
            </div>
            <div class="feature-card">
                <h4>Share</h4>
                <p>Send points as a gift to friends and family, helping them on their own happy journey.</p>
            </div>
            <div class="feature-card">
                <h4>Redeem</h4>
                <p>Use points to pay for bookings, get exclusive discounts, and unlock special deals.</p>
            </div>
            <div class="feature-card">
                <h4>Earn</h4>
                <p>Automatically collect points on every hotel, dining, and tour booking you make.</p>
            </div>
            <div class="feature-card">
                <h4>Buy</h4>
                <p>Need more points for a dream stay? Easily top up your balance by purchasing points anytime.</p>
            </div>
        </div>

        <div class="about-logos-container">
            <h3>Our Accreditations</h3>
            <div class="about-logos">
                <img src="{{ asset('assets/images/about/ASITA.jpg') }}" alt="ASITA Accreditation">
                <img src="{{ asset('assets/images/about/DOT.jpg') }}" alt="DOT Accreditation">
            </div>
        </div>
    </section>
@endsection
