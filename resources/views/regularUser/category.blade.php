@extends('regularUser/layout')
@section('title', 'OOZ Deals | Category')

@section('content')

  @include('regularUser/components.login')
  @if (Auth::guard('customer')->check())
  @include('regularUser/components.navBar')
  @else
  @include('regularUser/components.navBarGuest')
  @endif

  <div class="container-xxl my-3">
      <div class="row mt-4">
          <div class="col-12 mb-4">
            <div class="card shadow-sm p-3 border-0" style="width: 100%;">
              <p class="h3 fw-bold mb-1"><i class="bi bi-star"></i> {{ $category['category'] }}</p>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 fw-bold">
                  <li class="breadcrumb-item"><a href="/">Home</a></li>
                  <li class="breadcrumb-item"><a href="/voucher/categories">All</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ $category['category'] }}</li>
                </ol>
              </nav>
            </div>
          </div>

          @if (count($vouchers['vouchers']) == 0)
            <div class="row"  style="min-height:300px;">
              <div class="col-12 mx-auto my-auto text-center">
                  <i class="bi bi-card-list h1"></i>
                  <p class="h4 mb-0">No vouchers available yet.</p>
              </div>
            </div>
          @else
            @foreach ($vouchers['vouchers'] as $voucher)  
            @php
            $price = $voucher['originalPrice'] - ($voucher['originalPrice'] * ( $voucher['percentDiscount']/100))
            @endphp
              <div class="col-12 col-sm-6 col-lg-4 col-xl-3 mb-3">
                <a href="/voucher/deals/{{Crypt::encryptString($voucher['id'])}}" class="text-decoration-none">
                <div class="card shadow-sm" style="width: 100%;">
                    <img src="{{ Storage::url($voucher['voucher_image'][0]['imagePath']) }}" class="card-img-top" alt="..." style="height:200px !important">
                      <div class="card-body text-dark" style="height: 150px !important; overflow-y: scroll">
                        <p class="card-text fw-bold mb-1">{{ $voucher['voucherName'] }}</p>
                        <p class="card-text ">{{ $voucher['description'] }}</p>
                      </div>
                      <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-start align-items-start align-items-sm-center flex-column flex-sm-row py-2 px-3 py-lg-3">
                          <p class="fs-4 fw-bold text-warning mb-0 ">₱{{ $price }}</p>
                          <small class="text-decoration-line-through text-muted ps-sm-2 mb-0 ">{{$voucher['originalPrice']}}<br>
                            <small class="">
                              <span class="btn btn-sm btn-outline-success p-1">{{intval($voucher['percentDiscount'])}}% off</span>
                            </small>
                          </small>
                        <small class="text-muted ms-sm-auto pt-1 pt-sm-0 text-center">{{ $voucher['quantity'] }}<br> bought</small>
                        </li>
                      </ul>
                </div>
                </a>
              </div>
            @endforeach
          @endif
          
          

            {{-- <div class="col-12"> --}}
              {{-- Promotion or Ads Placeholder --}}
              {{-- <div class="mt-3 ">
                  <img class="img-fluid w-100 rounded" src="https://dummyimage.com/1200x150/111/aaa" />
              </div>
            </div> --}}

            @if ($popularVoucher)
            <div class="col-12 mt-4">
              <div class="row p-0 m-0">
                  <p class="ps-2 pe-0 pb-2 text-center text-sm-start mb-1 fw-bold">Popular Items on this Category:</p>
                  @foreach ($popularVoucher as $popular)
                  @php
                  $price = $popular['originalPrice'] - ($popular['originalPrice'] * ( $popular['percentDiscount']/100))
                  @endphp
                    <div class="col-12 col-sm-6 col-xl-3 mb-3 p-0 px-2">
                      <a href="/voucher/deals/{{Crypt::encryptString($popular['id'])}}" class="text-decoration-none">
                        <div class="card shadow-sm" style="width: 100%;">
                          <img src="{{ Storage::url($popular['imagePath']) }}" class="card-img-top" alt="..." style="height:200px !important">
                          <div class="card-body text-dark" style="height: 150px !important; overflow-y: scroll">
                            <p class="card-text fw-bold mb-1">{{ $popular['voucherName'] }}</p>
                            <p class="card-text ">{{ $popular['description'] }}</p>
                          </div>
                          <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-start align-items-start align-items-sm-center flex-column flex-sm-row py-2 px-3 py-lg-3">
                              <p class="fs-4 fw-bold text-warning mb-0 ">₱{{ $price }}</p>
                              <small class="text-decoration-line-through text-muted ps-sm-2 mb-0 ">
                              {{ $popular['originalPrice'] }}
                              <br>
                              <small class="">
                              <span class="btn btn-sm btn-outline-success p-1">
                              {{ intval($popular['percentDiscount']) }}% off
                              </span>
                              </small>
                              </small>
                              <small class="text-muted ms-sm-auto pt-1 pt-sm-0 text-center">{{ $popular['quantity'] }}<br> bought</small>
                            </li>
                          </ul>
                        </div>
                      </a>
                    </div> 
                  @endforeach
            </div>
            @else
                
            @endif
      </div>

  </div>
@endsection