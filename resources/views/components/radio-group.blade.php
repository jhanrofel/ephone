@props([
    'name',
    'options' => [],
    'selected' => null,
    'label' => '',
    'required' => false,
    'colspan' => 12,
])

@php
    $colSpanClass = 'col-span-' . $colspan;
@endphp

<div class="{{ $colSpanClass }}">
    <!-- @if($label)
        <label class="block font-medium text-sm text-gray-700 mb-1">
            {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif -->

    <x-input-label :for="$name" :value="$label" />

    <div class="space-y-2 space-x-4">
        @foreach($options as $value => $text)
            <label class="inline-flex items-center space-x-2">
                <input
                    type="radio"
                    name="{{ $name }}"
                    value="{{ $value }}"
                    @checked(old($name, $selected) == $value)
                    {{ $required ? 'required' : '' }}
                    {{ $attributes->merge(['class' => 'text-indigo-600 border-gray-300 focus:ring-indigo-500']) }}
                >
                <span>{{ $text }}</span>
            </label>
        @endforeach
    </div>

    <x-input-error :messages="$errors->get($name)" class="mt-2" />
</div>
