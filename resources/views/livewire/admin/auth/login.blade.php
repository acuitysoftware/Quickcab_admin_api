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
                    <h3>Sign In</h3>
                    <h4>Access the {{ config('app.name', 'Lavavel') }} panel using your email and passcode.</h4>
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
                    <label>Password</label>
                    <div class="pass-group">
                        <input type="password" class="pass-input" wire:model="password">
                        <span class="fas toggle-password fa-eye-slash"></span>
                        <x-admin.input-error for="password" />
                    </div>
                </div>
                <div class="form-login authentication-check">
                    <div class="row">
                        <div class="col-6">
                            <div class="custom-control custom-checkbox">
                                <label class="checkboxs ps-4 mb-0 pb-0 line-height-1">
                                    <input type="checkbox" value="1" wire:model="remember_me">
                                    <span class="checkmarks"></span>Remember me
                                </label>
                            </div>
                        </div>
                        <div class="col-6 text-end">
                            <a class="forgot-link" href="{{route('admin.forgot.password')}}">Forgot Password?</a>
                        </div>
                    </div>
                </div>
                <div class="form-login">
                    <button class="btn btn-login" type="submit" wire:loading.attr="disabled"  wire:target="saveOrUpdate">
                        <span wire:loading.remove> Sign In</span>
                        <span wire:loading wire:target="saveOrUpdate">Loading...</span>
                    </button>
                </div>


            </div>
        </form>
    </div>
    <div class="my-4 d-flex justify-content-center align-items-center copyright-text">
        <p>Copyright &copy; {{date('Y')}} {{ config('app.name', 'Lavavel') }}. All rights reserved</p>
    </div>
</div>
