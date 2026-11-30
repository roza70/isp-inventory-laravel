@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'isp-component-error']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
