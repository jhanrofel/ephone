@props(['disabled' => false])

@php
    $baseClasses = 'items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150';
    $enabledClasses = 'bg-blue-500 hover:bg-blue-400 focus:bg-blue-400 active:bg-blue-900';
    $disabledClasses = 'bg-gray-500 cursor-not-allowed';
@endphp

<button
    {{ $attributes->merge([
        'type' => 'button',
        'class' => $baseClasses . ' ' . ($disabled ? $disabledClasses : $enabledClasses),
        'disabled' => $disabled
    ]) }}>
    {{ $slot }}
</button>
