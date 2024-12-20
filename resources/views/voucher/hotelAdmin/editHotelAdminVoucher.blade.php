@extends('layout')
@section('content')
<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <div class="float-right">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Voucher Management</a></li>
                                <li class="breadcrumb-item"><a href="/voucher">Vouchers</a></li>
                                <li class="breadcrumb-item"><a href="/voucher/list/{{ Crypt::encryptString($voucher['hotel']['id']) }}">{{ $voucher['hotel']['hotelName'] }}</a></li>
                                <li class="breadcrumb-item active">Edit Voucher</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Edit Voucher</h4>
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="header-title mt-0">Edit Voucher hotel</h4>
                            <form autocomplete="off">
                                <div class="mb-3">
                                    <label for="hotelName" class="form-label">Hotel Name</label>
                                    <select name="hotel" id="hotel" class="form-control">
                                        <option value="{{ Crypt::encryptString($voucher['hotel']['id']) }}" disabled selected>{{ $voucher['hotel']['hotelName'] }}</option>
                                    </select>
                                </div>
            
                                <div class="mb-3">
                                    <label for="hotelName" class="form-label">Category</label>
                                    <select name="hotel" id="hotel" class="form-control">
                                        <option value="{{ Crypt::encryptString($voucher['voucherCategory']['id']) }}" disabled selected>{{ $voucher['voucherCategory']['category'] }}</option>
                                        @foreach ($categories as $category)
                                            @if($voucher['voucherCategory']['id'] != $category['id'])
                                                <option value="{{ Crypt::encryptString($category['id']) }}">{{ $category['category'] }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
            
                                <div class="mb-3">
                                    <label for="voucherName" class="form-label">Voucher Name</label>
                                    <input type="text" name="voucherName" class="form-control" id="voucherName" value="{{ $voucher['voucherName'] }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description" class="form-control" id="description" cols="30" rows="3" required>{{ $voucher['description'] }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="highlights" class="form-label">Highlights</label>
                                    <textarea name="highlights" class="form-control" id="highlights" cols="30" rows="3" required></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="image" class="form-label">Voucher Image</label>
                                    <input type="file" name="image" id="image" class="form-control">
                                </div>
            
                                <div class="mb-3">
                                    <label for="originalPrice" class="form-label">Original Price</label>
                                    <input type="text" name="originalPrice" class="form-control" id="originalPrice" value="{{ $voucher['originalPrice'] }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="discount" class="form-label">Discount (%)</label>
                                    <input type="text" name="discount" class="form-control" id="discount" value="{{ $voucher['percentDiscount'] }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="discountedPrice" class="form-label">Discounted Price</label>
                                    <input type="text" name="discountedPrice" class="form-control" id="discountedPrice" value="{{ $discountedPrice }}" disabled>
                                </div>
            
                                <div class="mb-3">
                                    <label for="promoStart" class="form-label">Promo Start</label>
                                    <input type="date" name="promoStart" class="form-control" id="promoStart" value="{{ $voucher['promoStart'] }}" required>
                                </div>
            
                                <div class="mb-3">
                                    <label for="promoEnd" class="form-label">Promo End</label>
                                    <input type="date" name="promoEnd" class="form-control" id="promoEnd" value="{{ $voucher['promoEnd'] }}" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-3">
                                        <a href="/hotelAdminVoucher/list" class="btn btn-primary w-100 mb-2" type="button">Back</a>
                                    </div>
                                    <div class="col-md-3 offset-md-6">
                                        <button type="submit" class="btn btn-success w-100 mb-2">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div><!--end card-body--> 
                    </div><!--end card--> 
                </div> <!--end col-->                               
            </div><!--end row--> 
        </div>
    </div>
</div>
@endsection
@section('customPageJS')
    
<script>
    $('#originalPrice, #discount').on('keyup', function(){
      var discount = $('#discount').val()  
      var price = $('#originalPrice').val()
      var discountedPrice = 0
  
      if(discount && price)
      {
        discountedPrice = price - (price * (discount/100))
        $('#discountedPrice').val(discountedPrice)
      }
      else
      {
        $('#discountedPrice').val(0)
      }
    })
</script>

@endsection
