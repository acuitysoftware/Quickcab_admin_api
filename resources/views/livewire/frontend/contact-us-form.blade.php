<div class="col-lg-5 col-sm-5">
    <div class="single-footer-widget">
       <h3><span>contact</span> us</h3>
    </div>
    <form wire:submit.prevent="contactForm">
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
       <div class="form-group">
          <textarea wire:model="message" class="form-control" id="message" cols="30" rows="6"
             placeholder="Write your message"></textarea>
             @error('message') <div class="error">{{$message}}</div>@enderror
       </div>
    </div>
    <div class="col-lg-12 col-md-12">
        <div id="captcha" class="mt-4" wire:ignore></div>
        @error('captcha') <div class="error">{{ $message }}</div> @enderror

    </div>
    <div class="col-lg-12 col-md-12">
        <x-frontend.button name="SEND" target="contactForm"></x-frontend.button>

    </div>
</form>

 </div>
 @push('scripts')
<script src="https://www.google.com/recaptcha/api.js?onload=handle&render=explicit"
    async
    defer>
</script>
 
<script>
    var  handle = function(e) {
        widget = grecaptcha.render('captcha', {
            'sitekey': '{{ $siteSetting->google_recaptcha_key }}',
            'theme': 'light', // you could switch between dark and light mode.
            'callback': verify
        });
 
    }
    var verify = function (response) {
        @this.set('captcha', response)
    }
</script>
    
@endpush