<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Schedule Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body" id="cardContactPerson">
                <div class="card" id="contacts">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-12 d-flex align-items-center">
                                <input type="checkbox" name="is_24_7" id="is_24_7" class="mr-2" {{ $restaurant->is_24_7 ? 'checked' : '' }}>
                                <label for="is_24_7" class="form-label">Open 24/7</label> 
                            </div>
                        </div>
                        @php
                            $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        @endphp
                        @foreach($daysOfWeek as $day)
                        @php
                            $daySchedule = $schedules->firstWhere('days', $day);
                        @endphp
                        <div class="row mb-3 day-row">
                            <div class="col-2 d-flex align-items-center">
                                <input type="checkbox" name="days[]" id="day_{{ strtolower($day) }}" value="{{ $day }}" class="m-2" {{ $daySchedule ? 'checked' : '' }} {{ $restaurant->is_24_7 ? 'disabled' : '' }}>
                                <label for="day_{{ strtolower($day) }}" class="form-label mb-0">{{ $day }}</label>
                            </div>
                            <div class="col-5">
                                <label for="opening_time_{{ strtolower($day) }}" class="form-label">Opening Time</label>
                                <input type="time" name="opening_times[{{ $day }}]" class="form-control time-input" id="opening_time_{{ strtolower($day) }}" value="{{ $daySchedule ? $daySchedule->opening_times : '' }}" {{ $daySchedule ? '' : 'disabled' }}>
                            </div>
                            <div class="col-5">
                                <label for="closing_time_{{ strtolower($day) }}" class="form-label">Closing Time</label>
                                <input type="time" name="closing_times[{{ $day }}]" class="form-control time-input" id="closing_time_{{ strtolower($day) }}" value="{{ $daySchedule ? $daySchedule->closing_times : '' }}" {{ $daySchedule ? '' : 'disabled' }}>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            {{-- <div class="card-footer">
                <div class="mb-0 float-left">
                    <a href="#" id="contactBack" class="btn btn-primary m-1"> 
                        <i class="fa fa-arrow-left"></i>
                        <span>Back</span>
                    </a>
                </div>
            </div> --}}
        </div>
    </div>
</div>

<script>
    // Event listener for the "Open 24/7" checkbox
    document.getElementById('is_24_7').addEventListener('change', function() {
        var isChecked = this.checked;
        var dayRows = document.querySelectorAll('.day-row');
        
        // Enable or disable all day checkboxes based on the "Open 24/7" checkbox state
        dayRows.forEach(function(row) {
            var checkBox = row.querySelector('input[type="checkbox"]');
            checkBox.disabled = isChecked;
        });
    });

    // Event listeners for each day checkbox
    document.querySelectorAll('.day-row input[type="checkbox"]').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            var row = this.closest('.day-row');
            var timeInputs = row.querySelectorAll('.time-input');
            
            // Enable or disable time inputs based on the day checkbox state
            timeInputs.forEach(function(input) {
                input.disabled = !checkbox.checked;
            });
        });

        // Initial state check to disable time inputs if the day checkbox is not checked
        if (!checkbox.checked) {
            var row = checkbox.closest('.day-row');
            var timeInputs = row.querySelectorAll('.time-input');
            timeInputs.forEach(function(input) {
                input.disabled = true;
            });
        }
    });

    // Trigger change event on page load to set initial state
    document.getElementById('is_24_7').dispatchEvent(new Event('change'));
</script>