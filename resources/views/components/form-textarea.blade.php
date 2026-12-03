@props([
    'name',
    'label',
    'value' => ''
])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
    </label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        class="form-control"
        rows="3"
    >{{ old($name, $value) }}</textarea>

    @error($name)
        <div class="text-danger">
            {{ $message }}
        </div>
    @enderror
</div>