<div class="card p-2">
    <div class="card-body-main">
        <h5 class="card-title">Available Time Slots</h5>
        <div class="row">
            <div class="col-12" id="timeSlotsContainer">
                <div class="row mb-2 time-slot-row">
                    <div class="col-md-4">
                        <input type="time" name="schedules[]" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-slot" style="display:none;">-</button>
                    </div>
                </div>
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
</script>
