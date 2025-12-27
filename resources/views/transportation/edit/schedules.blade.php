<div class="card p-2">
    <div class="card-body-main">
        <h5 class="card-title">Available Time Slots</h5>
        <div class="row">
            <div class="col-12" id="timeSlotsContainer">
                @if(isset($transportation->schedules) && count($transportation->schedules) > 0)
                    @foreach($transportation->schedules as $schedule)
                        <div class="row mb-2 time-slot-row">
                            <div class="col-md-4">
                                <input type="time" name="schedules[]" class="form-control" value="{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger remove-slot">-</button>
                            </div>
                        </div>
                    @endforeach
                @else
                    {{--  Optional: Show one empty slot if none exist, or just the add button  --}}
                @endif
            </div>
            <div class="col-12 mt-2">
                <button type="button" class="btn btn-success" id="addTimeSlot">+</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('addTimeSlot').addEventListener('click', function() {
        var container = document.getElementById('timeSlotsContainer');
        var row = document.createElement('div');
        row.className = 'row mb-2 time-slot-row';
        row.innerHTML = `
            <div class="col-md-4">
                <input type="time" name="schedules[]" class="form-control">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-slot">-</button>
            </div>
        `;
        container.appendChild(row);
        
        // Add event listener to new remove button
        row.querySelector('.remove-slot').addEventListener('click', function() {
            row.remove();
        });
    });

    // Add event listeners to existing remove buttons
    document.querySelectorAll('.remove-slot').forEach(function(button) {
        button.addEventListener('click', function() {
            this.closest('.time-slot-row').remove();
        });
    });
</script>
