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
                <h5>Property Contact</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body" id="cardContactPerson">
{{--                <div class="float-right">--}}
{{--                    <a href="#contacts" class="btn btn-primary px-4 mt-0 mb-3" id="add"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Entry</a>--}}
{{--                </div><br><br><br>--}}

                <div class="" id="contacts">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="userType0" class="form-label required">User Type <span class="text-danger">*</span></label>
                                <select wire:model.live="contactPeople_userType" name="userType" id="userType0" class="form-control required-field">
                                    <option value="">No user account needed</option>
                                    @foreach ($userTypes as $userType)
                                        <option value="{{ $userType['id'] }}" @if ($userType['id'] == old('userType0')) {{ "selected" }} @endif>{{ $userType['type'] }}</option>
                                    @endforeach
                                </select>
                                @error('contactPeople_userType') <small style="color:red">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-6">
                                <label for="designation0" class="form-label required">Designation / Position <span class="text-danger">*</span></label>
                                <input wire:model.live="contactPeople_designation" type="text" name="designation0" class="form-control required-field" id="designation0" value="{{ old('designation0') }}" required>
                                @error('contactPeople_designation') <small style="color:red">{{ $message }}</small> @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="firstName0" class="form-label required">First Name <span class="text-danger">*</span></label>
                                <input wire:model.live="contactPeople_firstName" type="text" name="firstName0" class="form-control required-field" id="firstName0" value="{{ old('firstName0') }}" required>
                                @error('contactPeople_firstName') <small style="color:red">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-6">
                                <label for="lastName0" class="form-label required">Last Name <span class="text-danger">*</span></label>
                                <input wire:model.live="contactPeople_lastName" type="text" name="lastName0" class="form-control required-field" id="lastName0" value="{{ old('lastName0') }}" required>
                                @error('contactPeople_lastName') <small style="color:red">{{ $message }}</small> @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="contactNumber0" class="form-label required">Contact No. <span class="text-danger">*</span></label>
                                <input wire:model.live="contactPeople_contactNumber" type="text" name="contactNumber0" class="form-control required-field" id="contactNumber0" value="{{ old('contactNumber0') }}" required>
                                @error('contactPeople_contactNumber') <small style="color:red">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-6">
                                <label for="email0" class="form-label required">Email <span class="text-danger">*</span></label>
                                <input wire:model.live="contactPeople_email" type="email" name="email0" class="form-control required-field" id="email0" value="{{ old('email0') }}" required>
                                @error('contactPeople_email') <small style="color:red">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <button    wire:loading.attr="disabled"  wire:click="back" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></button>
                </div>
                <div class="mb-0 float-right">
                    <button    wire:loading.attr="disabled" wire:click="next"  class="btn btn-success m-1"><span>Next</span><i class="fa fa-arrow-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
