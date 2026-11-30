<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-danger isp-component-button']) }}>
    {{ $slot }}
</button>
