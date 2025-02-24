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
                <h5>Contact Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body" id="cardContactPerson">
                <div class="card" id="contacts">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="contact_person" class="form-label required">Name</label>
                                <input type="text" name="contact_person" class="form-control required-field" id="contact_person" value="{{ old('contact_person') }}" required>
                                @error('contact.*.contact_person')
                                    <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="contact_email" class="form-label required">Email</label>
                                <input type="email" name="contact_email" class="form-control required-field" id="email" value="{{ old('contact_email') }}" required>
                                @error('contact.*.contact_email')
                                    <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="contact_email" class="form-label required">Phone #</label>
                                <input type="text" name="contact_email" class="form-control required-field" id="contact_email" value="{{ old('contact_email') }}" required>
                                @error('contact.*.contact_email')
                                    <small style="color:red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="contactBack" class="btn btn-primary m-1"> 
                        <i class="fa fa-arrow-left"></i>
                        <span>Back</span>
                    </a>
                </div>
                <div class="mb-0 float-right">
                    <a href="#" id="contactNext" class="btn btn-success m-1">
                        <span>Next</span>
                        <i class="fa fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>