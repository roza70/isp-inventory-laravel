@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'isp-dropdown-content'])

@php
$alignmentClasses = match ($align) {
    'left' => 'isp-dropdown-align-left',
    'top' => 'isp-dropdown-align-top',
    default => 'isp-dropdown-align-right',
};

$width = match ($width) {
    '48' => 'isp-dropdown-width-md',
    default => $width,
};
@endphp

<div class="isp-dropdown" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="isp-dropdown-menu {{ $width }} {{ $alignmentClasses }}"
            style="display: none;"
            @click="open = false">
        <div class="{{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
