@extends('customer.components.layout')
@section('title', 'Masaya Trip - Tours')

@section('content')
<!-- BreadCrumb Starts -->  
<section class="breadcrumb-main pb-20 pt-14" style="background-image: url(/customer/images/bg/bg1.jpg);">
    <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(/customer/images/shape8.png);"></div>
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center">
                <h1 class="mb-3">Tours</h1>
                <nav aria-label="breadcrumb" class="d-block">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tours</li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    <div class="dot-overlay"></div>
</section>
<!-- BreadCrumb Ends --> 
<!-- top Destination starts -->
<section class="trending pt-6 pb-0 bg-lgrey">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="single-content">
                    <div class="single-full-title border-b mb-2 pb-2">
                        <div class="single-title">
                            <h2 class="mb-1">{{ $travelPackage['packageName'] }}</h2>
                            <div class="rating-main d-lg-flex align-items-center text-lg-start text-center">
                                <p class="mb-0 me-2"><i class="icon-location-pin"></i> {{ $travelPackage['city'] }}, {{ $travelPackage['country'] }}</p>
                                <div class="rating me-2">
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                </div>
                                <span>(1,186 Reviews)</span>
                            </div>
                        </div>
                    </div>
                    <div class="description-images mb-4 overflow-hidden">
                        <div class="thumbnail-images position-relative">
                            <div class="slider-store rounded overflow-hidden">
                                @foreach ($travelPackage['image'] as $image)
                                <div>
                                    <img src="{{ Storage::url($image['imagePath']) }}" alt="1" style="height: 500px">
                                </div>   
                                @endforeach
                            </div>
                            <div class="slider-thumbs">
                                @foreach ($travelPackage['image'] as $image)
                                <div>
                                    <img src="{{ Storage::url($image['imagePath']) }}" alt="1" style="height: 100px">
                                 </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="description mb-2">
                        <h4>Description</h4>
                        <p>Lorem ipsum, or lipsum as it is sometimes known, is dummy text used in laying out print, graphic or web designs. The passage is attributed to an unknown typesetter in the 15th century who is thought to have scrambled parts of Cicero's De Finibus Bonorum et Malorum for use in a type specimen book.Lorem ipsum, or lipsum as it is sometimes known, is dummy text used in laying out print, graphic or web designs.</p>
                        <p class="mb-0">The passage is attributed to an unknown typesetter in the 15th century who is thought to have scrambled parts of Cicero's De Finibus Bonorum et Malorum for use in a type specimen book.</p>
                    </div>

                    <div class="tour-includes mb-4">
                        <table>
                            <tbody>
                                <tr>
                                    <td><i class="fa fa-clock-o pink mr-1" aria-hidden="true"></i> 5 Days</td>
                                    <td><i class="fa fa-group pink mr-1" aria-hidden="true"></i> Max People : 26</td>
                                    <td><i class="fa fa-calendar pink mr-1" aria-hidden="true"></i> Jan 18 - Dec 21</td>
                                </tr>
                                <tr>
                                    <td><i class="fa fa-user pink mr-1" aria-hidden="true"></i> Min Age : 10+</td>
                                    <td><i class="fa fa-map-signs pink mr-1" aria-hidden="true"></i> Pickup : Airport</td>
                                    <td><i class="fa fa-file-alt pink mr-1" aria-hidden="true"></i> Langauge - English, Thai</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="description mb-2">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Departure & Return Location</h5>
                                    <p class="mb-0">John F.K. International Airport(Google Map)</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Bedroom</h5>
                                    <p class="mb-0">4 Bedrooms</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Departure Time</h5>
                                    <p class="mb-0">3 Hours Before Flight Time</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Departure Time</h5>
                                    <p class="mb-0">3 Hours Before Flight Time</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Price Includes</h5>
                                    <ul>
                                        <li class="d-block pb-1"><i class="fa fa-check pink mr-1"></i> Air Fares</li>
                                        <li class="d-block pb-1"><i class="fa fa-check pink mr-1"></i> 3 Nights Hotel Accomodation</li>
                                        <li class="d-block pb-1"><i class="fa fa-check pink mr-1"></i> Tour Guide</li>
                                        <li class="d-block"><i class="fa fa-check pink mr-1"></i> Entrance Fees</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 mb-2">
                                <div class="desc-box bg-grey p-4 rounded">
                                    <h5 class="mb-2">Departure & Return Location</h5>
                                    <ul>
                                        <li class="d-block pb-1"><i class="fa fa-close pink mr-1"></i> Guide Service Fee</li>
                                        <li class="d-block pb-1"><i class="fa fa-close pink mr-1"></i> Driver Service Fee</li>
                                        <li class="d-block pb-1"><i class="fa fa-close pink mr-1"></i> Any Private Expenses</li>
                                        <li class="d-block"><i class="fa fa-close pink mr-1"></i> Room Service Fees</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="description mb-4">
                        <h4>What to Expect</h4>
                        <p>Lorem ipsum, or lipsum as it is sometimes known, is dummy text used in laying out print, graphic or web designs. The passage is attributed to an unknown typesetter in the 15th century who is thought to have scrambled parts of Cicero's De Finibus Bonorum et Malorum for use in a type specimen book.Lorem ipsum, or lipsum as it is sometimes known, is dummy text used in laying out print, graphic or web designs.</p>
                        <p class="mb-0">The passage is attributed to an unknown typesetter in the 15th century who is thought to have scrambled parts of Cicero's De Finibus Bonorum et Malorum for use in a type specimen book.</p>               
                    </div>

                    <div class="accrodion-grp faq-accrodion mb-4" data-grp-name="faq-accrodion">
                        <div class="accrodion active">
                            <div class="accrodion-title rounded">
                                <h5 class="mb-0"><span>Day 1</span> - Barcelona - Zaragoza - Madrid</h5>
                            </div>
                            <div class="accrodion-content" style="display: block;">
                                <div class="inner">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa, inventore cumque veniam, praesentium velit incidunt rem quas a, quos eos ipsum, reprehenderit voluptatem.</p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                        <div class="accrodion ">
                            <div class="accrodion-title rounded">
                                <h5 class="mb-0"><span>Day 2</span> - Zurich - Biel/Bienne - Neuchatel - Geneva</h5>
                            </div>
                            <div class="accrodion-content" style="display: none;">
                                <div class="inner">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa, inventore cumque veniam, praesentium velit incidunt rem quas a, quos eos ipsum, reprehenderit voluptatem.</p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                        <div class="accrodion">
                            <div class="accrodion-title rounded">
                                <h5 class="mb-0"><span>Day 3</span> - Enchanting Engelberg</h5>
                            </div>
                            <div class="accrodion-content" style="display: none;">
                                <div class="inner">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa, inventore cumque veniam, praesentium velit incidunt rem quas a, quos eos ipsum, reprehenderit voluptatem.</p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                        <div class="accrodion ">
                            <div class="accrodion-title rounded">
                                <h5 class="mb-0"><span>Day 4</span> - Barcelona - Zaragoza - Madrid</h5>
                            </div>
                            <div class="accrodion-content" style="display: none;">
                                <div class="inner">
                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa, inventore cumque veniam, praesentium velit incidunt rem quas a, quos eos ipsum, reprehenderit voluptatem.</p>
                                </div><!-- /.inner -->
                            </div>
                        </div>
                    </div>

                    <div class="single-map mb-4">
                        <h4>Map</h4>
                        <div class="map rounded overflow-hidden">
                            <div style="width: 100%">
                                <iframe class=" rounded overflow-hidden" height="400" src="https://maps.google.com/maps?width=100%25&amp;height=600&amp;hl=en&amp;q=+(mangal%20bazar)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe>
                            </div>
                        </div>
                    </div>

                    <div class="single-review mb-4">
                        <h4>Average Reviews</h4>
                        <div class="row d-flex align-items-center">
                            <div class="col-lg-4 col-md-4">
                                <div class="review-box bg-title text-center py-4 p-2 rounded">
                                    <h2 class="mb-1 white"><span>2.2</span>/5</h2>
                                    <h4 class="white mb-1">"Feel so much worst than thinking"</h4>
                                    <p class="mb-0 white font-italic">From 40 Reviews</p>
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-8">
                                <div class="review-progress">
                                    <div class="progress-item mb-1">
                                        <p class="mb-0">Cleanliness</p>
                                        <div class="progress rounded">
                                            <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width:40%">
                                                <span class="sr-only">40% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress-item mb-1">
                                        <p class="mb-0">Facilities</p>
                                        <div class="progress rounded">
                                            <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100" style="width:30%">
                                                <span class="sr-only">30% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress-item mb-1">
                                        <p class="mb-0">Value for money</p>
                                        <div class="progress rounded">
                                            <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width:60%">
                                                <span class="sr-only">60% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress-item mb-1">
                                        <p class="mb-0">Service</p>
                                        <div class="progress rounded">
                                            <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width:20%">
                                                <span class="sr-only">20% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress-item">
                                        <p class="mb-0">Location</p>
                                        <div class="progress rounded">
                                            <div class="progress-bar bg-theme" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width:45%">
                                                <span class="sr-only">45% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- blog comment list -->
                    <div class="single-comments single-box mb-4">
                        <h5 class="border-b pb-2 mb-2">Showing 16 verified guest comments</h5>
                        <div class="comment-box">
                            <div class="comment-image">
                                <img src="images/reviewer/1.jpg" alt="image">
                            </div>
                            <div class="comment-content rounded">
                                <h5 class="mb-1">Helena</h5>
                                <p class="comment-date">April 25, 2022 at 10:46 am</p>
                                <div class="comment-rate">
                                    <div class="rating mar-right-15">
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                    </div>
                                    <span class="comment-title">The worst hotel ever"</span>
                                </div>    
                                
                                <p class="comment">Take in the iconic skyline and visit the neighbourhood hangouts that you've only ever seen on TV. Take in the iconic skyline and visit the neighbourhood.</p>
                                <div class="comment-like">
                                    <div class="like-title">
                                        <a href="#" class="nir-btn">Reply</a>
                                    </div>
                                    <div class="like-btn pull-right">
                                        <a href="#" class="like"><i class="fa fa-thumbs-up"></i></a>
                                        <a href="#" class="disike"><i class="fa fa-thumbs-down"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="comment-box">
                            <div class="comment-image">
                                <img src="images/reviewer/2.jpg" alt="image">
                            </div>
                            <div class="comment-content rounded">
                                <h5 class="mb-1">Helena</h5>
                                <p class="comment-date">April 25, 2022 at 10:46 am</p>
                                <div class="comment-rate">
                                    <div class="rating mar-right-15">
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                        <span class="fa fa-star checked"></span>
                                    </div>
                                    <span class="comment-title">Was too noisy and not suitable for business meetings"</span>
                                </div> 
                                
                                <p class="comment">Take in the iconic skyline and visit the neighbourhood hangouts that you've only ever seen on TV. Take in the iconic skyline and visit the neighbourhood.</p>
                                <div class="comment-like">
                                    <div class="like-title">
                                        <a href="#" class="nir-btn">Reply</a>
                                    </div>
                                    <div class="like-btn pull-right">
                                        <a href="#" class="like"><i class="fa fa-thumbs-up"></i></a>
                                        <a href="#" class="disike"><i class="fa fa-thumbs-down"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- blog review -->
                    <div class="single-add-review">
                        <h4>Write a Review</h4>
                        <form>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <input type="text" placeholder="Name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-2">
                                        <input type="email" placeholder="Email">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group mb-2">
                                        <textarea>Comment</textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-btn">
                                        <a href="#" class="nir-btn">Submit Review</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 ps-lg-4">
                <div class="sidebar-sticky">
                    <div class="list-sidebar">
                        <div class="sidebar-item">
                            <form class="form-content rounded overflow-hidden bg-title">
                                <h4 class="white text-center border-b pb-2">MAKE A BOOKING</h4>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <span class="white pb-1">Your choosen date is</span>
                                            <h4 class="choosen-date white mb-0 border-0"><i class="fa fa-calendar"></i> 10 - 15 March, 2020 <small class="d-flex justify-content-between fw-normal w-100 my-2">(5 days) <a href="#" class="white text-decoration-underline">Change</a></small></h4>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="form-group mb-2">
                                            <label class="white">No. Of People</label>
                                            <div class="input-box">
                                                <i class="flaticon-add-user"></i>
                                                <select class="niceSelect">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                    <option value="5">5</option>
                                                </select>
                                            </div>                             
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group bg-white p-3 rounded mb-2">
                                            <ul>
                                                <li class="d-block pb-1">$150.00 x 2 guests<span class="float-end fw-bold">$300.00</span></li>
                                                <li class="d-block pb-1">Booking fee + tax<span class="float-end  fw-bold">$10.00</span></li>
                                                <li class="d-block  pb-1">Book now &amp; Save<span class="float-end   fw-bold">-$15</span></li>
                                                <li class="d-block pb-1">Other fees<span class="float-end  fw-bold">Free</span></li>
                                                <li class="d-block border-t">
                                                    <div class="pt-1">
                                                        <span class="fw-bold">Total</span><span class="float-end  fw-bold">$350.00</span>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group mb-0">
                                            <a href="#" class="nir-btn w-100">Instant Book</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="sidebar-item">
                            <div class="map-box rounded p-5 text-center">
                                <i class="fa fa-map-marker fs-1 theme d-block mb-1"></i>
                                <a href="#">Show on Map</a>
                            </div>
                            <div class="location-rating mb-2 mt-2">
                                <div class="row d-flex align-items-center">
                                    <div class="col-lg-2 col-md-2">
                                        <span class="location-box bg-theme1 white p-3 rounded">4.5</span>
                                    </div>
                                    <div class="col-lg-10 col-md-10">
                                        <p class="mb-0">Exceptional</p>
                                        <span>Location rating score</span>
                                    </div>
                                </div>
                            </div>
                            <div class="location-features">
                                <ul>
                                    <li class="mb-2"><i class="fa fa-map-marker theme me-2"></i> Better than 99% of properties in London</li>
                                    <li class="mb-2"><i class="fa fa-map-marker theme me-2"></i> Exceptional Location - Inside city center</li>
                                    <li><i class="fa fa-map-marker theme me-2"></i> Popular Neighbourhood</li>
                                </ul>
                            </div>
                        </div>

                        <div class="sidebar-item">
                            <h3>Related Destinations</h3>
                            <div class="sidebar-destination">
                                <div class="row about-slider">
                                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                        <div class="trend-item1">
                                            <div class="trend-image position-relative rounded">
                                                <img src="images/destination/destination17.jpg" alt="image">
                                                <div class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                                    <div class="trend-content-title">
                                                        <h5 class="mb-0"><a href="grid-leftfilter.html" class="theme1">Italy</a></h5>
                                                        <h4 class="mb-0 white">Caspian Valley</h4>
                                                    </div>
                                                    <span class="white bg-theme p-1 px-2 rounded">18 Tours</span>
                                                </div>
                                                <div class="color-overlay"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-6 mb-4">
                                        <div class="trend-item1">
                                            <div class="trend-image position-relative rounded">
                                                <img src="images/destination/destination14.jpg" alt="image">
                                                <div class="trend-content d-flex align-items-center justify-content-between position-absolute bottom-0 p-4 w-100 z-index">
                                                    <div class="trend-content-title">
                                                        <h5 class="mb-0"><a href="grid-leftfilter.html" class="theme1">Tokyo</a></h5>
                                                        <h4 class="mb-0 white">Japan</h4>
                                                    </div>
                                                    <span class="white bg-theme p-1 px-2 rounded">21 Tours</span>
                                                </div>
                                                <div class="color-overlay"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- top Destination ends -->
@endsection