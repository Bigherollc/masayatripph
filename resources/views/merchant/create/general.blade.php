 <div class="row">
     <div class="col-sm-12 ">
         <div class="card p-2">
        
             <div class="card-body-main">
                 <div class="row py-3">
                     <div class="col-md-6">
                         <div class="form-group mb-6">
                             <label for="merchantName">Merchant Name</label>
                             <input type="text" name="merchantName" id="merchantName" class="form-control" value="{{ old('merchantName') }}" required>
                             {{-- <small style="color:red">error</small> --}}
                         </div>

                     </div>
                     <div class="col-md-6">
                         <label for="" class="form-label">Merchant Type</label>
                         <select class="form-control" aria-label="Default select example" required name="merchantTypeId">
                             <option selected hidden>Open this select menu</option>
                             @foreach ($merchantTypes as $merchantType)
                                 <option value="{{ $merchantType['id'] }}" {{ old('merchantTypeId') == $merchantType['id'] ? 'selected' : '' }}>{{ $merchantType['merchantType'] }}</option>
                             @endforeach
                         </select>
                         {{-- <small style="color:red">error</small> --}}
                     </div>
                     <div class="col-md-6">
                         <div class="form-group mb-6">
                             <label for="contactNo">Contact Number</label>
                             <input type="number" name="contactNo" id="contactNo" class="form-control" value="{{ old('contactNo') }}" required>
                             {{-- <small style="color:red">error</small> --}}
                         </div>
                     </div>
                     <div class="col-md-6">
                         <div class="form-group mb-6">
                             <label for="email">Email</label>
                             <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                             {{-- <small style="color:red">error</small> --}}
                         </div>
                     </div>

                 </div>
             </div>

         </div>
     </div>

 </div>
