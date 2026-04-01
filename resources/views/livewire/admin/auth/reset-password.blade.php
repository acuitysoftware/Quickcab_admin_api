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
                    <h3>Peset password</h3>
                    
                </div>
                <div class="form-login">
                    <label>Password</label>
                    <div class="pass-group">
                        <input type="password" class="pass-input" wire:model="password">
                        <span class="fas toggle-password fa-eye-slash"></span>
                        <x-admin.input-error for="password" />
                    </div>
                </div>
                <input type="hidden" wire:model="email" value="{{$user->email}}">
                <div class="form-login">
                    <label>Confirm Password</label>
                    <div class="pass-group">
                        <input type="password" class="pass-input" wire:model="password_confirmation">
                        <span class="fas toggle-password fa-eye-slash"></span>
                        <x-admin.input-error for="password_confirmation" />
                    </div>
                </div>
                
             
                <div class="form-login">
                    <button class="btn btn-login" type="submit" wire:target="saveOrUpdate"  wire:loading.attr="disabled">
                        <span wire:loading.remove>Reset</span>
                        <span wire:loading wire:target="saveOrUpdate">Loading...</span>
                    </button>
                </div>
                {{-- <div class="signinform text-center">
                    <h4>Return to<a href="signin-3.html" class="hover-a"> login </a></h4>
                </div> --}}

            </div>
        </form>
    </div>
    <div class="my-4 d-flex justify-content-center align-items-center copyright-text">
        <p>Copyright &copy; {{date('Y')}} {{ config('app.name', 'Lavavel') }}. All rights reserved</p>
    </div>
</div>
