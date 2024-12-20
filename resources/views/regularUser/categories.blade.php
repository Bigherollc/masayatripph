@extends('regularUser/layoutCategories')
@section('title', 'OOZ Deals | Categories')

@section('content')

  @include('regularUser/components.login')
  {{-- @if (Auth::guard('customer')->check())
  @include('regularUser/components.navBar')
  @else --}}
  @include('regularUser/components.navBarGuestCategory') 
  {{-- @endif --}}
    <!-- CAROUSEL SLIDER -->
    <div id="carouselExampleIndicators" class="carousel carousel-dark slide">
      <div class="carousel-indicators">
        <button
          type="button"
          data-bs-target="#carouselExampleIndicators"
          data-bs-slide-to="0"
          class="active"
          aria-current="true"
          aria-label="Slide 1"
        ></button>
        <button
          type="button"
          data-bs-target="#carouselExampleIndicators"
          data-bs-slide-to="1"
          aria-label="Slide 2"
        ></button>
        <button
          type="button"
          data-bs-target="#carouselExampleIndicators"
          data-bs-slide-to="2"
          aria-label="Slide 3"
        ></button>
      </div>
      <div class="carousel-inner container">
        <!-- 1st carousel item -->
        <div class="carousel-item active d-flex">
          <div
            class="carousel-content d-flex w-100 align-items-lg-center flex-column-reverse flex-lg-row justify-content-center"
          >
            <div class="carousel-text col-lg-6 px-4">
              <h1 class="fw-bold mb-3">Lechon De Leche</h1>
              <p class="mb-3 fs-5">(Roasted Sucking Pig)</p>
              <a
                href="{{ route('new-page', ['hotel' => 'test']) }}"
                target="_blank"
                class="btn my-3 carousel-btn carousel-link"
              >
                SEE MORE
              </a>
            </div>

            <div class="carousel-img col-lg-6 mb-4">
              <img
                src="{{ asset('newPageImage/carousel1.jpg') }}"
                class="d-block img-fluid"
                alt="..."
              />
            </div>
          </div>
        </div>

        <!-- 2nd carousel item -->
        <div class="carousel-item d-flex">
          <div
            class="carousel-content d-flex w-100 align-items-lg-center flex-column-reverse flex-lg-row justify-content-center"
          >
            <div class="carousel-text col-lg-6 px-4">
              <h1 class="fw-bold mb-3">Slide 2</h1>
              <p class="mb-3 fs-5">(Slide Caption 2)</p>
              <a
                href="{{ route('new-page', ['hotel' => 'test']) }}"
                target="_blank"
                class="btn my-3 carousel-btn carousel-link"
              >
                SEE MORE
              </a>
            </div>

            <div class="carousel-img col-lg-6 mb-4">
              <img
                src="{{ asset('newPageImage/carousel2.jpg') }}"
                class="d-block img-fluid"
                alt="..."
              />
            </div>
          </div>
        </div>

        <!-- 3rd carousel item -->
        <div class="carousel-item  d-flex mx-0">
          <div
            class="carousel-content d-flex w-100 align-items-lg-center flex-column-reverse flex-lg-row justify-content-center"
          >
            <div class="carousel-text col-lg-6">
              <h1>Slide 3</h1>
              <p>(Slide Caption 3)</p>
              <a
                href="{{ route('new-page', ['hotel' => 'test']) }}"
                target="_blank"
                class="btn my-3 carousel-btn carousel-link"
              >
                SEE MORE
              </a>
            </div>

            <div class="carousel-img col-lg-6 mb-4">
              <img
                src="{{ asset('newPageImage/carousel3.jpg') }}"
                class="d-block img-fluid"
                alt="..."
              />
            </div>
          </div>
        </div>
      </div>
      <!-- END OF CAROUSEL ITEM -->
      <button
        class="carousel-control-prev"
        type="button"
        data-bs-target="#carouselExampleIndicators"
        data-bs-slide="prev"
      >
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button
        class="carousel-control-next"
        type="button"
        data-bs-target="#carouselExampleIndicators"
        data-bs-slide="next"
      >
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
    <!-- END OF CAROUSEL SLIDER -->


        <!-- FEATURE SECTION -->
        <section id="feature" class="feature section-padding">

          <div class="container">
            <div class="row feature-header">
              <div class="col-md-12">
                <div class="section-header text-center pb-5">
                  <h2>Featured Offers</h2>
                </div>
              </div>
          </div>
          <!-- Card deck -->
          <div class="card-deck row">
  
          <div class="col-xs-12 col-sm-6 col-lg-4  d-flex">
            <!-- Card -->
            <div class="card mb-4 w-100 border border-0">
  
              <!--Card image-->
              <div class="view">
                <img class="card-img-top img-fluid" src="{{ asset('newPageImage/img1.jpg') }}" alt="Card image cap">
                
                <div class="card-overlay">
                  <a href="{{ route('new-page', ['hotel' => 'test']) }}" class="btn btn-card-hover">SEE DETAILS</a>
                </div>
              </div>
  
              <!--Card content-->
              <div class="card-body px-3">
  
                <!--Title-->
                <h4 class="card-title my-3 lh-base">Christmas Knockout Cookies (6pcs)</h4>
                <!--Text-->
                <div class="price">
                  <p class="card-text my-3 d-inline-block text-body-tertiary text-decoration-line-through">₱900</p>
                  <p class="card-text my-3 d-inline-block ms-1 fw-bold text-danger">₱500</p>
                </div>  
              </div>
  
            </div>
            <!-- Card -->
          </div>
          <div class="col-xs-12 col-sm-6 col-lg-4 d-flex">
            <!-- Card -->
            <div class="card mb-4 w-100 border border-0">
  
              <!--Card image-->
              <div class="view">
                <img class="card-img-top img-fluid" src="{{ asset('newPageImage/img2.jpg') }}" alt="Card image cap">
                <div class="card-overlay">
                  <a href="{{ route('new-page', ['hotel' => 'test']) }}" class="btn btn-card-hover">SEE DETAILS</a>
                </div>
              </div>
  
              <!--Card content-->
              <div class="card-body px-3">
  
                <!--Title-->
                <h4 class="card-title my-3 lh-base">Buche de Noel, Spice Cake</h4>
                <!--Text-->
                <div class="price">
                  <p class="card-text my-3 d-inline-block text-body-tertiary text-decoration-line-through">₱900</p>
                  <p class="card-text my-3 d-inline-block ms-1 fw-bold text-danger">₱500</p>
                </div>
              </div>
  
            </div>
            <!-- Card -->
          </div>
  
          <div class="col-xs-12 col-sm-6 col-lg-4 d-flex">  
            <!-- Card -->
            <div class="card mb-4 w-100 border border-0">
  
              <!--Card image-->
              <div class="view">
                <img class="card-img-top" src="{{ asset('newPageImage/img3.jpg') }}" alt="Card image cap">
                <div class="card-overlay">
                  <a href="{{ route('new-page', ['hotel' => 'test']) }}" class="btn btn-card-hover">SEE DETAILS</a>
                </div>
              </div>
  
              <!--Card content-->
              <div class="card-body px-3">
  
                <!--Title-->
                <h4 class="card-title my-3 lh-base">Holiday Cookie Box</h4>
                <!--Text-->
                <div class="price">
                  <p class="card-text my-3 d-inline-block text-body-tertiary text-decoration-line-through">₱900</p>
                  <p class="card-text my-3 d-inline-block ms-1 fw-bold text-danger">₱500</p>
                </div>  
              </div>
  
            </div>
            <!-- Card -->
          </div>
  
          <div class="col-xs-12 col-sm-6 col-lg-4 d-flex">
            <!-- Card -->
            <div class="card mb-4 w-100 border border-0">
  
              <!--Card image-->
              <div class="view">
                <img class="card-img-top" src="{{ asset('newPageImage/img4.jpg') }}" alt="Card image cap">
                <div class="card-overlay">
                  <a href="{{ route('new-page', ['hotel' => 'test']) }}" class="btn btn-card-hover">SEE DETAILS</a>
                </div>
              </div>
  
              <!--Card content-->
              <div class="card-body px-3">
  
                <!--Title-->
                <h4 class="card-title my-3 lh-base">Cake in a Can Mint Chocolate Chip</h4>
                <!--Text-->
                <div class="price">
                  <p class="card-text my-3 d-inline-block text-body-tertiary text-decoration-line-through">₱900</p>
                  <p class="card-text my-3 d-inline-block ms-1 fw-bold text-danger">₱500</p>
                </div>  
              </div>
  
            </div>
            <!-- Card -->
            
            
          </div>  
  
            
          </div>
          <!-- Card deck -->
  
        </section>
        <!-- END OF FEATURE SECTION -->
  
@endsection