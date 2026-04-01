@props(["target"=> $target])
<div wire:loading class="phone-img" wire:target="{{$target}}">
    <div  class="text-center" >
        <div class="spinner-border text-success spinner-border" role="status">
            <span class="visually-hidden">wait...</span>
        </div>
    </div>
</div>