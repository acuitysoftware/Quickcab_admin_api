<div class="container">
    <div class="login-content user-login">
        <div class="login-logo">
            <img src="{{ $siteSetting->logo_path }}" alt="img">
            <a href="{{route('admin.login')}}" class="login-logo logo-white">
                <img src="{{ $siteSetting->logo_path }}" alt="">
            </a>
        </div>
        <form wire:submit.prevent="saveOrUpdate">
            <div class="login-userset">
                <div class="login-userheading">
                    <h3>Forgot password?</h3>
                    <h4>If you forgot your password, well, then we’ll email you instructions to reset your password.</h4>
                </div>
                <div class="form-login">
                    <label class="form-label">Email Address</label>
                    <div class="form-addons">
                        <input type="text" class="form-control" wire:model="email">
                        <img src="{{ url('public/assets/images/icons/mail.svg') }}" alt="img">
                        <x-admin.input-error for="email" />
                    </div>
                </div>
                
             
                <div class="form-login">
                    <button class="btn btn-login" type="submit" wire:target="saveOrUpdate"  wire:loading.attr="disabled">
                        <span wire:loading.remove>Reset Password</span>
                        <span wire:loading wire:target="saveOrUpdate">Loading...</span>
                    </button>
                </div>
                <div class="signinform text-center">
                    <h4>Return to<a href="{{route('admin.login')}}" class="hover-a"> login </a></h4>
                </div>

            </div>
        </form>
    </div>
    <div class="my-4 d-flex justify-content-center align-items-center copyright-text">
        <p>Copyright &copy; {{date('Y')}} {{ config('app.name', 'Lavavel') }}. All rights reserved</p>
    </div>
</div>
