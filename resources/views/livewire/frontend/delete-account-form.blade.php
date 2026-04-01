
<div class="col-lg-6 col-sm-6">
    <div class="single-footer-widget">
       <h3><span>Account Delete</span> </h3>
    </div>
    <form wire:submit.prevent="save">
    <div class="col-lg-12 col-md-12">
       <div class="form-group">
          <input type="text" wire:model="name" id="name" class="form-control"
             placeholder="Please enter your name">
             @error('name') <div class="error">{{$message}}</div>@enderror
       </div>
    </div>
    <div class="col-lg-12 col-md-12">
       <div class="form-group">
          <input type="text" wire:model="email" id="email" class="form-control"
             placeholder="Please enter your email">
             @error('email') <div class="error">{{$message}}</div>@enderror
       </div>
    </div>
    <div class="col-lg-12 col-md-12">
       <div class="form-group">
          <input type="text" wire:model="phone" id="phone" class="form-control"
             placeholder="Please enter your phone"  onkeypress="return number_check(this,event);" maxlength="10">
             @error('phone') <div class="error">{{$message}}</div>@enderror
       </div>
    </div>

    
    <div class="col-lg-12 col-md-12">
        <x-frontend.button name="Delete Request" target="save"></x-frontend.button>

    </div>
</form>

 </div>

