<div class="form-group tw-relative">
    @if(isset($label))
        <label>{{ $label }}</label>
    @endif
        <input
            wire:model="code"
            type="text"
            id="displayValue"
            class="form-control tw-text-xl px-4 py-2 "
        >
    <select
        style="background-color: transparent; color: transparent"
        class="form-control tw-bg-white tw-absolute tw-top-0   px-4 py-2 {{ $errors->has($name) ? 'border-danger' : '' }}"
        name="code"
        wire:model="code"
        onchange="updateDisplayValue(this)"
    >
        <option value="" style="display: none">{{ $placeholder ?? 'Select an option' }}</option>
        @foreach($options as $option)
            <option value="{{ $option['value'] }}">{{ $option['title'] }}</option>
        @endforeach
    </select>

    @error($name)
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<script>
    function updateDisplayValue(selectElement) {
        const displayValue = document.getElementById('displayValue');
        displayValue.value = selectElement.value;
    }
</script>
