@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success isp-auth-status']) }}>
        {{ $status }}
    </div>
@endif
