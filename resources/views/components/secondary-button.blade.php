<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-outline-secondary isp-component-button']) }}>
    {{ $slot }}
</button>
