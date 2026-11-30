@props(['active'])

@php
$classes = 'isp-component-nav-link'.(($active ?? false) ? ' active' : '');
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
