@props([
    'align' => 'right',
    'width' => '48',
    'contentClasses' => ''
])

@php
    $direction = $align === 'top' ? 'dropup' : '';
    $alignment = $align === 'right' ? 'dropdown-menu-end' : '';
    $widthStyle = $width === '48' ? '12rem' : $width;
@endphp

<div class="dropdown {{ $direction }}">
    <div
        class="dropdown-toggle"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        role="button"
        tabindex="0"
    >
        {{ $trigger }}
    </div>

    <div
        class="dropdown-menu {{ $alignment }} {{ $contentClasses }}"
        style="min-width: {{ $widthStyle }};"
    >
        {{ $content }}
    </div>
</div>