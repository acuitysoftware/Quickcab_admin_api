@props(["target"=> $target])
<div wire:loading class="text-center" wire:target="{{$target}}">
    <div class="spinner-border text-success spinner-border" role="status">
        <span class="visually-hidden">wait...</span>
    </div>
</div>