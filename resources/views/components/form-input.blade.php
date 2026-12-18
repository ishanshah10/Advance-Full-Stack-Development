@props([
    'name',
    'label',
    'type' => 'text',
    'value' => ''
])

<div style="margin-bottom:20px;">

    <label
        for="{{ $name }}"
        style="
            display:block;
            margin-bottom:8px;
            font-weight:600;
            color:#374151;
        "
    >
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge([
            'class' => 'form-control'
        ]) }}

        style="
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            background:white;
        "
    >

    @error($name)

        <div
            style="
                color:#dc2626;
                margin-top:6px;
                font-size:14px;
            "
        >
            {{ $message }}
        </div>

    @enderror

</div>