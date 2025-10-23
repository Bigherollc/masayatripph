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
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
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

    @media(max-width:768px){
        .explore-cards {
            flex-direction: column;
            align-items: center;
        }
        .hero-text {
            font-size: 2rem;
        }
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
    <p>Discover everything we offer — from unforgettable stays and exclusive rewards to a community that celebrates every journey.</p>
    <div class="explore-cards">

        <!-- CARD 1 -->
        <div class="explore-card" style="background-image: url('{{ asset('assets/images/about/6.png') }}');">
            <div class="explore-overlay">
                <h3>Services</h3>
                <p>Stay, dine, and explore with ease. Whether you’re booking a hotel, trying new flavors, or joining unforgettable adventures, we’ve got every part of your trip covered.</p>
                <a href="/">
                    <img src="{{ asset('assets/images/about/10.png') }}" alt="Learn More" class="learn-more-img">
                </a>
            </div>
        </div>

        <!-- CARD 2 -->
        <div class="explore-card" style="background-image: url('{{ asset('assets/images/about/7.png') }}');">
            <div class="explore-overlay">
                <h3>MasayaPoints</h3>
                <p>Because every traveler deserves a little extra. MasayaPoints rewards your journeys with exclusive benefits that make every trip more meaningful.</p>
                <a href="/membership/my-account">
                    <img src="{{ asset('assets/images/about/10.png') }}" alt="Learn More" class="learn-more-img">
                </a>
            </div>
        </div>

        <!-- CARD 3 -->
        <div class="explore-card" style="background-image: url('{{ asset('assets/images/about/8.png') }}');">
            <div class="explore-overlay">
                <h3>Community</h3>
                <p>Travel is better when shared. Be part of a community where stories inspire, experiences connect, and every journey brings people closer together.</p>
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
    <p>Join MasayaTrip today and start collecting points on every adventure. A world of rewards and a community of fellow explorers await.</p>
    @if (Auth::check())
        <a href="/" class="join-btn">Start Your Journey Now</a>
    @else
        <a href="/register" class="join-btn">Start Your Journey Now</a>
    @endif
</section>
@endsection
