@props([
    'error' => null,
    'placeholder' => $placeholder,
])
<div class="col-lg-3 col-sm-6 col-12 mt-3">
    <div class="input-blocks">
        <div class="input-groupicon">
            <div x-data="{ value: @entangle($attributes->wire('model')) }" x-on:change="value = $event.target.value" x-init="flatpickr($refs.input, { enableTime: false })">
                <input {{ $attributes->whereDoesntStartWith('wire:model') }} x-ref="input" x-bind:value="value"
                    type="text" class="form-control" placeholder="{{ $placeholder }}" />
            </div>
        </div>
    </div>
</div>
