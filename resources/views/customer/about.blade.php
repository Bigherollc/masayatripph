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
    .about-intro {
        text-align: center;
        padding: 50px 20px;
        max-width: 900px;
        margin: 0 auto;
    }
    .about-intro p {
        line-height: 1.8;
        color: #333;
    }
    .explore-section {
        background: #fafafa;
        padding: 60px 20px;
        text-align: center;
    }
    .explore-section h2 {
        font-size: 2rem;
        margin-bottom: 10px;
        font-weight: 700;
    }
    .explore-section p {
        color: #555;
        max-width: 700px;
        margin: 0 auto 40px;
    }
    .explore-cards {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
    }
    .explore-card {
        background: linear-gradient(135deg, #ff9ae1, #a384ff);
        border-radius: 20px;
        color: #fff;
        width: 280px;
        padding: 30px 20px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .explore-card h3 {
        font-size: 1.4rem;
        margin-bottom: 15px;
    }
    .explore-card p {
        font-size: 0.95rem;
        line-height: 1.6;
    }
    .explore-card .btn {
        margin-top: 20px;
        display: inline-block;
        background: #fff;
        color: #6b3eff;
        padding: 8px 20px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
    }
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
    }
    @media(max-width:768px){
        .explore-cards { flex-direction: column; align-items: center; }
        .hero-text { font-size: 2rem; }
    }
</style>
@endsection


@section('content')
<!-- HERO SECTION -->
<section class="hero-section">
    <img src="https://masayatrip.com/images/landingAssets/epicBanner.jpg" alt="Masaya Trip">
    <div class="hero-text">Crafting Your Happiest Journeys</div>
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

<!-- EXPLORE SECTION -->
<section class="explore-section">
    <h2>Explore More with Masaya Trip</h2>
    <p>Discover everything we offer — from unforgettable stays and exclusive rewards to a community that celebrates every journey.</p>
    <div class="explore-cards">
        <div class="explore-card">
            <h3>Services</h3>
            <p>Stay, dine, and explore with ease. Whether you’re booking a hotel, trying new flavors, or joining unforgettable adventures, we’ve got every part of your trip covered.</p>
            <a href="#" class="btn">Learn More</a>
        </div>
        <div class="explore-card">
            <h3>MasayaPoints</h3>
            <p>Because every traveler deserves a little extra. MasayaPoints rewards your journeys with exclusive benefits that make every trip more meaningful.</p>
            <a href="#" class="btn">Learn More</a>
        </div>
        <div class="explore-card">
            <h3>Community</h3>
            <p>Travel is better when shared. Be part of a community where stories inspire, experiences connect, and every journey brings people closer together.</p>
            <a href="#" class="btn">Learn More</a>
        </div>
    </div>
</section>

<!-- JOIN SECTION -->
<section class="join-section">
    <h2>Ready for Your Happiest Journey?</h2>
    <p>Join MasayaTrip today and start collecting points on every adventure. A world of rewards and a community of fellow explorers await.</p>
    <a href="#" class="join-btn">Start Your Journey Now</a>
</section>
@endsection
