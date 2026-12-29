@props([
    'name',
    'label',
    'type' => 'text',
    'required' => false,
    'options' => null,
    'rows' => null,
    'hint' => null,
])

@php
    $id = 'f-'.$name;
    $error = $errors->first($name);
    $described = $error ? $id.'-error' : ($hint ? $id.'-hint' : null);
    $common = $attributes->except('class')->merge([
        'id' => $id,
        'name' => $name,
        'class' => 'field',
        'required' => $required,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => $described,
    ]);
@endphp

<div class="{{ $attributes->get('class') }}">
    <label for="{{ $id }}" class="mb-2 block text-sm font-medium text-brand-white">
        {{ $label }}@unless ($required) <span class="font-normal text-brand-muted">(اختياري)</span>@endunless
    </label>

    @if ($options !== null)
        <select {{ $common }}>
            <option value="">اختر</option>
            @foreach ($options as $value => $text)
                <option value="{{ $value }}" @selected(old($name) === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
    @elseif ($rows)
        <textarea rows="{{ $rows }}" {{ $common }}>{{ old($name) }}</textarea>
    @else
        <input type="{{ $type }}" value="{{ old($name) }}" @if (in_array($type, ['email', 'tel'])) dir="ltr" style="text-align:right" @endif {{ $common }}>
    @endif

    @if ($error)
        <p id="{{ $id }}-error" class="mt-2 text-sm text-red-300">{{ $error }}</p>
    @elseif ($hint)
        <p id="{{ $id }}-hint" class="mt-2 text-sm text-brand-muted">{{ $hint }}</p>
    @endif
</div>
