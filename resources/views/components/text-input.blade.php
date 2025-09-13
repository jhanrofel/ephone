@props([
    'label' => '',
    'name',
    'type' => 'text',
    'value' => '',
    'required' => false,
    'autofocus' => false,
    'disabled' => false,
    'colspan' => 12,
    'options' => [],
    'datalist' => false,
])

@php
    switch ($colspan) {
        case 1: $colSpanClass = 'col-span-1'; break;
        case 2: $colSpanClass = 'col-span-2'; break;
        case 3: $colSpanClass = 'col-span-3'; break;
        case 4: $colSpanClass = 'col-span-4'; break;
        case 5: $colSpanClass = 'col-span-5'; break;
        case 6: $colSpanClass = 'col-span-6'; break;
        case 7: $colSpanClass = 'col-span-7'; break;
        case 8: $colSpanClass = 'col-span-8'; break;
        case 9: $colSpanClass = 'col-span-9'; break;
        case 10: $colSpanClass = 'col-span-10'; break;
        case 11: $colSpanClass = 'col-span-11'; break;
        default: $colSpanClass = 'col-span-12'; break;
    }

    if ($type=='date' && $value=='') {
        $value = now()->toDateString();
    }
@endphp

<div class="flex flex-col justify-end {{ $colSpanClass }}">
    <div class="flex">
        <x-input-label :for="$name" :value="$label" />
        <x-input-error :messages="$errors->get($name)" class="ml-1" id="error-{{ $name }}"/>
    </div>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        list="{{ count($options) || $datalist ? $name.'_list' : '' }}"
        @disabled($disabled)
        @required($required)
        @if($autofocus) autofocus @endif

        {{ $attributes->merge([
            'class' => 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm'
        ]) }}
    />
    
    @if(count($options))
        <datalist id="{{ $name }}_list">
            @foreach ($options as $value => $text)
                <option value="{{ $text }}" data-id="{{ $value }}" ></option>
            @endforeach
        </datalist>
    @endif
</div>
