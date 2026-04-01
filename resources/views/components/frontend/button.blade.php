@props(['name' => $name, 'target' => $target])
<button class="sendbtn" wire:loading.attr="disabled" wire:loading.class="opacity-50" id="submitBtn">
    <span wire:loading.remove wire:target="{{ $target }}">{{ $name }}</span>
    <span wire:loading wire:target="{{ $target }}">
        <div class="text-center">
            <div class="spinner-border text-success spinner-border-sm" role="status">
            </div>
        </div>
    </span>
</button>
