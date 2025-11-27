
<script>
    const policyDiv = document.getElementById('cancellation-policy');
    const policyToggleButton = document.getElementById('cancellation-policy-btn');

    const lineHeight = parseFloat(window.getComputedStyle(policyDiv).lineHeight); 
    const maxHeight = lineHeight * 7; 

    if (policyDiv.scrollHeight <= maxHeight) {
        policyToggleButton.style.display = 'none'; 
    } else {
        policyDiv.style.maxHeight = `${maxHeight}px`;
        policyDiv.style.overflow = 'hidden';
    }

    policyToggleButton.addEventListener('click', () => {
        if (policyDiv.style.maxHeight) {
            policyDiv.style.maxHeight = '';
            policyDiv.style.overflow = '';
            policyToggleButton.textContent = '<?php echo e($masaya->translate('See Less -')); ?>';
        } else {
            policyDiv.style.maxHeight = `${maxHeight}px`;
            policyDiv.style.overflow = 'hidden';
            policyToggleButton.textContent = '<?php echo e($masaya->translate('See More +')); ?>';
        }
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const termConditionDiv = document.getElementById('term-condition');
        const termConditionToggleButton = document.getElementById('term-condition-btn');

        if (!termConditionDiv || termConditionDiv.innerHTML.trim() === '') {
            termConditionToggleButton.style.display = 'none';
            return;
        }

        const lineHeight = parseFloat(window.getComputedStyle(termConditionDiv).lineHeight); 
        const maxHeight = lineHeight * 7; 

      
        if (termConditionDiv.scrollHeight <= maxHeight) {
            termConditionToggleButton.style.display = 'none';
        } else {
            termConditionDiv.style.maxHeight = `${maxHeight}px`;
            termConditionDiv.style.overflow = 'hidden';
        }

        termConditionToggleButton.addEventListener('click', () => {
            if (termConditionDiv.style.maxHeight) {
                termConditionDiv.style.maxHeight = '';
                termConditionDiv.style.overflow = '';
                termConditionToggleButton.textContent = '<?php echo e($masaya->translate('See Less -')); ?>'; // Change button text
            } else {
                termConditionDiv.style.maxHeight = `${maxHeight}px`;
                termConditionDiv.style.overflow = 'hidden';
                termConditionToggleButton.textContent = '<?php echo e($masaya->translate('See More +')); ?>'; // Reset button text
            }
        });
    });
</script>
<?php /**PATH /home/1436837.cloudwaysapps.com/vbrqqbgvjf/public_html/resources/views/customer/components/termsScript.blade.php ENDPATH**/ ?>