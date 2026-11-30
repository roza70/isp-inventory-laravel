@props(['value'])

<label {{ $attributes->merge(['class' => 'form-label isp-component-label']) }}>
    {{ $value ?? $slot }}
</label>
