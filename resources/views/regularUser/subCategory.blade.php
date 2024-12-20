@extends('regularUser/layout')
@section('title', 'OOZ Deals | Sub-Category')

@section('content')

  @include('regularUser/components.login')
  @include('regularUser/components.navBar')

  <div class="container-xxl my-3">
      <div class="row mt-4">
            <div class="col-12 mb-4">
                <div class="card shadow-sm p-3 border-0" style="width: 100%;">
                    <p class="h3 fw-bold mb-1"><i class="bi bi-star"></i> Sub-category 1</p>
                    <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 fw-bold">
                        <li class="breadcrumb-item"><a href="/">Home</a></li>
                        <li class="breadcrumb-item"><a href="/categories">All</a></li>
                        <li class="breadcrumb-item"><a href="/category">Category</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Sub-category</li>
                    </ol>
                    </nav>
                </div>
            </div>

            <div class="col-12">
                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="true">
                    <div class="carousel-indicators">
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner rounded">
                      <div class="carousel-item active">
                        <img src="https://dummyimage.com/1200x250/111/aaa" class="d-block w-100" alt="..." />
                      </div>
                      <div class="carousel-item">
                        <img src="https://dummyimage.com/1200x250/333/aaa" class="d-block w-100" alt="..." />
                      </div>
                      <div class="carousel-item">
                        <img src="https://dummyimage.com/1200x250" class="d-block w-100" alt="..." />
                      </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>

            <div class="col-12 mt-4 px-0">
                <div class="row p-0 m-0">
                    <p class="ps-2 pe-0 pb-3 text-center text-sm-start mb-1 fw-bold h4">Featured Deals on this Category:</p>
                    @for ($i = 0; $i < 4; $i++)
                        <div class="col-12 col-sm-6 col-xl-3 mb-3">
                            <a href="/voucher" class="text-decoration-none">
                                <div class="card shadow-sm" style="width: 100%;">
                                    <img src="https://dummyimage.com/286x180/222/aaa" class="card-img-top" alt="...">
                                    <div class="card-body text-dark">
                                        <p class="card-text fw-bold mb-1">Lorem Ipsum Title</p>
                                        <p class="card-text ">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-start align-items-start align-items-sm-center flex-column flex-sm-row py-2 px-3 py-lg-3">
                                            <p class="fs-4 fw-bold text-warning mb-0 ">₱1000</p>
                                            <small class="text-decoration-line-through text-muted ps-sm-2 mb-0 ">
                                                100000
                                                <br>
                                                <small class="">
                                                    <span class="btn btn-sm btn-outline-success p-1">
                                                        75% off
                                                    </span>
                                                </small>
                                            </small>
                                            <small class="text-muted ms-sm-auto pt-1 pt-sm-0">10000 bought</small>
                                        </li>
                                    </ul>
                                </div>
                            </a>
                        </div> 
                    @endfor
                </div>
            </div>
        
            <hr class="my-5">

            <div class="row p-0 mx-auto">
                <p class="ps-2 pe-0 pb-3 text-center text-sm-start mb-1 fw-bold h4">All vouchers on this sub-category:</p>
                @for ($i = 0; $i < 20; $i++)
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-3">
                        <a href="/voucher" class="text-decoration-none">
                            <div class="card shadow-sm" style="width: 100%;">
                                <img src="https://dummyimage.com/286x180/222/aaa" class="card-img-top" alt="...">
                                <div class="card-body text-dark">
                                    <p class="card-text fw-bold mb-1">Lorem Ipsum Title</p>
                                    <p class="card-text ">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex justify-content-start align-items-start align-items-sm-center flex-column flex-sm-row py-2 px-3 py-lg-3">
                                        <p class="fs-4 fw-bold text-warning mb-0 ">₱1000</p>
                                        <small class="text-decoration-line-through text-muted ps-sm-2 mb-0 ">
                                            100000
                                            <br>
                                            <small class="">
                                                <span class="btn btn-sm btn-outline-success p-1">
                                                    75% off
                                                </span>
                                            </small>
                                        </small>
                                        <small class="text-muted ms-sm-auto pt-1 pt-sm-0">10000 bought</small>
                                    </li>
                                </ul>
                            </div>
                        </a>
                    </div> 
                @endfor
            </div>

            <div class="col-12">
                {{-- Promotion or Ads Placeholder --}}
                <div class="mt-3 " />
                    <img class="img-fluid w-100 rounded" src="https://dummyimage.com/1200x150/111/aaa" />
                </div>
            </div>
      </div>
  </div>
@endsection