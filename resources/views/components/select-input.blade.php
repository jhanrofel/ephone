@props([
    'label',
    'name',
    'options' => [],
    'required' => false,
    'colspan' => 12,
    'disabled' => false,
    'selected' => null,
])

@php
    $colSpanClass = 'col-span-' . $colspan;
@endphp

<div class="col-span-{{ $colspan }}">
    <div class="flex">
        <x-input-label :for="$name" :value="$label" />
        <x-input-error :messages="$errors->get($name)" class="ml-1" class="ml-1" id="error-{{ $name }}" />
    </div>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $disabled ? 'disabled' : '' }}
        {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50']) }}
        @if($required) required @endif
    >
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected(old($name, $selected) == $value)>{{ $text }}</option>
        @endforeach
    </select>
</div>