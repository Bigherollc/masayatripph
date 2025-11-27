@extends('regularUser/layout')
@section('title', 'OOZ Deals | Homepage')

@section('content')

  @include('regularUser/components.login')
  @if (Auth::guard('customer')->check())
  @include('regularUser/components.navBar')
  @else
  @include('regularUser/components.navBarGuest')
  @endif

  <div class="container-xxl my-3">
  
      <div class="row">
          <div class="col-12">
          {{-- @if(isset($mobileNumber))
            <p>Welcome You are Logged In! Your mobile number: {{ $mobileNumber }}</p>
          @endif --}}
              <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="true">
                  <div class="carousel-indicators">
                  @inject('vms', 'App\Services\VMSServices')
                  @if($vms->settings())
                  @for ($i = 0; $i < count($vms->settings()->banner); $i++)
                    @if( $i==0) 
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{$i}}" class="active" aria-current="true" aria-label="Slide 1"></button>
                    @else
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{$i}}" aria-label="'Slide ' . {{$i+1}}"></button>
                    @endif
                  @endfor
                  @endif
                  </div>
                  <div class="carousel-inner rounded">
                  
                  @if ($vms->settings())
                    @for ($i = 0; $i < count($vms->settings()->banner); $i++)
                      @if( $i==0)
                        <div class="carousel-item active">
                          <img src="{{ Storage::url('public/'.$vms->settings()->banner[$i]['banner']) }}" class="d-block w-100" alt="..." style="height: 250px;">
                        </div>
                      @else
                        <div class="carousel-item">
                        <img src="{{ Storage::url('public/'.$vms->settings()->banner[$i]['banner']) }}" class="d-block w-100" alt="..." style="height: 250px;">
                      </div>
                      @endif
                    @endfor
                  @endif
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
      </div>

        <div class="row mt-4">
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
                 
                        <small class="text-muted ms-sm-auto pt-1 pt-sm-0 text-center">{{ $voucher['quantity'] }}<br> boughts</small>
                        
                      </li>
                    </ul>
              </div>
              </a>
            </div> 
            
        @endforeach
      </div>
  </div>
@endsection