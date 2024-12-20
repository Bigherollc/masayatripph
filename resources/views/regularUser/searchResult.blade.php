@extends('regularUser/layout')
@section('title', 'OOZ Deals | Search Result')

@section('content')

  @include('regularUser/components.login')
  @include('regularUser/components.navBar')

  <div class="container-xxl my-3">
      <div class="row mt-4">
          <div class="col-12 mb-4">
            <div class="card shadow-sm p-3 border-0" style="width: 100%;">
                <p class="h3 fw-bold mb-1"><i class="bi bi-search"></i> Search Results (1020)</p>
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb mb-0 fw-bold">
                      <li class="breadcrumb-item"><a href="/">Home</a></li>
                      <li class="breadcrumb-item active" aria-current="page">Search result(s)</a></li>
                  </ol>
                </nav>
            </div>
        </div>

          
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
  </div>
@endsection