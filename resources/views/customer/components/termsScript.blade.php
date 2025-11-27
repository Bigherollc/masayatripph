{{-- <script>
        document.getElementById('term-condition-btn').addEventListener('click', function() {
            const paragraph = document.getElementById('term-condition');

            if (paragraph.style.height === 'auto') {
                paragraph.style.height = '10rem';
                this.textContent = 'See more +';
                paragraph.classList.remove('expanded');
            } else {
                paragraph.style.height = 'auto';
                this.textContent = 'See less -';
                paragraph.classList.add('expanded');
            }
        });
    </script>
    <script>
        document.getElementById('cancellation-policy-btn').addEventListener('click', function() {
            const paragraph = document.getElementById('cancellation-policy');

            if (paragraph.style.height === 'auto') {
                paragraph.style.height = '10rem';
                this.textContent = 'See more';
                paragraph.classList.remove('expanded');
            } else {
                paragraph.style.height = 'auto';
                this.textContent = 'See less';
                paragraph.classList.add('expanded');
            }
        })
    </script> --}}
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
            policyToggleButton.textContent = '{{ $masaya->translate('See Less -') }}';
        } else {
            policyDiv.style.maxHeight = `${maxHeight}px`;
            policyDiv.style.overflow = 'hidden';
            policyToggleButton.textContent = '{{ $masaya->translate('See More +') }}';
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
                termConditionToggleButton.textContent = '{{ $masaya->translate('See Less -') }}'; // Change button text
            } else {
                termConditionDiv.style.maxHeight = `${maxHeight}px`;
                termConditionDiv.style.overflow = 'hidden';
                termConditionToggleButton.textContent = '{{ $masaya->translate('See More +') }}'; // Reset button text
            }
        });
    });
</script>
