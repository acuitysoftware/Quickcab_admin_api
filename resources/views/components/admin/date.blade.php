@props([
    'error' => null,
    'minDate' => $minDate,
    'maxDate' => $maxDate,
    'placeholder' => $placeholder,
])

<div
    x-data="{ value: @entangle($attributes->wire('model')) }"
    x-on:change="value = $event.target.value"
    x-init="flatpickr($refs.input, {enableTime: false, minDate: '{{$minDate}}', maxDate: '{{$maxDate}}' })"
>
    <input 
        {{ $attributes->whereDoesntStartWith('wire:model') }} 
        x-ref="input"
        x-bind:value="value" 
        type="text" 
        class="form-control" 
        placeholder="{{$placeholder}}" 
    />
</div>