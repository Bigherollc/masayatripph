<style>
    .label.bg-blue {
    background-color: #007bff;
    color: white;
    padding: 2px 5px;
    border-radius: 3px;
}

.label.bg-green {
    background-color: #28a745;
    color: white;
    padding: 2px 5px;
    border-radius: 3px;
}

.label.bg-yellow {
    background-color: #ffc107;
    color: black;
    padding: 2px 5px;
    border-radius: 3px;
}

.label.bg-red {
    background-color: #dc3545;
    color: white;
    padding: 2px 5px;
    border-radius: 3px;
}
</style>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>User Permission</h5>
                <small>For reference, please see user permissions.</small>
            </div>
            <div class="card-body">
                <table class="table table-bordered" id="userTypeTable">
                    <tr>
                        <th>User Type</th>
                        <th>User Management</th>
                        <th>Hotel Management</th>
                        <th>Transactions</th>
                        <th>Travel Agency</th>
                    </tr>
                    @foreach ($userTypes as $userType)
                        <tr>
                            @foreach ($userType['user_permission'] as $permission)
                                <td>{{ $userType['type'] }}</td>
                                <td>
                                    @if($permission['userCreate']) <small class="label bg-blue">C</small> @endif
                                    @if($permission['userRead']) <small class="label bg-green">R</small> @endif
                                    @if($permission['userUpdate']) <small class="label bg-yellow">U</small> @endif
                                    @if($permission['userDelete']) <small class="label bg-red">D</small> @endif
                                </td>
                                <td>
                                    @if($permission['hotelCreate']) <small class="label bg-blue">C</small> @endif
                                    @if($permission['hotelRead']) <small class="label bg-green">R</small> @endif
                                    @if($permission['hotelUpdate']) <small class="label bg-yellow">U</small> @endif
                                    @if($permission['hotelDelete']) <small class="label bg-red">D</small> @endif
                                </td>
                                <td>
                                    @if($permission['transactionCreate']) <small class="label bg-blue">C</small> @endif
                                    @if($permission['transactionRead']) <small class="label bg-green">R</small> @endif
                                    @if($permission['transactionUpdate']) <small class="label bg-yellow">U</small> @endif
                                    @if($permission['transactionDelete']) <small class="label bg-red">D</small> @endif
                                </td>
                                <td>
                                    @if($permission['travelCreate']) <small class="label bg-blue">C</small> @endif
                                    @if($permission['travelRead']) <small class="label bg-green">R</small> @endif
                                    @if($permission['travelUpdate']) <small class="label bg-yellow">U</small> @endif
                                    @if($permission['travelDelete']) <small class="label bg-red">D</small> @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Property Contact</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body" id="cardContactPerson">
                <div class="float-right">
                    <a href="#newCard" class="btn btn-primary px-4 mt-0 mb-3" id="add"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Entry</a>
                </div><br><br><br>
                
                @for ($x = 0; $x < count($hotel['contact_person']); $x++)
                    <div class="card card-contact-{{$x}}">
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="userType{{ $x }}" class="form-label required">User Type</label>
                                    <select name="userType{{ $x }}" id="userType{{ $x }}" class="form-control required-field">
                                        <option value="0" @if (empty($hotel['contact_person'][$x]['user'])){{ "selected" }}@endif>No user account needed</option>
                                        @foreach ($userTypes as $userType)
                                            <option value="{{ $userType['id'] }}" @if (!empty($hotel['contact_person'][$x]['user']['hotel_user']) && $hotel['contact_person'][$x]['user']['userTypeId'] == $userType['id']) {{ "selected" }}@endif>{{ $userType['type'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('contactPeople.*.userType') <small style="color:red">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-6">
                                    <label for="designation{{ $x }}" class="form-label required">Designation / Position</label>
                                    <input type="text" name="designation{{ $x }}" class="form-control required-field" id="designation{{ $x }}" value="{{ $hotel['contact_person'][$x]['designation'] }}" required>
                                    @error('contactPeople.*.userType') <small style="color:red">{{ $message }}</small> @enderror
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="firstName{{ $x }}" class="form-label required">First Name</label>
                                    <input type="hidden" name="contactPersonId{{ $x }}" id="contactPersonId{{ $x }}" value="{{ $hotel['contact_person'][$x]['id'] }}">
                                    <input type="text" name="firstName{{ $x }}" class="form-control required-field" id="firstName{{ $x }}" value="{{ $hotel['contact_person'][$x]['firstName'] }}" required>
                                    @error('contactPeople.*.firstName') <small style="color:red">{{ $message }}</small> @enderror
                                </div>
    
                                <div class="col-6">
                                    <label for="lastName{{ $x }}" class="form-label required">Last Name</label>
                                    <input type="text" name="lastName{{ $x }}" class="form-control required-field" id="lastName{{ $x }}" value="{{ $hotel['contact_person'][$x]['lastName'] }}" required>
                                    @error('contactPeople.*.lastName') <small style="color:red">{{ $message }}</small> @enderror
                                </div>
                            </div>
                           <div class="row mb-3">
                                <div class="col-6">
                                    <label for="contactNumber{{ $x }}" class="form-label required">Contact No.</label>
                                    <input type="text" name="contactNumber{{ $x }}" class="form-control required-field" id="contactNumber{{ $x }}" value="{{ $hotel['contact_person'][$x]['contactNumber'] }}" required>
                                    @error('contactPeople.*.mobileNumber') <small style="color:red">{{ $message }}</small> @enderror
                                </div>
                                <div class="col-6">
                                    <label for="email{{ $x }}" class="form-label required">Email</label>
                                    <input type="email" name="email{{ $x }}" class="form-control required-field" id="email{{ $x }}" value="{{ $hotel['contact_person'][$x]['email'] }}" required>
                                    @error('contactPeople.*.email') <small style="color:red">{{ $message }}</small> @enderror
                                </div>
                           </div>
                            @if($x>0)
                            <div class="float-right">
                                <a href="#" class="btn btn-danger px-4 mt-0 mb-3" id="add" onclick="deleteContact({{$x}})"><i class="fa fa-trash mr-2"></i>Delete</a>
                            </div>
                            @endif
                        </div>
                    </div>
                @endfor
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="contactBack" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                </div>
                <div class="mb-0 float-right">
                    <a href="#" id="contactNext" class="btn btn-success m-1"><span>Next </span><i class="fa fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>