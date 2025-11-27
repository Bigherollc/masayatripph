<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Schedule Information</h5>
                <small>Items with (<span style="color:red">*</span>) are required.</small>
            </div>
            <div class="card-body" id="cardContactPerson">
                <div class="" id="contacts">
                    <div class="">
                        <div class="row mb-3">
                            <div class="col-12 d-flex align-items-center">
                                <input type="checkbox" name="is_24_7" id="is_24_7" class="mr-2" <?php echo e($restaurant->is_24_7 ? 'checked' : ''); ?>>
                                <label for="is_24_7" class="form-label">Open 24/7</label>
                            </div>
                        </div>
                        <?php
                            $daysOfWeek = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                        ?>
                        <?php $__currentLoopData = $daysOfWeek; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $daySchedule = $schedules->firstWhere('days', $day);
                        ?>
                        <div class="row mb-3 day-row">
                            <div class="col-2 d-flex align-items-center">
                                <input type="checkbox" name="days[]" id="day_<?php echo e(strtolower($day)); ?>" value="<?php echo e($day); ?>" class="m-2" <?php echo e($daySchedule ? 'checked' : ''); ?> <?php echo e($restaurant->is_24_7 ? 'disabled' : ''); ?>>
                                <label for="day_<?php echo e(strtolower($day)); ?>" class="form-label mb-0"><?php echo e($day); ?></label>
                            </div>
                            <div class="col-5">
                                <label for="opening_time_<?php echo e(strtolower($day)); ?>" class="form-label">Opening Time</label>
                                <input type="time" name="opening_times[<?php echo e($day); ?>]" class="form-control time-input" id="opening_time_<?php echo e(strtolower($day)); ?>" value="<?php echo e($daySchedule ? $daySchedule->opening_times : ''); ?>" <?php echo e($daySchedule ? '' : 'disabled'); ?>>
                            </div>
                            <div class="col-5">
                                <label for="closing_time_<?php echo e(strtolower($day)); ?>" class="form-label">Closing Time</label>
                                <input type="time" name="closing_times[<?php echo e($day); ?>]" class="form-control time-input" id="closing_time_<?php echo e(strtolower($day)); ?>" value="<?php echo e($daySchedule ? $daySchedule->closing_times : ''); ?>" <?php echo e($daySchedule ? '' : 'disabled'); ?>>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
            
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
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/Modules/Dining/resources/views/admin/restaurant/edit/schedule.blade.php ENDPATH**/ ?>