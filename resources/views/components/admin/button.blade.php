@props(['name' => $name, "target"=> $target])
<button class="btn btn-submit"  wire:loading.attr="disabled"  wire:loading.class="opacity-50" id="submitBtn">
    <span wire:loading.remove wire:target="{{ $target }}">{{ $name }}</span>
    <span wire:loading wire:target="{{ $target }}">Loading...</span>
</button>
