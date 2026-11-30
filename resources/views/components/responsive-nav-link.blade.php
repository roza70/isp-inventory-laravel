@props(['active'])

@php
$classes = 'isp-component-responsive-nav-link'.(($active ?? false) ? ' active' : '');
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
