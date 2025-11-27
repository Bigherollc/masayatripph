@extends('regularUser/layoutCategories')
@section('title', 'OOZ Deals | Categories')

@section('content')

  @include('regularUser/components.login')
  {{-- @if (Auth::guard('customer')->check())
  @include('regularUser/components.navBar')
  @else --}}
  @include('regularUser/components.navBarGuest2')
  {{-- @endif --}}

  {{-- START OF PRODUCT PREVIEW --}}
    {{-- START OF PRODUCT PREVIEW --}}
    <section id="productPage" class="py-5">
      <div class="container d-lg-flex bg-white">
        <div class="leftside col col-lg-7 p-lg-5">
          <img
            src="{{ asset('newPageImage/img4.jpg') }}"
            class="img-fluid sticky-top pt-5"
            alt=""
          />
        </div>
        <div class="righside col p-lg-5">
          <h2 class="pt-5 mb-4">Le royale Whole Cake</h2>
          <p class="mb-0">
            <strong>Availability:</strong>
            In Stock
          </p>
  
          <div class="price">
            <p
              class="card-text my-3 d-inline-block text-body-tertiary text-decoration-line-through"
            >
              ₱3,000
            </p>
            <p class="card-text my-3 d-inline-block ms-1 fw-bold text-danger">
              ₱1,500
            </p>
          </div>
          <!-- QUANTITY -->
          <div class="col-12 my-3">
            <div class="d-flex">
              <div class="d-flex me-3">
                <p class="text-dark mb-0">Quantity</p>
              </div>
              <div
                class="input-group w-auto justify-content-start align-items-center"
              >
                <input
                  type="button"
                  value="-"
                  class="button-minus border rounded-circle icon-shape icon-sm mx-1"
                  data-field="quantity"
                />
                <input
                  type="number"
                  step="1"
                  max="10"
                  value="1"
                  name="quantity"
                  class="quantity-field border-0 text-center"
                  style="width: 40px"
                />
                <input
                  type="button"
                  value="+"
                  class="button-plus border rounded-circle icon-shape icon-sm mx-1"
                  data-field="quantity"
                />
              </div>
            </div>
          </div>
          <!-- END OF QUANTITY -->
          <button class="btn btn-dark w-100 mt-4">Add to Cart</button>
  
          <div
            class="accordion accordion-flush mt-5"
            id="accordionFlushExample"
          >
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseOne"
                  aria-expanded="false"
                  aria-controls="flush-collapseOne"
                >
                  Terms and Conditions
                </button>
              </h2>
              <div
                id="flush-collapseOne"
                class="accordion-collapse collapse"
                data-bs-parent="#accordionFlushExample"
              >
                <div class="accordion-body">
                  <ul>
                    <li>Pick-up Venue: Luneta, Manila</li>
                    <li>Pick up time: 9 am to 6pm, Monday - Sunday</li>
                    <li>Orders are for pick-up by customers</li>
                    <li>
                      Failure to pick-up on the said date without prior notice
                      will render your order invalid
                    </li>
                    <li>Cannot be exchange for cash</li>
                  </ul>
                  <p>
                    For concerns regarding redemption, please call 89700 0231
                  </p>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseTwo"
                  aria-expanded="false"
                  aria-controls="flush-collapseTwo"
                >
                  Payment Options
                </button>
              </h2>
              <div
                id="flush-collapseTwo"
                class="accordion-collapse collapse"
                data-bs-parent="#accordionFlushExample"
              >
                <div class="accordion-body">
                  <ul>
                    <li>
                      Online Credit Card payment PayPal (Major Cards accepted:
                      Visa, Mastercard, AMEX).
                    </li>
                    <li>
                      Online Back Transfer via Bank of Commerce or MetroBank.
                    </li>
                  </ul>
                  <p>
                    Kindly send a screenshot of confirmed transaction, a valid
                    ID and credit card used via email johndoe@gmail.com to
                    process the order
                  </p>
                </div>
              </div>
            </div>
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#flush-collapseThree"
                  aria-expanded="false"
                  aria-controls="flush-collapseThree"
                >
                  Ratings
                </button>
              </h2>
              <div
                id="flush-collapseThree"
                class="accordion-collapse collapse"
                data-bs-parent="#accordionFlushExample"
              >
                <div class="accordion-body">
                  Placeholder content for this accordion, which is intended to
                  demonstrate the
                  <code>.accordion-flush</code>
                  class. This is the third item's accordion body. Nothing more
                  exciting happening here in terms of content, but just filling
                  up the space to make it look, at least at first glance, a bit
                  more representative of how this would look in a real-world
                  application.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- END OF PRODUCT PREVIEW -->
  
        <!-- FEATURE SECTION -->
        <section id="feature" class="feature section-padding">
          <div class="container">
            <div class="row feature-header">
              <div class="col-md-12">
                <div class="section-header text-center pb-5">
                  <h2>You Might Also Like</h2>
                </div>
              </div>
            </div>
            <!-- Card deck -->
            <div class="card-deck row">
              <div class="col-xs-12 col-sm-6 col-lg-4 d-flex">
                <!-- Card -->
                <div class="card mb-4 w-100 border border-0">
                  <!--Card image-->
                  <div class="view">
                    <img
                      class="card-img-top img-fluid"
                      src="{{ asset('newPageImage/img4.jpg') }}"
                      alt="Card image cap"
                    />
                    <div class="card-overlay">
                      <a href="{{ route('new-page', ['hotel' => 'test']) }}" class="btn btn-card-hover">SEE DETAILS</a>
                    </div>
                  </div>
    
                  <!--Card content-->
                  <div class="card-body px-3">
                    <!--Title-->
                    <h4 class="card-title my-3 lh-base">
                      Christmas Knockout Cookies (6pcs)
                    </h4>
                    <!--Text-->
                    <div class="price">
                      <p
                        class="card-text my-3 d-inline-block text-body-tertiary text-decoration-line-through"
                      >
                        ₱900
                      </p>
                      <p
                        class="card-text my-3 d-inline-block ms-1 fw-bold text-danger"
                      >
                        ₱500
                      </p>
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
                    <img
                      class="card-img-top img-fluid"
                      src="{{ asset('newPageImage/img4.jpg') }}"
                      alt="Card image cap"
                    />
                    <div class="card-overlay">
                      <a href="{{ route('new-page', ['hotel' => 'test']) }}" class="btn btn-card-hover">SEE DETAILS</a>
                    </div>
                  </div>
    
                  <!--Card content-->
                  <div class="card-body px-3">
                    <!--Title-->
                    <h4 class="card-title my-3 lh-base">
                      Buche de Noel, Spice Cake
                    </h4>
                    <!--Text-->
                    <div class="price">
                      <p
                        class="card-text my-3 d-inline-block text-body-tertiary text-decoration-line-through"
                      >
                        ₱16,000
                      </p>
                      <p
                        class="card-text my-3 d-inline-block ms-1 fw-bold text-danger"
                      >
                        ₱8,500
                      </p>
                    </div>
                    <!-- Provides extra visual weight and identifies the primary action in a set of buttons -->
                  </div>
                </div>
                <!-- Card -->
              </div>
    
              <div class="col-xs-12 col-sm-6 col-lg-4 d-flex">
                <!-- Card -->
                <div class="card mb-4 w-100 border border-0">
                  <!--Card image-->
                  <div class="view">
                    <img
                      class="card-img-top"
                      src="{{ asset('newPageImage/img4.jpg') }}"
                      alt="Card image cap"
                    />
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
                      <p
                        class="card-text my-3 d-inline-block text-body-tertiary text-decoration-line-through"
                      >
                        ₱6,000
                      </p>
                      <p
                        class="card-text my-3 d-inline-block ms-1 fw-bold text-danger"
                      >
                        ₱4,500
                      </p>
                    </div>
                  </div>
                </div>
                <!-- Card -->
              </div>
            </div>
          </div>
          <!-- Card deck -->
        </section>
        <!-- END OF FEATURE SECTION -->
    
@endsection