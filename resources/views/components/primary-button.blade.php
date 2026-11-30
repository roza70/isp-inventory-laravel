<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-primary isp-component-button']) }}>
    {{ $slot }}
</button>
